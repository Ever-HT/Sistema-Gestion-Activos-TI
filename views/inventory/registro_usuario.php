<?php
$listaUsuarios = $listaUsuarios ?? [];
$listaAreas = $listaAreas ?? [];
if (!isset($esAdmin)) {
    $esAdmin = (isset($_SESSION['CodRol']) && $_SESSION['CodRol'] == 1);
}

if (!isset($esUser)) {
    $esUser = (isset($_SESSION['CodRol']) && $_SESSION['CodRol'] == 2);
}
?>
<div class="inventory-hero-container">
    <div class="hero-main-box">
        <div class="hero-info">
            <div class="hero-badge">Módulo de Administración</div>
            <h1><i class="fa-solid fa-users-gear"></i> Gestión de Personal</h1>
            <p>
                Bienvenido al módulo de <strong>Tecnopreco</strong>. Aquí puedes administrar todos los usuarios 
                del sistema, gestionar accesos y permisos. Utiliza el buscador para localizar usuarios por 
                <strong>nombre</strong> o <strong>correo electrónico</strong>.
            </p>
            <div class="hero-guidelines">
                <span><i class="fa-solid fa-user-plus"></i> <strong>Registro:</strong> Crea nuevas cuentas.</span>
                <span><i class="fa-solid fa-shield-halved"></i> <strong>Permisos:</strong> Controla accesos.</span>
                <span><i class="fa-solid fa-chart-line"></i> <strong>Estadísticas:</strong> <?= count($listaUsuarios ?? []); ?> usuarios registrados</span>
            </div>
        </div>
        <div class="hero-quick-stats">
            <div class="q-card">
                <span class="q-number"><?= count($listaUsuarios ?? []); ?></span>
                <span class="q-text">Total Usuarios</span>
            </div>
            
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaUsuarios ?? [], function($u) { return $u['Estado'] == 1; })); ?></span>
                <span class="q-text">Activos</span>
            </div>
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaUsuarios ?? [], function($u) { return $u['Estado'] == 0; })); ?></span>
                <span class="q-text">Inactivos</span>
            </div>
        </div>
    </div>
</div>

<div class="action-bar">
    <div class="search-container">
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" id="searchInput" placeholder="Buscar por nombre o correo electrónico..." onkeyup="filtrarUsuarios()">
            <button class="btn-clear-search" onclick="limpiarBusqueda()" title="Limpiar búsqueda">
                <i class="fa-solid fa-times"></i>
            </button>  
        </div>
    </div>
    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=users&action=reporte" target="_blank" class="btn-evertech" style="background-color: #0d315e; text-decoration: none;">
            <i class="fa-solid fa-file-pdf"></i>Reporte PDF
        </a>

        <?php if ($esAdmin): ?>
        <button class="btn-evertech" onclick="resetearModalUsuario(); openModal('modalUsuario')">
            <i class="fa-solid fa-user-plus"></i> Nuevo Usuario
        </button>
        <?php endif; ?>
    </div>
</div>

