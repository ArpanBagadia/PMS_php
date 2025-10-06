<?php
require '../config.php';
$conn = $database->connect();

class Property
{
    private $conn;
    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function addProperty($title, $type, $location, $rent_price, $image, $created_by)
    {
        try {
            $stmt = $this->conn->prepare("INSERT INTO properties (title, type, location, rent_price, image, created_by) VALUES (?,?,?,?,?,?)");
            $stmt->execute([$title, $type, $location, $rent_price, $image, $created_by]);
            return true;
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function getAllProperties($user_id = null, $role = null)
    {
        try {
            if ($role == 'agent' && $user_id) {
                $stmt = $this->conn->prepare("SELECT * FROM properties WHERE created_by = ? ORDER BY created_at DESC");
                $stmt->execute([$user_id]);
            } else {
                $stmt = $this->conn->query("SELECT * FROM properties ORDER BY created_at DESC");
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function getPropertyById($id)
    {
        try {
            $stmt = $this->conn->prepare("SELECT * FROM properties WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function updateProperty($id, $title, $type, $location, $rent_price, $image = null)
    {
        try {
            if ($image) {
                $stmt = $this->conn->prepare("UPDATE properties SET title = ?, type = ?, location = ?, rent_price = ?, image = ? WHERE id = ?");
                $stmt->execute([$title, $type, $location, $rent_price, $image, $id]);
            } else {
                $stmt = $this->conn->prepare("UPDATE properties SET title = ?, type = ?, location = ?, rent_price = ? WHERE id = ?");
                $stmt->execute([$title, $type, $location, $rent_price, $id]);
            }
            return true;
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
    public function deleteProperty($id)
    {
        try {
            $stmt = $this->conn->prepare("DELETE FROM properties WHERE id = ?");
            $stmt->execute([$id]);
            return true;
        } catch (PDOException $e) {
            die($e->getMessage());
        }
    }
}

