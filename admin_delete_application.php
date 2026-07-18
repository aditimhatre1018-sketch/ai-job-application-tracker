<?php
session_start();
include "config/db.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM applications WHERE id='$id'");

header("Location: admin_applications.php");
exit();
?>