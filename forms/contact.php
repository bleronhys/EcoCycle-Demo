<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method not allowed';
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    http_response_code(422);
    echo 'Please provide a valid name, email, and message.';
    exit;
}

// Portfolio demo endpoint: validates the submission and returns the response
// expected by the BootstrapMade ajax validator without requiring paid mail code.
echo 'OK';
?>
