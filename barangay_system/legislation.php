<?php
require_once 'config.php';
$query = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = 'SELECT * FROM legislation WHERE 1=1';
$params = [];
if ($query) {
    $sql .= ' AND (title LIKE ? OR description LIKE ?)';
    $params[] = "%$query%";
    $params[] = "%$query%";
}
if ($category) {
    $sql .= ' AND category = ?';
    $params[] = $category;
}
$sql .= ' ORDER BY published_date DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Legislation Repository</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Local Ordinances & Resolutions</h1>
        <form method="get" class="search-form">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Search title or description">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                <option value="Ordinance" <?= $category === 'Ordinance' ? 'selected' : '' ?>>Ordinance</option>
                <option value="Resolution" <?= $category === 'Resolution' ? 'selected' : '' ?>>Resolution</option>
            </select>
            <button type="submit">Filter</button>
        </form>

        <?php if (empty($records)): ?>
            <div class="alert">No legislation found. Add sample ordinances in the database to populate this list.</div>
        <?php else: ?>
            <?php foreach ($records as $record): ?>
                <article class="cards">
                    <div>
                        <h2><?= htmlspecialchars($record['title']) ?></h2>
                        <p><strong>Type:</strong> <?= htmlspecialchars($record['type']) ?> | <strong>Category:</strong> <?= htmlspecialchars($record['category']) ?> | <strong>Published:</strong> <?= htmlspecialchars($record['published_date']) ?></p>
                        <p><?= nl2br(htmlspecialchars($record['description'])) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

        <a href="index.php" class="form-button secondary">Back to Home</a>
    </div>
</body>
</html>
