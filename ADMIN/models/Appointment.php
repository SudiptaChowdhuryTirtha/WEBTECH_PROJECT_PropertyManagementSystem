<?php
class Appointment
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query("SELECT * FROM appointments ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setStatus(int $id, string $status): void
    {
        $this->pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?")->execute([$status, $id]);
    }

    public function removeRenter(string $renter): void
    {
        $this->pdo->prepare("DELETE FROM appointments WHERE renter = ?")->execute([$renter]);
    }
}
