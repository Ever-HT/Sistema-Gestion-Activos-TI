<?php

class AssetController {
    private $model;

    private function bloquearEscrituraDemo(): void {
        if (($_SESSION['modo_demo'] ?? false) === true) {
            header('Location: index.php?page=assets&demo_error=1');
            exit();
        }
    }

    public function __construct($pdo) {
        $this->model = new AssetModel($pdo);
    }

    public function index() {
        return $this->model->obtenerTodos();
    }
    
    public function guardar() {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $idActivo = !empty($_POST['id_activo']) ? trim($_POST['id_activo']) : null;
            $codigo = trim($_POST['codigo']);
        
            if ($this->model->verificarCodigo($codigo, $idActivo)) {
                header("Location: index.php?page=assets&status=duplicate");
                exit();
            }
            
            $datos = [
                ':NombreActivo'    => $_POST['descripcion'],
                ':Serie'           => $codigo, 
                ':Modelo'          => $_POST['modelo'] ?? '',
                ':Caracteristicas' => $_POST['caracteristicas'] ?? '',
                ':PrecioCompra'    => $_POST['precio'] ?? 0,
                ':FechaAdquisicion'=> $_POST['fecha_adquisicion'] ?? date('Y-m-d'),
                ':EstadoActivo'    => $_POST['estado'],
                ':CodUbicacion'    => !empty($_POST['ubicacion_fisica']) ? $_POST['ubicacion_fisica'] : null
            ];

            if ($idActivo) {
                // Es una EDICIÓN 
                $datos[':CodActivo'] = $idActivo;
                $resultado = $this->model->actualizar($datos);
            } else {
                $datos[':Estado'] = 1;
                $datos[':CodUsuario'] = $_SESSION['CodUsuario'] ?? 1;
                $resultado = $this->model->insertar($datos);
            }

            if ($resultado) {
                header("Location: index.php?page=assets&status=success");
            } else {
                header("Location: index.php?page=assets&status=error");
            }
            exit();
        }
    }
      
    public function eliminar($id) {
        $this->bloquearEscrituraDemo();
        if ($this->model->eliminar($id)) {
            header("Location: index.php?page=assets&status=deleted");
        } else {
            header("Location: index.php?page=assets&status=error&msg=not_found");
        }
        exit();
    }

    public function generarReportePdf() {
        if (ob_get_length()) {
            ob_end_clean();
        }
        require_once 'libs/fpdf/fpdf.php'; 
        $listaActivos = $this->model->obtenerTodos();

        $pdf = new class('P', 'mm', 'A4') extends FPDF {
            function Header() {
                 $rutaLogo = __DIR__ . '/../../public/img/Icono';

                if (file_exists($rutaLogo)) {
                    $anchoPagina = $this->GetPageWidth();
                    $posicionX = $anchoPagina - 40; 
                    
                    $this->Image($rutaLogo, $posicionX, 10, 20); 
                }
                $this->SetFont('Arial', 'B', 13);
                $this->SetFont('Arial', 'B', 13);
                $this->SetTextColor(26, 54, 93); 
                $this->Cell(0, 10, 'S.R.L.', 0, 1, 'L');
                
                $this->SetFont('Arial', 'I', 9);
                $this->SetTextColor(100, 100, 100);
                $this->Ln(5);
                
                $this->SetFont('Arial', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 10, 'REPORTE GENERAL DE ACTIVOS', 0, 1, 'C');
                $this->Ln(4);
                
                $this->SetFont('Arial', '', 9);
                $this->Cell(0, 5, 'Fecha y Hora de Emision: ' . date('d/m/Y H:i'), 0, 1, 'R');
                $this->Ln(4);
                
                $this->SetFillColor(26, 54, 93); 
                $this->SetTextColor(255, 255, 255); 
                $this->SetFont('Arial', 'B', 9);
                
                $this->Cell(10, 8, 'Nro', 1, 0, 'C', true);
                $this->Cell(35, 8, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)'Código / Serie'), 1, 0, 'C', true);
                $this->Cell(55, 8, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)'Descripción del Activo'), 1, 0, 'C', true);
                $this->Cell(30, 8, 'Estado', 1, 0, 'C', true);
                $this->Cell(30, 8, 'Fecha Adq.', 1, 0, 'C', true);
                $this->Cell(30, 8, 'Valor (Bs.)', 1, 1, 'C', true);
            }
            
            function Footer() {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->SetTextColor(128, 128, 128);
                $this->Cell(0, 10, 'REPORTE ' . date('Y'), 0, 0, 'L');
                $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
            }
        };
        $pdf->SetTitle('Reporte de Inventario', true);
        $pdf->AliasNbPages();
        $pdf->AddPage();
        
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(0, 0, 0);
        
        $nro = 1;
        $totalInversion = 0;
        
        $pdf->SetFillColor(240, 244, 248);
        $fill = false; 

        if (!empty($listaActivos) && is_array($listaActivos)) {
            foreach ($listaActivos as $a) {
                
                $precio = floatval($a['PrecioCompra'] ?? 0);
                $totalInversion += $precio;
                
                $nombreCorto = strlen($a['NombreActivo']) > 25 ? substr($a['NombreActivo'], 0, 25) . '...' : $a['NombreActivo'];
                $fechaAdq = isset($a['FechaAdquisicion']) ? date('d/m/Y', strtotime($a['FechaAdquisicion'])) : 'N/A';
                $serie = $a['Serie'] ?? 'N/A';
                $estado = $a['EstadoActivo'] ?? 'N/A';

                $pdf->Cell(10, 7, $nro++, 1, 0, 'C', $fill);
                $pdf->Cell(35, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$serie), 1, 0, 'C', $fill);
                $pdf->Cell(55, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$nombreCorto), 1, 0, 'L', $fill);
                $pdf->Cell(30, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$estado), 1, 0, 'C', $fill);
                $pdf->Cell(30, 7, $fechaAdq, 1, 0, 'C', $fill);
                $pdf->Cell(30, 7, number_format($precio, 2) . ' Bs.', 1, 1, 'R', $fill);
                
                $fill = !$fill; 
            }

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->SetFillColor(220, 230, 240); 
            $pdf->Cell(160, 8, 'TOTAL INVERSION EN ACTIVOS FIJOS: ', 1, 0, 'R');
            $pdf->Cell(30, 8, number_format($totalInversion, 2) . ' Bs.', 1, 1, 'R', true);

        } else {
            $pdf->Cell(190, 10, 'No se encontraron registros de activos en el sistema.', 1, 1, 'C');
        }
        
        $pdf->Output('I', 'Reporte_Activos.pdf');
        exit();
    }
}
?>
