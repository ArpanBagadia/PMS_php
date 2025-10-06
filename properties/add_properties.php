<?php
session_start();
require 'action_properties.php';

$property = new Property($conn);

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if (isset($_POST['add_property'])) {
    $title = $_POST['title'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    $rent_price = $_POST['rent_price'];

    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target = "uploads/" . $fileName;
        $fileType = strtolower(pathinfo($target, PATHINFO_EXTENSION));

        if (($fileType == "jpg" || $fileType == "png") && $_FILES["image"]["size"] <= 2000000) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $image = $fileName;
            } else {
                echo "Upload failed";
            }
        } else {
            echo "Only JPG/PNG and under 2MB allowed.";
        }
    }

    $property->addProperty($title, $type, $location, $rent_price, $image, $user_id);
    header("Location: add_properties.php");
    exit;
}

if (isset($_POST['update_property'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $type = $_POST['type'];
    $location = $_POST['location'];
    $rent_price = $_POST['rent_price'];

    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $target = "uploads/" . $fileName;
        $fileType = strtolower(pathinfo($target, PATHINFO_EXTENSION));

        if (($fileType == "jpg" || $fileType == "png") && $_FILES["image"]["size"] <= 2000000) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                $image = $fileName;
                echo $image;
            } else {
                echo "Upload failed";
            }
        } else {
            echo "Only JPG/PNG and under 2MB allowed.";
        }
    }

    $property->updateProperty($id, $title, $type, $location, $rent_price, $image);
    header("Location: add_properties.php");
    exit;
}

if (isset($_GET['delete'])) {
    $property->deleteProperty($_GET['delete']);
    header("Location: add_properties.php");
    exit;
}

$properties = $property->getAllProperties($_SESSION['user_id'], $_SESSION['role']);

$editData = null;
if (isset($_GET['edit'])) {
    $editData = $property->getPropertyById($_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] == "GET") {
    $searchLocation = $_GET['location'] ?? '';
    $searchType = $_GET['type'] ?? '';
    $sort = $_GET['sort'] ?? '';

    $properties = [];

    try {
        if ($role == 'agent') {
            $stmt = $conn->prepare("SELECT * FROM properties WHERE created_by = ?");
            $stmt->execute([$user_id]);
        } else {
            $stmt = $conn->prepare("SELECT * FROM properties");
            $stmt->execute();
        }
        $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($searchLocation)) {
            $stmt = $conn->prepare("SELECT * FROM properties WHERE location LIKE ?");
            $stmt->execute(["%" . $searchLocation . "%"]);
            $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        if (!empty($searchType)) {
            $stmt = $conn->prepare("SELECT * FROM properties WHERE type = ?");
            $stmt->execute([$searchType]);
            $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        if ($sort == "newest") {
            $stmt = $conn->prepare("SELECT * FROM properties ORDER BY created_at DESC");
            $stmt->execute();
            $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } elseif ($sort == "rent_high") {
            $stmt = $conn->prepare("SELECT * FROM properties ORDER BY rent_price DESC");
            $stmt->execute();
            $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } elseif ($sort == "rent_low") {
            $stmt = $conn->prepare("SELECT * FROM properties ORDER BY rent_price ASC");
            $stmt->execute();
            $properties = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Manage Properties</title>
</head>

<body>
    <h1>Property Management</h1>
    <p><a href="../dashboard.php">Back to Dashboard</a></p>

    <h2><?php echo $editData ? "Edit Property" : "Add New Property"; ?></h2>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $editData['id'] ?? ''; ?>">

        Title: <input type="text" name="title" value="<?php echo $editData['title'] ?? ''; ?>" required><br><br>
        Type: <input type="text" name="type" value="<?php echo $editData['type'] ?? ''; ?>" required><br><br>
        Location: <input type="text" name="location" value="<?php echo $editData['location'] ?? ''; ?>"
            required><br><br>
        Rent Price: <input type="number" name="rent_price" value="<?php echo $editData['rent_price'] ?? ''; ?>"
            required><br><br>
        Image: <input type="file" name="image"><br><br>

        <?php if ($editData) { ?>
            <button type="submit" name="update_property">Update</button>
        <?php } else { ?>
            <button type="submit" name="add_property">Add</button>
        <?php } ?>
    </form>
    <br>
    <form method="get">
        Location: <input type="text" name="location" value="<?php echo $_GET['location'] ?? ''; ?>">

        Type:
        <select name="type">
            <option value="">Select</option>
            <option value="Flat" <?php if (($_GET['type'] ?? '') == 'Flat')
                echo 'selected'; ?>>Flat</option>
            <option value="House" <?php if (($_GET['type'] ?? '') == 'House')
                echo 'selected'; ?>>House</option>
            <option value="Shop" <?php if (($_GET['type'] ?? '') == 'Shop')
                echo 'selected'; ?>>Shop</option>
        </select>

        Sort:
        <select name="sort">
            <option value="">Select</option>
            <option value="newest" <?php if (($_GET['sort'] ?? '') == 'newest')
                echo 'selected'; ?>>Newest</option>
            <option value="rent_high" <?php if (($_GET['sort'] ?? '') == 'rent_high')
                echo 'selected'; ?>>Rent High → Low
            </option>
            <option value="rent_low" <?php if (($_GET['sort'] ?? '') == 'rent_low')
                echo 'selected'; ?>>Rent Low → High
            </option>
        </select>

        <button type="submit">Apply</button>
    </form>
    <h2>All Properties</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>Title</th>
            <th>Type</th>
            <th>Location</th>
            <th>Rent</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        <?php if (!empty($properties)) { ?>
            <?php foreach ($properties as $p) { ?>
                <tr>
                    <td><?php echo $p['title']; ?></td>
                    <td><?php echo $p['type']; ?></td>
                    <td><?php echo $p['location']; ?></td>
                    <td><?php echo $p['rent_price']; ?></td>
                    <td>
                        <?php if (!empty($p['image'])) { ?>
                            <img src="uploads/<?php echo $p['image']; ?>" width="60" height="60">
                        <?php } ?>
                    </td>
                    <td>
                        <a href="add_properties.php?edit=<?php echo $p['id']; ?>">Edit</a> |
                        <a href="add_properties.php?delete=<?php echo $p['id']; ?>"
                            onclick="return confirm('Delete?')">Delete</a>
                    </td>
                </tr>
            <?php }
        }
        ?>
    </table>
</body>

</html>