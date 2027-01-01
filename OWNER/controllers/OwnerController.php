
<?php

require_once '../config/property_form.php';
require_once 'models/Property.php';
require_once 'models/Favorite.php';
require_once 'models/Appointment.php';

class OwnerController
{
    private $properties;
    private $favorites;
    private $appointments;
    private $ownerId;

    public function __construct($pdo, $ownerId)
    {
        $this->properties = new Property($pdo);
        $this->favorites = new Favorite($pdo);
        $this->appointments = new Appointment($pdo);
        $this->ownerId = $ownerId;
    }

    public function dashboard()
    {
        $message = $_SESSION["message"] ?? "";
        unset($_SESSION["message"]);

        $properties = $this->properties->forOwner($this->ownerId);

        $totalAppointments = $this->appointments->count($this->ownerId, "All");
        $pendingAppointments = $this->appointments->count($this->ownerId, "Pending");
        $approvedAppointments = $this->appointments->count($this->ownerId, "Approved");

        $appointmentList = $this->appointments->forOwner($this->ownerId);

        require 'views/header.php';
        require 'views/dashboard.php';
        require 'views/property_form.php';
        require 'views/properties.php';
        require 'views/appointments.php';
        require 'views/footer.php';
    }

    public function save()
    {
        $id = (int) ($_POST["property_id"] ?? 0);
        $values = readPropertyForm();

        if ($values === null) {
            $this->redirect("Please enter valid property information.");
        }

        if ($id > 0) {
            $this->properties->update($id, $this->ownerId, $values);
            $this->redirect("Property updated successfully.");
        }

        $this->properties->create($this->ownerId, $values);
        $this->redirect("Property added successfully.");
    }

    public function delete()
    {
        $id = (int) ($_POST["property_id"] ?? 0);

        if ($this->properties->delete($id, $this->ownerId)) {
            $this->favorites->removeProperty($id);
            $this->redirect("Property deleted successfully.");
        }

        $this->redirect("Property not found.");
    }

    public function updateAppointmentStatus($status)
    {
        $id = (int) ($_POST["appointment_id"] ?? 0);

        if ($id <= 0) {
            $this->redirect("Invalid appointment.");
        }

        if ($status != "Approved" && $status != "Rejected") {
            $this->redirect("Invalid appointment status.");
        }

        $updated = $this->appointments->updateStatus(
            $id,
            $this->ownerId,
            $status
        );

        if ($updated) {
            $this->redirect("Appointment " . strtolower($status) . " successfully.");
        }

        $this->redirect("Appointment not found or already processed.");
    }

    private function redirect($message)
    {
        $_SESSION["message"] = $message;
        header("Location: index.php");
        exit();
    }
}
