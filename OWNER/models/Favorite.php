
<?php

class Favorite
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function removeProperty($propertyId)
    {
   
        $sql = "DELETE FROM favorites WHERE property_id = ?";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([$propertyId]);
    }

}

