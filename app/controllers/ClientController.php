<?php
class ClientController extends BaseController
{
    private $clientModel;
    private $companyModel;

    public function __construct()
    {
        $this->requireLogin();
        $this->clientModel = new Client();
        $this->companyModel = new Company();
    }

    public function listAll()
    {
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);
        $clients = $this->clientModel->listAll();

        $userClients = [];
        $companyIds = array_column($companies, 'id');
        foreach ($clients as $client) {
            if (in_array($client['empresa_id'], $companyIds)) {
                $userClients[] = $client;
            }
        }

        $data = [
            'titulo' => 'Lista de Clientes',
            'clientes' => $userClients,
            'empresas' => $companies
        ];
        $this->render('client/listar', $data);
    }

    public function create()
    {
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);

        $data = [
            'titulo' => 'Nuevo Cliente',
            'empresas' => $companies
        ];
        $this->render('client/crear', $data);
    }

    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/clientes/crear');
        }

        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'empresa_id' => $_POST['empresa_id'] ?? 0
        ];

        if (empty($data['nombre']) || empty($data['email']) || empty($data['empresa_id'])) {
            $_SESSION['error'] = 'Los campos nombre, email y empresa son obligatorios';
            $this->redirect('/clientes/crear');
        }

        try {
            $this->clientModel->create($data);
            $_SESSION['success'] = 'Cliente creado exitosamente';
            $this->redirect('/clientes');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al crear cliente: ' . $e->getMessage();
            $this->redirect('/clientes/crear');
        }
    }

    public function edit()
    {
        $id = $_GET['id'] ?? 0;
        $client = $this->clientModel->findById($id);
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);

        $companyIds = array_column($companies, 'id');
        if (!$client || !in_array($client['empresa_id'], $companyIds)) {
            $_SESSION['error'] = 'Cliente no encontrado';
            $this->redirect('/clientes');
        }

        $data = [
            'titulo' => 'Editar Cliente',
            'cliente' => $client,
            'empresas' => $companies
        ];
        $this->render('client/editar', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/clientes');
        }

        $id = $_POST['id'] ?? 0;
        $client = $this->clientModel->findById($id);
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);
        $companyIds = array_column($companies, 'id');

        if (!$client || !in_array($client['empresa_id'], $companyIds)) {
            $_SESSION['error'] = 'Cliente no encontrado';
            $this->redirect('/clientes');
        }

        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'email' => $_POST['email'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'empresa_id' => $_POST['empresa_id'] ?? 0
        ];

        if (empty($data['nombre']) || empty($data['email']) || empty($data['empresa_id'])) {
            $_SESSION['error'] = 'Los campos nombre, email y empresa son obligatorios';
            $this->redirect('/clientes/editar?id=' . $id);
        }

        try {
            $this->clientModel->update($id, $data);
            $_SESSION['success'] = 'Cliente actualizado exitosamente';
            $this->redirect('/clientes');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar cliente: ' . $e->getMessage();
            $this->redirect('/clientes/editar?id=' . $id);
        }
    }

    public function delete()
    {
        $id = $_GET['id'] ?? 0;
        $client = $this->clientModel->findById($id);
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);
        $companyIds = array_column($companies, 'id');

        if (!$client || !in_array($client['empresa_id'], $companyIds)) {
            $_SESSION['error'] = 'Cliente no encontrado';
            $this->redirect('/clientes');
        }

        try {
            $this->clientModel->delete($id);
            $_SESSION['success'] = 'Cliente eliminado exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al eliminar cliente: ' . $e->getMessage();
        }

        $this->redirect('/clientes');
    }
}
