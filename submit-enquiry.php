<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/schema.php';

$input = $_POST;
if (empty($input)) {
    $rawBody = file_get_contents('php://input');
    $decoded = $rawBody ? json_decode($rawBody, true) : null;
    if (is_array($decoded)) {
        $input = $decoded;
    }
}

$clean = static function ($key, $maxLen = 255) use ($input): string {
    $val = isset($input[$key]) ? trim((string) $input[$key]) : '';
    if (function_exists('mb_substr')) {
        return mb_substr($val, 0, $maxLen, 'UTF-8');
    }
    return substr($val, 0, $maxLen);
};

$name        = $clean('name', 150);
$email       = $clean('email', 190);
$phone       = $clean('phone', 40);
$service     = $clean('service', 150);
$websiteType = $clean('website_type', 150);
$budget      = $clean('budget', 100);
$message     = $clean('message', 5000);
$sourceForm  = $clean('source_form', 50) ?: 'main';
$pageUrl     = $clean('page_url', 255);

if ($name === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Name is required.']);
    exit;
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

if ($phone !== '') {
    $digits = preg_replace('/\D+/', '', $phone);
    $len = strlen($digits);
    if ($len < 7 || $len > 15) {
        http_response_code(422);
        echo json_encode(['ok' => false, 'message' => 'Please enter a valid phone number (7-15 digits).']);
        exit;
    }
}

try {
    $pdo = getDbConnection();
    ensureCmsSchema($pdo);

    // Prevent accidental double insertion on rapid clicks / double submit
    $dupStmt = $pdo->prepare(
        'SELECT `id` FROM `enquiries`
         WHERE `email` = :email
           AND `source_form` = :source_form
           AND COALESCE(`message`, \'\') = :message
           AND `created_at` >= DATE_SUB(NOW(), INTERVAL 30 SECOND)
         ORDER BY `id` DESC
         LIMIT 1'
    );
    $dupStmt->execute([
        ':email'       => $email,
        ':source_form' => $sourceForm,
        ':message'     => $message,
    ]);
    $existingId = $dupStmt->fetchColumn();
    if ($existingId) {
        http_response_code(200);
        echo json_encode([
            'ok'        => true,
            'duplicate' => true,
            'id'        => (int) $existingId,
            'message'   => 'Your enquiry has already been received. Ritwik’s team will get back to you shortly.',
        ]);
        exit;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO `enquiries`
            (`name`, `email`, `phone`, `service`, `website_type`, `budget`, `message`, `source_form`, `page_url`)
         VALUES
            (:name, :email, :phone, :service, :website_type, :budget, :message, :source_form, :page_url)'
    );

    $stmt->execute([
        ':name'         => $name,
        ':email'        => $email,
        ':phone'        => $phone !== '' ? $phone : null,
        ':service'      => $service !== '' ? $service : null,
        ':website_type' => $websiteType !== '' ? $websiteType : null,
        ':budget'       => $budget !== '' ? $budget : null,
        ':message'      => $message !== '' ? $message : null,
        ':source_form'  => $sourceForm,
        ':page_url'     => $pageUrl !== '' ? $pageUrl : null,
    ]);

    http_response_code(201);
    echo json_encode([
        'ok'      => true,
        'id'      => (int) $pdo->lastInsertId(),
        'message' => 'Your enquiry has been submitted successfully.',
    ]);
} catch (Throwable $e) {
    error_log('[submit-enquiry] ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok'      => false,
        'message' => 'Unable to save your enquiry right now. Please try again in a moment.',
    ]);
}
