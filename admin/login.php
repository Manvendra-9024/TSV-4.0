<?php

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (
        !verifyCsrfToken($_POST['csrf_token'] ?? null)
    ) {
        $error = 'Invalid session. Please refresh and try again.';

    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password, role, status
             FROM admins
             WHERE email = ?
             LIMIT 1"
        );

        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (
            $user &&
            $user['status'] === 'active' &&
            password_verify($password, $user['password'])
        ) {

            session_regenerate_id(true);

            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_role'] = $user['role'];

            header('Location: dashboard.php');
            exit;

        } else {
            $error = 'Incorrect email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login | The Sixth Vision</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>

<body class="admin-body">

<div class="login-card">

    <img src="../assets/images/logo.png"
         alt="The Sixth Vision"
         class="login-logo">

    <span class="admin-eyebrow">ADMINISTRATOR ACCESS</span>

    <h1>Welcome Back</h1>
    <p>Sign in to manage your website.</p>

    <?php if ($error): ?>
        <div class="error-message">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['created'])): ?>
        <div class="success-message">
            Administrator account created successfully.
        </div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= htmlspecialchars(csrfToken()) ?>">

        <label>Email Address</label>
        <input type="email"
               name="email"
               autocomplete="username"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               autocomplete="current-password"
               required>

        <button type="submit" class="gold-button">
            Sign In →
        </button>

    </form>

    <a href="../index.php" class="back-link">
        ← Back to Website
    </a>

</div>

</body>
</html>