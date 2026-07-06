<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn() || isAdmin()) {
    redirect('../login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$student_id = $_SESSION['user_id'];
$category = $_POST['category'] ?? '';
$title = sanitize($_POST['title'] ?? '');
$description = sanitize($_POST['description'] ?? '');

$allowed_categories = ['Hostel', 'Academic', 'Infrastructure', 'Administration', 'Other'];

if (!in_array($category, $allowed_categories, true) || $title === '' || $description === '') {
    $_SESSION['error'] = "Please fill in all fields with valid values.";
    redirect('dashboard.php');
}

$stmt = $conn->prepare("INSERT INTO issues (student_id, category, title, description) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $student_id, $category, $title, $description);

if ($stmt->execute()) {
    $_SESSION['success'] = "Issue submitted successfully. You can track its status below.";
} else {
    $_SESSION['error'] = "Failed to submit issue. Please try again.";
}
$stmt->close();
redirect('dashboard.php');
