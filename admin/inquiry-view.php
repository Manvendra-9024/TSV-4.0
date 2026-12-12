<?php

require_once 'auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit('Invalid inquiry ID.');
}

$stmt = $pdo->prepare("SELECT * FROM inquiries WHERE id = ?");
$stmt->execute([$id]);

$inquiry = $stmt->fetch();

if (!$inquiry) {
    http_response_code(404);
    exit('Inquiry not found.');
}

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$statuses = ['new', 'contacted', 'qualified', 'converted', 'closed'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inquiry Details | The Sixth Vision</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>

<body class="dashboard-body">

<aside class="sidebar">
    <img src="../assets/images/logo.png" class="sidebar-logo" alt="The Sixth Vision">
    <a href="dashboard.php">Dashboard</a>
    <a class="active" href="inquiries.php">Inquiries</a>
    <a href="logout.php">Logout</a>
</aside>

<main class="dashboard-main">

    <header class="dashboard-header">
        <div>
            <span class="admin-eyebrow">CLIENT INQUIRY #<?= (int) $inquiry['id'] ?></span>
            <h1>Inquiry Details</h1>
            <p>Review the client's project requirements.</p>
        </div>

        <a href="inquiries.php" class="gold-button small-button">
            ← Back to Inquiries
        </a>
    </header>

    <section class="dashboard-panel inquiry-details">

        <h2><?= e($inquiry['name']) ?></h2>

        <div class="detail-grid">

            <div>
                <span>Email</span>
                <p>
                    <a href="mailto:<?= e($inquiry['email']) ?>">
                        <?= e($inquiry['email']) ?>
                    </a>
                </p>
            </div>

            <div>
                <span>Company</span>
                <p><?= e($inquiry['company'] ?: 'Not provided') ?></p>
            </div>

            <div>
                <span>Country</span>
                <p><?= e($inquiry['country']) ?></p>
            </div>

            <div>
                <span>Requested Service</span>
                <p><?= e($inquiry['service']) ?></p>
            </div>

            <div>
                <span>Received On</span>
                <p><?= e(date('d M Y, h:i A', strtotime($inquiry['created_at']))) ?></p>
            </div>

            <div>
                <span>Current Status</span>
                <p><?= e(ucfirst($inquiry['status'])) ?></p>
            </div>

        </div>

        <div class="message-box">
            <h3>Project Requirements</h3>
            <p><?= nl2br(e($inquiry['message'])) ?></p>
        </div>

        <form action="inquiry-update.php" method="POST" class="status-form">

            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <input type="hidden" name="id"
                   value="<?= (int) $inquiry['id'] ?>">

            <label for="status">Update Lead Status</label>

            <select name="status" id="status" required>
                <?php foreach ($statuses as $item): ?>
                    <option value="<?= e($item) ?>"
                        <?= $inquiry['status'] === $item ? 'selected' : '' ?>>
                        <?= e(ucfirst($item)) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button class="gold-button" type="submit">
                Update Status
            </button>

        </form>

    </section>

</main>
</body>
</html>