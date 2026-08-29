<?php
$esAdmin = tienePermiso(1);
$esUser = tienePermiso(2);
?>

<div class="inventory-hero-container">
    <div class="hero-main-box">
        <div class="hero-info">
            <div class="hero-badge">Módulo de Gestión</div>
            <h1><i class="fa-solid fa-wrench"></i> Mantenimiento de Activos</h1>
            <p>
                Bienvenido al módulo de <strong>Tecnopreco</strong>. Administra reparaciones y seguimientos técnicos de los activos fijos.
            </p>
            <div class="hero-guidelines">
                <span><i class="fa-solid fa-tools"></i> <strong>Registro:</strong> Documenta cada intervención.</span>
                <span><i class="fa-solid fa-chart-line"></i> <strong>Estadísticas:</strong> <?= count($listaMantenimientos ?? []); ?> registrados</span>
            </div>
        </div>
        
        <div class="hero-quick-stats">
            <div class="q-card">
                <span class="q-number"><?= count($listaMantenimientos ?? []); ?></span>
                <span class="q-text">Total</span>
            </div>
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaMantenimientos ?? [], function($m) { return $m['Estado'] == 2; })); ?></span>
                <span class="q-text">Completados</span>
            </div>
        </div>
    </div>
</div>

<div class="action-bar">
    <div class="search-container">
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" id="searchInput" placeholder="Buscar por código o activo..." onkeyup="filtrarMantenimientos()">
            <button class="btn-clear-search" onclick="limpiarBusqueda()"><i class="fa-solid fa-times"></i></button>
        </div>
    </div>

    <div style="display: flex; gap: 10px;">
    <a href="index.php?page=maintenance&action=reporte" target="_blank" class="btn-evertech" style="background-color: #0d315e; text-decoration: none;">
        <i class="fa-solid fa-file-pdf"></i>Reporte PDF
    </a>
    <?php if ($esAdmin): ?>
    <button class="btn-evertech" onclick="openModalConFecha('modalMantenimiento')">
        <i class="fa-solid fa-plus"></i> Nuevo Mantenimiento
    </button>
    <?php endif; ?>
</div>
</div>

