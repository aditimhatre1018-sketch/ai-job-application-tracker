<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$query = "SELECT * FROM applications 
          WHERE user_id='$user_id' 
          AND (company_name LIKE '%$search%' 
          OR job_role LIKE '%$search%' 
          OR status LIKE '%$search%'
          OR job_type LIKE '%$search%')
          ORDER BY id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Applications | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>⚡ AI Job Tracker</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="add_application.php">➕ Add Application</a>
        <a href="view_applications.php" class="active">📄 View Applications</a>
        <a href="profile.php">👤 Profile</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="topbar topbar-flex">
            <div>
                <h1>View Applications</h1>
                <p>Search, update and manage your applications</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="table-box">
            <div class="action-row">
                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search company, role, type or status" value="<?php echo $search; ?>">
                    <button type="submit">Search</button>
                    <a href="view_applications.php">Reset</a>
                </form>

                <div class="export-buttons">
                    <a href="export_excel.php" class="excel-btn">Export Excel</a>
                    <a href="export_pdf.php" class="pdf-btn">Export PDF</a>
                </div>
            </div>

            <table>
                <tr>
                    <th>Company</th>
                    <th>Role</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Interview Date</th>
                    <th>Resume</th>
                    <th>Resume Score</th>
                    <th>AI Match</th>
                    <th>AI Suggestion</th>
                    <th>Action</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['company_name']; ?></td>
                    <td><?php echo $row['job_role']; ?></td>
                    <td><?php echo $row['job_type']; ?></td>
                    <td><?php echo $row['location']; ?></td>

                    <td>
                        <span class="status-badge">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>

                    <td>
                        <?php 
                        if (!empty($row['interview_date']) && $row['interview_date'] != "0000-00-00") {
                            echo $row['interview_date'];
                        } else {
                            echo "Not Scheduled";
                        }
                        ?>
                    </td>

                    <td>
                        <?php if ($row['resume'] != "") { ?>
                            <a href="uploads/<?php echo $row['resume']; ?>" target="_blank">View</a>
                        <?php } else { ?>
                            No File
                        <?php } ?>
                    </td>

                    <td>
                        <span class="score-badge"><?php echo $row['resume_score']; ?>/100</span>
                    </td>

                    <td>
                        <span class="match-badge"><?php echo $row['match_percentage']; ?>%</span>
                    </td>

                    <td><?php echo $row['ai_suggestion']; ?></td>

                    <td>
                        <a class="edit-btn" href="edit_application.php?id=<?php echo $row['id']; ?>">Edit</a>
                        <a class="delete-btn" href="delete_application.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php } ?>

            </table>
        </div>
    </div>

</div>

</body>
</html>