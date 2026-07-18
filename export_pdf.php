<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "SELECT * FROM applications WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Job Applications Report</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            padding:20px;
        }

        h1{
            text-align:center;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid #000;
            padding:8px;
            font-size:12px;
            text-align:left;
        }

        th{
            background:#f2f2f2;
        }

        .print-btn{
            margin-bottom:20px;
            padding:10px 15px;
            border:none;
            background:#2563eb;
            color:white;
            cursor:pointer;
        }

        @media print{
            .print-btn{
                display:none;
            }
        }
    </style>
</head>

<body>

<button class="print-btn" onclick="window.print()">
Print / Save as PDF
</button>

<h1>AI Job Tracker Report</h1>

<table>
    <tr>
        <th>Company</th>
        <th>Role</th>
        <th>Status</th>
        <th>Interview Date</th>
        <th>Resume Score</th>
        <th>AI Match</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['company_name']; ?></td>
        <td><?php echo $row['job_role']; ?></td>
        <td><?php echo $row['status']; ?></td>
        <td><?php echo $row['interview_date']; ?></td>
        <td><?php echo $row['resume_score']; ?>/100</td>
        <td><?php echo $row['match_percentage']; ?>%</td>
    </tr>
    <?php } ?>

</table>

</body>
</html>