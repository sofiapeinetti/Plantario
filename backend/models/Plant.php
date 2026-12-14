
<?php

class Plant
{
    private PDO $db;

    ## __construct(PDO $db): recibe la conexión existente, sin abrir otra.
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todas las plantas
    public function getAll(): array
    {
        $sql = "
            SELECT
                p.*,
                g.name AS group_name
            FROM plants p
            LEFT JOIN plant_groups g ON p.group_id = g.id
            ORDER BY p.name ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Obtener una planta por su ID
    public function getById(int $id): array|false
    {
        $sql = "
            SELECT
                p.*,
                g.name AS group_name
            FROM plants p
            LEFT JOIN plant_groups g ON p.group_id = g.id
            WHERE p.id = :id
        ";

        ## prepare() y execute(): ejecutan consultas parametrizadas para evitar inyecciones SQL.
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Crear una planta
    public function create(array $data): int
    {
        $sql = "
            INSERT INTO plants (
                name,
                scientific_name,
                description,
                group_id,
                status,
                light,
                water,
                nutrients,
                watering_frequency,
                last_watered
            ) VALUES (
                :name,
                :scientific_name,
                :description,
                :group_id,
                :status,
                :light,
                :water,
                :nutrients,
                :watering_frequency,
                :last_watered
            )
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    // Actualizar una planta
    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;

        $sql = "
            UPDATE plants SET
                name = :name,
                scientific_name = :scientific_name,
                description = :description,
                group_id = :group_id,
                status = :status,
                light = :light,
                water = :water,
                nutrients = :nutrients,
                watering_frequency = :watering_frequency,
                last_watered = :last_watered
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($data);
    }

    // Eliminar una planta
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM plants WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
