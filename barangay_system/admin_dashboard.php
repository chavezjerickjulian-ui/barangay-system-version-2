<?php
require_once 'config.php';
requireRole(['admin']);
$user = currentUser();

$totalUsers = $db->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totalResidents = $db->query('SELECT COUNT(*) FROM users WHERE role = "resident"')->fetchColumn();
$totalOfficials = $db->query('SELECT COUNT(*) FROM users WHERE role = "official"')->fetchColumn();
$totalIssues = $db->query('SELECT COUNT(*) FROM civic_issues')->fetchColumn();
$openIssues = $db->query('SELECT COUNT(*) FROM civic_issues WHERE status = "Open"')->fetchColumn();
$verifiedResidents = $db->query('SELECT COUNT(*) FROM users WHERE role = "resident" AND residency_verified = 1')->fetchColumn();
$pendingResidents = $db->query('SELECT COUNT(*) FROM users WHERE role = "resident" AND residency_verified = 0')->fetchColumn();

$queryUsers = trim($_GET['q'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');
$statusFilter = trim($_GET['status'] ?? '');

$message = '';
$messageType = '';

// Handle user actions and form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'approve_user' || $_POST['action'] === 'reject_user') {
        $userId = intval($_POST['user_id'] ?? 0);
        if ($userId > 0) {
            if ($_POST['action'] === 'approve_user') {
                $stmt = $db->prepare('UPDATE users SET residency_verified = 1 WHERE id = ? AND role = ?');
                $stmt->execute([$userId, 'resident']);
                $message = 'Resident registration approved successfully.';
                $messageType = 'success';
            } else {
                $stmt = $db->prepare('DELETE FROM users WHERE id = ? AND role = ? AND residency_verified = 0');
                $stmt->execute([$userId, 'resident']);
                $message = 'Resident registration rejected and removed from pending list.';
                $messageType = 'success';
            }
        }
        $redirectQuery = [];
        if (isset($_POST['q']) && $_POST['q'] !== '') { $redirectQuery['q'] = trim($_POST['q']); }
        if (isset($_POST['role']) && $_POST['role'] !== '') { $redirectQuery['role'] = trim($_POST['role']); }
        if (isset($_POST['status']) && $_POST['status'] !== '') { $redirectQuery['status'] = trim($_POST['status']); }
        $redirectUrl = 'admin_dashboard.php' . ($redirectQuery ? '?' . http_build_query($redirectQuery) : '');
        header('Location: ' . $redirectUrl);
        exit;
    }
    if ($_POST['action'] === 'add_user') {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $passwordConfirm = trim($_POST['password_confirm'] ?? '');
        $role = trim($_POST['role'] ?? 'resident');
        $committee = trim($_POST['committee'] ?? null);
        $residencyVerified = isset($_POST['residency_verified']) ? 1 : 0;
        $address = trim($_POST['address'] ?? null);
        $identification = trim($_POST['identification'] ?? null);

        // Validation
        if (empty($fullName) || empty($email) || empty($password)) {
            $message = "Full name, email, and password are required.";
            $messageType = 'error';
        } elseif ($password !== $passwordConfirm) {
            $message = "Passwords do not match.";
            $messageType = 'error';
        } elseif (strlen($password) < 6) {
            $message = "Password must be at least 6 characters long.";
            $messageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Invalid email address.";
            $messageType = 'error';
        } else {
            // Check if email already exists
            $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $message = "Email already exists in the system.";
                $messageType = 'error';
            } else {
                // Hash password and insert user
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $db->prepare('INSERT INTO users (full_name, email, password_hash, role, committee, residency_verified, address, identification) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
                
                if ($stmt->execute([$fullName, $email, $passwordHash, $role, $committee ?: null, $residencyVerified, $address ?: null, $identification ?: null])) {
                    $message = "User '$fullName' created successfully!";
                    $messageType = 'success';
                } else {
                    $message = "Error creating user. Please try again.";
                    $messageType = 'error';
                }
            }
        }
    }
}

