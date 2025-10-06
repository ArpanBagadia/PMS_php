<?php
$json = file_get_contents("http://localhost/PHP/PMS/properties_api.php");
$data = json_decode($json, true);

if (isset($data[0]) && is_array($data[0])) {
    $data = $data[0];
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Consume API</title>
</head>

<body>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
    <h2>Properties with Tenants /h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Title</th>
            <th>Type</th>
            <th>Location</th>
            <th>Rent Price</th>
            <th>Tenant Name</th>
            <th>Tenant Email</th>
        </tr>
        <?php foreach ($data as $row) { ?>
            <tr>
                <td><?php echo $row['title']; ?></td>
                <td><?php echo $row['type']; ?></td>
                <td><?php echo $row['location']; ?></td>
                <td><?php echo $row['rent_price']; ?></td>
                <td><?php echo $row['tenant_name'] ?? 'Vacant'; ?></td>
                <td><?php echo $row['tenant_email'] ?? '-'; ?></td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>