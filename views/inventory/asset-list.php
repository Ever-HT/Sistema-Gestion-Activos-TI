<?php 
$esAdmin = tienePermiso(1); 
$esUser = tienePermiso(2); 
?>
<div class="inventory-hero-container">
    <div class="hero-main-box">
        <div class="hero-info">
            <div class="hero-badge">Módulo de Control</div>
            <h1><i class="fa-solid fa-boxes-stacked"></i> Inventario de Activos Fijos</h1>
            <p>
                Bienvenido<strong> </strong>. En este módulo puedes registrar, 
                gestionar todos los bienes tecnológicos de la empresa. 
                Utiliza el buscador para localizar equipos por <strong>Código Serial</strong> o filtra por su estado actual.
            </p>
            <div class="hero-guidelines">
                <span><i class="fa-solid fa-check-circle"></i> <strong>Registro:</strong> Documenta cada nueva compra.</span>
                <span><i class="fa-solid fa-qrcode"></i> <strong>Trazabilidad:</strong> Cada serial es único para el control.</span>
                <span><i class="fa-solid fa-chart-line"></i> <strong>Estadísticas:</strong> <?= count($listaActivos ?? []); ?> activos registrados</span>
            </div>
        </div>
        
        <div class="hero-quick-stats">
            <div class="q-card">
                <span class="q-number"><?= count($listaActivos ?? []); ?></span>
                <span class="q-text">Equipos Totales</span>
            </div>
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaActivos ?? [], function($a) { return $a['EstadoActivo'] == 'Excelente'; })); ?></span>
                <span class="q-text">Excelente</span>
            </div>
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaActivos ?? [], function($a) { return $a['EstadoActivo'] == 'Bueno'; })); ?></span>
                <span class="q-text">Bueno</span>
            </div>
        </div>
    </div>
</div>

<div class="action-bar">
    <div class="search-container">
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" id="searchInput" placeholder="Buscar por código serial o nombre de equipo..." onkeyup="filtrarActivos()">
            <button class="btn-clear-search" onclick="limpiarBusqueda()" title="Limpiar búsqueda">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        <div class="search-stats">
            <small id="searchResults"></small>
        </div>
    </div>

    <div style="display: flex; gap: 10px;">
        <a href="index.php?page=assets&action=reporte" target="_blank" class="btn-evertech" style="background-color: #0d315e; text-decoration: none;">
            <i class="fa-solid fa-file-pdf"></i> Reporte PDF
        </a>

        <?php if ($esAdmin): ?>
        <button class="btn-evertech" onclick="abrirModalRegistro()">
            <i class="fa-solid fa-plus"></i> Nuevo Activo
        </button>
        <?php endif; ?>
    </div>
</div>

<div class="table-container">
    <table class="tp-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código de Activo</th>
                <th>Nombre de Activo</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Precio</th>
                <th>Características</th>
                <th>Fecha de Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
    <?php if (!empty($listaActivos)): ?>
        
        <?php 
            $nro = 1;
            foreach($listaActivos as $a): 
        ?>
        <tr data-id="<?= $a['CodActivo']; ?>">
            <td><?= $nro++; ?></td>
            <td><span class="qr-badge"><?= htmlspecialchars($a['Serie']); ?></span></td>
            <td><?= htmlspecialchars($a['NombreActivo']); ?></td>
            <td><?= htmlspecialchars($a['Modelo'] ?? 'N/A'); ?></td>
            <td>
                <span class="badge bg-green">
                    <?= htmlspecialchars($a['EstadoActivo']); ?>
                </span>
            </td>
            <td>$<?= number_format($a['PrecioCompra'] ?? 0, 2); ?></td>
            <td><?= htmlspecialchars($a['Caracteristicas'] ?? 'N/A'); ?></td>
            <td><?= date('d/m/Y', strtotime($a['FechaAdquisicion'])); ?></td>
            <td>
                <?php if ($esAdmin): ?>
                <button class="btn-small btn-visibility" title="Editar Activo" onclick="abrirModalEditar(<?= $a['CodActivo']; ?>, '<?= $a['CodUbicacion'] ?? ''; ?>')">
                    <span class="material-symbols-rounded">visibility</span>
                </button>               
                <button class="btn-small btn-delete" title="Eliminar Activo" onclick="confirmarEliminar(<?= $a['CodActivo']; ?>)">
                    <span class="material-symbols-rounded">delete</span>
                </button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="9" style="text-align:center;">No hay activos registrados en Tecnopreco.</td>
        </tr>
    <?php endif; ?>
