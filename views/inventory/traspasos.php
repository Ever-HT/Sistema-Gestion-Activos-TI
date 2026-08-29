<?php 
$esAdmin = tienePermiso(1); 
$esUser = tienePermiso(2); 

$listaTraspasos = $listaTraspasos ?? [];
$datosFormulario = $datosFormulario ?? ['activos' => [], 'usuarios' => [], 'ubicaciones' => []];
?>

<div class="inventory-hero-container">
    <div class="hero-main-box">
        <div class="hero-info">
            <div class="hero-badge">Módulo de Logística</div>
            <h1><i class="fa-solid fa-exchange-alt"></i> Gestión de Traspasos</h1>
            <p>
                Bienvenido al módulo. Aquí puedes gestionar todos los traspasos 
                de activos entre usuarios y ubicaciones de forma segura.
            </p>
            <div class="hero-guidelines">
                <span><i class="fa-solid fa-user-minus"></i> <strong>Origen:</strong> Quién entrega el activo.</span>
                <span><i class="fa-solid fa-user-plus"></i> <strong>Destino:</strong> Quién recibe el activo.</span>
                <span><i class="fa-solid fa-chart-line"></i> <strong>Estadísticas:</strong> <?= count($listaTraspasos); ?> registros</span>
            </div>
        </div>
        
        <div class="hero-quick-stats">
            <div class="q-card">
                <span class="q-number"><?= count($listaTraspasos); ?></span>
                <span class="q-text">Total</span>
            </div>
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaTraspasos, fn($t) => ($t['Estado'] ?? 0) == 1)); ?></span>
                <span class="q-text">Activos</span>
            </div>
        </div>
    </div>
</div>

<div class="action-bar">
    <div class="search-container">
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" id="searchInput" placeholder="Buscar por activo, usuario o fecha..." onkeyup="filtrarTraspasos()">
            <button class="btn-clear-search" onclick="limpiarBusqueda()" title="Limpiar búsqueda">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <small id="searchResults" class="search-helper"></small>
    </div>
    <div style="display: flex; gap: 10px;">
    
    <a href="index.php?page=transfers&action=reporte" target="_blank" class="btn-evertech" style="background-color: #0d315e; text-decoration: none;">
        <i class="fa-solid fa-file-pdf"></i> Reporte PDF
    </a>

    <?php if ($esAdmin): ?>
    <button class="btn-evertech" onclick="openModal('modalTraspaso')">
        <i class="fa-solid fa-plus"></i> Nuevo Traspaso
    </button>
    <?php endif; ?>

</div>
</div>

