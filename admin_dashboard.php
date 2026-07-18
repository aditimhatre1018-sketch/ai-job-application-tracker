<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM users"))['count'];
$total_apps = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications"))['count'];
$total_selected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE status='Selected'"))['count'];
$total_rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE status='Rejected'"))['count'];

$latest_users = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC LIMIT 5");

$latest_apps = mysqli_query($conn, "SELECT applications.*, users.name 
FROM applications 
JOIN users ON applications.user_id = users.id 
ORDER BY applications.id DESC 
LIMIT 10");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>🛡️ Admin Panel</h2>
        <a href="admin_dashboard.php" class="active">📊 Dashboard</a>
<a href="admin_users.php">👥 Users</a>
<a href="admin_applications.php">📄 Applications</a>
<a href="admin_logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">

        <div class="topbar topbar-flex">
            <div>
                <h1>Admin Dashboard</h1>
                <p>Welcome, <?php echo $_SESSION['admin_name']; ?></p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="cards">
            <div class="card gradient-card">
                <h3>👥 Total Users</h3>
                <h2><?php echo $total_users; ?></h2>
            </div>

            <div class="card">
                <h3>📄 Total Applications</h3>
                <h2><?php echo $total_apps; ?></h2>
            </div>

            <div class="card gradient-card-2">
                <h3>🏆 Selected</h3>
                <h2><?php echo $total_selected; ?></h2>
            </div>

            <div class="card">
                <h3>❌ Rejected</h3>
                <h2><?php echo $total_rejected; ?></h2>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="table-box">
                <h2>Latest Users</h2>
                <table>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                    </tr>

                    <?php while($user = mysqli_fetch_assoc($latest_users)) { ?>
                    <tr>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo $user['created_at']; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>

            <div class="table-box">
                <h2>Latest Applications</h2>
                <table>
                    <tr>
                        <th>User</th>
                        <th>Company</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>

                    <?php while($app = mysqli_fetch_assoc($latest_apps)) { ?>
                    <tr>
                        <td><?php echo $app['name']; ?></td>
                        <td><?php echo $app['company_name']; ?></td>
                        <td><?php echo $app['job_role']; ?></td>
                        <td><?php echo $app['status']; ?></td>
                    </tr>
                    <?php } ?>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>