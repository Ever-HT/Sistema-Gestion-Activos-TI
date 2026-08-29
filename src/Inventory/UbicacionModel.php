<?php
// src/Inventory/UbicacionModel.php

class UbicacionModel {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function listarUbicaciones() {
        try {
            $sql = "SELECT * FROM ubicacion WHERE Estado = 1 ORDER BY NombreSucursal";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function insertar($datos) {
        try {
            $sql = "INSERT INTO ubicacion (NombreSucursal, Descripcion, Estado) 
                    VALUES (:NombreSucursal, :Descripcion, 1)";
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
               ':NombreSucursal'=>$datos['nombre']??'', 
               ':Descripcion'=>$datos['descripcion']??''
               ]);
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function eliminar($CodUbicacion) {
        try {
            // Verificar si hay activos en esta ubicación
            $sql_check = "SELECT COUNT(*) as total FROM activo WHERE CodUbicacion = :CodUbicacion AND Estado = 1";
            $stmt_check = $this->db->prepare($sql_check);
            $stmt_check->execute(['CodUbicacion' => $CodUbicacion]);
            $result = $stmt_check->fetch(PDO::FETCH_ASSOC);
            
            if ($result['total'] > 0) {
                return false; // No se puede eliminar si hay activos
            }

            // Eliminar ubicación (marcar como inactiva)
            $sql = "UPDATE ubicacion SET Estado = 0 WHERE CodUbicacion = :CodUbicacion";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute(['CodUbicacion' => $CodUbicacion]);
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function obtenerPorId($CodUbicacion) {
        try {
            $sql = "SELECT * FROM ubicacion WHERE CodUbicacion = :CodUbicacion AND Estado = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['CodUbicacion' => $CodUbicacion]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }

    public function verificarDuplicado($NombreSucursal) {
        try {
            $sql = "SELECT COUNT(*) as total FROM ubicacion WHERE NombreSucursal = :NombreSucursal AND Estado = 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute(['NombreSucursal' => $NombreSucursal]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['total'] > 0;
        } catch (PDOException $e) {
            die("Error SQL: " . $e->getMessage());
        }
    }
}
