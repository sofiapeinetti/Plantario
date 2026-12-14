<?php

## Este archivo centraliza las respuestas JSON, la lectura de datos y la obtención de IDs.

header('Content-Type: application/json; charset=utf-8');

function jsonResponse(
    array $data,
    int $statusCode = 200
): never {
    http_response_code($statusCode);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

function getJsonInput(): array
{
    $rawInput = file_get_contents('php://input');

    $data = json_decode($rawInput, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        jsonResponse([
            'success' => false,
            'message' => 'El cuerpo de la solicitud no contiene un JSON válido.'
        ], 400);
    }

    return $data;
}

function getRequestId(): ?int
{
    if (!isset($_GET['id'])) {
        return null;
    }

    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        jsonResponse([
            'success' => false,
            'message' => 'El ID proporcionado no es válido.'
        ], 400);
    }

    return $id;
}

function methodNotAllowed(array $allowedMethods): never
{
    header('Allow: ' . implode(', ', $allowedMethods));

    jsonResponse([
        'success' => false,
        'message' => 'Método HTTP no permitido.'
    ], 405);
}