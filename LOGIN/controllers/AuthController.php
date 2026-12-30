<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    // Fixed admin account. It is not stored in the database and cannot be registered or removed.
    private const ADMIN_NAME = "admin";
    private const ADMIN_PASSWORD = "admin";

    private User $users;
    private array $pages = [
        "renter" => "../RENTER/index.php",
        "owner"  => "../OWNER/index.php",
        "admin"  => "../ADMIN/index.php",
    ];

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function loginForm(string $name = "", string $error = ""): void
    {
        $message = $_SESSION["message"] ?? "";
        unset($_SESSION["message"]);

        $title = "Login";
        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/login.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function login(): void
    {
        $name     = trim($_POST["name"] ?? "");
        $password = $_POST["password"] ?? "";

        if (strcasecmp($name, self::ADMIN_NAME) === 0) {
            if ($password === self::ADMIN_PASSWORD) {
                $this->startSession(0, "Admin", self::ADMIN_NAME, "admin");
            }
        } else {
            // The role is the one chosen at registration
            $user = $this->users->findByUsername($name);
            if ($user !== null && $user["role"] !== "admin" && isset($this->pages[$user["role"]])
                && password_verify($password, $user["password"])) {
                $this->startSession((int) $user["id"], $user["name"], $user["username"], $user["role"]);
            }
        }

        $this->loginForm($name, "Wrong name or password");
    }

    public function registerForm(string $name = "", string $email = "", string $phone = "",
                                 string $role = "", array $errors = []): void
    {
        $title = "Register";
        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/register.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function register(): void
    {
        $name     = trim($_POST["name"] ?? "");
        $email    = trim($_POST["email"] ?? "");
        $phone    = trim($_POST["phone"] ?? "");
        $password = $_POST["password"] ?? "";
        $confirm  = $_POST["confirm"] ?? "";
        $role     = $_POST["role"] ?? "";
        $errors   = [];

        if ($name === "" || strlen($name) > 100) {
            $errors["name"] = "Name is required (100 characters at most)";
        } elseif (strcasecmp($name, self::ADMIN_NAME) === 0 || $this->users->findByUsername($name) !== null) {
            $errors["name"] = "This name is already taken";
        }
        if ($email !== "" && (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150)) {
            $errors["email"] = "Enter a valid email";
        }
        if ($phone !== "" && !preg_match('/^[0-9+\- ]{6,20}$/', $phone)) {
            $errors["phone"] = "Enter a valid phone number";
        }
        if (strlen($password) < 4) {
            $errors["password"] = "Password must be at least 4 characters";
        } elseif ($password !== $confirm) {
            $errors["confirm"] = "Passwords do not match";
        }
        if ($role !== "renter" && $role !== "owner") {
            $errors["role"] = "Select renter or owner";
        }

        if ($errors) {
            $this->registerForm($name, $email, $phone, $role, $errors);
            return;
        }

        $this->users->create($name, password_hash($password, PASSWORD_DEFAULT), $email, $phone, $role);
        $_SESSION["message"] = "Account created. You can log in now.";
        header("Location: index.php");
        exit;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit;
    }

    private function startSession(int $id, string $name, string $username, string $role): void
    {
        session_regenerate_id(true);
        $_SESSION = ["user_id" => $id, "name" => $name, "role" => $role];
        if ($role === "renter") {
            $_SESSION["renter"] = $username;
        }
        header("Location: " . $this->pages[$role]);
        exit;
    }
}
