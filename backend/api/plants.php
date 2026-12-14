<?php

## Este endpoint manejará las cinco operaciones de plantas.

## response.php queda fuera porque necesitamos tener disponibles las funciones de respuesta JSON para manejar los errores del propio bloque try.
require_once __DIR__ . '/response.php';
##require_once __DIR__ . '/../config/database.php';
##require_once __DIR__ . '/../controllers/PlantController.php';

try {
    require_once __DIR__ . '/../config/database.php';
    require_once __DIR__ . '/../controllers/PlantController.php';
    
    $controller = new PlantController($pdo);

    $method = $_SERVER['REQUEST_METHOD'];
    $id = getRequestId();

    switch ($method) {

        // GET: listar o consultar una planta
        case 'GET':

            if ($id !== null) {
                $plant = $controller->show($id);

                if ($plant === false) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'No se encontró la planta.'
                    ], 404);
                }

                jsonResponse([
                    'success' => true,
                    'data' => $plant
                ]);
            }

            jsonResponse([
                'success' => true,
                'data' => $controller->index()
            ]);

        // POST: crear una planta
        case 'POST':

            $data = getJsonInput();
            $newId = $controller->store($data);

            jsonResponse([
                'success' => true,
                'message' => 'Planta creada correctamente.',
                'id' => $newId
            ], 201);

        // PUT: actualizar una planta
        case 'PUT':

            if ($id === null) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Debés proporcionar el ID de la planta.'
                ], 400);
            }

            if ($controller->show($id) === false) {
                jsonResponse([
                    'success' => false,
                    'message' => 'No se encontró la planta.'
                ], 404);
            }

            $data = getJsonInput();
            $controller->update($id, $data);

            jsonResponse([
                'success' => true,
                'message' => 'Planta actualizada correctamente.'
            ]);

        // DELETE: eliminar una planta
        case 'DELETE':

            if ($id === null) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Debés proporcionar el ID de la planta.'
                ], 400);
            }

            if ($controller->show($id) === false) {
                jsonResponse([
                    'success' => false,
                    'message' => 'No se encontró la planta.'
                ], 404);
            }

            $controller->destroy($id);

            jsonResponse([
                'success' => true,
                'message' => 'Planta eliminada correctamente.'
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
            'message' => 'La operación entra en conflicto con datos existentes.'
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