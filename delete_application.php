<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM applications WHERE id='$id' AND user_id='$user_id'");

header("Location: view_applications.php");
exit();
?>