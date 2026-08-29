<?php

class TraspasoModel {
    private $db;

    public function __construct(PDO $pdo) {
        $this->db = $pdo;
    }
    
    public function insertar(array $datos): bool {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO t_traspaso (
                        CodActivo, CodUsuarioAnterior, CodUsuarioResponsable, 
                        CodUbicacionDestino, Observaciones, FechaTraspaso, Estado
                    ) VALUES (
                        :CodActivo, :CodUsuarioAnterior, :CodUsuarioResponsable, 
                        :CodUbicacionOrigen, :Observaciones, :FechaTraspaso, 1
                    )";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':CodActivo'             => $datos['CodActivo'],
                ':CodUsuarioAnterior'    => $datos['CodUsuarioAnterior'],
                ':CodUsuarioResponsable' => $datos['CodUsuarioResponsable'],
                // Mandamos el ORIGEN al historial
                ':CodUbicacionOrigen'    => empty($datos['CodUbicacionOrigen']) ? null : $datos['CodUbicacionOrigen'], 
                ':Observaciones'         => $datos['Observaciones'],
                ':FechaTraspaso'         => $datos['FechaTraspaso']
            ]);

            $sqlActivo = "UPDATE activo SET CodUsuario = :Usuario, CodUbicacion = :Ubicacion WHERE CodActivo = :CodActivo";
            $stmtActivo = $this->db->prepare($sqlActivo);
            $stmtActivo->execute([
                ':Usuario'   => $datos['CodUsuarioResponsable'],
                ':Ubicacion' => $datos['CodUbicacionDestino'], 
                ':CodActivo' => $datos['CodActivo']
            ]);

            $this->db->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            
            die("Error SQL: " . $e->getMessage()); 
        }
    }

    public function actualizar(array $datos): bool {
        try {
            $this->db->beginTransaction();
 
            $sql = "UPDATE t_traspaso SET 
                        CodActivo = :CodActivo,
                        CodUsuarioAnterior = :CodUsuarioAnterior,
                        CodUsuarioResponsable = :CodUsuarioResponsable,
                        CodUbicacionDestino = :CodUbicacionOrigen, 
                        Observaciones = :Observaciones,
                        FechaTraspaso = :FechaTraspaso,
                        Estado = :Estado
                    WHERE CodTraspaso = :CodTraspaso";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':CodActivo'             => $datos['CodActivo'],
                ':CodUsuarioAnterior'    => $datos['CodUsuarioAnterior'],
                ':CodUsuarioResponsable' => $datos['CodUsuarioResponsable'],
                ':CodUbicacionOrigen'    => empty($datos['CodUbicacionOrigen']) ? null : $datos['CodUbicacionOrigen'],
                ':Observaciones'         => $datos['Observaciones'],
                ':FechaTraspaso'         => $datos['FechaTraspaso'],
                ':Estado'                => $datos['Estado'],
                ':CodTraspaso'           => $datos['CodTraspaso']
            ]);

            if ($datos['Estado'] == 1) {
                $sqlActivo = "UPDATE activo 
                              SET CodUsuario = :NuevoResponsable,
                                  CodUbicacion = :NuevaUbicacion
                              WHERE CodActivo = :CodActivo";
                
                $stmtActivo = $this->db->prepare($sqlActivo);
                $stmtActivo->execute([
                    ':NuevoResponsable' => $datos['CodUsuarioResponsable'],
                    ':NuevaUbicacion'   => $datos['CodUbicacionDestino'],
                    ':CodActivo'        => $datos['CodActivo']
                ]);
            }

            $this->db->commit();
            return true;

        } catch (PDOException $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            die("<h1 style='color:red;'>💥 ERROR SQL EN ACTUALIZAR:</h1><h2>" . $e->getMessage() . "</h2>");
        }
    }

    public function obtenerTodos(): array {
        try {
            $sql = "SELECT t.*, 
                           t.CodUsuarioAnterior AS CodUsuarioOrigen, 
                           t.CodUsuarioResponsable AS CodUsuarioDestino,
                           a.NombreActivo, a.Serie, a.Caracteristicas, a.CodUbicacion AS CodUbicacionActual,
                           u1.NombreUsuario AS UsuarioOrigen, 
                           u2.NombreUsuario AS UsuarioDestino,
                           uo.NombreSucursal AS SucursalOrigen, 
                           ua.NombreSucursal AS SucursalActual 
                    FROM t_traspaso t
                    LEFT JOIN activo a ON t.CodActivo = a.CodActivo
                    LEFT JOIN usuario u1 ON t.CodUsuarioAnterior = u1.CodUsuario
                    LEFT JOIN usuario u2 ON t.CodUsuarioResponsable = u2.CodUsuario
                    LEFT JOIN ubicacion uo ON t.CodUbicacionDestino = uo.CodUbicacion
                    LEFT JOIN ubicacion ua ON a.CodUbicacion = ua.CodUbicacion
                    ORDER BY t.FechaTraspaso DESC, t.CodTraspaso DESC";
            
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function obtenerActivosDisponibles(): array {
        try {
            $sql = "SELECT a.CodActivo, a.NombreActivo, a.Serie, a.CodUsuario, 
                           a.Caracteristicas, a.CodUbicacion, u.NombreSucursal 
                    FROM activo a
                    LEFT JOIN ubicacion u ON a.CodUbicacion = u.CodUbicacion
                    WHERE a.Estado = 1 
                    ORDER BY a.NombreActivo";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function obtenerUsuarios(): array {
        try {
            $sql = "SELECT CodUsuario, NombreUsuario FROM usuario WHERE Estado = 1 ORDER BY NombreUsuario";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function obtenerUbicaciones(): array {
        try {
            $sql = "SELECT CodUbicacion, NombreSucursal FROM ubicacion WHERE Estado = 1 ORDER BY NombreSucursal";
            return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function eliminar(int $id): bool {
        try {
            $sql = "UPDATE t_traspaso SET Estado = 0 WHERE CodTraspaso = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}