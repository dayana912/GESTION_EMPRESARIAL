<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO usuarios (nombre, email, password, telefono, fecha_registro) 
                VALUES (:nombre, :email, :password, :telefono, NOW())";

        $params = [
            ':nombre' => $data['nombre'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
            ':telefono' => $data['telefono'] ?? null
        ];

        return $this->db->query($sql, $params);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        return $this->db->fetchOne($sql, [':email' => $email]);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        return $this->db->fetchOne($sql, [':id' => $id]);
    }

    public function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public function update($id, $data)
    {
        $sql = "UPDATE usuarios SET nombre = :nombre, telefono = :telefono 
                WHERE id = :id";

        $params = [
            ':nombre' => $data['nombre'],
            ':telefono' => $data['telefono'] ?? null,
            ':id' => $id
        ];

        return $this->db->query($sql, $params);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        return $this->db->query($sql, [':id' => $id]);
    }

    public function listAll()
    {
        $sql = "SELECT * FROM usuarios ORDER BY fecha_registro DESC";
        return $this->db->fetchAll($sql);
    }
}
