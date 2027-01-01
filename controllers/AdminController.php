<?php
require_once __DIR__ . '/../../config/property_form.php';
require_once __DIR__ . '/../models/Property.php';
require_once __DIR__ . '/../models/Appointment.php';
require_once __DIR__ . '/../models/Favorite.php';
require_once __DIR__ . '/../models/User.php';

class AdminController
{
    private Property $properties;
    private Appointment $appointments;
    private Favorite $favorites;
    private User $users;

    public function __construct(PDO $pdo)
    {
        $this->properties   = new Property($pdo);
        $this->appointments = new Appointment($pdo);
        $this->favorites    = new Favorite($pdo);
        $this->users        = new User($pdo);
    }

    public function dashboard(): void
    {
        $properties   = $this->properties->all();
        $appointments = $this->appointments->all();
        $users        = $this->users->all();

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/dashboard.php';
        require __DIR__ . '/../views/properties.php';
        require __DIR__ . '/../views/property_form.php';
        require __DIR__ . '/../views/appointments.php';
        require __DIR__ . '/../views/users.php';
        require __DIR__ . '/../views/footer.php';
    }

    public function saveProperty(): void
    {
        $id     = (int) ($_POST["id"] ?? 0);
        $values = readPropertyForm();

        if ($values !== null) {
            if ($values[7] === "") {
                $values[7] = "image/1.jpg";
            }
            $values[] = isset($_POST["is_new"]) ? 1 : 0;
            if ($id > 0) {
                $this->properties->update($id, $values);
            } else {
                $this->properties->create($values);
            }
        }
        $this->redirect("properties");
    }

    public function deleteProperty(): void
    {
        $id = (int) ($_POST["id"] ?? 0);
        $this->favorites->removeProperty($id);
        $this->properties->delete($id);
        $this->redirect("properties");
    }

    public function setStatus(): void
    {
        $id     = (int) ($_POST["id"] ?? 0);
        $status = $_POST["status"] ?? "";
        if ($status === "Approved" || $status === "Rejected") {
            $this->appointments->setStatus($id, $status);
        }
        $this->redirect("appointments", $_POST["filter"] ?? "All");
    }

    public function deleteUser(): void
    {
        $user = $this->users->find((int) ($_POST["id"] ?? 0));
        if ($user !== null) {
            // So a new account with the same name does not get the old data
            if ($user["role"] === "renter") {
                $this->appointments->removeRenter($user["username"]);
                $this->favorites->removeRenter($user["username"]);
            }
            $this->users->delete((int) $user["id"]);
        }
        $this->redirect("users");
    }

    private function redirect(string $section, string $filter = "All"): void
    {
        header("Location: index.php?section=" . $section . "&filter=" . urlencode($filter));
        exit;
    }
}
