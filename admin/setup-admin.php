<?php
require_once __DIR__ . '/../config/database.php';

$count = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($count > 0) {
        exit('An administrator already exists. Remove this setup file.');
    }

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 12
    ) {
        $error = 'Enter a valid name, email and password of at least 12 characters.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO admins (name, email, password, role, status)
             VALUES (?, ?, ?, 'super_admin', 'active')"
        );

        $stmt->execute([$name, $email, $hash]);

        header('Location: login.php?created=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Administrator | The Sixth Vision</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>
<body class="admin-body">

<div class="login-card">
    <h1>Create Admin Account</h1>

    <?php if ($count > 0): ?>
        <p>An admin account already exists. Delete this setup file.</p>
    <?php else: ?>

        <?php if ($error): ?>
            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" maxlength="100" required>

            <label>Email Address</label>
            <input type="email" name="email" maxlength="150" required>

            <label>Password (minimum 12 characters)</label>
            <input type="password" name="password" minlength="12" required>

            <button class="gold-button" type="submit">
                Create Administrator
            </button>
        </form>

    <?php endif; ?>
</div>

</body>
</html>