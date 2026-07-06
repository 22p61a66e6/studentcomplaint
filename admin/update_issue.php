<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('dashboard.php');
}

$issue_id = (int)($_POST['issue_id'] ?? 0);
$status = $_POST['status'] ?? '';
$remarks = sanitize($_POST['admin_remarks'] ?? '');
$allowed_statuses = ['Pending', 'In Progress', 'Resolved'];

if ($issue_id <= 0 || !in_array($status, $allowed_statuses, true)) {
    $_SESSION['error'] = "Invalid update request.";
    redirect('dashboard.php');
}

$stmt = $conn->prepare("UPDATE issues SET status = ?, admin_remarks = ? WHERE id = ?");
$stmt->bind_param("ssi", $status, $remarks, $issue_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Issue #$issue_id updated successfully.";
} else {
    $_SESSION['error'] = "Failed to update issue.";
}
$stmt->close();
redirect('dashboard.php');
