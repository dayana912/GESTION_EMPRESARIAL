<?php
class Company
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO empresas (nombre, ruc, direccion, telefono, email, 
                sector, descripcion, usuario_id, fecha_creacion) 
                VALUES (:nombre, :ruc, :direccion, :telefono, :email, :sector, 
                :descripcion, :usuario_id, NOW())";

        $params = [
            ':nombre' => $data['nombre'],
            ':ruc' => $data['ruc'],
            ':direccion' => $data['direccion'],
            ':telefono' => $data['telefono'],
            ':email' => $data['email'],
            ':sector' => $data['sector'],
            ':descripcion' => $data['descripcion'] ?? '',
            ':usuario_id' => $data['usuario_id']
        ];

        return $this->db->query($sql, $params);
    }

    public function listAll($userId = null)
    {
        if ($userId) {
            $sql = "SELECT * FROM empresas WHERE usuario_id = :usuario_id ORDER BY fecha_creacion DESC";
            return $this->db->fetchAll($sql, [':usuario_id' => $userId]);
        } else {
            $sql = "SELECT e.*, u.nombre as usuario_nombre 
                    FROM empresas e 
                    LEFT JOIN usuarios u ON e.usuario_id = u.id 
                    ORDER BY e.fecha_creacion DESC";
            return $this->db->fetchAll($sql);
        }
    }

    public function findById($id)
    {
        $sql = "SELECT e.*, u.nombre as usuario_nombre 
                FROM empresas e 
                LEFT JOIN usuarios u ON e.usuario_id = u.id 
                WHERE e.id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE empresas SET nombre = :nombre, ruc = :ruc, direccion = :direccion, 
                telefono = :telefono, email = :email, sector = :sector, 
                descripcion = :descripcion 
                WHERE id = :id";

        $params = [
            ':nombre' => $data['nombre'],
            ':ruc' => $data['ruc'],
            ':direccion' => $data['direccion'],
            ':telefono' => $data['telefono'],
            ':email' => $data['email'],
            ':sector' => $data['sector'],
            ':descripcion' => $data['descripcion'] ?? '',
            ':id' => $id
        ];

        return $this->db->query($sql, $params);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM empresas WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    public function countByUser($userId)
    {
        $sql = "SELECT COUNT(*) as total FROM empresas WHERE usuario_id = :usuario_id";
        $result = $this->db->fetchOne($sql, [':usuario_id' => $userId]);
        return $result['total'] ?? 0;
    }
}
