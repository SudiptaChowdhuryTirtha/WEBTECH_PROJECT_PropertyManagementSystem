<?php
class Property
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        $sql = "SELECT id, title, location, type, price, beds, baths, area, is_new AS isNew, image, description
                FROM properties ORDER BY id";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $values): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO properties (title, location, type, price, beds, baths, area, image,
                                     description, is_new) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute($values);
    }

    public function update(int $id, array $values): void
    {
        $stmt = $this->pdo->prepare("UPDATE properties SET title = ?, location = ?, type = ?, price = ?, beds = ?,
                                     baths = ?, area = ?, image = ?, description = ?, is_new = ? WHERE id = ?");
        $stmt->execute([...$values, $id]);
    }

    public function delete(int $id): void
    {
        $this->pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$id]);
    }
}
