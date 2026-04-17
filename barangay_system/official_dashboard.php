<?php
require_once 'config.php';
requireRole(['official', 'admin']);
$user = currentUser();

$assigned = $db->prepare('SELECT COUNT(*) FROM civic_issues WHERE assigned_committee = ?');
$assigned->execute([$user['committee']]);
$issueCount = $assigned->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Official Dashboard</h1>
        <p>Welcome, <?= htmlspecialchars($user['full_name']) ?> | Committee: <?= htmlspecialchars($user['committee']) ?></p>
        <div class="cards">
            <article>
                <h2>Review Civic Reports</h2>
                <p>See the issues assigned to your committee and update their status.</p>
                <a href="issue_status.php" class="button">View Assigned Issues (<?= $issueCount ?>)</a>
            </article>
            <article>
                <h2>Manage Legislation</h2>
                <p>Upload, categorize, and update ordinances and resolutions.</p>
                <a href="legislation.php" class="button">Browse Legislation</a>
            </article>
            <article>
                <h2>Send Notifications</h2>
                <p>Send automated updates to residents when their reports change status.</p>
                <span class="alert">In a full system, this would dispatch email or portal notifications.</span>
            </article>
        </div>
        <a href="logout.php" class="form-button secondary">Logout</a>
    </div>
</body>
</html>
