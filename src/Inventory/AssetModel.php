<?php
class AssetModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function insertar($datos) {
        try {
            $sql = "INSERT INTO activo (NombreActivo, Serie, Modelo, Caracteristicas, PrecioCompra, FechaAdquisicion, EstadoActivo, Estado, CodUsuario, CodUbicacion) 
                    VALUES (:NombreActivo, :Serie, :Modelo, :Caracteristicas, :PrecioCompra, :FechaAdquisicion, :EstadoActivo, :Estado, :CodUsuario, :CodUbicacion)";
            
            $stmt = $this->db->prepare($sql);

            return $stmt->execute($datos); 
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function actualizar($datos) {
        try {
            $sql = "UPDATE activo 
                    SET NombreActivo = :NombreActivo, 
                        Serie = :Serie, 
                        Modelo = :Modelo, 
                        Caracteristicas = :Caracteristicas, 
                        PrecioCompra = :PrecioCompra, 
                        FechaAdquisicion = :FechaAdquisicion, 
                        EstadoActivo = :EstadoActivo, 
                        CodUbicacion = :CodUbicacion
                    WHERE CodActivo = :CodActivo AND Estado = 1";
            
            $stmt = $this->db->prepare($sql);

            return $stmt->execute($datos); 
        } catch (PDOException $e) {
            die("Error SQL en actualizar: " . $e->getMessage());
        }
    }

    public function obtenerTodos() {
        try {
            $sql = "SELECT a.*, u.NombreUsuario 
                    FROM activo a
                    LEFT JOIN usuario u ON a.CodUsuario = u.CodUsuario
                    WHERE a.Estado = 1 
                    ORDER BY a.CodActivo ASC";
                    
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function eliminar($id) {
        try {
            $sql = "UPDATE activo SET Estado = 0 WHERE CodActivo = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $id]);
            return true;
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function verificarCodigo($codigo, $idActivoIgnorar = null) {
        try {
            if ($idActivoIgnorar) {
                $sql = "SELECT COUNT(*) as count FROM activo WHERE Serie = :codigo AND Estado = 1 AND CodActivo != :idActivo";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':codigo', $codigo);
                $stmt->bindParam(':idActivo', $idActivoIgnorar);
            } else {
                $sql = "SELECT COUNT(*) as count FROM activo WHERE Serie = :codigo AND Estado = 1";
                $stmt = $this->db->prepare($sql);
                $stmt->bindParam(':codigo', $codigo);
            }
            
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['count'] > 0;
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }
}