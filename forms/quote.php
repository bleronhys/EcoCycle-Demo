<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$requiredFields = ['name', 'email', 'phone', 'message'];
foreach ($requiredFields as $field) {
    if (trim($_POST[$field] ?? '') === '') {
        http_response_code(422);
        echo 'Please complete all required fields.';
        exit;
    }
}

if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo 'Please provide a valid email address.';
    exit;
}

echo 'OK';
?>
