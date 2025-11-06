<?php
class Contact
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function create($data)
    {
        $sql = "INSERT INTO contactos (nombre, email, telefono, mensaje, fecha_envio) 
                VALUES (:nombre, :email, :telefono, :mensaje, NOW())";

        $params = [
            ':nombre' => $data['nombre'],
            ':email' => $data['email'],
            ':telefono' => $data['telefono'] ?? null,
            ':mensaje' => $data['mensaje']
        ];

        return $this->db->query($sql, $params);
    }

    public function listAll()
    {
        $sql = "SELECT * FROM contactos ORDER BY fecha_envio DESC";
        return $this->db->fetchAll($sql);
    }
}
