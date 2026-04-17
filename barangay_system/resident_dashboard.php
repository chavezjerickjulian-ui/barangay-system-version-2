<?php
require_once 'config.php';
requireRole(['resident']);
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resident Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Welcome, <?= htmlspecialchars($user['full_name']) ?></h1>
        <p>Residency status: <strong><?= $user['residency_verified'] ? 'Verified' : 'Pending Verification' ?></strong></p>
        <div class="cards">
            <article>
                <h2>Search Local Legislation</h2>
                <p>Browse ordinances and resolutions relevant to your barangay.</p>
                <a href="legislation.php" class="button">View Legislation</a>
            </article>
            <article>
                <h2>Submit Civic Issue</h2>
                <p>Report damaged infrastructure, waste concerns, or peace and order incidents.</p>
                <a href="report_issue.php" class="button">Submit Report</a>
            </article>
            <article>
                <h2>Track Your Reports</h2>
                <p>Monitor status updates and committee responses for your submitted issues.</p>
                <a href="issue_status.php" class="button">Track Reports</a>
            </article>
        </div>
        <a href="logout.php" class="form-button secondary">Logout</a>
    </div>
</body>
</html>
