<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol'])) {
    http_response_code(401);
    echo json_encode(["error" => "No autenticado"]);
    exit;
}

echo json_encode([
    'usuario' => $_SESSION['usuario'],
    'rol' => $_SESSION['rol'],
]);
exit;
?>
