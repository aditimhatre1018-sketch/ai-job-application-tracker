<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=job_applications.xls");

$result = mysqli_query($conn, "SELECT * FROM applications WHERE user_id='$user_id' ORDER BY id DESC");
?>

<table border="1">
    <tr>
        <th>Company</th>
        <th>Role</th>
        <th>Type</th>
        <th>Location</th>
        <th>Salary</th>
        <th>Application Date</th>
        <th>Interview Date</th>
        <th>Status</th>
        <th>Resume Score</th>
        <th>AI Match</th>
        <th>AI Suggestion</th>
        <th>Notes</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['company_name']; ?></td>
        <td><?php echo $row['job_role']; ?></td>
        <td><?php echo $row['job_type']; ?></td>
        <td><?php echo $row['location']; ?></td>
        <td><?php echo $row['salary']; ?></td>
        <td><?php echo $row['application_date']; ?></td>
        <td><?php echo $row['interview_date']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><?php echo $row['resume_score']; ?>/100</td>
        <td><?php echo $row['match_percentage']; ?>%</td>
        <td><?php echo $row['ai_suggestion']; ?></td>
        <td><?php echo $row['notes']; ?></td>
    </tr>
    <?php } ?>
</table>