<div class="table-container">
    <table class="tp-table" id="tablaTraspasos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Activo</th>
                <th>Código de Activo</th>
                <th>Características</th>
                <th>Usuario Origen</th>
                <th>Usuario Destino</th>
                <th>Sucursal Origen</th> 
                <th>Sucursal Actual</th>
                <th>Fecha</th>
                <th>Observaciones</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($listaTraspasos)): ?>
            <?php $nro = 1; foreach($listaTraspasos as $t): ?>
            <?php if ($t['Estado'] == 1): ?>

                <tr>
                    <td><?= $nro++; ?></td>
                    <td><strong><?= htmlspecialchars($t['NombreActivo'] ?? ''); ?></strong></td>
                    <td><span class="qr-badge"><?= htmlspecialchars($t['Serie'] ?? ''); ?></span></td>
                    <td><?= htmlspecialchars($t['Caracteristicas'] ?? 'Sin detalles'); ?></td>
                    <td><?= htmlspecialchars($t['UsuarioOrigen'] ?? 'No asignado'); ?></td>
                    <td><?= htmlspecialchars($t['UsuarioDestino'] ?? 'No asignado'); ?></td>
            
                    <!--<td><strong><-?= htmlspecialchars($t['SucursalActual'] ?? 'Sin asignar'); ?></strong></td>-->
                    <td><span class="badge bg-blue"><?= htmlspecialchars($t['SucursalOrigen'] ?? 'Sin asignar'); ?></span></td>
                    <td><strong><?= htmlspecialchars($t['SucursalActual'] ?? 'Sin asignar'); ?></strong></td>
                    <td><?= date('d/m/Y', strtotime($t['FechaTraspaso'])); ?></td>
                    <td><?= htmlspecialchars($t['Observaciones'] ?? 'N/A'); ?></td>
                    <td>
                        <span class="badge <?= ($t['Estado'] == 1) ? 'bg-green' : 'bg-red'; ?>">
                            <?= $t['Estado'] == 1 ? 'Activo' : 'Inactivo'; ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($esAdmin): ?>
                        <button class="btn-small btn-visibility" title="Editar Traspaso" 
                            onclick='editarTraspaso(<?= json_encode($t, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'>
                            <span class="material-symbols-rounded">visibility</span> 
                        </button>
                        <button class="btn-small btn-delete" title="Eliminar" onclick="confirmarEliminarTraspaso(<?= $t['CodTraspaso']; ?>)">
                            <span class="material-symbols-rounded">delete</span>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?> 
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="11" style="text-align:center;">No hay traspasos registrados en el sistema.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="modalTraspaso" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header modal-header-relative">
            <h3 class="text-center"><strong>Registra Nuevo Traspaso</strong></h3>
            <p class="modal-subtitle">En este Formulario podrás registrar un nuevo traspaso de un activo.</p>
            <span class="close-btn" onclick="closeModal('modalTraspaso')">&times;</span>
        </div>
        
        <form action="index.php?page=transfers&action=save" method="POST" id="formTraspaso">
            <div class="modal-body">
                    <div class="form-group">
                        <label>Activo a Traspasar:</label>
                        <select name="activo" id="select_activo" onchange="autocompletarOrigen()" required>
                            <option value="">Seleccionar Activo</option>
                            
                            <?php foreach($datosFormulario['activos'] as $a): ?>
                                <option value="<?= $a['CodActivo'] ?? ''; ?>" 
                                        data-ubicacion-id="<?= $a['CodUbicacion'] ?? ''; ?>"
                                        data-ubicacion-nombre="<?= htmlspecialchars($a['NombreSucursal'] ?? ''); ?>"
                                        data-caracteristicas="<?= htmlspecialchars($a['Caracteristicas'] ?? ''); ?>"
                                        data-usuario="<?= $a['CodUsuario'] ?? ''; ?>">
                                    <?= htmlspecialchars(($a['NombreActivo'] ?? 'Desconocido') . ' - ' . ($a['Serie'] ?? '')); ?>
                                </option>
                            <?php endforeach; ?>
                            
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Características del Activo:</label>
                        <textarea id="infoCaracteristicas" readonly disabled style="background-color: #f5f5f5;" placeholder="Selecciona un activo para ver sus detalles..."></textarea>
                    </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Sucursal Origen:</label>
                        <input type="text" id="nombre_origen_visual" readonly style="background-color: #f3f4f6; cursor: not-allowed;" placeholder="Se autocompleta al elegir activo...">                      
                        <input type="hidden" name="ubicacion_origen" id="cod_origen_oculto">
                    </div>
                    
                    <div class="form-group">
                        <label>Sucursal Destino:</label>
                        <select name="ubicacion_destino" id="ubicacion_destino" required>
                            <option value="">Seleccionar Destino</option>
                            <?php foreach($datosFormulario['ubicaciones'] as $ub): ?>
                                <option value="<?= $ub['CodUbicacion']; ?>"><?= htmlspecialchars($ub['NombreSucursal']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Usuario Origen:</label>
                            <select id="inputOrigenVisual" disabled required style="background-color: #f3f4f6; cursor: not-allowed;">
                                <option value="">Esperando activo...</option>
                                <?php foreach($datosFormulario['usuarios'] as $usuario): ?>
                                    <option value="<?= $usuario['CodUsuario']; ?>"><?= htmlspecialchars($usuario['NombreUsuario']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            
                            <input type="hidden" name="usuario_origen" id="inputOrigenOculto">
                        </div>

                        <div class="form-group">
                            <label>Usuario Destino:</label>
                            <select name="usuario_destino" id="inputDestino" required>
                                <option value="">Seleccionar Destino</option>
                                <?php foreach($datosFormulario['usuarios'] as $usuario): ?>
                                    <option value="<?= $usuario['CodUsuario']; ?>"><?= htmlspecialchars($usuario['NombreUsuario']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha del Traspaso:</label>
                        <input type="date" name="fecha_traspaso" value="<?= date('Y-m-d'); ?>" required readonly>
                    </div>

                    <div class="form-group">
                        <label>Observaciones:</label>
                        <textarea name="observaciones" placeholder="Escriba si tiene alguna observación..." required></textarea>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalTraspaso')">Cancelar</button>
                <button type="button" class="btn-evertech" onclick="validarYGuardarTraspaso()">Registrar Traspaso</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEliminarTraspaso" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Eliminación</h3>
            <span class="close-btn" onclick="closeModal('modalEliminarTraspaso')">&times;</span>
        </div>
        <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar este registro de traspaso?</p>
            <p style="color: #4472ef; font-weight: bold;">Esta acción no se puede deshacer.</p>
            <input type="hidden" id="traspasoIdEliminar">
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalEliminarTraspaso')">Cancelar</button>
            <button type="button" class="btn-evertech btn-danger" onclick="eliminarTraspaso()">Eliminar</button>
        </div>
    </div>
</div>

<div id="modalEditarTraspaso" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3><strong>Editar Traspaso</strong></h3>
            <span class="close-btn" onclick="closeModal('modalEditarTraspaso')">&times;</span>
        </div>
        
        <form action="index.php?page=transfers&action=update" method="POST" id="formEditarTraspaso">
            <input type="hidden" name="cod_traspaso" id="editCodTraspaso">
            
            <div class="modal-body">
                
                <div class="form-group">
                    <label>Activo:</label>
                    <select name="activo" id="editActivo" onchange="actualizarInfoEdicion()" required>
                        <option value="">Seleccionar Activo</option>
                        <?php foreach($datosFormulario['activos'] as $activo): ?>
                            <option value="<?= $activo['CodActivo']; ?>"
                                    data-caracteristicas="<?= htmlspecialchars($activo['Caracteristicas'] ?? ''); ?>"
                                    data-sucursal="<?= htmlspecialchars($activo['NombreSucursal'] ?? 'Sin asignar'); ?>">
                                <?= htmlspecialchars(($activo['NombreActivo'] ?? '') . " - " . ($activo['Serie'] ?? '')); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Características del Activo:</label>
                    <textarea id="editCaracteristicas" readonly disabled style="background-color: #f5f5f5;" placeholder="Selecciona un activo para ver sus detalles..."></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Sucursal Origen:</label>
                        <input type="text" id="editSucursalOrigenVisual" readonly disabled style="background-color: #e4d9d956;" placeholder="De dónde salió...">
                        <input type="hidden" name="ubicacion_origen" id="editUbicacionOrigenOculto">
                    </div>
                    
                    <div class="form-group">
                        <label>Sucursal Actual:</label>
                        <select name="ubicacion_destino" id="editUbicacionDestino" onchange="validarSucursales('editUbicacionOrigenOculto', 'editUbicacionDestino')" required>
                            <option value="">Seleccionar Destino</option>
                            <?php foreach($datosFormulario['ubicaciones'] as $ub): ?>
                                <option value="<?= $ub['CodUbicacion']; ?>"><?= htmlspecialchars($ub['NombreSucursal']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Usuario Origen:</label>
                        <select name="usuario_origen" id="editOrigen" readonly disabled>
                            <?php foreach($datosFormulario['usuarios'] as $usuario): ?>
                                <option value="<?= $usuario['CodUsuario']; ?>"><?= htmlspecialchars($usuario['NombreUsuario']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Usuario Destino:</label>
                        <select name="usuario_destino" id="editDestino" required>
                            <?php foreach($datosFormulario['usuarios'] as $usuario): ?>
                                <option value="<?= $usuario['CodUsuario']; ?>"><?= htmlspecialchars($usuario['NombreUsuario']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha:</label>
                        <input type="date" name="fecha_traspaso" id="editFecha" required readonly>
                    </div>
                    <div class="form-group">
                        <label>Estado:</label>
                        <select name="estado" id="editEstado">
                            <option value="1">Activo</option>
                            <option value="0">Inactivo</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Observaciones:</label>
                    <textarea name="observaciones" id="editObservaciones" required></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditarTraspaso')">Cancelar</button>
                <button type="button" class="btn-evertech" onclick="validarYEditarTraspaso()">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<script>

function validarUsuarios(origenId, destinoId) {
    const origen = document.getElementById(origenId).value;
    const destino = document.getElementById(destinoId).value;
    
    if (origen !== "" && destino !== "" && origen === destino) {
        alert("El usuario de destino no puede ser el mismo que el usuario de origen.");
        document.getElementById(destinoId).value = ""; 
        return false;
    }
    return true;
}

function validarSucursales(origenId, destinoId) {
    const origenInput = document.getElementById(origenId);
    const destinoInput = document.getElementById(destinoId);
    
    if (!origenInput || !destinoInput) return true;

    const origen = origenInput.value;
    const destino = destinoInput.value;
    
    if (origen !== "" && destino !== "" && origen == destino) {
        alert(" La sucursal de destino no puede ser la misma que la sucursal de origen.");
        destinoInput.value = ""; 
        return false;
    }
    return true;
}

document.getElementById('inputDestino').addEventListener('change', () => validarUsuarios('inputOrigenOculto', 'inputDestino'));
document.getElementById('editDestino').addEventListener('change', () => validarUsuarios('editOrigen', 'editDestino'));
document.getElementById('editOrigen').addEventListener('change', () => validarUsuarios('editOrigen', 'editDestino'));

document.getElementById('ubicacion_destino').addEventListener('change', () => validarSucursales('cod_origen_oculto', 'ubicacion_destino'));
document.getElementById('editUbicacionDestino').addEventListener('change', () => validarSucursales('editUbicacionOrigenOculto', 'editUbicacionDestino'));


function validarYGuardarTraspaso() {
    const selectActivo = document.getElementById('select_activo');
    const activo = selectActivo ? selectActivo.value : "";
    const origen = document.getElementById('inputOrigenOculto').value;
    const destino = document.getElementById('inputDestino').value;
    const ubiDestino = document.getElementById('ubicacion_destino').value;
    
    if (!activo || !origen || !destino || !ubiDestino) {
        alert('Por favor, selecciona el activo, la sucursal de destino y los usuarios involucrados.');
        return;
    }

    if (validarUsuarios('inputOrigenOculto', 'inputDestino') && validarSucursales('cod_origen_oculto', 'ubicacion_destino')) {
        document.getElementById('formTraspaso').submit();
    }
}

function validarYEditarTraspaso() {
    const activo = document.getElementById('editActivo').value;
    const origen = document.getElementById('editOrigen').value;
    const destino = document.getElementById('editDestino').value;
    const ubiDestino = document.getElementById('editUbicacionDestino').value;
    
    if (!activo || !origen || !destino || !ubiDestino) {
        alert('Por favor, completa todos los campos requeridos.');
        return;
    }

    if (validarUsuarios('editOrigen', 'editDestino') && validarSucursales('editUbicacionOrigenOculto', 'editUbicacionDestino')) {
        document.getElementById('formEditarTraspaso').submit();
    }
}

function autocompletarOrigen() {
    const selectActivo = document.getElementById('select_activo');
    if (!selectActivo) return;

    const opcion = selectActivo.options[selectActivo.selectedIndex];

    const sucursalVisual = document.getElementById('nombre_origen_visual');
    const sucursalOculta = document.getElementById('cod_origen_oculto');
    const infoCaracteristicas = document.getElementById('infoCaracteristicas');
    const inputOrigenVisual = document.getElementById('inputOrigenVisual');
    const inputOrigenOculto = document.getElementById('inputOrigenOculto');

    if (!opcion.value) {
        if(sucursalVisual) sucursalVisual.value = "";
        if(sucursalOculta) sucursalOculta.value = "";
        if(infoCaracteristicas) infoCaracteristicas.value = "";
        if(inputOrigenVisual) inputOrigenVisual.value = "";
        if(inputOrigenOculto) inputOrigenOculto.value = "";
        return;
    }

    if(sucursalVisual) sucursalVisual.value = opcion.getAttribute('data-ubicacion-nombre') || "Sin sucursal asignada";
    if(sucursalOculta) sucursalOculta.value = opcion.getAttribute('data-ubicacion-id') || "";
    if(infoCaracteristicas) infoCaracteristicas.value = opcion.getAttribute('data-caracteristicas') || "Sin detalles";
    if(inputOrigenVisual) inputOrigenVisual.value = opcion.getAttribute('data-usuario') || "";
    if(inputOrigenOculto) inputOrigenOculto.value = opcion.getAttribute('data-usuario') || "";

    validarUsuarios('inputOrigenOculto', 'inputDestino');
    validarSucursales('cod_origen_oculto', 'ubicacion_destino');
}

function actualizarInfoEdicion() {
    const selectActivo = document.getElementById('editActivo');
    const infoCaracteristicas = document.getElementById('editCaracteristicas');
    
    if (selectActivo.selectedIndex > 0) {
        const opcionSeleccionada = selectActivo.options[selectActivo.selectedIndex];
        const caracteristicas = opcionSeleccionada.getAttribute('data-caracteristicas');
        
        infoCaracteristicas.value = caracteristicas || 'El activo no tiene características registradas.';
        
        const idUbicacion = opcionSeleccionada.getAttribute('data-ubicacion-id');
        const nombreUbicacion = opcionSeleccionada.getAttribute('data-sucursal');
        
        document.getElementById('editUbicacionOrigenOculto').value = idUbicacion || '';
        document.getElementById('editSucursalOrigenVisual').value = nombreUbicacion || 'Sin asignar';

    } else {
        infoCaracteristicas.value = "";
        document.getElementById('editUbicacionOrigenOculto').value = "";
        document.getElementById('editSucursalOrigenVisual').value = "";
    }
    
    validarSucursales('editUbicacionOrigenOculto', 'editUbicacionDestino');
}


function editarTraspaso(datos) {
    document.getElementById('editCodTraspaso').value = datos.CodTraspaso;
    
    const selectActivo = document.getElementById('editActivo');
    if (selectActivo) {
        selectActivo.value = datos.CodActivo;
        document.getElementById('editCaracteristicas').value = datos.Caracteristicas || 'Sin detalles';
    }
    
    if (document.getElementById('editOrigen')) document.getElementById('editOrigen').value = datos.CodUsuarioAnterior;
    if (document.getElementById('editDestino')) document.getElementById('editDestino').value = datos.CodUsuarioResponsable;
    
    document.getElementById('editUbicacionOrigenOculto').value = datos.CodUbicacionDestino || '';
    document.getElementById('editSucursalOrigenVisual').value = datos.SucursalOrigen || 'Sin asignar';

    if (document.getElementById('editUbicacionDestino')) {
        document.getElementById('editUbicacionDestino').value = datos.CodUbicacionActual || '';
    }

    if (datos.FechaTraspaso) {
        document.getElementById('editFecha').value = datos.FechaTraspaso.split(' ')[0];
    }
    document.getElementById('editObservaciones').value = datos.Observaciones || '';
    document.getElementById('editEstado').value = datos.Estado;

    openModal('modalEditarTraspaso');
}

function confirmarEliminarTraspaso(id) {
    document.getElementById('traspasoIdEliminar').value = id;
    openModal('modalEliminarTraspaso');
}

function eliminarTraspaso() {
    const id = document.getElementById('traspasoIdEliminar').value;
    window.location.href = `index.php?page=transfers&action=delete&id=${id}`;
}

function filtrarTraspasos() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#tablaTraspasos tbody tr');
    let count = 0;

    rows.forEach(row => {
        if (row.cells.length < 5) return;
        const text = row.innerText.toLowerCase();
        const show = text.includes(query);
        row.style.display = show ? '' : 'none';
        if (show) count++;
    });
    
    document.getElementById('searchResults').innerText = query ? `Encontrados: ${count}` : 'Mostrando todos';
}
function limpiarBusqueda() {
    document.getElementById("searchInput").value = "";
    filtrarTraspasos(); 
    document.getElementById("searchInput").focus(); 
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal-overlay').forEach(m => m.style.display = 'none');
    }
});
</script>