<div class="table-container" id="tablaMantenimientos">
    <table class="tp-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Responsable</th>
                <th>Activo</th>
                <th>Origen</th>
                <th>Clasificación</th>
                <th>Trabajo Realizado</th>
                <th>Costo (Bs.)</th>
                <th>Ultimo Mantenimiento</th>
                <th>Proxima Revisión</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($listaMantenimientos)): ?>
            <?php $nro = 1; foreach($listaMantenimientos as $m): ?>
            <tr>
                <td><?= $nro++; ?></td>
                <td><?= $m['NombreUsuario'] ?? 'Sin asignar'; ?></td>
                <td><?= $m['NombreActivo']; ?></td>
                <td><span class="badge bg-gray"><?= $m['TipoDeMantenimiento'] ?? 'N/A'; ?></span></td>
                <td><?= $m['DescripcionMantenimeinto'] ?? 'N/A'; ?></td>
                <td><?= $m['Descripcion']; ?></td>
                <td><strong><?= number_format($m['Costo'] ?? 0, 2, '.', ','); ?></strong></td>
                <td><?= date('d/m/Y H:i', strtotime($m['FechaHoraMantenimiento'])); ?></td>
                <td><?= !empty($m['FechaProximoMantenimiento']) ? date('d/m/Y', strtotime($m['FechaProximoMantenimiento'])) : 'N/A'; ?></td>
                <td>
                    <?php 
                    $estados = [1 => 'bg-yellow', 2 => 'bg-green', 0 => 'bg-red'];
                    $textos = [1 => 'Pendiente', 2 => 'Completado', 0 => 'Cancelado'];
                    $clase = $estados[$m['Estado']] ?? 'bg-gray';
                    $texto = $textos[$m['Estado']] ?? 'Desconocido';
                    ?>
                    <span class="badge <?= $clase; ?>"><?= $texto; ?></span>
                </td>
                <td>
                    <?php if ($esAdmin): ?>
                    <button class="btn-small btn-visibility" title="Editar Mantenimiento" onclick="abrirModalEditar(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8'); ?>)">
                        <span class="material-symbols-rounded">visibility</span>
                    </button>
                    <button class="btn-small btn-delete" title="Eliminar Mantenimiento" onclick="confirmarEliminarMantenimiento(<?= $m['CodMantenimiento']; ?>)">
                        <span class="material-symbols-rounded">delete</span>
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="10" style="text-align:center;">Sin registros en Tecnopreco.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="modalMantenimiento" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3><strong>Registrar Nuevo Mantenimiento</strong></h3>
             <p class="modal-subtitle">En este Formulario podrás registrar un nuevo mantenimiento.</p>
            <span class="close-btn" onclick="closeModal('modalMantenimiento')">&times;</span>
        </div>
        
        <form action="index.php?page=maintenance&action=save" method="POST">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Activo Seleccionado:</label>
                        <select name="CodActivo" required>
                            <?php foreach($listaActivos as $a): ?>
                                <option value="<?= $a['CodActivo']; ?>"><?= $a['Serie']; ?> - <?= $a['NombreActivo']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Origen del Trabajo:</label>
                        <select name="TipoDeMantenimiento" id="nuevo_TipoDeMantenimiento" onchange="toggleCosto('nuevo')" required>
                            <option value="INTERNO">Interno</option>
                            <option value="EXTERNO">Externo</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Clasificación:</label>
                        <select name="DescripcionMantenimeinto" required>
                            <option value="PREVENTIVO">Preventivo</option>
                            <option value="CORRECTIVO">Correctivo</option>
                        </select>
                    </div>
                    <div class="form-group" id="nuevo_grupo_costo" style="display: none;">
                        <label>Costo del Mantenimiento (Bs.):</label>
                        <input type="number" step="0.01" min="0" name="Costo" id="nuevo_Costo" value="0.00">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Responsable:</label>
                        <select name="CodUsuarioResponsable" required>
                            <?php foreach($listaUsuarios??[] as $u): ?>
                                <option value="<?= $u['CodUsuario']; ?>"><?= $u['NombreUsuario']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado Inicial:</label>
                        <select name="Estado" required>
                            <option value="1">Pendiente</option>
                            <option value="2">Completado</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha y Hora:</label>
                        <input type="datetime-local" name="FechaHoraMantenimiento" required readonly>
                        
                    </div>
                    <div class="form-group">
                        <label>Próxima Revisión:</label>
                        <input type="date" name="FechaProximoMantenimiento" required readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripción del Trabajo:</label>
                    <textarea name="Descripcion" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalMantenimiento')">Cerrar</button>
                <button type="submit" class="btn-evertech">Guardar</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditarMantenimiento" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3><strong>Editar Mantenimiento</strong></h3>
            <span class="close-btn" onclick="closeModal('modalEditarMantenimiento')">&times;</span>
        </div>
        
        <form action="index.php?page=maintenance&action=update" method="POST">
            <input type="hidden" name="CodMantenimiento" id="edit_CodMantenimiento">
            
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Activo Seleccionado:</label>
                        <select name="CodActivo" id="edit_CodActivo" required>
                            <?php foreach($listaActivos as $a): ?>
                                <option value="<?= $a['CodActivo']; ?>"><?= $a['Serie']; ?> - <?= $a['NombreActivo']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Origen del Trabajo:</label>
                        <select name="TipoDeMantenimiento" id="edit_TipoDeMantenimiento" onchange="toggleCosto('edit')" required>
                            <option value="INTERNO">Interno</option>
                            <option value="EXTERNO">Externo</option>
                        </select>
                    </div>
                </div>
                        
                <div class="form-row">
                    <div class="form-group">
                        <label>Clasificación:</label>
                        <select name="DescripcionMantenimeinto" id="edit_DescripcionMantenimeinto" required>
                            <option value="PREVENTIVO">Preventivo</option>
                            <option value="CORRECTIVO">Correctivo</option>
                        </select>
                    </div>
                    <div class="form-group" id="edit_grupo_costo" style="display: none;">
                        <label>Costo del Mantenimiento (Bs.):</label>
                        <input type="number" step="0.01" min="0" name="Costo" id="edit_Costo">
                    </div>
                </div>

                <div class="form-row">
                     <div class="form-group">
                        <label>Responsable:</label>
                        <select name="CodUsuarioResponsable" id="edit_CodUsuarioResponsable" required>
                            <?php foreach($listaUsuarios??[] as $u): ?>
                                <option value="<?= $u['CodUsuario']; ?>"><?= $u['NombreUsuario']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estado del Registro:</label>
                        <select name="Estado" id="edit_Estado" required>
                            <option value="1">Pendiente</option>
                            <option value="2">Completado</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Fecha y Hora:</label>
                        <input type="datetime-local" name="FechaHoraMantenimiento" id="edit_FechaHoraMantenimiento" required readonly>
                    </div>
                    <div class="form-group">
                        <label>Próxima Revisión:</label>
                        <input type="date" name="FechaProximoMantenimiento" id="edit_FechaProximoMantenimiento" required readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripción del Trabajo:</label>
                    <textarea name="Descripcion" id="edit_Descripcion" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalEditarMantenimiento')">Cancelar</button>
                <button type="submit" class="btn-evertech">Actualizar Cambios</button>
            </div>
        </form>
    </div>
