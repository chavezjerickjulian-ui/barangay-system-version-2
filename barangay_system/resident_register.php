<?php
require_once 'config.php';

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $password_confirm = trim($_POST['password_confirm'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $id_type = trim($_POST['id_type'] ?? '');
    $identification = trim($_POST['identification'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    // Store form data for re-display
    $formData = ['full_name' => $full_name, 'email' => $email, 'address' => $address, 'id_type' => $id_type, 'identification' => $identification, 'phone' => $phone];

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
    if (empty($address)) {
        $errors[] = 'Home address is required.';
    }
    if (empty($id_type) || empty($identification)) {
        $errors[] = 'Government ID type and number are required.';
    }
    if (empty($phone)) {
        $errors[] = 'Contact number is required.';
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $db->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Email already registered. Use a different email or <a href="resident_login.php">login here</a>.';
        }
    }

    // Insert if no errors
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $insert = $db->prepare('INSERT INTO users (full_name, email, password_hash, role, committee, residency_verified, address, identification, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
        
        if ($insert->execute([$full_name, $email, $hash, 'resident', NULL, 0, $address, $id_type . ': ' . $identification])) {
            setFlash('✓ Registration successful! Your residency will be verified by barangay staff within 1-2 business days. You can login once verified.', 'success');
            header('Location: resident_login.php');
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
    <title>Resident Registration</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .register-container { max-width: 600px; margin: 40px auto; padding: 20px; }
        .register-form { background: #f9f9f9; padding: 30px; border-radius: 8px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; font-size: 14px; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 14px; }
        .form-control:focus { outline: none; border-color: #007bff; box-shadow: 0 0 5px rgba(0,123,255,.25); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-row-full { grid-column: 1 / -1; }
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
        <h1 class="page-title">⚖ Resident Registration</h1>
        <p class="page-subtitle">Create your account to access Sample Barangay portal</p>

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
                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Juan Dela Cruz" value="<?= htmlspecialchars($formData['full_name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="juan@example.com" value="<?= htmlspecialchars($formData['email'] ?? '') ?>" required>
                <div class="help-text">You'll use this to log in</div>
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

            <div class="form-group">
                <label class="form-label" for="phone">Contact Number *</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="+63 9XX XXX XXXX" value="<?= htmlspecialchars($formData['phone'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="address">Home Address *</label>
                <input type="text" id="address" name="address" class="form-control" placeholder="Purok 3, Sample Barangay" value="<?= htmlspecialchars($formData['address'] ?? '') ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="id_type">Valid ID Type *</label>
                    <select id="id_type" name="id_type" class="form-control" required>
                        <option value="">-- Select --</option>
                        <option value="PhilSys ID" <?= ($formData['id_type'] ?? '') === 'PhilSys ID' ? 'selected' : '' ?>>PhilSys ID</option>
                        <option value="Voter's ID" <?= ($formData['id_type'] ?? '') === "Voter's ID" ? 'selected' : '' ?>>Voter's ID</option>
                        <option value="Barangay ID" <?= ($formData['id_type'] ?? '') === 'Barangay ID' ? 'selected' : '' ?>>Barangay ID</option>
                        <option value="Postal ID" <?= ($formData['id_type'] ?? '') === 'Postal ID' ? 'selected' : '' ?>>Postal ID</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="identification">ID Number *</label>
                    <input type="text" id="identification" name="identification" class="form-control" placeholder="XXXX-XXXX-XXXX" value="<?= htmlspecialchars($formData['identification'] ?? '') ?>" required>
                </div>
            </div>

            <div style="background: #fff7e6; border: 1px solid #ffe0b2; border-radius: 4px; padding: 12px; margin-bottom: 20px; font-size: 13px; color: #666;">
                <strong>⚠ Verification Required:</strong> Your residency will be verified by barangay staff within 1-2 business days. You'll receive an email once approved.
            </div>

            <button type="submit" class="btn-submit">Create Account</button>
            <button type="button" class="btn-login" onclick="window.location.href='resident_login.php'">Already have an account? Login</button>
        </form>
    </div>
</body>
</html>
