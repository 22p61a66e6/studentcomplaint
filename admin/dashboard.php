<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$success = flash('success');
$error = flash('error');

$allowed_statuses = ['Pending', 'In Progress', 'Resolved'];
$filter = $_GET['status'] ?? 'All';

$base_sql = "SELECT issues.id, issues.category, issues.title, issues.description, issues.status,
                    issues.admin_remarks, issues.created_at,
                    users.name AS student_name, users.email AS student_email
             FROM issues
             JOIN users ON issues.student_id = users.id";

if (in_array($filter, $allowed_statuses, true)) {
    $stmt = $conn->prepare($base_sql . " WHERE issues.status = ? ORDER BY issues.created_at DESC");
    $stmt->bind_param("s", $filter);
} else {
    $filter = 'All';
    $stmt = $conn->prepare($base_sql . " ORDER BY issues.created_at DESC");
}
$stmt->execute();
$issues = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

function statusBadge($status) {
    $class = 'badge-pending';
    if ($status === 'In Progress') $class = 'badge-progress';
    if ($status === 'Resolved') $class = 'badge-resolved';
    return "<span class=\"badge $class\">" . htmlspecialchars($status) . "</span>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - Campus Issue Portal</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="brand">Campus Issue Resolution Portal — Admin</div>
    <div class="nav-links">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="../logout.php">Logout</a>
    </div>
</nav>
<div class="container">

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="card">
        <h2>All Reported Issues</h2>

        <div class="filter-bar">
            <a href="dashboard.php" class="<?php echo $filter === 'All' ? 'active' : ''; ?>">All</a>
            <a href="dashboard.php?status=Pending" class="<?php echo $filter === 'Pending' ? 'active' : ''; ?>">Pending</a>
            <a href="dashboard.php?status=In%20Progress" class="<?php echo $filter === 'In Progress' ? 'active' : ''; ?>">In Progress</a>
            <a href="dashboard.php?status=Resolved" class="<?php echo $filter === 'Resolved' ? 'active' : ''; ?>">Resolved</a>
        </div>

        <?php if (empty($issues)): ?>
            <p>No issues found for this filter.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Category</th>
                    <th>Title / Description</th>
                    <th>Status</th>
                    <th>Raised On</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issues as $issue): ?>
                <tr>
                    <td><?php echo htmlspecialchars($issue['student_name']); ?><br><small><?php echo htmlspecialchars($issue['student_email']); ?></small></td>
                    <td><?php echo htmlspecialchars($issue['category']); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($issue['title']); ?></strong><br>
                        <?php echo nl2br(htmlspecialchars($issue['description'])); ?>
                        <?php if ($issue['admin_remarks']): ?>
                            <br><em>Remarks: <?php echo nl2br(htmlspecialchars($issue['admin_remarks'])); ?></em>
                        <?php endif; ?>
                    </td>
                    <td><?php echo statusBadge($issue['status']); ?></td>
                    <td><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($issue['created_at']))); ?></td>
                    <td>
                        <form class="remarks-form" method="POST" action="update_issue.php">
                            <input type="hidden" name="issue_id" value="<?php echo (int)$issue['id']; ?>">
                            <select name="status">
                                <option value="Pending" <?php echo $issue['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="In Progress" <?php echo $issue['status'] === 'In Progress' ? 'selected' : ''; ?>>In Progress</option>
                                <option value="Resolved" <?php echo $issue['status'] === 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                            </select>
                            <textarea name="admin_remarks" placeholder="Add remarks..."><?php echo htmlspecialchars($issue['admin_remarks'] ?? ''); ?></textarea>
                            <button type="submit" class="btn-small">Update</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