<div class="table-container">
    <table class="tp-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Completo</th>
                <th>Carnet de Identidad</th>
                <th>Correo Electrónico</th>
                <th>Teléfono</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($listaUsuarios)): ?>
            <?php 
                $nro = 1;
                foreach($listaUsuarios as $u): ?>
            <tr>
                <td><?= $nro++; ?></td>
                <td><strong><?= $u['NombreUsuario']; ?></strong></td>
                <td><?= $u['CarnetDeIdentidad'] ?? 'N/A'; ?></td>
                <td><?= $u['CorreoElectronico']; ?></td>
                <td><?= $u['TelefonoContacto']; ?></td>
                <td>
                    <?php if($u['Estado'] == 1): ?>
                        <span class="badge bg-green">Activo</span>
                    <?php else: ?>
                        <span class="badge bg-red">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($esAdmin): ?>
                    <button class="btn-small btn-visibility" title="Editar Usuario" onclick="abrirModalEditar(<?= htmlspecialchars(json_encode($u), ENT_QUOTES, 'UTF-8'); ?>)">
                        <span class="material-symbols-rounded">account_circle</span>
                    </button>       
                    <button class="btn-small btn-delete" title="Eliminar Usuario" onclick="confirmarEliminarUsuario(<?= $u['CodUsuario']; ?>)">
                        <span class="material-symbols-rounded">delete</span>
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align:center;">No hay personal registrado en Tecnopreco.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="modalUsuario" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalUsuarioTitle"><strong>Registrar Nuevo Usuario</strong></h3>
            <p class="modal-subtitle">En este formulario puedes registrar o actualizar un usuario</p>
            <span class="close-btn" onclick="closeModal('modalUsuario')">&times;</span>
        </div>
        
        <form action="index.php?page=users&action=save" method="POST">
            <input type="hidden" name="id_usuario" id="id_usuario" value="">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre Completo:</label>
                        <input type="text" name="nombre" placeholder="Ingresa tu nombre" required 
                               oninput="this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑ\s]/g, '');"
                               pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                               title="Solo se permiten letras y espacios">
                    </div>
                    <div class="form-group">
                        <label>Correo Electrónico:</label>
                        <input type="email" name="correo" placeholder="Ingresa tu correo electrónico" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Número de Celular:</label>
                        <input type="text" name="telefono" id="telefono" placeholder="Escriba su número" 
                            maxlength="8" minlength="8" required
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            title="Debe tener exactamente 8 números">
                    </div>
                    <div class="form-group">
                        <label>Carnet de Identidad:</label>
                        <input type="text" name="carnet" id="carnet" placeholder="Número de Carnet" 
                            maxlength="8" required
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            title="Solo números">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Asignar Área:</label>
                        <select name="tipo_area" id="tipo_area" required>
                            <option value="">Seleccione el Área</option>
                            <?php if (!empty($listaAreas)): ?>
                                <?php foreach($listaAreas as $area): ?>
                                    <option value="<?= $area['CodArea']; ?>"><?= $area['NombreArea']; ?></option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="">No hay áreas cargadas</option>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Tipo de Rol:</label>
                        <select name="tipo_rol" id="tipo_rol" required>
                            <option value="">Seleccione el Rol a asignar</option>
                            <option value="1">Administrador</option>
                            <option value="2">Usuario Estándar</option>
                        </select>
                    </div>
                </div>

                 <div id="passwordFields" style="display: none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="pass">Actualizar Contraseña <small>(Opcional)</small>:</label>
                            <div class="password-container">
                                <input type="password" id="pass" name="pass" placeholder="Ingresa nueva contraseña">
                                <button type="button" class="toggle-password" onclick="togglePassword('pass', this)">
                                    <span class="material-symbols-rounded">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pass_confirm">Confirmar Contraseña:</label>
                            <div class="password-container">
                                <input type="password" id="pass_confirm" placeholder="Confirma nueva contraseña">
                                <button type="button" class="toggle-password" onclick="togglePassword('pass_confirm', this)">
                                    <span class="material-symbols-rounded">visibility</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="newUserPasswordFields">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="pass_new">Contraseña:</label>
                            <div class="password-container">
                                <input type="password" id="pass_new" name="pass" placeholder="Crea tu contraseña" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('pass_new', this)">
                                    <span class="material-symbols-rounded">visibility</span>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pass_confirm_new">Confirmar Contraseña:</label>
                            <div class="password-container">
                                <input type="password" id="pass_confirm_new" placeholder="Repite tu contraseña" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('pass_confirm_new', this)">
                                    <span class="material-symbols-rounded">visibility</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalUsuario')">Cancelar</button>
                <button type="button" class="btn-evertech" onclick="validarYEnviarUsuario()">Guardar Usuario</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEliminarUsuario" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Eliminación de Usuario</h3>
            <span class="close-btn" onclick="closeModal('modalEliminarUsuario')">&times;</span>
        </div>
        
        <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar este usuario?</p>
            <p style="color: #4472ef; font-weight: bold;">El usuario quedará inactivo en el sistema.</p>
            <input type="hidden" id="usuarioIdEliminar">
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalEliminarUsuario')">Cancelar</button>
            <button type="button" class="btn-evertech btn-danger" onclick="eliminarUsuario()">Eliminar Usuario</button>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, button) {
    const passwordInput = document.getElementById(inputId);
    const icon = button.querySelector('.material-symbols-rounded');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.textContent = 'visibility_off';
    } else {
        passwordInput.type = 'password';
        icon.textContent = 'visibility';
    }
}

function resetearModalUsuario() {
    document.querySelector('form').reset();
    document.getElementById('id_usuario').value = '';
    document.getElementById('modalUsuarioTitle').innerHTML = '<strong>Registrar Nuevo Usuario</strong>';
    
    document.getElementById('pass_new').setAttribute('name', 'pass');
    document.getElementById('pass').removeAttribute('name');

    document.getElementById('newUserPasswordFields').style.display = 'block';
    document.getElementById('passwordFields').style.display = 'none';
    
    document.getElementById('pass_new').setAttribute('required', 'required');
    document.getElementById('pass_confirm_new').setAttribute('required', 'required');
}