$userWhere = [];
$userParams = [];
if ($roleFilter && in_array($roleFilter, ['resident', 'official', 'admin'], true)) {
    $userWhere[] = 'role = ?';
    $userParams[] = $roleFilter;
}
if ($statusFilter === 'verified') {
    $userWhere[] = 'role = "resident" AND residency_verified = 1';
} elseif ($statusFilter === 'pending') {
    $userWhere[] = 'role = "resident" AND residency_verified = 0';
}
if ($queryUsers !== '') {
    $userWhere[] = '(full_name LIKE ? OR email LIKE ? OR committee LIKE ?)';
    $userParams[] = "%$queryUsers%";
    $userParams[] = "%$queryUsers%";
    $userParams[] = "%$queryUsers%";
}

// Fetch all users for the table
$usersSql = 'SELECT id, full_name, email, role, committee, residency_verified, created_at FROM users';
if ($userWhere) {
    $usersSql .= ' WHERE ' . implode(' AND ', $userWhere);
}
$usersSql .= ' ORDER BY created_at DESC';
$stmtUsers = $db->prepare($usersSql);
$stmtUsers->execute($userParams);
$allUsers = $stmtUsers->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .message { padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .message.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .form-section { background: #f9f9f9; padding: 20px; border-radius: 4px; margin-bottom: 30px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 5px; color: #333; }
        .form-control { width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; }
        .form-control:focus { outline: none; border-color: #007bff; box-shadow: 0 0 5px rgba(0,123,255,.5); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-primary { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        .btn-primary:hover { background: #0056b3; }
        .table-responsive { overflow-x: auto; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { background: #f0f0f0; padding: 10px; text-align: left; font-weight: 600; border: 1px solid #ddd; }
        td { padding: 10px; border: 1px solid #ddd; }
        tr:hover { background: #f9f9f9; }
        .badge { display: inline-block; padding: 4px 8px; border-radius: 3px; font-size: 12px; font-weight: 500; }
        .badge-resident { background: #cfe2ff; color: #084298; }
        .badge-official { background: #d1e7dd; color: #0a3622; }
        .badge-admin { background: #f8d7da; color: #842029; }
        .badge-verified { background: #d1e7dd; color: #0a3622; }
        .badge-pending { background: #fff3cd; color: #664d03; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Administrator Dashboard</h1>
        <p>Welcome, <?= htmlspecialchars($user['full_name']) ?>.</p>

        <?php if ($message): ?>
            <div class="message <?= $messageType ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <section class="feature-grid">
            <div>
                <h3>Total Residents</h3>
                <p><?= $totalResidents ?></p>
            </div>
            <div>
                <h3>Verified Residents</h3>
                <p><?= $verifiedResidents ?></p>
            </div>
            <div>
                <h3>Barangay Officials</h3>
                <p><?= $totalOfficials ?></p>
            </div>
            <div>
                <h3>Civic Reports</h3>
                <p><?= $totalIssues ?> total, <?= $openIssues ?> open</p>
            </div>
        </section>

        <div class="form-section">
            <h2>Add New User</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_user">
                
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Juan Dela Cruz" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="juan@example.com" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password *</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Role *</label>
                        <select name="role" class="form-control" required>
                            <option value="resident">Resident</option>
                            <option value="official">Official</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Committee (if Official)</label>
                        <input type="text" name="committee" class="form-control" placeholder="e.g., Infrastructure, Health">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Home Address</label>
                    <input type="text" name="address" class="form-control" placeholder="Purok 3, Sample Barangay">
                </div>

                <div class="form-group">
                    <label class="form-label">Identification / ID Number</label>
                    <input type="text" name="identification" class="form-control" placeholder="PhilSys ID / Voter's ID / etc.">
                </div>

                <div class="form-group">
                    <label class="form-checkbox">
                        <input type="checkbox" name="residency_verified"> Mark as Verified Resident
                    </label>
                </div>

                <button type="submit" class="btn-primary">Create User</button>
            </form>
        </div>

        <div style="display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap;align-items:center">
            <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:0;">
                <input class="search-input" name="q" value="<?= htmlspecialchars($queryUsers) ?>" placeholder="Search users..." style="max-width:220px">
                <select name="role" class="form-control" style="max-width:160px;min-width:160px;">
                    <option value="">All roles</option>
                    <option value="resident" <?= $roleFilter === 'resident' ? 'selected' : '' ?>>Residents</option>
                    <option value="official" <?= $roleFilter === 'official' ? 'selected' : '' ?>>Officials</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admins</option>
                </select>
                <select name="status" class="form-control" style="max-width:160px;min-width:160px;">
                    <option value="">All statuses</option>
                    <option value="verified" <?= $statusFilter === 'verified' ? 'selected' : '' ?>>Verified</option>
                    <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                </select>
                <button type="submit" class="btn-primary" style="padding:10px 16px;">Filter</button>
            </form>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:18px;">
            <a href="admin_dashboard.php" style="padding:9px 14px;border-radius:10px;background:#eef2ff;color:#1d4ed8;text-decoration:none;font-size:13px;font-weight:600;">All Users (<?= $totalUsers ?>)</a>
            <a href="admin_dashboard.php?role=resident" style="padding:9px 14px;border-radius:10px;background:#eef2ff;color:#1d4ed8;text-decoration:none;font-size:13px;font-weight:600;">Residents (<?= $totalResidents ?>)</a>
            <a href="admin_dashboard.php?role=official" style="padding:9px 14px;border-radius:10px;background:#eef2ff;color:#1d4ed8;text-decoration:none;font-size:13px;font-weight:600;">Officials (<?= $totalOfficials ?>)</a>
            <a href="admin_dashboard.php?status=pending" style="padding:9px 14px;border-radius:10px;background:#fef3c7;color:#92400e;text-decoration:none;font-size:13px;font-weight:600;">Pending (<?= $pendingResidents ?>)</a>
        </div>

        <h2>All Users (<?= count($allUsers) ?>)</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Committee</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allUsers as $u): ?>
                        <tr>
                            <td><?= $u['id'] ?></td>
                            <td><?= htmlspecialchars($u['full_name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge badge-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                            <td><?= htmlspecialchars($u['committee'] ?? '—') ?></td>
                            <td>
                                <?php if ($u['role'] === 'resident'): ?>
                                    <span class="badge <?= $u['residency_verified'] ? 'badge-verified' : 'badge-pending' ?>">
                                        <?= $u['residency_verified'] ? 'Verified' : 'Pending' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-verified">Active</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if ($u['role'] === 'resident' && !$u['residency_verified']): ?>
                                    <form method="post" style="display:inline-flex;gap:6px;flex-wrap:wrap;align-items:center;margin:0;">
                                        <input type="hidden" name="action" value="approve_user">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="q" value="<?= htmlspecialchars($queryUsers, ENT_QUOTES) ?>">
                                        <input type="hidden" name="role" value="<?= htmlspecialchars($roleFilter, ENT_QUOTES) ?>">
                                        <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter, ENT_QUOTES) ?>">
                                        <button type="submit" class="btn-primary" style="padding:6px 10px;font-size:12px;">Approve</button>
                                    </form>
                                    <form method="post" style="display:inline-flex;gap:6px;flex-wrap:wrap;align-items:center;margin:0;">
                                        <input type="hidden" name="action" value="reject_user">
                                        <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                        <input type="hidden" name="q" value="<?= htmlspecialchars($queryUsers, ENT_QUOTES) ?>">
                                        <input type="hidden" name="role" value="<?= htmlspecialchars($roleFilter, ENT_QUOTES) ?>">
                                        <input type="hidden" name="status" value="<?= htmlspecialchars($statusFilter, ENT_QUOTES) ?>">
                                        <button type="submit" class="btn-secondary" style="padding:6px 10px;font-size:12px;">Reject</button>
                                    </form>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cards">
            <article>
                <h2>Account Management</h2>
                <p>Manage resident and staff accounts, approve access, and maintain authentication integrity.</p>
            </article>
            <article>
                <h2>Committee Performance</h2>
                <p>Monitor how quickly committees respond to civic issues and keep residents informed.</p>
            </article>
            <article>
                <h2>Legislative Oversight</h2>
                <p>Ensure the ordinance and resolution repository is accurate and up to date.</p>
            </article>
        </div>
        <a href="logout.php" class="form-button secondary">Logout</a>
    </div>

    <style>
        .form-checkbox { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .form-checkbox input { cursor: pointer; }
    </style>
</body>
</html>
