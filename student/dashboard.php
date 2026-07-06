<?php
require_once '../includes/functions.php';
require_once '../config/db.php';

if (!isLoggedIn() || isAdmin()) {
    redirect('../login.php');
}

$student_id = $_SESSION['user_id'];
$success = flash('success');
$error = flash('error');

$stmt = $conn->prepare("SELECT id, category, title, description, status, admin_remarks, created_at FROM issues WHERE student_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $student_id);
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
<title>Student Dashboard - Campus Issue Portal</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<nav class="navbar">
    <div class="brand">Campus Issue Resolution Portal</div>
    <div class="nav-links">
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="../logout.php">Logout</a>
    </div>
</nav>
<div class="container">

    <?php if ($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

    <div class="card">
        <h2>Raise a New Issue</h2>
        <form method="POST" action="submit_issue.php">
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Hostel">Hostel</option>
                <option value="Academic">Academic</option>
                <option value="Infrastructure">Infrastructure</option>
                <option value="Administration">Administration</option>
                <option value="Other">Other</option>
            </select>

            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="200" required>

            <label for="description">Description</label>
            <textarea id="description" name="description" required></textarea>

            <button type="submit">Submit Issue</button>
        </form>
    </div>

    <div class="card">
        <h2>My Issues</h2>
        <?php if (empty($issues)): ?>
            <p>You haven't raised any issues yet.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Admin Remarks</th>
                    <th>Raised On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issues as $issue): ?>
                <tr>
                    <td><?php echo htmlspecialchars($issue['category']); ?></td>
                    <td><?php echo htmlspecialchars($issue['title']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($issue['description'])); ?></td>
                    <td><?php echo statusBadge($issue['status']); ?></td>
                    <td><?php echo $issue['admin_remarks'] ? nl2br(htmlspecialchars($issue['admin_remarks'])) : '&mdash;'; ?></td>
                    <td><?php echo htmlspecialchars(date('d M Y, h:i A', strtotime($issue['created_at']))); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
