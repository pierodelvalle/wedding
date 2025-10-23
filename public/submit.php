<?php
// Variables
$GOOGLE_APPS_SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbzMQj4ZOCzSDOM45W28HnWNsfn0TgR4eofkIj_JaGU7iTMc6EVlE7pOJyvYAJhM3teE/exec';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0); // handle preflight requests
}

// Sanitize input
$data = [
    'firstName' => filter_var($_POST['firstName'] ?? '', FILTER_SANITIZE_STRING),
    'lastName' => filter_var($_POST['lastName'] ?? '', FILTER_SANITIZE_STRING),
    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
    'attending' => $_POST['attending'],
    'mealSelection' => $_POST['mealSelection'],
    'restrictionSelection' => $_POST['restrictionSelection'],
    'restrictionOtherField' => filter_var($_POST['restrictionOtherField'] ?? '', FILTER_SANITIZE_STRING),
];

// Opciones para request de Google Sheets
$options = [
    'http' => [
        'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
        'method'  => 'POST',
        'content' => http_build_query($data)
    ]
];

// Enviar formulario
header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

try {
    $context = stream_context_create($options);
    $googleResponse = file_get_contents($GOOGLE_APPS_SCRIPT_URL, false, $context);

    if ($googleResponse === false) {
        throw new Exception("GOOGLE_SHEET_ERROR");
    }

    echo json_encode([
        'status' => 'success',
        'attending' => $data['attending'] == 'yes',
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
    ]);
}