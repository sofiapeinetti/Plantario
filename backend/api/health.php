<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {
    $stmt = $pdo->query('SELECT DATABASE() AS database_name');
    $result = $stmt->fetch();

    echo json_encode([
        'success' => true,
        'message' => 'Conexión establecida correctamente',
        'database' => $result['database_name']
    ]);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Error al verificar la conexión'
    ]);
}