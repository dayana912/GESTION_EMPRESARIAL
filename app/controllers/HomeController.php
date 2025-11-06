<?php
class HomeController extends BaseController
{
    public function index()
    {
        $data = [
            'titulo' => 'Inicio - Sistema de Gestión Empresarial',
            'mostrarHero' => true
        ];
        $this->render('home/index', $data);
    }
}
