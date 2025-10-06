<?php
session_start();
require 'action_tenants.php';
require_once '../properties/action_properties.php';
require_once '../config.php';
$Tenants = new Tenants($conn);

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

$conn = $database->connect();

if (isset($_POST['add_tenant'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $property_id = $_POST['property_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format");
    }
    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        die("Phone must be 10 digits");
    }

    $Tenants->assignTenant($name, $email, $phone, $property_id, $start_date, $end_date);
    header("Location: add_tenants.php");
    exit;

}

if (isset($_POST['update_tenant'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $property_id = $_POST['property_id'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $Tenants->updateTenant($id, $name, $email, $phone, $property_id, $start_date, $end_date);
    header("Location: add_tenants.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $Tenants->deleteTenant($id);
    header("Location: add_tenants.php");
    exit;
}

$query = "SELECT tenants.*, properties.title as property_name FROM tenants JOIN properties ON tenants.property_id = properties.id WHERE properties.created_by = ?";
if ($role == 'agent') {
    $stmt = $conn->prepare($query);
    $stmt->execute([$user_id]);
} else {
    $stmt = $conn->query($query);
}
$tenants = $stmt->fetchAll(PDO::FETCH_ASSOC);

$editData = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM tenants WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editData = $stmt->fetch(PDO::FETCH_ASSOC);
}


$propObj = new Property($conn);
$properties = $propObj->getAllProperties($_SESSION['user_id'], $_SESSION['role']);


?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Tenants</title>
</head>

<body>
    <h1>Tenant Management</h1>
    <p><a href="../dashboard.php">Back to Dashboard</a></p>

    <h2><?php echo $editData ? "Edit Tenant" : "Add New Tenant"; ?></h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

        Name: <input type="text" name="name" value="<?php echo $editData['name'] ?? ''; ?>" required><br><br>
        Email: <input type="email" name="email" value="<?php echo $editData['email'] ?? ''; ?>" required><br><br>
        Phone: <input type="text" name="phone" value="<?php echo $editData['phone'] ?? ''; ?>" required><br><br>

        Property:
        <select name="property_id" required>
            <option value="">Select</option>
            <?php foreach ($properties as $p) { ?>
                <option value="<?php echo $p['id']; ?>" <?php if (($editData['property_id'] ?? '') == $p['id']) {
                       echo 'selected';
                   }
                   ?>>
                    <?php echo $p['title']; ?>
                </option>
            <?php } ?>
        </select><br><br>

        Start Date: <input type="date" name="start_date" value="<?php echo $editData['start_date'] ?? ''; ?>"
            required><br><br>
        End Date: <input type="date" name="end_date" value="<?php echo $editData['end_date'] ?? ''; ?>"
            required><br><br>

        <?php if ($editData) { ?>
            <button type="submit" name="update_tenant">Update</button>
        <?php } else { ?>
            <button type="submit" name="add_tenant">Add</button>
        <?php } ?>
    </form>

    <h2>All Tenants</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Property</th>
            <th>Duration</th>
            <th>Agreement</th>
            <th>Action</th>
        </tr>
        <?php foreach ($tenants as $t) { ?>
            <tr>
                <td><?php echo $t['name']; ?></td>
                <td><?php echo $t['email']; ?></td>
                <td><?php echo $t['phone']; ?></td>
                <td><?php echo $t['property_name']; ?></td>
                <td><?php echo $t['start_date'] . " to " . $t['end_date']; ?></td>
                <td>
                    <?php if (file_exists("agreements/{$t['id']}.txt")) { ?>
                        <a href="agreements/<?php echo $t['id']; ?>.txt" download>Download</a>
                    <?php } else { ?>
                        Not Found
                    <?php } ?>
                </td>
                <td>
                    <a href="add_tenants.php?edit=<?php echo $t['id']; ?>">Edit</a> |
                    <a href="add_tenants.php?delete=<?php echo $t['id']; ?>" onclick="return confirm('Delete tenant?')">
                        Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>