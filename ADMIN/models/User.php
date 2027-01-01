<?php
class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // The fixed admin is never listed or removed
    public function all(): array
    {
        $sql = "SELECT id, name, email, phone, role FROM users WHERE role <> 'admin' ORDER BY id";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ? AND role <> 'admin'");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare("DELETE FROM users WHERE id = ?")->execute([$id]);
    }
}
