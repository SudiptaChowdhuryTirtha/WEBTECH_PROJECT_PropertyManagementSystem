
<?php

class Property
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function forOwner($ownerId)
    {
        $sql = "SELECT * FROM properties
                WHERE owner_id = ?
                ORDER BY id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ownerId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($ownerId, $values)
    {
        $sql = "INSERT INTO properties
                (title, location, type, price, beds, baths,
                 area, image, description, owner_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $values[] = $ownerId;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
    }

    public function update($id, $ownerId, $values)
    {
        $sql = "UPDATE properties
                SET title = ?, location = ?, type = ?,
                    price = ?, beds = ?, baths = ?,
                    area = ?, image = ?, description = ?
                WHERE id = ? AND owner_id = ?";

        $values[] = $id;
        $values[] = $ownerId;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($values);
    }

    public function delete($id, $ownerId)
    {
        $sql = "DELETE FROM properties
                WHERE id = ? AND owner_id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id, $ownerId]);

        return $stmt->rowCount() > 0;
    }
}
