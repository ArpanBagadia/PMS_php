<?php
header('Content-Type: application/json');
require 'config.php';
$conn = $database->connect();

$sql = "SELECT p.title, p.type, p.location, p.rent_price, t.name as tenant_name, t.email as tenant_email
        FROM properties p
        LEFT JOIN tenants t ON p.id = t.property_id";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetchAll()) {
    $data[] = $row;
}

echo json_encode($data);
?>