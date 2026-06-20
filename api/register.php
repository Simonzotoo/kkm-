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

if (!rate_limit_check('register', 3, 300)) {
    json_response(['success' => false, 'message' => 'Too many submissions. Please wait a few minutes and try again.'], 429);
}

$full_name      = trim($_POST['full_name'] ?? '');
$phone_number   = trim($_POST['phone_number'] ?? '');
$email          = trim($_POST['email'] ?? '');
$location       = trim($_POST['location'] ?? '');
$will_attend    = trim($_POST['will_attend'] ?? '');
$referral       = trim($_POST['referral_source'] ?? '');

// Validate
$errors = [];
if (empty($full_name) || strlen($full_name) < 2)         $errors[] = 'Full name is required.';
if (empty($phone_number))                                  $errors[] = 'Phone number is required.';
if (!preg_match('/^[\+\d\s\-\(\)]{7,20}$/', $phone_number)) $errors[] = 'Invalid phone number format.';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email address is required.';
if (empty($location))                                      $errors[] = 'Location is required.';
if (!in_array($will_attend, ['yes', 'no']))                $errors[] = 'Please indicate if you will attend.';
$valid_referrals = ['facebook','instagram','tiktok','whatsapp','friend','church','event_flyer','other'];
if (!in_array($referral, $valid_referrals))                $errors[] = 'Please select how you heard about us.';

if ($errors) {
    json_response(['success' => false, 'message' => implode(' ', $errors)], 422);
}

try {
    $pdo = getDB();

    // Check for duplicate email
    $check = $pdo->prepare('SELECT id FROM attendees WHERE email = ?');
    $check->execute([$email]);
    if ($check->fetch()) {
        json_response(['success' => false, 'message' => 'This email address is already registered.'], 409);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO attendees (full_name, phone_number, email, location, will_attend, referral_source)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $full_name,
        $phone_number,
        strtolower($email),
        $location,
        $will_attend,
        $referral,
    ]);

    rate_limit_record('register');
    json_response(['success' => true, 'message' => 'Registration successful!']);
} catch (PDOException $e) {
    json_response(['success' => false, 'message' => 'Registration failed. Please try again later.'], 500);
}
