
<?php

class Appointment
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function forOwner($ownerId, $status = "All")
    {
        $sql = "SELECT id FROM properties WHERE owner_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ownerId]);

        $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $appointments = [];

        foreach ($properties as $property) {

            $sql = "SELECT * FROM appointments WHERE property_id = ?";
            $params = [$property["id"]];

            if ($status != "All") {
                $sql .= " AND status = ?";
                $params[] = $status;
            }

            $sql .= " ORDER BY id DESC";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($result as $appointment) {
                $appointments[] = $appointment;
            }
        }

        return $appointments;
    }

    public function count($ownerId, $status = "All")
    {
        $appointments = $this->forOwner($ownerId, $status);
        return count($appointments);
    }

    public function updateStatus($appointmentId, $ownerId, $status)
    {
        if ($status != "Approved" && $status != "Rejected") {
            return false;
        }

        $sql = "SELECT id FROM properties WHERE owner_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ownerId]);

        $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($properties as $property) {

            $sql = "UPDATE appointments
                    SET status = ?
                    WHERE id = ?
                    AND property_id = ?
                    AND status = 'Pending'";

            $stmt = $this->pdo->prepare($sql);

            $stmt->execute([
                $status,
                $appointmentId,
                $property["id"]
            ]);

            if ($stmt->rowCount() > 0) {
                return true;
            }
        }

        return false;
    }
}
