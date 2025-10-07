<?php
// Variables
$GOOGLE_APPS_SCRIPT_URL = 'https://script.google.com/macros/s/AKfycbzMQj4ZOCzSDOM45W28HnWNsfn0TgR4eofkIj_JaGU7iTMc6EVlE7pOJyvYAJhM3teE/exec';

// Sanitize input
$data = [
    'firstName' => filter_var($_POST['firstName'] ?? '', FILTER_SANITIZE_STRING),
    'lastName' => filter_var($_POST['lastName'] ?? '', FILTER_SANITIZE_STRING),
    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
    'attending' => $_POST['attending'],
    'mealSelection' => $_POST['mealSelection'],
    'restrictionSelection' => $_POST['restrictionSelection'],
    'restrictionsOtherField' => filter_var($_POST['restrictionsOtherField'] ?? '', FILTER_SANITIZE_STRING),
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

try {
    $context = stream_context_create($options);
    $googleResponse = file_get_contents($GOOGLE_APPS_SCRIPT_URL, false, $context);

    if ($googleResponse === false) {
        throw new Exception("No se pudo guardar la información. Inténtalo nuevamente.");
    }

    echo json_encode([
        'status' => 'success',
        'message' => 'Formulario enviado correctamente.'
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage() ?: 'Ocurrió un error. Por favor, inténtalo más tarde.'
    ]);
}