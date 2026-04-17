<?php
require_once 'config.php';
requireRole(['resident']);
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $issue_type = trim($_POST['issue_type'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $photo = $_FILES['photo'] ?? null;
    $photoPath = '';

    if ($photo && $photo['tmp_name']) {
        $targetDir = 'uploads';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $fileName = basename($photo['name']);
        $photoPath = $targetDir . '/' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
        move_uploaded_file($photo['tmp_name'], $photoPath);
    }

    if ($title && $issue_type && $location && $description) {
        $insert = $db->prepare('INSERT INTO civic_issues (user_id, title, issue_type, location, description, photo_path, status, assigned_committee, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())');
        $insert->execute([$user['id'], $title, $issue_type, $location, $description, $photoPath, 'Open', '']);
        setFlash('Your civic issue has been submitted successfully.');
        header('Location: issue_status.php');
        exit;
    } else {
        setFlash('Please complete all required fields.');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Civic Issue</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/app.js" defer></script>
</head>
<body>
    <div class="container">
        <h1>Submit Civic Issue</h1>
        <?php if ($message = flashMessage()): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" data-validate>
            <fieldset>
                <label for="title">Issue Title</label>
                <input type="text" id="title" name="title" required>

                <label for="issue_type">Issue Type</label>
                <select id="issue_type" name="issue_type" required>
                    <option value="">Choose a type</option>
                    <option value="Infrastructure">Infrastructure</option>
                    <option value="Waste Management">Waste Management</option>
                    <option value="Peace and Order">Peace and Order</option>
                </select>

                <label for="location">Location / Barangay Zone</label>
                <input type="text" id="location" name="location" required>

                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5" required></textarea>

                <label for="photo">Photo Evidence (optional)</label>
                <input type="file" id="photo" name="photo" accept="image/*">

                <button type="submit">Submit Report</button>
                <a href="resident_dashboard.php" class="form-button secondary">Resident Dashboard</a>
            </fieldset>
        </form>
    </div>
</body>
</html>
