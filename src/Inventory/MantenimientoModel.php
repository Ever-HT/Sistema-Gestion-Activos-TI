<?php
class MantenimientoModel {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
    }

    public function listarMantenimientos() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT m.*, a.NombreActivo, a.Serie, u.NombreUsuario,
                       tm.TipoDeMantenimiento, tm.DescripcionMantenimeinto
                FROM t_mantenimiento m 
                LEFT JOIN activo a ON m.CodActivo = a.CodActivo 
                LEFT JOIN usuario u ON m.CodUsuarioResponsable = u.CodUsuario
                LEFT JOIN tipo_mantenimiento tm ON m.CodTipoMantenimiento = tm.CodTipoMantenimiento
                WHERE m.Estado != 0 
                ORDER BY m.CodMantenimiento DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERROR en listarMantenimientos: " . $e->getMessage());
            return [];
        }
    }

    public function obtenerCodTipoMantenimiento($tipo, $descripcion) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT CodTipoMantenimiento 
                FROM tipo_mantenimiento 
                WHERE TipoDeMantenimiento = :tipo AND DescripcionMantenimeinto = :descripcion 
                LIMIT 1
            ");
            $stmt->execute([
                ':tipo' => $tipo,
                ':descripcion' => $descripcion
            ]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ? $resultado['CodTipoMantenimiento'] : 1;
        } catch (PDOException $e) {
            error_log("ERROR en obtenerCodTipoMantenimiento: " . $e->getMessage());
            return 1;
        }
    }

    public function listarUsuarios() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT u.CodUsuario, u.NombreUsuario 
                FROM usuario u 
                INNER JOIN tipo_area ta ON u.CodArea = ta.CodArea 
                WHERE u.Estado = 1 AND ta.NombreArea LIKE '%Sistemas%' 
                ORDER BY u.NombreUsuario ASC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERROR en listarUsuarios: " . $e->getMessage());
            return [];
        }
    }

    public function listarActivos() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM activo WHERE Estado = 1 ORDER BY NombreActivo ASC");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERROR en listarActivos: " . $e->getMessage());
            return [];
        }
    }

    public function registrar($datos) {
        try {
            $sql = "INSERT INTO t_mantenimiento (
                CodTipoMantenimiento, CodActivo, CodUsuarioResponsable, 
                Descripcion, FechaHoraMantenimiento, FechaProximoMantenimiento, Costo, Estado
            ) VALUES (
                :CodTipoMantenimiento, :CodActivo, :CodUsuarioResponsable, 
                :Descripcion, :FechaHoraMantenimiento, :FechaProximoMantenimiento, :Costo, :Estado
            )";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($datos);
        } catch (PDOException $e) {
            error_log("ERROR en registrar: " . $e->getMessage());
            return false;
        }
    }

    public function actualizar($datos) {
        try {
            $sql = "UPDATE t_mantenimiento SET 
                        CodTipoMantenimiento = :CodTipoMantenimiento,
                        CodActivo = :CodActivo,
                        CodUsuarioResponsable = :CodUsuarioResponsable,
                        Descripcion = :Descripcion,
                        FechaHoraMantenimiento = :FechaHoraMantenimiento,
                        FechaProximoMantenimiento = :FechaProximoMantenimiento,
                        Costo = :Costo,
                        Estado = :Estado
                    WHERE CodMantenimiento = :CodMantenimiento";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($datos);
        } catch (PDOException $e) {
            error_log("ERROR en actualizar: " . $e->getMessage());
            return false;
        }
    }

    public function eliminar($id) {
        try {
            $sql = "UPDATE t_mantenimiento SET Estado = 0 WHERE CodMantenimiento = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("ERROR en eliminar: " . $e->getMessage());
            return false;
        }
    }

    public function obtenerPorId($id) {
        try {
            $sql = "SELECT * FROM t_mantenimiento WHERE CodMantenimiento = :id AND Estado != 0";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERROR en obtenerPorId: " . $e->getMessage());
            return false;
        }
    }

    public function listarTiposMantenimiento() {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM tipo_mantenimiento WHERE Estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERROR en listarTiposMantenimiento: " . $e->getMessage());
            return [];
        }
    }
}
?>