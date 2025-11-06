<?php
class UserController extends BaseController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function registro()
    {
        $data = [
            'titulo' => 'Registro de Usuario'
        ];
        $this->render('user/registro', $data);
    }

    public function processRegistration()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/registro');
        }

        $name = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $phone = $_POST['telefono'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Todos los campos obligatorios deben ser completados';
            $this->redirect('/registro');
        }

        $existingUser = $this->userModel->findByEmail($email);
        if ($existingUser) {
            $_SESSION['error'] = 'El email ya está registrado';
            $this->redirect('/registro');
        }

        try {
            $this->userModel->create([
                'nombre' => $name,
                'email' => $email,
                'password' => $password,
                'telefono' => $phone
            ]);

            $_SESSION['success'] = 'Usuario registrado exitosamente. Puede iniciar sesión.';
            $this->redirect('/login');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al registrar usuario: ' . $e->getMessage();
            $this->redirect('/registro');
        }
    }

    public function login()
    {
        $data = [
            'titulo' => 'Iniciar Sesión'
        ];
        $this->render('user/login', $data);
    }

    public function processLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/login');
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Email y contraseña son requeridos';
            $this->redirect('/login');
        }

        $user = $this->userModel->findByEmail($email);

        if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['usuario_email'] = $user['email'];
            $_SESSION['success'] = 'Bienvenido, ' . $user['nombre'];
            $this->redirect('/dashboard');
        } else {
            $_SESSION['error'] = 'Email o contraseña incorrectos';
            $this->redirect('/login');
        }
    }

    public function logout()
    {
        session_destroy();
        $_SESSION['success'] = 'Sesión cerrada exitosamente';
        $this->redirect('/');
    }
}
