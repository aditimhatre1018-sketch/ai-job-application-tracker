<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$user_id = $_SESSION['user_id'];

function getAISuggestion($role, $status) {
    $role = strtolower($role);

    if (strpos($role, "full stack") !== false) {
        return "AI Suggestion: Add React, PHP, MySQL, API, authentication and deployment skills in your resume.";
    } elseif (strpos($role, "frontend") !== false) {
        return "AI Suggestion: Highlight HTML, CSS, JavaScript, Bootstrap, React and responsive design projects.";
    } elseif (strpos($role, "php") !== false) {
        return "AI Suggestion: Mention PHP CRUD operations, MySQL database, login system and file upload features.";
    } elseif (strpos($role, "backend") !== false) {
        return "AI Suggestion: Focus on database, API, authentication, server-side logic and security.";
    } else {
        return "AI Suggestion: Customize your resume according to the job description and add matching keywords.";
    }
}

function getMatchPercentage($role, $job_type, $resume_name) {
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

if (isset($_POST['add_application'])) {
    $company_name = mysqli_real_escape_string($conn, $_POST['company_name']);
    $job_role = mysqli_real_escape_string($conn, $_POST['job_role']);
    $job_type = mysqli_real_escape_string($conn, $_POST['job_type']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $salary = mysqli_real_escape_string($conn, $_POST['salary']);
    $application_date = $_POST['application_date'];
    $interview_date = $_POST['interview_date'];
    $status = $_POST['status'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    $resume_name = "";

    if (!empty($_FILES['resume']['name'])) {
        $resume_name = time() . "_" . basename($_FILES['resume']['name']);
        $target = "uploads/" . $resume_name;
        move_uploaded_file($_FILES['resume']['tmp_name'], $target);
    }

    $ai_suggestion = mysqli_real_escape_string($conn, getAISuggestion($job_role, $status));
    $resume_score = rand(70, 95);
    $match_percentage = getMatchPercentage($job_role, $job_type, $resume_name);

    $query = "INSERT INTO applications 
    (user_id, company_name, job_role, job_type, location, salary, application_date, interview_date, status, resume, notes, ai_suggestion, resume_score, match_percentage)
    VALUES 
    ('$user_id', '$company_name', '$job_role', '$job_type', '$location', '$salary', '$application_date', '$interview_date', '$status', '$resume_name', '$notes', '$ai_suggestion', '$resume_score', '$match_percentage')";

    if (mysqli_query($conn, $query)) {
        $message = "Application added successfully!";
    } else {
        $message = "Something went wrong!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Application | AI Job Tracker</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>

<div class="layout">

    <div class="sidebar">
        <h2>⚡ AI Job Tracker</h2>
        <a href="dashboard.php">📊 Dashboard</a>
        <a href="add_application.php" class="active">➕ Add Application</a>
        <a href="view_applications.php">📄 View Applications</a>
        <a href="profile.php">👤 Profile</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="topbar topbar-flex">
            <div>
                <h1>Add Job Application</h1>
                <p>Save and track your job applications smartly</p>
            </div>
            <button onclick="toggleDarkMode()" class="dark-btn">🌙 Dark Mode</button>
        </div>

        <div class="form-box">
            <form method="POST" enctype="multipart/form-data">

                <div class="form-grid">
                    <input type="text" name="company_name" placeholder="Company Name" required>
                    <input type="text" name="job_role" placeholder="Job Role" required>

                    <select name="job_type" required>
                        <option value="">Select Job Type</option>
                        <option value="Internship">Internship</option>
                        <option value="Full Time">Full Time</option>
                        <option value="Part Time">Part Time</option>
                        <option value="Remote">Remote</option>
                    </select>

                    <input type="text" name="location" placeholder="Location" required>
                    <input type="text" name="salary" placeholder="Salary / Stipend">
                    <input type="date" name="application_date" required>
                    <input type="date" name="interview_date">

                    <select name="status" required>
                        <option value="Applied">Applied</option>
                        <option value="Interview">Interview</option>
                        <option value="Selected">Selected</option>
                        <option value="Rejected">Rejected</option>
                    </select>

                    <input type="file" name="resume" accept=".pdf,.doc,.docx">
                </div>

                <textarea name="notes" placeholder="Notes about this application"></textarea>

                <button type="submit" name="add_application" class="main-btn">
                    Add Application
                </button>

                <p class="success-msg"><?php echo $message; ?></p>

            </form>
        </div>
    </div>

</div>

</body>
</html>