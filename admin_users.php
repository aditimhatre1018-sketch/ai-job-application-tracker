<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Users | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>🛡️ Admin Panel</h2>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="admin_users.php" class="active">👥 Users</a>
        <a href="admin_applications.php">📄 Applications</a>
        <a href="admin_logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="topbar topbar-flex">
            <div>
                <h1>All Users</h1>
                <p>View registered users</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="table-box">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Joined Date</th>
                    <th>Action</th>
                </tr>

                <?php while($user = mysqli_fetch_assoc($users)) { ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo $user['name']; ?></td>
                    <td><?php echo $user['email']; ?></td>
                    <td><?php echo $user['created_at']; ?></td>
                    <td>
    <a class="delete-btn" href="admin_delete_user.php?id=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')">
        Delete
    </a>
</td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>

</div>

</body>
</html>