<?php
// Reads the property form used by the owner and admin pages.
// Returns the values in table order, or null if something is invalid.
function readPropertyForm(): ?array
{
    $title    = trim($_POST["title"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $type     = trim($_POST["type"] ?? "");
    $price    = (int) ($_POST["price"] ?? 0);
    $beds     = (int) ($_POST["beds"] ?? -1);
    $baths    = (int) ($_POST["baths"] ?? -1);
    $area     = (int) ($_POST["area"] ?? 0);

    if ($title === "" || strlen($title) > 150 || $location === "" || strlen($location) > 150
        || $type === "" || strlen($type) > 50 || $price <= 0 || $beds < 0 || $baths < 0 || $area <= 0) {
        return null;
    }
    return [$title, $location, $type, $price, $beds, $baths, $area,
            trim($_POST["image"] ?? ""), trim($_POST["description"] ?? "")];
}
