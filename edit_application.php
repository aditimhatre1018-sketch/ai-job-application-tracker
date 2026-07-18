<?php
session_start();
include "config/db.php";
include "send_email.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

$app_query = mysqli_query($conn, "SELECT * FROM applications WHERE id='$id' AND user_id='$user_id'");
$app = mysqli_fetch_assoc($app_query);

if (!$app) {
    header("Location: view_applications.php");
    exit();
}

function updateMatchPercentage($role, $job_type, $resume_name) {
    $score = 30;
    $role = strtolower($role);

    if (strpos($role, "developer") !== false) $score += 15;
    if (strpos($role, "full stack") !== false) $score += 20;
    if (strpos($role, "frontend") !== false) $score += 15;
    if (strpos($role, "php") !== false) $score += 15;
    if (strpos($role, "web") !== false) $score += 10;
    if ($job_type != "") $score += 5;
    if ($resume_name != "") $score += 10;

    return min($score, 100);
}

if (isset($_POST['update_application'])) {
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $job_role = mysqli_real_escape_string($conn, $_POST['job_role']);
    $job_type = mysqli_real_escape_string($conn, $_POST['job_type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $application_date = $_POST['application_date'];
    $interview_date = $_POST['interview_date'];
    $status = $_POST['status'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $match_percentage = updateMatchPercentage($job_role, $job_type, $app['resume']);

    $query = "UPDATE applications SET 
        company_name='$company_name',
        job_role='$job_role',
        job_type='$job_type',
        location='$location',
        salary='$salary',
        application_date='$application_date',
        interview_date='$interview_date',
        status='$status',
        notes='$notes',
        match_percentage='$match_percentage'
        WHERE id='$id' AND user_id='$user_id'";

    if (mysqli_query($conn, $query)) {
        header("Location: view_applications.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Application | AI Job Tracker</title>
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
                <h1>Edit Application</h1>
                <p>Update your job application details</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="form-box">
            <form method="POST">

                <div class="form-grid">
                    <input type="text" name="company_name" value="<?php echo $app['company_name']; ?>" required>
                    <input type="text" name="job_role" value="<?php echo $app['job_role']; ?>" required>

                    <select name="job_type" required>
                        <option value="Internship" <?php if($app['job_type']=="Internship") echo "selected"; ?>>Internship</option>
                        <option value="Full Time" <?php if($app['job_type']=="Full Time") echo "selected"; ?>>Full Time</option>
                        <option value="Part Time" <?php if($app['job_type']=="Part Time") echo "selected"; ?>>Part Time</option>
                        <option value="Remote" <?php if($app['job_type']=="Remote") echo "selected"; ?>>Remote</option>
                    </select>

                    <input type="text" name="location" value="<?php echo $app['location']; ?>" required>
                    <input type="text" name="salary" value="<?php echo $app['salary']; ?>">
                    <input type="date" name="application_date" value="<?php echo $app['application_date']; ?>" required>
                    <input type="date" name="interview_date" value="<?php echo $app['interview_date']; ?>">

                    <select name="status" required>
                        <option value="Applied" <?php if($app['status']=="Applied") echo "selected"; ?>>Applied</option>
                        <option value="Interview" <?php if($app['status']=="Interview") echo "selected"; ?>>Interview</option>
                        <option value="Selected" <?php if($app['status']=="Selected") echo "selected"; ?>>Selected</option>
                        <option value="Rejected" <?php if($app['status']=="Rejected") echo "selected"; ?>>Rejected</option>
                    </select>
                </div>

                <textarea name="notes"><?php echo $app['notes']; ?></textarea>

                <button type="submit" name="update_application" class="main-btn">
                    Update Application
                </button>

            </form>
        </div>
    </div>

</div>

</body>
</html>