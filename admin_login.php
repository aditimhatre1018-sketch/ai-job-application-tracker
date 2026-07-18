<?php
session_start();
include "config/db.php";

$message = "";

if (isset($_POST['admin_login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) == 1) {
        $admin = mysqli_fetch_assoc($query);

        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['username'];

        header("Location: admin_dashboard.php");
        exit();
    } else {
        $message = "Invalid admin username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-body">

<div class="auth-box">
    <h2>Admin Login</h2>
    <p>Manage users and applications</p>

    <form method="POST" autocomplete="off">
        <input type="text" name="username" placeholder="Admin Username" required autocomplete="off">
        <input type="password" name="password" placeholder="Admin Password" required autocomplete="new-password">

        <button type="submit" name="admin_login">Login as Admin</button>
    </form>

    <p class="error"><?php echo $message; ?></p>

    <p>
Back to
<a href="login.php">User Login</a>
</p>
</div>

</body>
</html>