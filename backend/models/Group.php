
<?php

class Group
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Obtener todos los grupos
    public function getAll(): array
    {
        $sql = "
            SELECT
                g.*,
                COUNT(p.id) AS plant_count
            FROM plant_groups g
            LEFT JOIN plants p ON g.id = p.group_id
            GROUP BY g.id
            ORDER BY g.name ASC
        ";

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    // Obtener un grupo por ID
    public function getById(int $id): array|false
    {
        $sql = "
            SELECT *
            FROM plant_groups
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Crear un grupo
    public function create(array $data): int
    {
        $sql = "
            INSERT INTO plant_groups (name, description)
            VALUES (:name, :description)
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($data);

        return (int) $this->db->lastInsertId();
    }

    // Actualizar un grupo
    public function update(int $id, array $data): bool
    {
        $data['id'] = $id;

        $sql = "
            UPDATE plant_groups
            SET name = :name,
                description = :description
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // Eliminar un grupo
    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM plant_groups
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
 