function mostrarCamposEdicion() {
    document.getElementById('newUserPasswordFields').style.display = 'none';
    document.getElementById('passwordFields').style.display = 'block';
    
    document.getElementById('pass').setAttribute('name', 'pass');
    document.getElementById('pass_new').removeAttribute('name');

    document.getElementById('pass_new').removeAttribute('required');
    document.getElementById('pass_confirm_new').removeAttribute('required');
}

function abrirModalEditar(usuario) {
    document.getElementById('modalUsuarioTitle').innerHTML = '<strong>Editar Usuario</strong>';
    
    document.getElementById('id_usuario').value = usuario.CodUsuario;
    document.querySelector('input[name="nombre"]').value = usuario.NombreUsuario;
    document.querySelector('input[name="correo"]').value = usuario.CorreoElectronico;
    document.querySelector('input[name="telefono"]').value = usuario.TelefonoContacto;
    document.querySelector('input[name="carnet"]').value = usuario.CarnetDeIdentidad;
    
    document.getElementById('tipo_area').value = usuario.CodArea;
    document.getElementById('tipo_rol').value = usuario.CodRol;
    
    mostrarCamposEdicion();
    
    const pass = document.getElementById('pass');
    const passConfirm = document.getElementById('pass_confirm');
    if (pass) pass.value = '';
    if (passConfirm) passConfirm.value = '';
    
    openModal('modalUsuario');
}

function validarYEnviarUsuario() {
    const idUsuario = document.getElementById('id_usuario').value;
    const carnet = document.getElementById('carnet').value;
    const telefono = document.getElementById('telefono').value;
    let pass, passConfirm;
    
    if (idUsuario) {
        pass = document.getElementById('pass').value;
        passConfirm = document.getElementById('pass_confirm').value;
        
        if (pass && pass !== passConfirm) {
            alert('Las contraseñas no coinciden. Por favor, verifica e intenta de nuevo.');
            return false;
        }
        if (pass && pass.length < 6) {
            alert('La contraseña debe tener al menos 6 caracteres.');
            return false;
        }
    } else {
        pass = document.getElementById('pass_new').value;
        passConfirm = document.getElementById('pass_confirm_new').value;
        
        if (pass !== passConfirm) {
            alert('Las contraseñas no coinciden. Por favor, verifica e intenta de nuevo.');
            return false;
        }
        if (pass.length < 6) {
            alert('La contraseña debe tener al menos 6 caracteres.');
            return false;
        }
    }
    
    const carnetRegex = /^[0-9]{6,8}$/;
    if (!carnetRegex.test(carnet)) {
        alert('El carnet debe contener solo números.');
        return false;
    }
    
    const telRegex = /^[0-9]{8}$/;
    if (!telRegex.test(telefono)) {
        alert('El teléfono debe tener exactamente 8 dígitos numéricos.');
        return false;
    }
    
    document.querySelector('form').submit();
}

function confirmarEliminarUsuario(idUsuario) {
    document.getElementById('usuarioIdEliminar').value = idUsuario;
    openModal('modalEliminarUsuario');
}

function eliminarUsuario() {
    const idUsuario = document.getElementById('usuarioIdEliminar').value;
    window.location.href = `index.php?page=users&action=delete&id=${idUsuario}`;
}

function filtrarUsuarios() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const tableRows = document.querySelectorAll('.table-container tbody tr');
    
    tableRows.forEach(row => {
        const nombreCell = row.cells[1]; 
        const carnetCell = row.cells[2]; 
        const correoCell = row.cells[3]; 
        
        if (nombreCell && carnetCell && correoCell) {
            const nombreText = nombreCell.textContent.toLowerCase();
            const carnetText = carnetCell.textContent.toLowerCase();
            const correoText = correoCell.textContent.toLowerCase();
            
            const matchNombre = nombreText.includes(searchInput);
            const matchCarnet = carnetText.includes(searchInput);
            const matchCorreo = correoText.includes(searchInput);
            
            if (matchNombre || matchCarnet || matchCorreo) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}

function limpiarBusqueda() {
    document.getElementById('searchInput').value = '';
    filtrarUsuarios();
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        limpiarBusqueda();
    }
});
</script>