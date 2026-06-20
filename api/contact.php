<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$token = trim($_POST['csrf_token'] ?? '');
if (!csrf_verify($token)) {
    json_response(['success' => false, 'message' => 'Security validation failed. Please refresh and try again.'], 403);
}

if (!rate_limit_check('contact', 3, 300)) {
    json_response(['success' => false, 'message' => 'Too many submissions. Please wait a few minutes and try again.'], 429);
}

$full_name = trim($_POST['full_name'] ?? $_POST['name'] ?? '');
$email     = trim($_POST['email'] ?? '');
$phone     = trim($_POST['phone'] ?? '');
$subject   = trim($_POST['subject'] ?? '');
$message   = trim($_POST['message'] ?? '');

$errors = [];
if (empty($full_name))                                          $errors[] = 'Full name is required.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if (empty($subject))                                            $errors[] = 'Subject is required.';
if (empty($message) || strlen($message) < 10)                  $errors[] = 'Message must be at least 10 characters.';
if (strlen($message) > 5000)                                    $errors[] = 'Message too long.';

if ($errors) {
    json_response(['success' => false, 'message' => implode(' ', $errors)], 422);
}

try {
    $pdo = getDB();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (full_name, email, phone, subject, message)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $full_name,
        strtolower($email),
        $phone,
        $subject,
        $message,
    ]);

    rate_limit_record('contact');
    json_response(['success' => true, 'message' => 'Message sent successfully!']);
} catch (PDOException $e) {
    json_response(['success' => false, 'message' => 'Failed to send message. Please try again.'], 500);
}