</div>
<div id="modalEliminarMantenimiento" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Eliminación</h3>
            <span class="close-btn" onclick="closeModal('modalEliminarMantenimiento')">&times;</span>
        </div>
        
        <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar este registro de mantenimiento?</p>
            <p style="color: #4472ef; font-weight: bold;">Esta acción lo ocultará del sistema.</p>
            <input type="hidden" id="mantenimientoIdEliminar">
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalEliminarMantenimiento')">Cancelar</button>
            <button type="button" class="btn-evertech btn-danger" onclick="eliminarMantenimientoDefinitivo()">Eliminar Registro</button>
        </div>
    </div>
</div>
<script>

function toggleCosto(prefix) {
    const tipoSelect = document.getElementById(`${prefix}_TipoDeMantenimiento`);
    const grupoCosto = document.getElementById(`${prefix}_grupo_costo`);
    const inputCosto = document.getElementById(`${prefix}_Costo`);

    if (!tipoSelect || !grupoCosto || !inputCosto) return;

    if (tipoSelect.value === 'EXTERNO') {
        grupoCosto.style.display = 'block'; 
        inputCosto.required = true;
        inputCosto.min = "0.01";
        if (parseFloat(inputCosto.value) === 0) inputCosto.value = "";
    } else {
        grupoCosto.style.display = 'none'; 
        inputCosto.required = false;
        inputCosto.min = "0";
        inputCosto.value = "0.00"; 
    }
}


