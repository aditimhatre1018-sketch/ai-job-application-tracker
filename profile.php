<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";
$password_message = "";

$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    mysqli_query($conn, "UPDATE users SET name='$name', email='$email' WHERE id='$user_id'");

    $_SESSION['user_name'] = $name;
    $message = "Profile updated successfully!";

    $user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
    $user = mysqli_fetch_assoc($user_query);
}

if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if (!password_verify($current_password, $user['password'])) {
        $password_message = "Current password is incorrect!";
    } elseif ($new_password != $confirm_password) {
        $password_message = "New passwords do not match!";
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        mysqli_query($conn, "UPDATE users SET password='$hashed_password' WHERE id='$user_id'");

        $password_message = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>⚡ AI Job Tracker</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="add_application.php">➕ Add Application</a>
        <a href="view_applications.php">📄 View Applications</a>
        <a href="profile.php" class="active">👤 Profile</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="topbar topbar-flex">
            <div>
                <h1>My Profile</h1>
                <p>Update your account details securely</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="profile-grid">

            <div class="form-box">
                <h2>👤 Profile Details</h2>

                <form method="POST">
                    <div class="form-grid">
                        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
                        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
                    </div>

                    <button type="submit" name="update_profile" class="main-btn">
                        Update Profile
                    </button>

                    <p class="success-msg"><?php echo $message; ?></p>
                </form>
            </div>

            <div class="form-box">
                <h2>🔐 Change Password</h2>

                <form method="POST">
                    <div class="form-grid single-grid">
                        <input type="password" name="current_password" placeholder="Current Password" required>
                        <input type="password" name="new_password" placeholder="New Password" required>
                        <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                    </div>

                    <button type="submit" name="change_password" class="main-btn">
                        Change Password
                    </button>

                    <p class="success-msg"><?php echo $password_message; ?></p>
                </form>
            </div>

        </div>
    </div>

</div>

</body>
</html>