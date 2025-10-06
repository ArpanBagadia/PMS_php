<?php
session_start();
require 'config.php';
$conn = $database->connect();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$totalProperties = $conn->query("SELECT COUNT(*) AS count FROM properties");
$totalProperties = $totalProperties->fetch()['count'];
$totalTenants = $conn->query("SELECT COUNT(*) AS count FROM tenants");
$totalTenants = $totalTenants->fetch()['count'];
$vacantProperties = $conn->query("SELECT COUNT(*) AS count FROM properties LEFT JOIN tenants ON properties.id = tenants.property_id WHERE tenants.id IS NULL");
$vacantProperties = $vacantProperties->fetch()['count'];
$mostExpensive = $conn->query("SELECT title, rent_price FROM properties ORDER BY rent_price DESC LIMIT 1");
$mostExpensive = $mostExpensive->fetch();

?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h2>Welcome, <?php echo $_SESSION['role']; ?>!</h2>

    <?php
    if (isset($_COOKIE['last_login'])) {
        echo "Last login : " . $_COOKIE['last_login'];
    }
    ?>

    <h3>Dashboard Stats</h3>
    <ul>
        <li>Total Properties: <?php echo $totalProperties; ?></li>
        <li>Total Tenants: <?php echo $totalTenants; ?></li>
        <li>Vacant Properties: <?php echo $vacantProperties; ?></li>
        <li>Most Expensive Property: <?php echo $mostExpensive['title']; ?>
            (<?php echo $mostExpensive['rent_price']; ?>)</li>
    </ul>

    <h3>Navigation</h3>
    <ul>
        <li><a href="properties/add_properties.php">Manage Properties</a></li>
        <li><a href="tenants/add_tenants.php">Manage Tenants</a></li>
        <li><a href="export_csv.php">Export CSV Report</a></li>
        <li><a href="properties_api.php">View API JSON </a></li>
        <li><a href="consume_api.php">Consume API</a></li>
    </ul>
    <button onclick="window.location.href='logout.php'">Logout</button>
</body>

</html>