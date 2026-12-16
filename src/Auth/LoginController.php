<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $usuario_input  = $_POST['usuario'] ?? '';
    $password_input = $_POST['password'] ?? '';

    if (empty($usuario_input) || empty($password_input)) {
        $error = "Por favor, completa todos los campos.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE CorreoElectronico = :email AND Estado = 1 LIMIT 1");
        $stmt->execute(['email' => $usuario_input]);
        $user = $stmt->fetch();
    
        if ($user && password_verify($password_input, $user['Contrasenia'])) { 
                unset($_SESSION['modo_demo']);
                $_SESSION['user'] = $user['NombreUsuario']; 
                $_SESSION['NombreUsuario'] = $user['NombreUsuario'];
                $_SESSION['CodUsuario'] = $user['CodUsuario'];
                $_SESSION['CorreoElectronico'] = $user['CorreoElectronico'];
                $_SESSION['CodRol'] = $user['CodRol'] ?? 2;
                $_SESSION['NombreRol'] = $user['NombreRol'] ?? 'Usuario';
        
                header("Location: index.php?page=dashboard");
                exit();
                

        } else {
            $error = "Correo electrónico o contraseña incorrectos.";
        }
        
        
    }
}

function iniciarSesionDemo($pdo) {
    $stmt = $pdo->prepare('SELECT * FROM usuario WHERE CodUsuario = :id AND Estado = 1 LIMIT 1');
    $stmt->execute(['id' => 1]);
    $user = $stmt->fetch();

    if (!$user) {
        header('Location: index.php?page=login&demo_error=usuario');
        exit();
    }

    session_regenerate_id(true);
    $_SESSION['user'] = $user['NombreUsuario'];
    $_SESSION['NombreUsuario'] = $user['NombreUsuario'];
    $_SESSION['CodUsuario'] = $user['CodUsuario'];
    $_SESSION['CorreoElectronico'] = $user['CorreoElectronico'];
    $_SESSION['CodRol'] = $user['CodRol'] ?? 2;
    $_SESSION['NombreRol'] = $user['NombreRol'] ?? 'Usuario';
    $_SESSION['modo_demo'] = true;
}