</tbody>
    </table>
</div>

<div id="modalRegistro" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header modal-header-relative">
            <h3 class="text-center" id="modalTitulo"><strong>Registrar Nuevo Activo</strong></h3>
            <span class="close-btn" onclick="closeModal('modalRegistro')">&times;</span>
        </div> 
        
        <form action="index.php?page=assets&action=save" method="POST" id="formActivo">
            <input type="hidden" name="id_activo" id="id_activo" value="">

            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre del Equipo:</label>
                        <input type="text" name="descripcion" id="input_descripcion" value="" placeholder="Monitor Dell 24 pulgadas" required>
                    </div>
    
                    <div class="form-group">
                        <label>Código Serial:</label>
                        <input type="text" name="codigo" id="input_codigo" value="" placeholder="Ingresa el código serial del activo" required>
                        <small style="color: #666;"></small>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Modelo:</label>
                        <input type="text" name="modelo" id="input_modelo" value="" placeholder="Ingresa el Modelo">
                    </div>

                    <div class="form-group">
                        <label>Estado:</label>
                        <select name="estado" id="select_estado">
                            <option value="Excelente">Excelente</option>
                            <option value="Bueno">Bueno</option>
                            <option value="Regular">Regular</option>
                            <option value="Baja">Baja</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Precio de Compra:</label>
                        <input type="number" name="precio" id="input_precio" placeholder="0.00" step="0.01">
                    </div>

                    <div class="form-group">
                        <label>Fecha de Adquisición:</label>
                        <input type="date" name="fecha_adquisicion" id="input_fecha" value="<?= date('Y-m-d'); ?>" required readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Características:</label>
                        <input type="text" name="caracteristicas" id="input_caracteristicas" placeholder="Descripción general de las caracteristicas" required>
                    </div>

                    <div class="form-group">
                        <label>Nombre Sucursal</label>
                        <select name="ubicacion_fisica" id="select_ubicacion">
                            <option value="">Seleccionar Sucursal</option>
                            <?php 
                            // Cargar ubicaciones si están disponibles
                            if (isset($listaUbicaciones)) {
                                foreach($listaUbicaciones as $ubicacion) {
                                    $nombreCampo = isset($ubicacion['NombreSucursal']) ? $ubicacion['NombreSucursal'] : 
                                                 (isset($ubicacion['NombreUbicacion']) ? $ubicacion['NombreUbicacion'] : 'Sin Nombre');
                                    echo "<option value='{$ubicacion['CodUbicacion']}'>{$nombreCampo}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalRegistro')">Cancelar</button>
                <button type="button" class="btn-evertech" id="btnSubmitForm" onclick="validarYGuardarActivo()">Guardar Activo</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEliminar" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Eliminación</h3>
            <span class="close-btn" onclick="closeModal('modalEliminar')">&times;</span>
        </div>
        
        <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar este activo?</p>
            <p style="color: #4472ef; font-weight: bold;">Esta acción no se puede deshacer.</p>
            <input type="hidden" id="activoIdEliminar">
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalEliminar')">Cancelar</button>
            <button type="button" class="btn-evertech btn-danger" onclick="eliminarActivo()">Eliminar</button>
        </div>
    </div>
</div>

<script>
function abrirModalRegistro() {
    document.getElementById('modalTitulo').innerHTML = '<strong>Registrar Nuevo Activo</strong>';
    document.getElementById('btnSubmitForm').textContent = 'Guardar Activo';
    
    document.getElementById('formActivo').reset();
    document.getElementById('id_activo').value = ''; // ID vacío significa "Nuevo"
    
    document.getElementById('input_fecha').value = '<?= date('Y-m-d'); ?>';
    
    openModal('modalRegistro');
}

function validarYGuardarActivo() {
    const codigo = document.getElementById('input_codigo').value;
    const descripcion = document.getElementById('input_descripcion').value;
    
    if (!codigo || !descripcion) {
        alert('Por favor, completa todos los campos requeridos.');
        return false;
    }
    
    if (codigo.length < 3) {
        alert('El código debe tener al menos 3 caracteres.');
        return false;
    }
    
    document.getElementById('formActivo').submit();
}

function confirmarEliminar(idActivo) {
    document.getElementById('activoIdEliminar').value = idActivo;
    openModal('modalEliminar');
}

function eliminarActivo() {
    const idActivo = document.getElementById('activoIdEliminar').value;
    
    window.location.href = `index.php?page=assets&action=delete&id=${idActivo}`;
}

function filtrarActivos() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const tableRows = document.querySelectorAll('.table-container tbody tr');
    const searchResults = document.getElementById('searchResults');
    let visibleCount = 0;
    
    tableRows.forEach(row => {
        const serialCell = row.cells[1];
        const nombreCell = row.cells[2];
        const modeloCell = row.cells[3];
        
        if (serialCell && nombreCell) {
            const serialText = serialCell.textContent.toLowerCase();
            const nombreText = nombreCell.textContent.toLowerCase();
            const modeloText = modeloCell ? modeloCell.textContent.toLowerCase() : '';
            
            const matchSerial = serialText.includes(searchInput);
            const matchNombre = nombreText.includes(searchInput);
            const matchModelo = modeloText.includes(searchInput);
            
            if (matchSerial || matchNombre || matchModelo) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        }
    });
    
    if (searchInput.length > 0) {
        searchResults.textContent = `Se encontraron ${visibleCount} activos coincidentes`;
    } else {
        searchResults.textContent = 'Mostrando todos los activos';
    }
}

function limpiarBusqueda() {
    document.getElementById('searchInput').value = '';
    filtrarActivos();
}

function abrirModalEditar(codActivo, codUbicacion) {
    const fila = document.querySelector(`tr[data-id="${codActivo}"]`);
    
    if (fila) {
        const activoEncontrado = {
            id: codActivo,
            serie: fila.cells[1].textContent.trim(),
            nombre: fila.cells[2].textContent.trim(),
            modelo: fila.cells[3].textContent.trim(),
            estado: fila.cells[4].textContent.trim(),
            precio: fila.cells[5].textContent.trim(),
            caracteristicas: fila.cells[6].textContent.trim(),
            fecha: fila.cells[7].textContent.trim()
        };
        
        document.getElementById('modalTitulo').innerHTML = '<strong>Editar Activo</strong>';
        document.getElementById('btnSubmitForm').textContent = 'Actualizar Activo';
        
        document.getElementById('id_activo').value = activoEncontrado.id;
        document.getElementById('input_descripcion').value = activoEncontrado.nombre;
        document.getElementById('input_codigo').value = activoEncontrado.serie;
        document.getElementById('input_modelo').value = activoEncontrado.modelo;
        document.getElementById('input_caracteristicas').value = activoEncontrado.caracteristicas;
        document.getElementById('input_fecha').value = convertirFecha(activoEncontrado.fecha);
        
        let precioLimpio = activoEncontrado.precio.replace('$', '').replace(/,/g, '').trim();
        document.getElementById('input_precio').value = precioLimpio;
        
        const estadoTabla = activoEncontrado.estado.toLowerCase();
        const selectEstado = document.getElementById('select_estado');
        
        for (let i = 0; i < selectEstado.options.length; i++) {
            if (estadoTabla.includes(selectEstado.options[i].value.toLowerCase())) {
                selectEstado.selectedIndex = i;
                break;
            }
        }
        
        if(codUbicacion) {
            document.getElementById('select_ubicacion').value = codUbicacion;
        } else {
            document.getElementById('select_ubicacion').value = '';
        }
        
        openModal('modalRegistro');
    } else {
        alert('Error: No se pudo encontrar la fila del activo en la tabla.');
    }
}

    
    if (activoEncontrado) {
        document.getElementById('modalTitulo').innerHTML = '<strong>Editar Activo</strong>';
        document.getElementById('btnSubmitForm').textContent = 'Actualizar Activo';
        
        document.getElementById('id_activo').value = activoEncontrado.id;
        document.getElementById('input_descripcion').value = activoEncontrado.nombre;
        document.getElementById('input_codigo').value = activoEncontrado.serie;
        document.getElementById('input_modelo').value = activoEncontrado.modelo;
        document.getElementById('input_precio').value = activoEncontrado.precio;
        document.getElementById('input_caracteristicas').value = activoEncontrado.caracteristicas;
        document.getElementById('input_fecha').value = convertirFecha(activoEncontrado.fecha);
        
        document.getElementById('select_estado').value = activoEncontrado.estado;
        if(codUbicacion) {
            document.getElementById('select_ubicacion').value = codUbicacion;
        } else {
            document.getElementById('select_ubicacion').value = '';
        }
        
        openModal('modalRegistro');
    }


function convertirFecha(fecha) {
    const partes = fecha.split('/');
    return `${partes[2]}-${partes[1]}-${partes[0]}`;
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        limpiarBusqueda();
    }
});
</script>