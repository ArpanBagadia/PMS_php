<?php
require 'config.php';
$conn = $database->connect();

$filename = "report.csv";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$file = fopen('php://output', 'w');
fputcsv($file, ['Property Title', 'Type', 'Location', 'Rent Price', 'Tenant Name', 'Tenant Email']);

$sql = "SELECT properties.title, properties.type, properties.location, properties.rent_price, tenants.name as tenant_name, tenants.email as tenant_email
        FROM properties
        LEFT JOIN tenants ON properties.id = tenants.property_id";
$result = $conn->query($sql);

while ($row = $result->fetch()) {
    $rowData = [
        $row['title'],
        $row['type'],
        $row['location'],
        $row['rent_price'],
        $row['tenant_name'],
        $row['tenant_email']
    ];
    fputcsv($file, $rowData);
}

fclose($file);

exit();
?>