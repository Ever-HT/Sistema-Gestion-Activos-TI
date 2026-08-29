<?php
$esAdmin = tienePermiso(1);
$esUser = tienePermiso(2);
?>
<div class="inventory-hero-container">
    <div class="hero-main-box">
        <div class="hero-info">
            <div class="hero-badge">Módulo de Gestión</div>
            <h1><i class="fa-solid fa-location-dot"></i> Gestión de Ubicaciones</h1>
            <p>
                Bienvenido<strong></strong>. Aquí puedes administrar todas las sucursales 
                y puntos de almacenamiento de activos. Utiliza el buscador para localizar ubicaciones por 
                <strong>nombre</strong> o <strong>descripción</strong>.
            </p>
            <div class="hero-guidelines">
                <span><i class="fa-solid fa-building"></i> <strong>Registro:</strong> Documenta cada sucursal.</span>
                <span><i class="fa-solid fa-map-pin"></i> <strong>Localización:</strong> Asigna activos a sucursales.</span>
                <span><i class="fa-solid fa-chart-line"></i> <strong>Estadísticas:</strong> <?= count($listaUbicaciones ?? []); ?> sucursales registradas</span>
            </div>
        </div>
        
        <div class="hero-quick-stats">
            <div class="q-card">
                <span class="q-number"><?= count($listaUbicaciones ?? []); ?></span>
                <span class="q-text">Total Sucursales</span>
            </div>
        
            <div class="q-card">
                <span class="q-number"><?= count(array_filter($listaUbicaciones ?? [], function($u) { return !empty($u['Descripcion']); })); ?></span>
                <span class="q-text">Con Descripción</span>
            </div>
            <div class="q-card">
                <span class="q-number">100%</span>
                <span class="q-text">Activas</span>
            </div>
        </div>
    </div>
</div>

<div class="action-bar">
    <div class="search-container">
        <div class="search-box">
            <i class="fa-solid fa-search"></i>
            <input type="text" id="searchInput" placeholder="Buscar por nombre de sucursal o descripción..." onkeyup="filtrarUbicaciones()">
            <button class="btn-clear-search" onclick="limpiarBusqueda()" title="Limpiar búsqueda">
                <i class="fa-solid fa-times"></i>
            </button>
        </div>
        
    </div>
    <?php if ($esAdmin): ?>
    <button class="btn-evertech" onclick="openModal('modalUbicacion')">
        <i class="fa-solid fa-plus"></i> Nueva Ubicación
    </button>
    <?php endif; ?>
</div>

    
<div class="table-container">
    <table class="tp-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre Sucursal</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($listaUbicaciones)): ?>
            <?php 
                $nro = 1;
                foreach($listaUbicaciones as $u): ?>
            <tr>
                <td><?= $nro++; ?></td>
               <!-- <td><--?= $u['CodUbicacion']; ?></td>-->
                <td><span class="qr-badge"><?= $u['NombreSucursal']; ?></span></td>
                <td><?= $u['Descripcion'] ?? 'Sin Descripción'; ?></td>
                <td>
                    <span class="badge bg-green">Activa</span>
                </td>
                <td>
                    <button class="btn-small" title="Ver Detalles">
                        <span class="material-symbols-rounded">visibility</span>
                    </button>
                    <?php if ($esAdmin): ?>
                    <button class="btn-small btn-delete" title="Eliminar Ubicación" onclick="confirmarEliminarUbicacion(<?= $u['CodUbicacion']; ?>)">
                        <span class="material-symbols-rounded">delete</span>
                    </button>
                    <?php endif; ?>
                </td>
               <!--<td></*?= date('d/m/Y', strtotime($u['FechaRegistro'])); */?></td>-->
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;">No hay ubicaciones registradas en Tecnopreco.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="modalUbicacion" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header modal-header-relative">
            <h3 class="text-center">Registrar Nueva Ubicación</h3>
            <span class="close-btn" onclick="closeModal('modalUbicacion')">&times;</span>
        </div>
        
        <form action="index.php?page=locations&action=save" method="POST">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nombre de la Sucursal:</label>
                    <input type="text" name="nombre" placeholder="Escribe el nombre de la sucursal" required>
                </div>

                <div class="form-group">
                    <label>Descripción:</label>
                    <textarea name="descripcion" placeholder="Describe la ubicación" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeModal('modalUbicacion')">Cancelar</button>
                <button type="button" class="btn-evertech" onclick="validarYGuardarUbicacion()">Guardar Ubicación</button>
            </div>
        </form>
    </div>
</div>

<!--confirmación de eliminación -->
<div id="modalEliminarUbicacion" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirmar Eliminación</h3>
            <span class="close-btn" onclick="closeModal('modalEliminarUbicacion')">&times;</span>
        </div>
        
        <div class="modal-body">
            <p>¿Estás seguro de que deseas eliminar esta ubicación?</p>
            <p style="color: #4472ef; font-weight: bold;">Esta acción no se puede deshacer.</p>
            <input type="hidden" id="ubicacionIdEliminar">
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeModal('modalEliminarUbicacion')">Cancelar</button>
            <button type="button" class="btn-evertech btn-danger" onclick="eliminarUbicacion()">Eliminar</button>
        </div>
    </div>
</div>

<script>
function validarYGuardarUbicacion() {
    const nombre = document.querySelector('input[name="nombre"]').value;
    
    if (!nombre) {
        alert('Por favor, completa el nombre de la ubicación.');
        return false;
    }
    
    if (nombre.length < 3) {
        alert('El nombre de la ubicación debe tener al menos 3 caracteres.');
        return false;
    }
    
    document.querySelector('form').submit();
}

function confirmarEliminarUbicacion(idUbicacion) {
    document.getElementById('ubicacionIdEliminar').value = idUbicacion;
    openModal('modalEliminarUbicacion');
}

function eliminarUbicacion() {
    const idUbicacion = document.getElementById('ubicacionIdEliminar').value;
    
    window.location.href = `index.php?page=locations&action=delete&id=${idUbicacion}`;
}
// Funciones de búsqueda
function filtrarUbicaciones() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const tableRows = document.querySelectorAll('.table-container tbody tr');
    const searchResults = document.getElementById('searchResults');
    let visibleCount = 0;
    
    tableRows.forEach(row => {
        const nombreCell = row.cells[1]; // Columna de Nombre Sucursal
        const descripcionCell = row.cells[2]; // Columna de Descripción
        
        if (nombreCell && descripcionCell) {
            const nombreText = nombreCell.textContent.toLowerCase();
            const descripcionText = descripcionCell.textContent.toLowerCase();
            const matchNombre = nombreText.includes(searchInput);
            const matchDescripcion = descripcionText.includes(searchInput);
            
            if (matchNombre || matchDescripcion) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        }
    });

    if (searchInput.length > 0) {
        searchResults.textContent = `Se encontraron ${visibleCount} ubicaciones coincidentes`;
    } else {
        searchResults.textContent = 'Mostrando todas las ubicaciones';
    }
}

function limpiarBusqueda() {
    document.getElementById('searchInput').value = '';
    filtrarUbicaciones();
}

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        limpiarBusqueda();
    }
});
</script>
