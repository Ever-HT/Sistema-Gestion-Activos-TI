<?php
require_once 'src/Inventory/UsuarioModel.php';

class UsuarioController {
    private $model;

    private function bloquearEscrituraDemo(): void {
        if (($_SESSION['modo_demo'] ?? false) === true) {
            header('Location: index.php?page=users&demo_error=1');
            exit();
        }
    }

    public function __construct($db) {
        $this->model = new UsuarioModel($db);
    }

    public function index() {
        $listaUsuarios = $this->model->listarUsuarios();
        $listaAreas = $this->model->listarAreas();
        
        return [
            'listaUsuarios' => $listaUsuarios,
            'listaAreas' => $listaAreas
        ];
    }
    
    public function guardar() {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre     = $_POST['nombre'] ?? '';
            $correo     = $_POST['correo'] ?? '';
            $telefono   = $_POST['telefono'] ?? '';
            $carnet     = $_POST['carnet'] ?? '';
            $tipo_area  = $_POST['tipo_area'] ?? '';
            $tipo_rol   = $_POST['tipo_rol'] ?? '';
            $pass       = $_POST['pass'] ?? '';
            $id_usuario = $_POST['id_usuario'] ?? '';

            if (!empty($id_usuario)) {
                if ($this->model->actualizar($id_usuario, $nombre, $correo, $telefono, $carnet, $tipo_area, $tipo_rol, $pass)) {
                    header("Location: index.php?page=users&res=updated");
                } else {
                    header("Location: index.php?page=users&res=error");
                }
            } else {
                if ($this->model->registrar($nombre, $correo, $pass, $telefono, $carnet, $tipo_area, $tipo_rol)) {
                    header("Location: index.php?page=users&res=success");
                } else {
                    header("Location: index.php?page=users&res=error");
                }
            }
            exit();
        }
    }
    
    public function eliminar($id) {
        $this->bloquearEscrituraDemo();
        if ($this->model->eliminar($id)) {
            header("Location: index.php?page=users&status=deleted");
        } else {
            header("Location: index.php?page=users&status=error");
        }
        exit();
    }

    public function generarReportePdf() {
        $usuarios = $this->model->listarUsuarios();
        
        if (ob_get_length()) ob_end_clean();
        require_once 'libs/fpdf/fpdf.php'; 

        $pdf = new class('P', 'mm', 'A4') extends FPDF {
            function Header() {
                $rutaLogo = __DIR__ . '/../../public/img/Icono.png';

                if (file_exists($rutaLogo)) {
                    $anchoPagina = $this->GetPageWidth();
                    $posicionX = $anchoPagina - 40; 
                    
                    $this->Image($rutaLogo, $posicionX, 10, 20); 
                }
                $this->SetFont('Arial', 'B', 13);
                $this->SetTextColor(26, 54, 93); 
                $this->Cell(0, 10, 'S.R.L.', 0, 1, 'L');
                $this->SetFont('Arial', 'I', 9);
                $this->SetTextColor(100, 100, 100); 
                $this->Ln(5);
                
                $this->SetFont('Arial', 'B', 14);
                $this->SetTextColor(0, 0, 0); 
                $this->Cell(0, 10, 'REPORTE GENERAL DE PERSONAL', 0, 1, 'C');
                $this->Ln(4);
                
                $this->SetFont('Arial', '', 9);
                $this->Cell(0, 5, 'Fecha y Hora de Emision: ' . date('d/m/Y H:i'), 0, 1, 'R');
                $this->Ln(4);
                
                $this->SetFillColor(26, 54, 93); 
                $this->SetTextColor(255, 255, 255); 
                $this->SetFont('Arial', 'B', 9);
                
                $this->Cell(10, 8, 'Nro', 1, 0, 'C', true);
                $this->Cell(50, 8, 'Nombre Completo', 1, 0, 'C', true);
                $this->Cell(22, 8, 'C.I.', 1, 0, 'C', true);
                $this->Cell(60, 8, 'Correo Electronico', 1, 0, 'C', true);
                $this->Cell(20, 8, 'Celular', 1, 0, 'C', true);
                $this->Cell(25, 8, 'Area', 1, 1, 'C', true);
            }
            
            function Footer() {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->SetTextColor(128, 128, 128); 
                $this->Cell(0, 10, 'Empresa X ' . date('Y'), 0, 0, 'L');
                $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
            }
        };

        $pdf->SetTitle('Reporte de Personal', true);

        $pdf->AliasNbPages();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(0, 0, 0); 
        
        $nro = 1;
        foreach ($usuarios as $u) {
            $area = $u['NombreArea'] ?? 'Sin Area';
            $rol = $u['NombreRol'] ?? $u['TipoDeRol'] ?? ($u['CodRol'] == 1 ? 'Admin' : 'Usuario');

            $pdf->Cell(10, 7, $nro++, 1, 0, 'C');
            $pdf->Cell(50, 7, utf8_decode($u['NombreUsuario']), 1, 0, 'L');
            $pdf->Cell(22, 7, utf8_decode($u['CarnetDeIdentidad'] ?? 'N/A'), 1, 0, 'C');
            $pdf->Cell(60, 7, utf8_decode($u['CorreoElectronico']), 1, 0, 'L');
            $pdf->Cell(20, 7, utf8_decode($u['TelefonoContacto']), 1, 0, 'C');
            $pdf->Cell(25, 7, utf8_decode($area), 1, 1, 'L');
        }
        if (ob_get_length()) {
            ob_end_clean();
        }
        $pdf->Output('I', 'Reporte_Personal.pdf');
        exit();
    }
}
?>
