<?php

class TraspasoController {
    private $model;

    private function bloquearEscrituraDemo(): void {
        if (($_SESSION['modo_demo'] ?? false) === true) {
            header('Location: index.php?page=transfers&demo_error=1');
            exit();
        }
    }

    public function __construct(PDO $pdo) {
        $this->model = new TraspasoModel($pdo);
    }

    public function index(): array {
        return $this->model->obtenerTodos();
    }

    public function guardar(): void {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $datos = [
                'CodActivo'             => filter_input(INPUT_POST, 'activo', FILTER_SANITIZE_NUMBER_INT),
                'CodUsuarioAnterior'    => filter_input(INPUT_POST, 'usuario_origen', FILTER_SANITIZE_NUMBER_INT),
                'CodUsuarioResponsable' => filter_input(INPUT_POST, 'usuario_destino', FILTER_SANITIZE_NUMBER_INT),
                'CodUbicacionDestino'   => filter_input(INPUT_POST, 'ubicacion_destino', FILTER_SANITIZE_NUMBER_INT), 
                'CodActivo'             => filter_input(INPUT_POST, 'activo', FILTER_SANITIZE_NUMBER_INT),
                
                // ATRAPAMOS AMBAS UBICACIONES:
                'CodUbicacionOrigen'    => filter_input(INPUT_POST, 'ubicacion_origen', FILTER_SANITIZE_NUMBER_INT), // Lo que tenía el activo
                'CodUbicacionDestino'   => filter_input(INPUT_POST, 'ubicacion_destino', FILTER_SANITIZE_NUMBER_INT), // A dónde va
                'Observaciones'         => htmlspecialchars(trim($_POST['observaciones'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'FechaTraspaso'         => $_POST['fecha_traspaso'] ?? date('Y-m-d')
            ];

            if (empty($datos['CodActivo']) || empty($datos['CodUsuarioAnterior']) || empty($datos['CodUsuarioResponsable']) || empty($datos['CodUbicacionDestino'])) {
                $this->redireccionar('missing_fields');
            }

            if ($datos['CodUsuarioAnterior'] === $datos['CodUsuarioResponsable']) {
                $this->redireccionar('same_user');
            }
            
            if ($this->model->insertar($datos)) {
                $this->redireccionar('success', true);
            } else {
                $this->redireccionar('error');
            }
        }
    }

    public function actualizar(): void {
        $this->bloquearEscrituraDemo();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $datos = [
                'CodTraspaso'           => filter_input(INPUT_POST, 'cod_traspaso', FILTER_SANITIZE_NUMBER_INT),
                'CodActivo'             => filter_input(INPUT_POST, 'activo', FILTER_SANITIZE_NUMBER_INT),
                'CodUsuarioAnterior'    => filter_input(INPUT_POST, 'usuario_origen', FILTER_SANITIZE_NUMBER_INT),
                'CodUsuarioResponsable' => filter_input(INPUT_POST, 'usuario_destino', FILTER_SANITIZE_NUMBER_INT),
                'CodUbicacionDestino'   => filter_input(INPUT_POST, 'ubicacion_destino', FILTER_SANITIZE_NUMBER_INT),
                'CodActivo'             => filter_input(INPUT_POST, 'activo', FILTER_SANITIZE_NUMBER_INT),
                
                'CodUbicacionOrigen'    => filter_input(INPUT_POST, 'ubicacion_origen', FILTER_SANITIZE_NUMBER_INT), // Lo que tenía el activo
                'CodUbicacionDestino'   => filter_input(INPUT_POST, 'ubicacion_destino', FILTER_SANITIZE_NUMBER_INT), // A dónde va
                'Observaciones'         => htmlspecialchars(trim($_POST['observaciones'] ?? ''), ENT_QUOTES, 'UTF-8'),
                'FechaTraspaso'         => $_POST['fecha_traspaso'] ?? date('Y-m-d'),
                'Estado'                => filter_input(INPUT_POST, 'estado', FILTER_SANITIZE_NUMBER_INT) ?? 1
            ];

            if (empty($datos['CodTraspaso']) || empty($datos['CodActivo']) || empty($datos['CodUsuarioAnterior']) || empty($datos['CodUsuarioResponsable']) || empty($datos['CodUbicacionDestino'])) {
                $this->redireccionar('missing_fields_update');
            }

            if ($datos['CodUsuarioAnterior'] === $datos['CodUsuarioResponsable']) {
                $this->redireccionar('same_user_update');
            }

            if ($this->model->actualizar($datos)) {
                $this->redireccionar('updated', true);
            } else {
                $this->redireccionar('error_update');
            }
        }
    }

    public function eliminar($id): void {
        $this->bloquearEscrituraDemo();
        // Validación estricta del ID
        $idSeguro = filter_var($id, FILTER_VALIDATE_INT);

        if ($idSeguro && $this->model->eliminar($idSeguro)) {
            $this->redireccionar('deleted', true);
        } else {
            $this->redireccionar('error');
        }
    }

    public function obtenerDatosFormulario(): array {
        return [
            'activos'     => $this->model->obtenerActivosDisponibles(),
            'usuarios'    => $this->model->obtenerUsuarios(),
            'ubicaciones' => $this->model->obtenerUbicaciones()
        ];
    }

    private function redireccionar(string $msg, bool $isSuccess = false): void {
        $status = $isSuccess ? 'success' : 'error';
        $url = "Location: index.php?page=transfers&status={$status}";
        
        if (!$isSuccess) {
            $url .= "&msg={$msg}";
        } elseif (in_array($msg, ['updated', 'deleted'])) {
             $url = "Location: index.php?page=transfers&status={$msg}";
        }

        header($url);
        exit();
    }

    public function generarReportePdf() {
        if (ob_get_length()) {
            ob_end_clean();
        }
        require_once 'libs/fpdf/fpdf.php'; 

        $listaTraspasos = method_exists($this->model, 'listarTraspasos') 
            ? $this->model->listarTraspasos() 
            : $this->model->obtenerTodos();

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
                
                $this->Ln(5);
            
                $this->SetFont('Arial', 'B', 14);
                $this->SetTextColor(0, 0, 0);
                $this->Cell(0, 10, 'REPORTE HISTORICO DE TRASPASOS', 0, 1, 'C');
                $this->Ln(4);
                
                $this->SetFont('Arial', '', 9);
                $this->Cell(0, 5, 'Fecha y Hora de Emision: ' . date('d/m/Y H:i'), 0, 1, 'R');
                $this->Ln(4);
                
                $this->SetFillColor(26, 54, 93); 
                $this->SetTextColor(255, 255, 255); 
                $this->SetFont('Arial', 'B', 8); 
        
                $this->Cell(8, 8, 'Nro', 1, 0, 'C', true);
                $this->Cell(45, 8, 'Activo / Equipo', 1, 0, 'C', true);
                $this->Cell(30, 8, 'Suc. Origen', 1, 0, 'C', true);
                $this->Cell(30, 8, 'Suc. Destino', 1, 0, 'C', true);
                $this->Cell(20, 8, 'Fecha', 1, 0, 'C', true);
                $this->Cell(35, 8, 'Responsable', 1, 0, 'C', true);
                $this->Cell(22, 8, 'Estado', 1, 1, 'C', true);
            }
            
            function Footer() {
                $this->SetY(-15);
                $this->SetFont('Arial', 'I', 8);
                $this->SetTextColor(128, 128, 128);
                $this->Cell(0, 10, 'Empresa X ' . date('Y'), 0, 0, 'L');
                $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'R');
            }
        };

        $pdf->SetTitle('Reporte de Traspasos', true);
        $pdf->AliasNbPages();
        $pdf->AddPage();
        
        $pdf->SetFont('Arial', '', 8); 
        $pdf->SetTextColor(0, 0, 0);
        
        $nro = 1;
        
        $pdf->SetFillColor(240, 244, 248);
        $fill = false; 

        if (!empty($listaTraspasos) && is_array($listaTraspasos)) {
            foreach ($listaTraspasos as $t) {
                $activo      = $t['NombreActivo'] ?? 'N/A';
                $origen      = $t['SucursalOrigen'] ?? 'N/A';
                $destino     = $t['SucursalActual'] ?? 'N/A';  
                $responsable = $t['UsuarioDestino'] ?? 'N/A';   
                
                $fecha       = isset($t['FechaTraspaso']) ? date('d/m/Y', strtotime($t['FechaTraspaso'])) : 'N/A';
                $estado      = ($t['Estado'] == 1) ? 'Completado' : 'Inactivo'; 

                $activoCorto      = strlen($activo) > 23 ? substr($activo, 0, 21) . '...' : $activo;
                $origenCorto      = strlen($origen) > 15 ? substr($origen, 0, 13) . '...' : $origen;
                $destinoCorto     = strlen($destino) > 15 ? substr($destino, 0, 13) . '...' : $destino;
                $responsableCorto = strlen($responsable) > 18 ? substr($responsable, 0, 16) . '...' : $responsable;
                $estadoCorto      = strlen($estado) > 10 ? substr($estado, 0, 10) : $estado;

                $pdf->Cell(8, 7, $nro++, 1, 0, 'C', $fill);
                $pdf->Cell(45, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$activoCorto), 1, 0, 'L', $fill);
                $pdf->Cell(30, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$origenCorto), 1, 0, 'C', $fill);
                $pdf->Cell(30, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$destinoCorto), 1, 0, 'C', $fill); 
                $pdf->Cell(20, 7, $fecha, 1, 0, 'C', $fill);
                $pdf->Cell(35, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$responsableCorto), 1, 0, 'L', $fill); 
                $pdf->Cell(22, 7, iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$estadoCorto), 1, 1, 'C', $fill);
                
                $fill = !$fill; // Efecto Cebra
            }
        } else {
            $pdf->Cell(190, 10, 'No se encontraron registros de traspasos en el sistema.', 1, 1, 'C');
        }
        
        $pdf->Output('I', 'Reporte_Traspasos_.pdf');
        exit();
    }
}
