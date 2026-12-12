<?php

require_once 'includes/functions.php';
require_once 'config/database.php';

function redirectWithError(string $message): never {
    $_SESSION['inquiry_error'] = $message;
    header('Location: contact.php?status=error');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php');
    exit;
}

// CSRF validation
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    redirectWithError('Your session expired. Please try again.');
}

// Honeypot check
if (!empty($_POST['website'])) {
    header('Location: contact.php?status=success');
    exit;
}

// Basic session-based submission cooldown
$now = time();

if (
    isset($_SESSION['last_inquiry_at']) &&
    ($now - $_SESSION['last_inquiry_at']) < 15
) {
    redirectWithError('Please wait before submitting another inquiry.');
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$company = trim($_POST['company'] ?? '');
$country = trim($_POST['country'] ?? '');
$service = trim($_POST['service'] ?? '');
$message = trim($_POST['message'] ?? '');

$allowedServices = [
    'Software Development',
    'Web Development',
    'AI & Machine Learning',
    'Business Automation',
    'Digital Marketing',
    'Data Analytics',
    'Cybersecurity',
    'Creative Branding',
    'Other'
];

if (
    $name === '' ||
    strlen($name) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 150 ||
    $country === '' ||
    strlen($country) > 100 ||
    !in_array($service, $allowedServices, true) ||
    strlen($message) < 10 ||
    strlen($message) > 5000 ||
    strlen($company) > 150
) {
    redirectWithError('Please check your details and try again.');
}

try {
    $sql = "INSERT INTO inquiries
            (name, email, company, country, service, message)
            VALUES
            (:name, :email, :company, :country, :service, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':company' => $company !== '' ? $company : null,
        ':country' => $country,
        ':service' => $service,
        ':message' => $message
    ]);

    $_SESSION['last_inquiry_at'] = $now;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    header('Location: contact.php?status=success');
    exit;

} catch (PDOException $e) {

    error_log('Inquiry submission failed: ' . $e->getMessage());

    redirectWithError(
        'We could not submit your inquiry. Please try again later.'
    );
}
