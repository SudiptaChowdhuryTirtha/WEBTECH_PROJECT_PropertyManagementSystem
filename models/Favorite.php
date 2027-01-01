<?php
class Favorite
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function removeProperty(int $propertyId): void
    {
        $this->pdo->prepare("DELETE FROM favorites WHERE property_id = ?")->execute([$propertyId]);
    }

    public function removeRenter(string $renter): void
    {
        $this->pdo->prepare("DELETE FROM favorites WHERE renter = ?")->execute([$renter]);
    }
}
