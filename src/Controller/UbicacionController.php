<?php
class UbicacionController {
    private $model;

    private function bloquearEscrituraDemo(): void {
        if (($_SESSION['modo_demo'] ?? false) === true) {
            header('Location: index.php?page=locations&demo_error=1');
            exit();
        }
    }

    public function __construct($pdo) {
        $this->model = new UbicacionModel($pdo);
    }

    public function index() {
        return $this->model->listarUbicaciones();
    }

    public function guardar() {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $descripcion = $_POST['descripcion'] ?? '';
            
            if ($this->model->verificarDuplicado($nombre)) {
                header("Location: index.php?page=locations&status=duplicate");
                exit();
            }
            
            $datos = [
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'Estado' => 1
            ];
            
            if ($this->model->insertar($datos)) {
                header("Location: index.php?page=locations&status=success");
            } else {
                header("Location: index.php?page=locations&status=error");
            }
            exit();
        }
    }

    public function eliminar($CodUbicacion) {
        $this->bloquearEscrituraDemo();
        if ($this->model->eliminar($CodUbicacion)) {
            header("Location: index.php?page=locations&status=deleted");
        } else {
            header("Location: index.php?page=locations&status=error");
        }
        exit();
    }
}
