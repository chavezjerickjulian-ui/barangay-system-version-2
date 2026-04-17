<?php
require_once 'config.php';

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');
    $committee = trim($_POST['committee'] ?? '');
    $role = trim($_POST['role'] ?? 'official');
    $phone = trim($_POST['phone'] ?? '');

    // Store form data for re-display
    $formData = ['full_name' => $full_name, 'email' => $email, 'committee' => $committee, 'role' => $role, 'phone' => $phone];

    // Validation
    if (empty($full_name)) {
        $errors[] = 'Full name is required.';
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email address is required.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    } elseif ($password !== $password_confirm) {
        $errors[] = 'Passwords do not match.';
    }
    if (empty($committee)) {
        $errors[] = 'Committee or office is required.';
    }
    if (empty($phone)) {
        $errors[] = 'Contact number is required.';
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered. Use a different email or <a href="official_login.php">login here</a>.';
        }
    }

    // Insert if no errors
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $insert = $db->prepare('INSERT INTO users (full_name, email, password_hash, role, committee, residency_verified, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())');
        
        if ($insert->execute([$full_name, $email, $hash, $role, $committee, 1])) {
            setFlash('✓ Official account created successfully! You can now login.', 'success');
            header('Location: official_login.php');
            exit;
        } else {
            $errors[] = 'Database error. Please try again later.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .register-container { max-width: 600px; margin: 40px auto; padding: 20px; }
        .register-form { background: #f9f9f9; padding: 30px; border-radius: 8px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; font-size: 14px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 14px; }
        .form-control:focus { outline: none; border-color: #007bff; box-shadow: 0 0 5px rgba(0,123,255,.25); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .btn-submit { width: 100%; padding: 12px; background: #007bff; color: white; border: none; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 15px; }
        .btn-submit:hover { background: #0056b3; }
        .btn-login { width: 100%; padding: 12px; background: transparent; color: #007bff; border: 1px solid #007bff; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 15px; margin-top: 10px; }
        .btn-login:hover { background: #f0f8ff; }
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; border-left: 4px solid; }
        .alert-error { background: #f8d7da; border-color: #f5c6cb; color: #721c24; }
        .alert-success { background: #d4edda; border-color: #c3e6cb; color: #155724; }
        .alert ul { margin-top: 8px; padding-left: 20px; }
        .alert li { margin-bottom: 4px; }
        .help-text { font-size: 12px; color: #666; margin-top: 4px; }
        .page-title { text-align: center; margin-bottom: 10px; }
        .page-subtitle { text-align: center; color: #666; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="register-container">
        <h1 class="page-title">🏛 Official / Staff Registration</h1>
        <p class="page-subtitle">Create or register barangay official account</p>

        <?php if ($message = flashMessage()): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="register-form">
            <div class="form-group">
                <label class="form-label" for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Maria Santos" value="<?= htmlspecialchars($formData['full_name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Official Email *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="maria@barangay.gov" value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required>
                <div class="help-text">Use barangay official email address</div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="password">Password *</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                    <div class="help-text">At least 6 characters</div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirm">Confirm Password *</label>
                    <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="role">Role *</label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="official" <?= ($formData['role'] ?? 'official') === 'official' ? 'selected' : '' ?>>Committee Official</option>
                        <option value="admin" <?= ($formData['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="committee">Committee / Office *</label>
                    <select id="committee" name="committee" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option value="Infrastructure" <?= ($formData['committee'] ?? '') === 'Infrastructure' ? 'selected' : '' ?>>Infrastructure</option>
                        <option value="Health" <?= ($formData['committee'] ?? '') === 'Health' ? 'selected' : '' ?>>Health</option>
                        <option value="Peace & Order" <?= ($formData['committee'] ?? '') === 'Peace & Order' ? 'selected' : '' ?>>Peace & Order</option>
                        <option value="Environment" <?= ($formData['committee'] ?? '') === 'Environment' ? 'selected' : '' ?>>Environment</option>
                        <option value="Livelihood" <?= ($formData['committee'] ?? '') === 'Livelihood' ? 'selected' : '' ?>>Livelihood</option>
                        <option value="Legislative" <?= ($formData['committee'] ?? '') === 'Legislative' ? 'selected' : '' ?>>Legislative</option>
                        <option value="All committees" <?= ($formData['committee'] ?? '') === 'All committees' ? 'selected' : '' ?>>All committees (Secretary)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="phone">Contact Number *</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+63 9XX XXX XXXX" value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" required>
            </div>

            <button type="submit" class="btn-submit">Create Official Account</button>
            <button type="button" class="btn-login" onclick="window.location.href='official_login.php'">Already have an account? Login</button>
        </form>
    </div>
</body>
</html>
