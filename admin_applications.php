<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$apps = mysqli_query($conn, "SELECT applications.*, users.name, users.email 
FROM applications 
JOIN users ON applications.user_id = users.id 
ORDER BY applications.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Applications | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>🛡️ Admin Panel</h2>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="admin_users.php">👥 Users</a>
        <a href="admin_applications.php" class="active">📄 Applications</a>
        <a href="admin_logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="topbar topbar-flex">
            <div>
                <h1>All Applications</h1>
                <p>View all users job applications</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="table-box">
            <table>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Resume Score</th>
                    <th>AI Match</th>
                    <th>Applied Date</th>
                    <th>Action</th>
                </tr>

                <?php while($app = mysqli_fetch_assoc($apps)) { ?>
                <tr>
                    <td><?php echo $app['name']; ?></td>
                    <td><?php echo $app['email']; ?></td>
                    <td><?php echo $app['company_name']; ?></td>
                    <td><?php echo $app['job_role']; ?></td>
                    <td><?php echo $app['job_type']; ?></td>
                    <td>
                        <span class="status-badge"><?php echo $app['status']; ?></span>
                    </td>
                    <td>
                        <span class="score-badge"><?php echo $app['resume_score']; ?>/100</span>
                    </td>
                    <td>
                        <span class="match-badge"><?php echo $app['match_percentage']; ?>%</span>
                    </td>
                    <td><?php echo $app['application_date']; ?></td>
                    <td>
    <a class="delete-btn" href="admin_delete_application.php?id=<?php echo $app['id']; ?>" onclick="return confirm('Delete this application?')">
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