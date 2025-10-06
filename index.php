<?php
session_start();
require 'config.php';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    try {
        $conn=$database->connect();
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                setcookie("last_login", date("d-m-Y H:i:s"));
                header("Location: dashboard.php");
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Username not found.";
        }
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Document</title>
</head>

<body>
    <h2>Login</h2>
    <?php
    if (isset($error)) {
        echo $error;
    }
    ?>
    <form method="post" action="">
        <b>Username : </b>
        <input type="text" name="username" required><br><br>
        <b>Password : </b>
        <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>
</body>

</html>