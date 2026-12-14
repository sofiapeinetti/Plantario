<?php

require_once __DIR__ . '/response.php';

try {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../controllers/GroupController.php';

    $controller = new GroupController($pdo);

    $method = $_SERVER['REQUEST_METHOD'];
    $id = getRequestId();

    switch ($method) {

        // GET: listar o consultar un grupo
        case 'GET':

            if ($id !== null) {
                $group = $controller->show($id);

                if ($group === false) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'No se encontró el grupo.'
                    ], 404);
                }

                jsonResponse([
                    'success' => true,
                    'data' => $group
                ]);
            }

            jsonResponse([
                'success' => true,
                'data' => $controller->index()
            ]);

        // POST: crear un grupo
        case 'POST':

            $data = getJsonInput();
            $newId = $controller->store($data);

            jsonResponse([
                'success' => true,
                'message' => 'Grupo creado correctamente.',
                'id' => $newId
            ], 201);

        // PUT: actualizar un grupo
        case 'PUT':

            if ($id === null) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Debés proporcionar el ID del grupo.'
                ], 400);
            }

            if ($controller->show($id) === false) {
                jsonResponse([
                    'success' => false,
                    'message' => 'No se encontró el grupo.'
                ], 404);
            }

            $data = getJsonInput();
            $controller->update($id, $data);

            jsonResponse([
                'success' => true,
                'message' => 'Grupo actualizado correctamente.'
            ]);

        // DELETE: eliminar un grupo
        case 'DELETE':

            if ($id === null) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Debés proporcionar el ID del grupo.'
                ], 400);
            }

            if ($controller->show($id) === false) {
                jsonResponse([
                    'success' => false,
                    'message' => 'No se encontró el grupo.'
                ], 404);
            }

            $controller->destroy($id);

            jsonResponse([
                'success' => true,
                'message' => 'Grupo eliminado correctamente.'
            ]);

        default:
            methodNotAllowed(['GET', 'POST', 'PUT', 'DELETE']);
    }

} catch (InvalidArgumentException $e) {

    jsonResponse([
        'success' => false,
        'message' => $e->getMessage()
    ], 422);

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23000') {
        jsonResponse([
            'success' => false,
            'message' => 'No se puede completar la operación porque existen datos relacionados o duplicados.'
        ], 409);
    }

    jsonResponse([
        'success' => false,
        'message' => 'Error al acceder a la base de datos.'
    ], 500);

} catch (Throwable $e) {

    error_log($e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Ocurrió un error interno.'
    ], 500);
} 