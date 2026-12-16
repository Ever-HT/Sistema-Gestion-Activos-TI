<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Empresa X | Login</title>
    <!--<link rel="icon" type="image/png" href="public/img/IconoTorre.png">-->
    <link rel="stylesheet" href="public/css/variables.css">
    <link rel="stylesheet" href="public/css/login.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0">
</head>
<body class="login-page">
    <div class="login-container">
       <!-- <img src="public/img/LogoConSlogan2.webp" alt="Logo" class="logo-login">-->
        <h2>Sistema de Gestión de Activos</h2>
        
        <form action="index.php?page=login" method="POST">
            <div class="form-group">
                <label>Correo Electrónico:</label>
                <input type="email" name="usuario" required placeholder="Ingresa tu correo electrónico">
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <div class="password-container">
                    <input type="password" name="password" id="password" required placeholder="Ingresa su contraseña">
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <span class="material-symbols-rounded" id="eye-icon">visibility</span>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn-evertech">Ingresar</button>
        </form>

        <a class="btn-evertech" href="index.php?page=demo-login" style="display:block; text-align:center; text-decoration:none; margin-top:14px;">Ver Demo (Acceso Directo)</a>
        <p style="text-align:center; margin-top:8px;">Explora todos los módulos sin registro (modo solo lectura)</p>

        <?php if(isset($error)): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>
        <?php if (isset($_GET['demo_error'])): ?>
            <p class="error-msg">No se pudo iniciar la demo porque no existe un usuario activo para consulta.</p>
        <?php endif; ?>
    </div>
    
    <script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.textContent = 'visibility_off';
        } else {
            passwordInput.type = 'password';
            eyeIcon.textContent = 'visibility';
        }
    }
    </script>
</body>
</html>
