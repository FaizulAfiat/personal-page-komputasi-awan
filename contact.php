<?php
require_once __DIR__ . '/identity.php';
require_once __DIR__ . '/app/lib/db.php';
require_once __DIR__ . '/app/lib/security.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    echo json_encode(['success' => false, 'errors' => ['Method not allowed']]);
    exit;
}

if (!qna_csrf_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'errors' => ['Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.']]);
    exit;
}

$name = trim((string)($_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$len = static fn(string $v): int => function_exists('mb_strlen') ? mb_strlen($v, 'UTF-8') : strlen($v);

$errors = [];
if ($name === '' || $len($name) > 100) {
    $errors[] = 'Name is required (max 100 characters).';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $len($email) > 254) {
    $errors[] = 'Please enter a valid email address.';
}
$msgLen = $len($message);
if ($msgLen < 10) {
    $errors[] = 'Message must be at least 10 characters.';
} elseif ($msgLen > 2000) {
    $errors[] = 'Message too long (max 2000 characters).';
}

if ($errors !== []) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

$savedToDb = false;
try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, message, created_at) VALUES (:name, :email, :message, CURRENT_TIMESTAMP)'
    );
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':message' => $message,
    ]);
    $savedToDb = true;
} catch (Throwable $e) {
    error_log('Contact form DB save skipped/failed: ' . $e->getMessage());
}

$to = defined('MEMBER_EMAIL') ? MEMBER_EMAIL : 'faizulafwork@gmail.com';
$subject = 'Portfolio Contact: ' . str_replace(["\r", "\n"], '', $name);
$body = "From: {$name} <{$email}>\n\n{$message}";
$host = preg_replace('/[^a-zA-Z0-9.\-]/', '', $_SERVER['HTTP_HOST'] ?? 'localhost') ?: 'localhost';
$headers = "From: noreply@{$host}\r\nReply-To: " . str_replace(["\r", "\n"], '', $email) . "\r\n";
$mailSent = @mail($to, $subject, $body, $headers);

echo json_encode([
    'success' => true,
    'saved' => $savedToDb,
    'emailed' => $mailSent,
    'message' => 'Pesan berhasil dikirim! Terima kasih telah menghubungi.',
]);
