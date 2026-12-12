<?php

require_once 'auth.php';

function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$allowedStatuses = [
    'new', 'contacted', 'qualified', 'converted', 'closed'
];

$status = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

$sql = "SELECT id, name, email, company, country, service,
               status, created_at
        FROM inquiries
        WHERE 1=1";

$params = [];

if ($status !== '') {
    $sql .= " AND status = ?";
    $params[] = $status;
}

if ($search !== '') {
    $sql .= " AND (
        name LIKE ? OR email LIKE ? OR company LIKE ?
    )";

    $term = '%' . $search . '%';

    array_push($params, $term, $term, $term);
}

$sql .= " ORDER BY created_at DESC LIMIT 200";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$inquiries = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inquiries | The Sixth Vision</title>
    <link rel="stylesheet" href="assets/admin.css">
</head>

<body class="dashboard-body">

<aside class="sidebar">

    <img src="../assets/images/logo.png"
         class="sidebar-logo"
         alt="The Sixth Vision">

    <p class="sidebar-label">MAIN MENU</p>

    <a href="dashboard.php">▦ Dashboard</a>
    <a class="active" href="inquiries.php">✉ Inquiries</a>
    <a href="logout.php">↪ Logout</a>

</aside>

<main class="dashboard-main">

    <header class="dashboard-header">
        <div>
            <span class="admin-eyebrow">LEAD MANAGEMENT</span>
            <h1>Inquiries</h1>
            <p>Manage incoming business inquiries.</p>
        </div>
    </header>

    <section class="dashboard-panel">

        <form method="GET" class="filter-form">

            <input type="search"
                   name="search"
                   placeholder="Search name, email or company"
                   value="<?= e($search) ?>">

            <select name="status">
                <option value="">All statuses</option>

                <?php foreach (
                    ['new','contacted','qualified','converted','closed']
                    as $item
                ): ?>

                    <option value="<?= e($item) ?>"
                        <?= $status === $item ? 'selected' : '' ?>>
                        <?= e(ucfirst($item)) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button class="gold-button" type="submit">
                Apply Filters
            </button>

        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Client</th>
                        <th>Company</th>
                        <th>Service</th>
                        <th>Country</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($inquiries as $row): ?>
                    <tr>
                        <td>#<?= e($row['id']) ?></td>
                        <td>
                            <strong><?= e($row['name']) ?></strong><br>
                            <small><?= e($row['email']) ?></small>
                        </td>
                        <td><?= e($row['company'] ?: '—') ?></td>
                        <td><?= e($row['service']) ?></td>
                        <td><?= e($row['country']) ?></td>
                        <td>
                            <span class="status-badge <?= e($row['status']) ?>">
                                <?= e(ucfirst($row['status'])) ?>
                            </span>
                        </td>
                        <td><?= e(date('d M Y', strtotime($row['created_at']))) ?></td>
                        <td>
                            <a class="table-link"
                               href="inquiry-view.php?id=<?= (int) $row['id'] ?>">
                                View →
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$inquiries): ?>
                    <tr>
                        <td colspan="8">No matching inquiries found.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <p class="table-note">
            Showing up to 200 inquiries. Pagination will be added in a later stage.
        </p>

    </section>

</main>

</body>
</html>