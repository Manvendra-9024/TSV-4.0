<?php

require_once 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inquiries.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid security token. Please go back and try again.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['status'] ?? '';

$allowedStatuses = [
    'new', 'contacted', 'qualified', 'converted', 'closed'
];

if (
    !$id ||
    $id < 1 ||
    !in_array($status, $allowedStatuses, true)
) {
    http_response_code(400);
    exit('Invalid inquiry or status.');
}

$stmt = $pdo->prepare(
    "UPDATE inquiries SET status = ? WHERE id = ?"
);

$stmt->execute([$status, $id]);

header('Location: inquiry-view.php?id=' . $id . '&updated=1');
exit;