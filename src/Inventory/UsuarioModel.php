<?php
class UsuarioModel {
    private $pdo;

    public function __construct($db) {
        $this->pdo = $db;
    }

    public function listarUsuarios() {
        try {
            $stmt = $this->pdo->prepare("
                SELECT u.*, a.NombreArea, r.NombreRol 
                FROM usuario u 
                LEFT JOIN tipo_area a ON u.CodArea = a.CodArea 
                LEFT JOIN tipo_rol r ON u.CodRol = r.CodRol 
                WHERE u.Estado = 1 
                ORDER BY u.CodUsuario ASC
            ");
            
            if (!$stmt->execute()) {
                echo "<pre>Error SQL: "; print_r($stmt->errorInfo()); echo "</pre>";
                die();
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            
            echo "<h3>Error Fatal en SQL (listarUsuarios):</h3>";
            echo "<p>" . $e->getMessage() . "</p>";
            die();
        }
    }

    public function registrar($nombre, $correo, $pass, $telefono, $carnet, $tipo_area, $tipo_rol) {
        if (!preg_match('/^[0-9]{8}$/', $telefono)) {
            return false;
        }
        
        if (!preg_match('/^[0-9]{6,8}$/', $carnet)) {
            return false;
        }

        $passHash = password_hash($pass, PASSWORD_BCRYPT);
        
        try {
            $sql = "INSERT INTO usuario (NombreUsuario, CorreoElectronico, Contrasenia, TelefonoContacto, CarnetDeIdentidad, CodArea, CodRol, Estado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([$nombre, $correo, $passHash, $telefono, $carnet, $tipo_area, $tipo_rol]);
        } catch (PDOException $e) {
            error_log("Error en registrar usuario: " . $e->getMessage());
            return false;
        }
    }

    public function actualizar($id_usuario, $nombre, $correo, $telefono, $carnet, $tipo_area, $tipo_rol, $pass = null) {
        if (!preg_match('/^[0-9]{8}$/', $telefono)) {
            return false;
        }
        
        if (!preg_match('/^[0-9]{6,8}$/', $carnet)) {
            return false;
        }
        
        try {
            if (!empty($pass)) {
                $passHash = password_hash($pass, PASSWORD_BCRYPT);
                $sql = "UPDATE usuario SET 
                        NombreUsuario = ?, 
                        CorreoElectronico = ?, 
                        Contrasenia = ?, 
                        TelefonoContacto = ?, 
                        CarnetDeIdentidad = ?, 
                        CodArea = ?, 
                        CodRol = ? 
                        WHERE CodUsuario = ?";
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([$nombre, $correo, $passHash, $telefono, $carnet, $tipo_area, $tipo_rol, $id_usuario]);
            } else {
                $sql = "UPDATE usuario SET 
                        NombreUsuario = ?, 
                        CorreoElectronico = ?, 
                        TelefonoContacto = ?, 
                        CarnetDeIdentidad = ?, 
                        CodArea = ?, 
                        CodRol = ? 
                        WHERE CodUsuario = ?";
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute([$nombre, $correo, $telefono, $carnet, $tipo_area, $tipo_rol, $id_usuario]);
            }
        } catch (PDOException $e) {
            error_log("Error en actualizar usuario: " . $e->getMessage());
            return false;
        }
    }

    public function eliminar($id) {
        try {
            $sql = "UPDATE usuario SET Estado = 0 WHERE CodUsuario = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en eliminar usuario: " . $e->getMessage());
            return false;
        }
    }

    public function listarAreas() {
        try {
            $stmt = $this->pdo->prepare("SELECT CodArea, NombreArea FROM tipo_area WHERE Estado = 1");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en listarAreas: " . $e->getMessage());
            return [];
        }
    }
}
?>