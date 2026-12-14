<?php

require_once __DIR__ . '/../models/Group.php';

class GroupController
{
    private Group $groupModel;

    public function __construct(PDO $db)
    {
        $this->groupModel = new Group($db);
    }

    // Listar todos los grupos
    public function index(): array
    {
        return $this->groupModel->getAll();
    }

    // Obtener un grupo por ID
    public function show(int $id): array|false
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de grupo inválido.');
        }

        return $this->groupModel->getById($id);
    }

    // Crear un grupo
    public function store(array $data): int
    {
        $validatedData = $this->validateData($data);

        return $this->groupModel->create($validatedData);
    }

    // Actualizar un grupo
    public function update(int $id, array $data): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de grupo inválido.');
        }

        $validatedData = $this->validateData($data);

        return $this->groupModel->update($id, $validatedData);
    }

    // Eliminar un grupo
    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de grupo inválido.');
        }

        return $this->groupModel->delete($id);
    }

    // Validar los datos del grupo
    private function validateData(array $data): array
    {
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            throw new InvalidArgumentException('El nombre del grupo es obligatorio.');
        }

        if (mb_strlen($name) > 60) {
            throw new InvalidArgumentException('El nombre no puede superar los 60 caracteres.');
        }

        $description = trim($data['description'] ?? '');

        if ($description === '') {
            $description = null;
        }

        if ($description !== null && mb_strlen($description) > 255) {
            throw new InvalidArgumentException('La descripción no puede superar los 255 caracteres.');
        }

        return [
            'name' => $name,
            'description' => $description
        ];
    }
}