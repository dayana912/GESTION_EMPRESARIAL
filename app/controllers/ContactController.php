<?php
class ContactController extends BaseController
{
    private $contactModel;

    public function __construct()
    {
        $this->contactModel = new Contact();
    }

    public function index()
    {
        $data = [
            'titulo' => 'Contacto'
        ];
        $this->render('contact/index', $data);
    }

    public function send()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/contacto');
        }

        $name = $_POST['nombre'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['telefono'] ?? '';
        $message = $_POST['mensaje'] ?? '';

        if (empty($name) || empty($email) || empty($message)) {
            $_SESSION['error'] = 'Los campos nombre, email y mensaje son obligatorios';
            $this->redirect('/contacto');
        }

        try {
            $this->contactModel->create([
                'nombre' => $name,
                'email' => $email,
                'telefono' => $phone,
                'mensaje' => $message
            ]);

            $_SESSION['success'] = 'Mensaje enviado exitosamente. Nos pondremos en contacto pronto.';
            $this->redirect('/contacto');
        } catch (Exception $e) {
            $_SESSION['error'] = 'Error al enviar mensaje: ' . $e->getMessage();
            $this->redirect('/contacto');
        }
    }
}
