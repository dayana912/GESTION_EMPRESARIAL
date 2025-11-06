<?php
class Client
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO clientes (nombre, email, telefono, direccion, empresa_id, 
                fecha_registro) 
                VALUES (:nombre, :email, :telefono, :direccion, :empresa_id, NOW())";

        $params = [
            ':nombre' => $data['nombre'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'],
            ':direccion' => $data['direccion'] ?? '',
            ':empresa_id' => $data['empresa_id']
        ];

        return $this->db->query($sql, $params);
    }

    public function listAll($companyId = null)
    {
        if ($companyId) {
            $sql = "SELECT c.*, e.nombre as empresa_nombre 
                    FROM clientes c 
                    LEFT JOIN empresas e ON c.empresa_id = e.id 
                    WHERE c.empresa_id = :empresa_id 
                    ORDER BY c.fecha_registro DESC";
            return $this->db->fetchAll($sql, [':empresa_id' => $companyId]);
        } else {
            $sql = "SELECT c.*, e.nombre as empresa_nombre 
                    FROM clientes c 
                    LEFT JOIN empresas e ON c.empresa_id = e.id 
                    ORDER BY c.fecha_registro DESC";
            return $this->db->fetchAll($sql);
        }
    }

    public function findById($id)
    {
        $sql = "SELECT c.*, e.nombre as empresa_nombre 
                FROM clientes c 
                LEFT JOIN empresas e ON c.empresa_id = e.id 
                WHERE c.id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE clientes SET nombre = :nombre, email = :email, 
                telefono = :telefono, direccion = :direccion, empresa_id = :empresa_id 
                WHERE id = :id";

        $params = [
            ':nombre' => $data['nombre'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'],
            ':direccion' => $data['direccion'] ?? '',
            ':empresa_id' => $data['empresa_id'],
            ':id' => $id
        ];

        return $this->db->query($sql, $params);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM clientes WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    public function countByCompany($companyId)
    {
        $sql = "SELECT COUNT(*) as total FROM clientes WHERE empresa_id = :empresa_id";
        $result = $this->db->fetchOne($sql, [':empresa_id' => $companyId]);
        return $result['total'] ?? 0;
    }
}
