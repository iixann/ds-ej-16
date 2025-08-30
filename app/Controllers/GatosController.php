<?php
namespace App\Controllers;
use App\Models\GatoModel;

class GatosController {
    private $model;

    public function __construct() {
        $this->model = new GatoModel();
    }

    public function index() {
        $gatos = $this->model->obtenerTodos();
        $title = 'Lista de Gatos';
        $css_specific = 'gato';
        $content = '../app/Views/Gatos/index.php';
        require '../app/Views/Gatos/index.php';
    }

    public function crear() {
        $title = 'Crear Gato';
        $css_specific = 'gato';
        $content = '../app/Views/Gatos/crear.php';
        require '../app/Views/Gatos/crear.php';
    }

    public function guardar() {
        $this->model->agregar($_POST);
        header('Location: ' . BASE_URL . '/Gatos');
    }

    public function editar($id) {
        $gatos = $this->model->obtenerPorId($id);
        $css_specific = 'gato';
        $content = '../app/Views/Gatos/editar.php';
        require  '../app/Views/Gatos/editar.php';
    }

    public function actualizar($id) {
        $this->model->actualizar($id, $_POST);
        header('Location: ' . BASE_URL . '/Gatos');
    }

    public function eliminar($id) {
        $this->model->eliminar($id);
        header('Location: ' . BASE_URL . '/Gatos');
    }
}
