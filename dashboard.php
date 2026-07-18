<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE user_id='$user_id'"))['count'];
$applied = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE user_id='$user_id' AND status='Applied'"))['count'];
$interview = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE user_id='$user_id' AND status='Interview'"))['count'];
$selected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE user_id='$user_id' AND status='Selected'"))['count'];
$rejected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM applications WHERE user_id='$user_id' AND status='Rejected'"))['count'];

$avg_match = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(match_percentage) AS avg_match FROM applications WHERE user_id='$user_id'"))['avg_match'];
$avg_match = $avg_match ? round($avg_match) : 0;

$today = date("Y-m-d");

$upcoming = mysqli_query($conn, "SELECT * FROM applications 
WHERE user_id='$user_id' 
AND interview_date >= '$today' 
AND interview_date <= DATE_ADD('$today', INTERVAL 7 DAY)
ORDER BY interview_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>⚡ AI Job Tracker</h2>
        <a href="dashboard.php" class="active">📊 Dashboard</a>
        <a href="add_application.php">➕ Add Application</a>
        <a href="view_applications.php">📄 View Applications</a>
        <a href="profile.php">👤 Profile</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">

        <div class="topbar topbar-flex">
            <div>
                <h1>Dashboard</h1>
                <p>Welcome, <?php echo $_SESSION['user_name']; ?> 👋</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="cards">
            <div class="card gradient-card">
                <h3>📄 Total Applications</h3>
                <h2><?php echo $total; ?></h2>
            </div>

            <div class="card">
                <h3>🚀 Applied</h3>
                <h2><?php echo $applied; ?></h2>
            </div>

            <div class="card">
                <h3>💼 Interview</h3>
                <h2><?php echo $interview; ?></h2>
            </div>

            <div class="card">
                <h3>🏆 Selected</h3>
                <h2><?php echo $selected; ?></h2>
            </div>

            <div class="card">
                <h3>❌ Rejected</h3>
                <h2><?php echo $rejected; ?></h2>
            </div>

            <div class="card gradient-card-2">
                <h3>🎯 Avg AI Match</h3>
                <h2><?php echo $avg_match; ?>%</h2>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="welcome-box">
                <h2>⏰ Upcoming Interview Reminders</h2>

                <?php if (mysqli_num_rows($upcoming) > 0) { ?>
                    <?php while($row = mysqli_fetch_assoc($upcoming)) { ?>
                        <p>
                            <b><?php echo $row['company_name']; ?></b> -
                            <?php echo $row['job_role']; ?> on
                            <b><?php echo $row['interview_date']; ?></b>
                        </p>
                    <?php } ?>
                <?php } else { ?>
                    <p>No interviews in next 7 days.</p>
                <?php } ?>
            </div>

            <div class="chart-box">
                <h2>📈 Application Status Overview</h2>
                <canvas id="jobChart"></canvas>
            </div>
        </div>

        <div class="welcome-box">
            <h2>🤖 AI Career Suggestion</h2>
            <p>
                Keep applying consistently. Focus on Full Stack Developer, Frontend Developer, PHP Developer,
                and Web Developer roles. Upload your resume and customize skills according to each job description.
            </p>
        </div>

    </div>

</div>

<script>
const ctx = document.getElementById('jobChart');

new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Applied', 'Interview', 'Selected', 'Rejected'],
        datasets: [{
            data: [
                <?php echo $applied; ?>,
                <?php echo $interview; ?>,
                <?php echo $selected; ?>,
                <?php echo $rejected; ?>
            ]
        }]
    }
});
</script>

</body>
</html>