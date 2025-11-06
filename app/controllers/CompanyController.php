<?php
class CompanyController extends BaseController {
    private $companyModel;

    public function __construct() {
        $this->requireLogin();
        $this->companyModel = new Company();
    }

    public function dashboard() {
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);
        $totalCompanies = count($companies);

        $data = [
            'titulo' => 'Dashboard',
            'empresas' => $companies,
            'totalEmpresas' => $totalCompanies
        ];
        $this->render('company/dashboard', $data);
    }

    public function listAll() {
        $userId = $_SESSION['usuario_id'];
        $companies = $this->companyModel->listAll($userId);

        $data = [
            'titulo' => 'Lista de Empresas',
            'empresas' => $companies
        ];
        $this->render('company/listar', $data);
    }

    public function create() {
        $data = [
            'titulo' => 'Nueva Empresa'
        ];
        $this->render('company/crear', $data);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/empresas/crear');
        }

        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'ruc' => $_POST['ruc'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'email' => $_POST['email'] ?? '',
            'sector' => $_POST['sector'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? '',
            'usuario_id' => $_SESSION['usuario_id']
        ];

        if (empty($data['nombre']) || empty($data['ruc']) || empty($data['email'])) {
            $_SESSION['error'] = 'Los campos nombre, RUC y email son obligatorios';
            $this->redirect('/empresas/crear');
        }

        try {
            $this->companyModel->create($data);
            $_SESSION['success'] = 'Empresa creada exitosamente';
            $this->redirect('/empresas');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al crear empresa: ' . $e->getMessage();
            $this->redirect('/empresas/crear');
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? 0;
        $company = $this->companyModel->findById($id);

        if (!$company || $company['usuario_id'] != $_SESSION['usuario_id']) {
            $_SESSION['error'] = 'Empresa no encontrada';
            $this->redirect('/empresas');
        }

        $data = [
            'titulo' => 'Editar Empresa',
            'empresa' => $company
        ];
        $this->render('company/editar', $data);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/empresas');
        }

        $id = $_POST['id'] ?? 0;
        $company = $this->companyModel->findById($id);

        if (!$company || $company['usuario_id'] != $_SESSION['usuario_id']) {
            $_SESSION['error'] = 'Empresa no encontrada';
            $this->redirect('/empresas');
        }

        $data = [
            'nombre' => $_POST['nombre'] ?? '',
            'ruc' => $_POST['ruc'] ?? '',
            'direccion' => $_POST['direccion'] ?? '',
            'telefono' => $_POST['telefono'] ?? '',
            'email' => $_POST['email'] ?? '',
            'sector' => $_POST['sector'] ?? '',
            'descripcion' => $_POST['descripcion'] ?? ''
        ];

        if (empty($data['nombre']) || empty($data['ruc']) || empty($data['email'])) {
            $_SESSION['error'] = 'Los campos nombre, RUC y email son obligatorios';
            $this->redirect('/empresas/editar?id=' . $id);
        }

        try {
            $this->companyModel->update($id, $data);
            $_SESSION['success'] = 'Empresa actualizada exitosamente';
            $this->redirect('/empresas');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al actualizar empresa: ' . $e->getMessage();
            $this->redirect('/empresas/editar?id=' . $id);
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? 0;
        $company = $this->companyModel->findById($id);

        if (!$company || $company['usuario_id'] != $_SESSION['usuario_id']) {
            $_SESSION['error'] = 'Empresa no encontrada';
            $this->redirect('/empresas');
        }

        try {
            $this->companyModel->delete($id);
            $_SESSION['success'] = 'Empresa eliminada exitosamente';
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al eliminar empresa: ' . $e->getMessage();
        }

        $this->redirect('/empresas');
    }
}
