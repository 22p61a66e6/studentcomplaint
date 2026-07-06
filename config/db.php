<?php
// Database connection settings — update these for your environment.
$db_host = 'localhost';
$db_name = 'campus_issue_portal';
$db_user = 'root';
$db_pass = '';

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset('utf8mb4');
