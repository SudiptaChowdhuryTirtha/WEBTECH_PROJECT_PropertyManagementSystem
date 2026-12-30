<?php
require_once __DIR__ . '/../models/Property.php';

class HomeController
{
    private Property $properties;

    public function __construct(PDO $pdo)
    {
        $this->properties = new Property($pdo);
    }

    public function index(): void
    {
        // Search values come from the URL (the form uses method="get")
        $q       = trim($_GET["q"] ?? "");
        $type    = $_GET["type"] ?? "";
        $maxRent = (int) ($_GET["max_rent"] ?? 0);

        $list      = $this->properties->search($q, $type, $maxRent);
        $types     = $this->properties->column("type");
        $locations = $this->properties->column("location");
        $searched  = $q !== "" || $type !== "" || $maxRent > 0;

        require __DIR__ . '/../views/header.php';
        require __DIR__ . '/../views/listings.php';
        require __DIR__ . '/../views/footer.php';
    }
}
