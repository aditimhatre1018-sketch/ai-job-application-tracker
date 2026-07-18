<?php
function sendStatusEmail($to, $name, $company, $role, $status) {
    $subject = "Job Application Status Updated";

    $message = "
Hello $name,

Your job application status has been updated.

Company: $company
Role: $role
Status: $status

Please login to AI Job Tracker to view more details.

Regards,
AI Job Tracker
";

    $headers = "From: no-reply@aijobtracker.com";

    @mail($to, $subject, $message, $headers);
}
?>