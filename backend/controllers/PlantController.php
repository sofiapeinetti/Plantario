<?php

require_once __DIR__ . '/../models/Plant.php';

class PlantController
{
    private Plant $plantModel;

    public function __construct(PDO $db)
    {
        $this->plantModel = new Plant($db);
    }

    // Listar todas las plantas
    public function index(): array
    {
        return $this->plantModel->getAll();
    }

    // Obtener una planta
    public function show(int $id): array|false
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de planta inválido.');
        }

        return $this->plantModel->getById($id);
    }

    // Crear una planta
    public function store(array $data): int
    {
        $validatedData = $this->validateData($data);

        return $this->plantModel->create($validatedData);
    }

    // Actualizar una planta
    public function update(int $id, array $data): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de planta inválido.');
        }

        $validatedData = $this->validateData($data);

        return $this->plantModel->update($id, $validatedData);
    }

    // Eliminar una planta
    public function destroy(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de planta inválido.');
        }

        return $this->plantModel->delete($id);
    }

    // Validar y normalizar los datos recibidos
    private function validateData(array $data): array
    {
        $name = trim($data['name'] ?? '');

        if ($name === '') {
            throw new InvalidArgumentException('El nombre de la planta es obligatorio.');
        }

        if (mb_strlen($name) > 100) {
            throw new InvalidArgumentException('El nombre no puede superar los 100 caracteres.');
        }

        $status = $data['status'] ?? 'owned';

        if (!in_array($status, ['owned', 'wishlist'], true)) {
            throw new InvalidArgumentException('El estado de la planta no es válido.');
        }

        $scientificName = $this->optionalString($data, 'scientific_name', 150);
        $description = $this->optionalString($data, 'description');
        $light = $this->optionalString($data, 'light', 50);
        $water = $this->optionalString($data, 'water', 50);
        $nutrients = $this->optionalString($data, 'nutrients');

        $groupId = $data['group_id'] ?? null;

        if ($groupId === '') {
            $groupId = null;
        }

        if ($groupId !== null) {
            if (filter_var($groupId, FILTER_VALIDATE_INT) === false || (int) $groupId <= 0) {
                throw new InvalidArgumentException('El grupo seleccionado no es válido.');
            }

            $groupId = (int) $groupId;
        }

        $frequency = $data['watering_frequency'] ?? null;

        if ($frequency === '') {
            $frequency = null;
        }

        if ($frequency !== null) {
            if (
                filter_var($frequency, FILTER_VALIDATE_INT) === false ||
                (int) $frequency < 1
            ) {
                throw new InvalidArgumentException('La frecuencia de riego debe ser un número entero mayor que cero.');
            }

            $frequency = (int) $frequency;
        }

        $lastWatered = $data['last_watered'] ?? null;

        if ($lastWatered === '') {
            $lastWatered = null;
        }

        if ($lastWatered !== null) {
            $date = DateTime::createFromFormat('!Y-m-d', $lastWatered);

            if (!$date || $date->format('Y-m-d') !== $lastWatered) {
                throw new InvalidArgumentException('La fecha del último riego no es válida. Usá el formato AAAA-MM-DD.');
            }
        }

        // Las plantas deseadas no necesitan información de riego.
        if ($status === 'wishlist') {
            $frequency = null;
            $lastWatered = null;
        }

        return [
            'name' => $name,
            'scientific_name' => $scientificName,
            'description' => $description,
            'group_id' => $groupId,
            'status' => $status,
            'light' => $light,
            'water' => $water,
            'nutrients' => $nutrients,
            'watering_frequency' => $frequency,
            'last_watered' => $lastWatered
        ];
    }

    // Convertir cadenas vacías en NULL y controlar su longitud.
    private function optionalString(
        array $data,
        string $field,
        ?int $maxLength = null
    ): ?string {
        $value = trim($data[$field] ?? '');

        if ($value === '') {
            return null;
        }

        if ($maxLength !== null && mb_strlen($value) > $maxLength) {
            throw new InvalidArgumentException(
                "El campo {$field} supera la longitud permitida."
            );
        }

        return $value;
    }
} 