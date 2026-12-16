<?php
require_once 'src/Inventory/MantenimientoModel.php';

class MantenimientoController {
    private $model;

    private function bloquearEscrituraDemo(): void {
        if (($_SESSION['modo_demo'] ?? false) === true) {
            header('Location: index.php?page=maintenance&demo_error=1');
            exit();
        }
    }

    public function __construct($db) {
        $this->model = new MantenimientoModel($db);
    }

    public function index() {
        return $this->model->listarMantenimientos();
    }

    public function getActivos() {
        return $this->model->listarActivos();
    }

    public function getUsuarios() {
        return $this->model->listarUsuarios();
    }

    public function guardar() {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tipo = $_POST['TipoDeMantenimiento'] ?? 'INTERNO';
            $descripcionMantenimiento = $_POST['DescripcionMantenimeinto'] ?? 'PREVENTIVO';
            $codTipoMantenimiento = $this->model->obtenerCodTipoMantenimiento($tipo, $descripcionMantenimiento);

            $costo = ($tipo === 'EXTERNO' && !empty($_POST['Costo'])) ? $_POST['Costo'] : 0.00;

            $datos = [
                ':CodTipoMantenimiento'      => $codTipoMantenimiento,
                ':CodActivo'                 => $_POST['CodActivo'],
                ':CodUsuarioResponsable'     => $_POST['CodUsuarioResponsable'] ?? ($_SESSION['CodUsuario'] ?? 1),
                ':Descripcion'               => $_POST['Descripcion'],
                ':FechaHoraMantenimiento'    => $_POST['FechaHoraMantenimiento'],
                ':FechaProximoMantenimiento' => !empty($_POST['FechaProximoMantenimiento']) ? $_POST['FechaProximoMantenimiento'] : null,
                ':Costo'                     => $costo,
                ':Estado'                    => $_POST['Estado'] ?? 1 
            ];

            if ($this->model->registrar($datos)) {
                header("Location: index.php?page=maintenance&status=success");
            } else {
                header("Location: index.php?page=maintenance&status=error");
            }
            exit();
        }
    }

    public function actualizar() {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tipo = $_POST['TipoDeMantenimiento'] ?? 'INTERNO';
            $descripcionMantenimiento = $_POST['DescripcionMantenimeinto'] ?? 'PREVENTIVO';
            $codTipoMantenimiento = $this->model->obtenerCodTipoMantenimiento($tipo, $descripcionMantenimiento);

            $costo = ($tipo === 'EXTERNO' && !empty($_POST['Costo'])) ? $_POST['Costo'] : 0.00;

            $datos = [
                ':CodMantenimiento'          => $_POST['CodMantenimiento'],
                ':CodTipoMantenimiento'      => $codTipoMantenimiento,
                ':CodActivo'                 => $_POST['CodActivo'],
                ':CodUsuarioResponsable'     => $_POST['CodUsuarioResponsable'] ?? ($_SESSION['CodUsuario'] ?? 1),
                ':Descripcion'               => $_POST['Descripcion'],
                ':FechaHoraMantenimiento'    => $_POST['FechaHoraMantenimiento'],
                ':FechaProximoMantenimiento' => !empty($_POST['FechaProximoMantenimiento']) ? $_POST['FechaProximoMantenimiento'] : null,
                ':Costo'                     => $costo,
                ':Estado'                    => $_POST['Estado'] ?? 1
            ];

            if ($this->model->actualizar($datos)) {
                header("Location: index.php?page=maintenance&status=updated");
            } else {
                header("Location: index.php?page=maintenance&status=error");
            }
            exit();
        }
    }

    public function eliminar($id) {
        $this->bloquearEscrituraDemo();
        if (!empty($id) && is_numeric($id)) {
            if ($this->model->eliminar($id)) {
                header("Location: index.php?page=maintenance&status=deleted");
            } else {
                header("Location: index.php?page=maintenance&status=error");
            }
        } else {
            header("Location: index.php?page=maintenance&status=error");
        }
        exit();
    }

    public function obtenerPorId($id) {
        if (!empty($id) && is_numeric($id)) {
            return $this->model->obtenerPorId($id);
        }
        return false;
    }
    
    public function getTipoMantenimiento() {
        return $this->model->listarTiposMantenimiento();
    }

    public function generarReportePdf() {
        $mantenimientos = method_exists($this->model, 'listarMantenimientos') 
            ? $this->model->listarMantenimientos() 
            : $this->index();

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
                $this->Cell(0, 10, 'REPORTE GENERAL DE MANTENIMIENTOS DE ACTIVOS', 0, 1, 'C');
                $this->Ln(4);
                
                $this->SetFont('Arial', '', 9);
                $this->Cell(0, 5, 'Fecha y Hora de Emision: ' . date('d/m/Y H:i'), 0, 1, 'R');
                $this->Ln(4);
                
                $this->SetFillColor(26, 54, 93); 
                $this->SetTextColor(255, 255, 255); 
                $this->SetFont('Arial', 'B', 9);
                
                $this->Cell(10, 8, 'Nro', 1, 0, 'C', true);
                $this->Cell(40, 8, 'Activo / Componente', 1, 0, 'C', true);
                $this->Cell(40, 8, 'Tipo de Mantenimiento', 1, 0, 'C', true);
                $this->Cell(30, 8, 'Ult.Mantenimiento', 1, 0, 'C', true);
                $this->Cell(45, 8, 'Encargado / Tecnico', 1, 0, 'C', true);
                $this->Cell(25, 8, 'Costo (Bs.)', 1, 1, 'C', true);
            }
            
            function Footer() {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->SetTextColor(128, 128, 128);
                $this->Cell(0, 10, 'Empresa X ' . date('Y'), 0, 0, 'L');
                $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
            }
        };

        $pdf->SetTitle('Reporte de Mantenimiento', true);

        $pdf->AliasNbPages();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(0, 0, 0);
        
        $nro = 1;
        $totalGastos = 0;

        if (!empty($mantenimientos) && is_array($mantenimientos)) {
            foreach ($mantenimientos as $m) {
                $activo = $m['NombreActivo'] ?? $m['CodigoActivo'] ?? 'Activo';
                
                $tipo = ($m['TipoDeMantenimiento'] ?? 'N/A') . ' - ' . ($m['DescripcionMantenimeinto'] ?? 'N/A');
                $fecha = isset($m['FechaHoraMantenimiento']) ? date('d/m/Y H:i', strtotime($m['FechaHoraMantenimiento'])) : 'N/A';
                $tecnico = $m['NombreUsuario'] ?? $m['PersonalEncargado'] ?? 'Asignado';
                $costo = floatval($m['Costo'] ?? 0);
                
                $totalGastos += $costo;

                $pdf->Cell(10, 7, $nro++, 1, 0, 'C');
                $pdf->Cell(40, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$activo), 1, 0, 'L');
                $pdf->Cell(40, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$tipo), 1, 0, 'L');
                $pdf->Cell(30, 7, $fecha, 1, 0, 'C');
                $pdf->Cell(45, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$tecnico), 1, 0, 'L');
                $pdf->Cell(25, 7, number_format($costo, 2) . ' Bs.', 1, 1, 'R');
            }

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(165, 8, 'TOTAL GASTOS EN MANTENIMIENTO: ', 1, 0, 'R');
            $pdf->SetFillColor(240, 244, 248);
            $pdf->Cell(25, 8, number_format($totalGastos, 2) . ' Bs.', 1, 1, 'R', true);

        } else {
            $pdf->Cell(190, 10, 'No se encontraron registros de mantenimiento en el sistema.', 1, 1, 'C');
        }
        
        $pdf->Output('I', 'Reporte_Mantenimientos.pdf');
        exit();
    }
}
?>
