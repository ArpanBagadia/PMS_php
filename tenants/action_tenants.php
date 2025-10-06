<?php
require '../config.php';
$conn = $database->connect();
class Tenants
{
    private $conn;
    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function assignTenant($name, $email, $phone, $property_id, $start_date, $end_date)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO tenants (name, email, phone, property_id, start_date, end_date) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $property_id, $start_date, $end_date]);
            $tenant_id = $this->conn->lastInsertId();
            $pstmt = $this->conn->prepare("SELECT title, rent_price FROM properties WHERE id = ?");
            $pstmt->execute([$property_id]);
            $property = $pstmt->fetch(PDO::FETCH_ASSOC);
            $agreementText = "Agreement for $name \n Property : " . $property['title'] . "\n Rent : " . $property['rent_price'] . "\n Duration : $start_date to $end_date";
            file_put_contents("agreements/{$tenant_id}.txt", $agreementText);
            header("Location: add_tenants.php");
            exit;
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function updateTenant($id, $name, $email, $phone, $property_id, $start_date, $end_date)
    {
        try {
            $stmt = $this->conn->prepare("UPDATE tenants SET name=?, email=?, phone=?, property_id=?, start_date=?, end_date=? WHERE id=?");
            $stmt->execute([$name, $email, $phone, $property_id, $start_date, $end_date, $id]);

            $pstmt = $this->conn->prepare("SELECT title, rent_price FROM properties WHERE id = ?");
            $pstmt->execute([$property_id]);
            $property = $pstmt->fetch(PDO::FETCH_ASSOC);

            $agreementText = "Agreement for $name \n Property : " . $property['title'] . "\n Rent : " . $property['rent_price'] . "\n Duration : $start_date to $end_date";

            file_put_contents("agreements/{$id}.txt", $agreementText);

            header("Location: add_tenants.php");
            exit;

        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function deleteTenant($id)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM tenants WHERE id=?");
            $stmt->execute([$id]);

            $file = "agreements/{$id}.txt";
            if (file_exists($file))
                unlink($file);
            header("Location: add_tenants.php");
            exit;
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}
?>