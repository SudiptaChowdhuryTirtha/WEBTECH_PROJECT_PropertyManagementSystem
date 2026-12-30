<?php
class Property
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // An empty value means "do not filter by this"
    public function search(string $q, string $type, int $maxRent): array
    {
        $sql = "SELECT * FROM properties
                WHERE (title LIKE ? OR location LIKE ?)
                  AND (? = '' OR type = ?)
                  AND (? = 0 OR price <= ?)
                ORDER BY id DESC";
        $like = "%" . $q . "%";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$like, $like, $type, $type, $maxRent, $maxRent]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Different values of one column, for the search options
    public function column(string $name): array
    {
        $name = $name === "type" ? "type" : "location";
        return $this->pdo->query("SELECT DISTINCT $name FROM properties ORDER BY $name")
                         ->fetchAll(PDO::FETCH_COLUMN);
    }
}
