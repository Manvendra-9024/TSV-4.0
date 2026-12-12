<?php

require_once 'auth.php';

$total = (int) $pdo->query(
    "SELECT COUNT(*) FROM inquiries"
)->fetchColumn();

$new = (int) $pdo->query(
    "SELECT COUNT(*) FROM inquiries WHERE status = 'new'"
)->fetchColumn();

$contacted = (int) $pdo->query(
    "SELECT COUNT(*) FROM inquiries WHERE status = 'contacted'"
)->fetchColumn();

$converted = (int) $pdo->query(
    "SELECT COUNT(*) FROM inquiries WHERE status = 'converted'"
)->fetchColumn();

$recent = $pdo->query(
    "SELECT id, name, email, service, status, created_at
     FROM inquiries
     ORDER BY created_at DESC
     LIMIT 8"
)->fetchAll();

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | The Sixth Vision</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>

<body class="dashboard-body">

<aside class="sidebar">

    <img src="../assets/images/logo.png"
         alt="The Sixth Vision"
         class="sidebar-logo">

    <p class="sidebar-label">MAIN MENU</p>

    <a class="active" href="dashboard.php">▦ Dashboard</a>
    <a href="inquiries.php">✉ Inquiries</a>
    <a href="inquiries.php">◈ Lead Management</a>

    <p class="sidebar-label">WEBSITE MANAGEMENT</p>

    <a href="#">◇ Services</a>
    <a href="#">▧ Portfolio</a>
    <a href="#">▤ Blog & Insights</a>
    <a href="#">♧ Careers</a>
    <a href="#">◎ Languages</a>

    <div class="sidebar-bottom">
        <a href="logout.php">↪ Logout</a>
    </div>

</aside>

<main class="dashboard-main">

    <header class="dashboard-header">
        <div class="admin-header">
            <div class="admin-header-content">
                <span class="admin-eyebrow">CONTROL PANEL</span>
                <h1>Dashboard</h1>
                <p>Welcome back, <?= e($admin['name'] ?? 'Admin') ?>.</p>
            </div>
            <div class="admin-profile">
                <span><?= e($admin['email'] ?? '') ?></span>
            </div>
        </div>
    </header>

    <section class="stats-grid">

        <div class="stat-card">
            <span>Total Inquiries</span>
            <strong><?= $total ?></strong>
            <small>All received inquiries</small>
        </div>

        <div class="stat-card">
            <span>New Inquiries</span>
            <strong><?= $new ?></strong>
            <small>Awaiting follow-up</small>
        </div>

        <div class="stat-card">
            <span>Contacted</span>
            <strong><?= $contacted ?></strong>
            <small>Follow-up initiated</small>
        </div>

        <div class="stat-card">
            <span>Converted</span>
            <strong><?= $converted ?></strong>
            <small>Successful leads</small>
        </div>

    </section>

    <section class="dashboard-panel">

        <div class="panel-heading">
            <div>
                <h2>Recent Inquiries</h2>
                <p>Latest potential clients who contacted us.</p>
            </div>

            <a href="inquiries.php" class="gold-button small-button">
                View All →
            </a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Service</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($recent as $row): ?>
                    <tr>
                        <td>#<?= e($row['id']) ?></td>
                        <td><?= e($row['name']) ?></td>
                        <td><?= e($row['email']) ?></td>
                        <td><?= e($row['service']) ?></td>
                        <td>
                            <span class="status-badge <?= e($row['status']) ?>">
                                <?= e(ucfirst($row['status'])) ?>
                            </span>
                        </td>
                        <td><?= e(date('d M Y', strtotime($row['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$recent): ?>
                    <tr>
                        <td colspan="6">No inquiries received yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>

            </table>
        </div>

    </section>

</main>

</body>
</html>