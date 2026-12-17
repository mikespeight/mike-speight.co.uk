<?php

// Form security token generation

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

// Allow GET requests only
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    exit;
}

// Validate the originating form
$form_source = $_GET['form_source'] ?? '';

if (!in_array($form_source, ['contact', 'cv-download'], true)) {
    http_response_code(400);
    exit;
}

// Initialise the PHP session
session_start();

// Initialise form security storage
if (!isset($_SESSION['form_security'])) {
    $_SESSION['form_security'] = [];
}

// Remove expired security tokens
foreach ($_SESSION['form_security'] as $key => $data) {
    if (time() - $data['created'] > 3600) {
        unset($_SESSION['form_security'][$key]);
    }
}

// Generate a unique security token
$token = bin2hex(random_bytes(32));

// Store the token and server-side timestamp
$_SESSION['form_security'][$token] = [
    'created' => time(),
    'form_source' => $form_source
];

// Save and close the session
session_write_close();

// Return the security token
echo json_encode([
    'token' => $token
]);
