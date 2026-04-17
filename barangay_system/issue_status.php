<?php
require_once 'config.php';
requireRole(['resident', 'official', 'admin']);
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($user['role'], ['official', 'admin'])) {
    $issueId = intval($_POST['issue_id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $assignedCommittee = trim($_POST['assigned_committee'] ?? '');

    $validStatuses = ['Open', 'In Progress', 'Resolved'];
    if ($issueId && in_array($status, $validStatuses, true)) {
        $update = $db->prepare('UPDATE civic_issues SET status = ?, assigned_committee = ?, updated_at = NOW() WHERE id = ?');
        $update->execute([$status, $assignedCommittee, $issueId]);
        setFlash('Issue updated successfully.');
        header('Location: issue_status.php?issue_id=' . $issueId);
        exit;
    }
    setFlash('Please select a valid status before saving.');
}

$query = trim($_GET['q'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');
$typeFilter = trim($_GET['issue_type'] ?? '');
$selectedIssueId = intval($_GET['issue_id'] ?? 0);

$where = [];
$params = [];
if ($user['role'] === 'resident') {
    $where[] = 'i.user_id = ?';
    $params[] = $user['id'];
}
if ($query !== '') {
    $where[] = '(i.title LIKE ? OR i.description LIKE ? OR i.location LIKE ?)';
    $params[] = "%$query%";
    $params[] = "%$query%";
    $params[] = "%$query%";
}
if ($statusFilter !== '') {
    $where[] = 'i.status = ?';
    $params[] = $statusFilter;
}
if ($typeFilter !== '') {
    $where[] = 'i.issue_type = ?';
    $params[] = $typeFilter;
}

$sql = 'SELECT i.*, u.full_name AS reporter_name FROM civic_issues i LEFT JOIN users u ON i.user_id = u.id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY i.updated_at DESC';
$stmt = $db->prepare($sql);
$stmt->execute($params);
$issues = $stmt->fetchAll(PDO::FETCH_ASSOC);

$selectedIssue = null;
if ($selectedIssueId) {
    $detailStmt = $db->prepare('SELECT i.*, u.full_name AS reporter_name FROM civic_issues i LEFT JOIN users u ON i.user_id = u.id WHERE i.id = ?');
    $detailStmt->execute([$selectedIssueId]);
    $selectedIssue = $detailStmt->fetch(PDO::FETCH_ASSOC);
}

$statusOptions = ['Open', 'In Progress', 'Resolved'];
$issueTypes = ['Infrastructure', 'Waste Management', 'Peace and Order', 'Health', 'Environment', 'Livelihood', 'Governance'];
$committeeOptions = ['Infrastructure', 'Waste Management', 'Peace & Order', 'Health', 'Environment', 'Livelihood', 'Governance'];
$filterParams = [];
if ($query !== '') { $filterParams['q'] = $query; }
if ($statusFilter !== '') { $filterParams['status'] = $statusFilter; }
if ($typeFilter !== '') { $filterParams['issue_type'] = $typeFilter; }
$filterQuery = $filterParams ? '&' . http_build_query($filterParams) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Status</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Issue Status</h1>
        <?php if ($message = flashMessage()): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="get" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;margin-bottom:18px;">
            <div style="flex:1;min-width:220px;">
                <label for="q">Search issues</label>
                <input type="text" id="q" name="q" value="<?= htmlspecialchars($query) ?>" placeholder="Search title, location, or description">
            </div>
            <div style="min-width:180px;">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach ($statusOptions as $status): ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= $statusFilter === $status ? 'selected' : '' ?>><?= htmlspecialchars($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="min-width:180px;">
                <label for="issue_type">Issue Type</label>
                <select id="issue_type" name="issue_type">
                    <option value="">All issue types</option>
                    <?php foreach ($issueTypes as $type): ?>
                        <option value="<?= htmlspecialchars($type) ?>" <?= $typeFilter === $type ? 'selected' : '' ?>><?= htmlspecialchars($type) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="min-width:140px;">
                <button type="submit">Filter</button>
            </div>
        </form>

        <?php if ($selectedIssue): ?>
            <section class="issue-detail">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;">
                    <div style="flex:1;min-width:260px;">
                        <h2><?= htmlspecialchars($selectedIssue['title']) ?></h2>
                        <p><strong>Type:</strong> <?= htmlspecialchars($selectedIssue['issue_type']) ?> | <strong>Location:</strong> <?= htmlspecialchars($selectedIssue['location']) ?></p>
                        <p><strong>Status:</strong> <span class="status-<?= strtolower(str_replace(' ', '-', $selectedIssue['status'])) ?>"><?= htmlspecialchars($selectedIssue['status']) ?></span></p>
                        <p><strong>Assigned Committee:</strong> <?= htmlspecialchars($selectedIssue['assigned_committee'] ?: 'Not assigned yet') ?></p>
                        <p><strong>Reported by:</strong> <?= htmlspecialchars($selectedIssue['reporter_name'] ?? 'Resident') ?></p>
                        <p><strong>Updated:</strong> <?= htmlspecialchars($selectedIssue['updated_at']) ?></p>
                    </div>
                    <div style="min-width:200px;">
                        <p><?= nl2br(htmlspecialchars($selectedIssue['description'])) ?></p>
                        <?php if ($selectedIssue['photo_path']): ?>
                            <img src="<?= htmlspecialchars($selectedIssue['photo_path']) ?>" alt="Issue photo">
                        <?php endif; ?>
                    </div>
                </div>

                <?php if (in_array($user['role'], ['official', 'admin'])): ?>
                    <form method="post" style="margin-top:22px;display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:flex-end;">
                        <input type="hidden" name="issue_id" value="<?= htmlspecialchars($selectedIssue['id']) ?>">
                        <div>
                            <label for="status">Update Status</label>
                            <select id="status" name="status" required>
                                <?php foreach ($statusOptions as $status): ?>
                                    <option value="<?= htmlspecialchars($status) ?>" <?= $selectedIssue['status'] === $status ? 'selected' : '' ?>><?= htmlspecialchars($status) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="assigned_committee">Assign Committee</label>
                            <select id="assigned_committee" name="assigned_committee">
                                <option value="">Unassigned</option>
                                <?php foreach ($committeeOptions as $committee): ?>
                                    <option value="<?= htmlspecialchars($committee) ?>" <?= $selectedIssue['assigned_committee'] === $committee ? 'selected' : '' ?>><?= htmlspecialchars($committee) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="grid-column:1 / -1;">
                            <button type="submit">Save Changes</button>
                            <a href="issue_status.php<?= $filterQuery ?>" class="form-button secondary">Close Detail</a>
                        </div>
                    </form>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <?php if (empty($issues)): ?>
            <div class="alert">No issues found yet. Residents can submit their first report.</div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Committee</th>
                        <?php if ($user['role'] !== 'resident'): ?>
                            <th>Reporter</th>
                        <?php endif; ?>
                        <th>Updated</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($issues as $issue): ?>
                        <tr>
                            <td><?= htmlspecialchars($issue['title']) ?></td>
                            <td><?= htmlspecialchars($issue['issue_type']) ?></td>
                            <td><?= htmlspecialchars($issue['location']) ?></td>
                            <td class="status-<?= strtolower(str_replace(' ', '-', $issue['status'])) ?>"><?= htmlspecialchars($issue['status']) ?></td>
                            <td><?= htmlspecialchars($issue['assigned_committee'] ?: '—') ?></td>
                            <?php if ($user['role'] !== 'resident'): ?>
                                <td><?= htmlspecialchars($issue['reporter_name'] ?? 'Resident') ?></td>
                            <?php endif; ?>
                            <td><?= htmlspecialchars($issue['updated_at']) ?></td>
                            <td><a href="issue_status.php?issue_id=<?= htmlspecialchars($issue['id']) ?><?= $filterQuery ?>">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <a href="resident_dashboard.php" class="form-button secondary" style="margin-top:18px;">Back to Dashboard</a>
    </div>
</body>
</html>