function calcularProximaFecha() {
    const fechaInput = document.querySelector('#modalMantenimiento input[name="FechaHoraMantenimiento"]');
    const proximaFechaInput = document.querySelector('#modalMantenimiento input[name="FechaProximoMantenimiento"]');
    
    if (!fechaInput || !proximaFechaInput) return;
    
    fechaInput.addEventListener('change', function() {
        if (this.value) {
            const fecha = new Date(this.value);
            fecha.setMonth(fecha.getMonth() + 3);
            const year = fecha.getFullYear();
            const month = String(fecha.getMonth() + 1).padStart(2, '0');
            const day = String(fecha.getDate()).padStart(2, '0');
            proximaFechaInput.value = `${year}-${month}-${day}`;
        }
    });
    
    const ahora = new Date();
    const year = ahora.getFullYear();
    const month = String(ahora.getMonth() + 1).padStart(2, '0');
    const day = String(ahora.getDate()).padStart(2, '0');
    const hours = String(ahora.getHours()).padStart(2, '0');
    const minutes = String(ahora.getMinutes()).padStart(2, '0');
    
    fechaInput.value = `${year}-${month}-${day}T${hours}:${minutes}`;
    
    const proximaFecha = new Date(ahora);
    proximaFecha.setMonth(proximaFecha.getMonth() + 3);
    const proxYear = proximaFecha.getFullYear();
    const proxMonth = String(proximaFecha.getMonth() + 1).padStart(2, '0');
    const proxDay = String(proximaFecha.getDate()).padStart(2, '0');
    
    proximaFechaInput.value = `${proxYear}-${proxMonth}-${proxDay}`;
}

function openModalConFecha(modalId) {
    openModal(modalId);
    setTimeout(calcularProximaFecha, 100);
}


function abrirModalEditar(mantenimiento) {
    document.getElementById('edit_CodMantenimiento').value = mantenimiento.CodMantenimiento;
    document.getElementById('edit_CodActivo').value = mantenimiento.CodActivo;
    document.getElementById('edit_CodUsuarioResponsable').value = mantenimiento.CodUsuarioResponsable;
    document.getElementById('edit_Estado').value = mantenimiento.Estado;
    document.getElementById('edit_Descripcion').value = mantenimiento.Descripcion;
    
   
    document.getElementById('edit_TipoDeMantenimiento').value = mantenimiento.TipoDeMantenimiento || 'INTERNO';
    document.getElementById('edit_DescripcionMantenimeinto').value = mantenimiento.DescripcionMantenimeinto || 'PREVENTIVO';
    
    document.getElementById('edit_Costo').value = mantenimiento.Costo || "0.00";
    toggleCosto('edit');

    if(mantenimiento.FechaHoraMantenimiento) {
        let fechaHora = mantenimiento.FechaHoraMantenimiento.replace(' ', 'T');
        if(fechaHora.length > 16) fechaHora = fechaHora.substring(0, 16); 
        document.getElementById('edit_FechaHoraMantenimiento').value = fechaHora;
    }
    
    if(mantenimiento.FechaProximoMantenimiento && mantenimiento.FechaProximoMantenimiento !== '0000-00-00 00:00:00') {
        let fechaProx = mantenimiento.FechaProximoMantenimiento.split(' ')[0];
        document.getElementById('edit_FechaProximoMantenimiento').value = fechaProx;
    }

    openModal('modalEditarMantenimiento');
}

function confirmarEliminarMantenimiento(id) {
    document.getElementById('mantenimientoIdEliminar').value = id;
    openModal('modalEliminarMantenimiento');
}


function eliminarMantenimientoDefinitivo() {
    const id = document.getElementById('mantenimientoIdEliminar').value;
    window.location.href = `index.php?page=maintenance&action=delete&id=${id}`;
}
function filtrarMantenimientos() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    
    let tabla = document.getElementById("tablaMantenimientos");
    
    if (!tabla) return; 

    let filas = tabla.getElementsByTagName("tr");

    for (let i = 1; i < filas.length; i++) {
        let fila = filas[i];
        let celdas = fila.getElementsByTagName("td");
        let mostrarFila = false;

        for (let j = 0; j < celdas.length; j++) {
            if (celdas[j]) {
                let textoCelda = celdas[j].textContent || celdas[j].innerText;
                if (textoCelda.toLowerCase().indexOf(input) > -1) {
                    mostrarFila = true;
                    break;
                }
            }
        }

        fila.style.display = mostrarFila ? "" : "none";
    }
}

function limpiarBusqueda() {
    document.getElementById("searchInput").value = "";
    filtrarMantenimientos(); 
    document.getElementById("searchInput").focus(); 
}
</script>