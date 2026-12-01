<?php
require_once __DIR__ . '/../models/mlistb.php';

$modeloListado = new mlistb();
$resumenFlota = $modeloListado->resumen();
?>

<style>
    /* La regla global .btn-primary (width:100%) rompe el input-group:
       el botón ocupa todo el ancho y el campo de búsqueda queda reducido
       a una franja casi invisible. Se corrige solo en esta vista. */
    #buscarBGroup {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        margin-bottom: 0;
    }

    #buscarB {
        flex: 1 1 auto;
        width: auto !important;
        min-width: 0;
    }

    #btnBuscarB {
        flex: 0 0 auto;
        width: auto !important;
        margin-top: 0;
        white-space: nowrap;
    }

    /* Reparte las tarjetas sin dejar celdas vacías en ninguna resolución. */
    @media (min-width: 1280px) {
        .dash-stats-row {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (min-width: 576px) and (max-width: 1279.98px) {
        .dash-stats-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .dash-stats-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-bus"></i> Listado de Busetas</h1>
            <p class="dash-subtitle">Administra la flota de vehículos, su estado operativo, ruta y empresa asignada</p>
        </div>
        <a href="index.php?pg=regisb" class="btn btn-primary">
            <i class="fas fa-plus"></i> Registrar Buseta
        </a>
    </header>

    <div class="dash-stats-row">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-bus"></i></div>
            <div>
                <span class="stat-value" id="dashFlotaTotal"><?= (int)$resumenFlota['total']; ?></span>
                <span class="stat-label">Busetas Totales</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(34, 197, 94, 0.15); color: #16a34a; box-shadow: none;">
                <i class="fas fa-circle-check"></i>
            </div>
            <div>
                <span class="stat-value" id="dashFlotaActivas"><?= (int)$resumenFlota['activas']; ?></span>
                <span class="stat-label">Activas</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(239, 68, 68, 0.15); color: #dc2626; box-shadow: none;">
                <i class="fas fa-circle-xmark"></i>
            </div>
            <div>
                <span class="stat-value" id="dashFlotaInactivas"><?= (int)$resumenFlota['inactivas']; ?></span>
                <span class="stat-label">Inactivas</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #d97706; box-shadow: none;">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                <span class="stat-value" id="dashFlotaMantenimiento"><?= (int)$resumenFlota['mantenimiento']; ?></span>
                <span class="stat-label">En Mantenimiento</span>
            </div>
        </div>
    </div>

    <div class="dash-table-card mb-4">
        <div class="card-body">
            <label for="buscarB" class="form-label">Buscar por placa, estado, ruta o empresa</label>
            <div class="input-group" id="buscarBGroup">
                <input
                    type="text"
                    id="buscarB"
                    class="form-control"
                    placeholder="Buscar por placa, estado, ruta o empresa..."
                >
                <button
                    id="btnBuscarB"
                    class="btn btn-primary"
                >
                    <i class="fas fa-search"></i> Buscar
                </button>
            </div>
        </div>
    </div>

    <div id="lbMsg" class="mb-3"></div>

    <div class="dash-table-card">
        <div class="dash-table-header d-flex justify-content-between align-items-center">
            <h3><i class="fas fa-table"></i> Flota Registrada <span id="contadorB" class="badge bg-secondary ms-2"></span></h3>
        </div>
        <div class="table-responsive">
            <table class="table align-middle" id="tablaB">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        <th>Ruta</th>
                        <th>Empresa</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>


<script>

function estadoBadge(estado) {
    switch (estado) {
        case 'activa':
            return '<span class="badge bg-success">Activa</span>';
        case 'inactiva':
            return '<span class="badge bg-danger">Inactiva</span>';
        case 'mantenimiento':
            return '<span class="badge bg-warning text-dark">En mantenimiento</span>';
        default:
            return '<span class="badge bg-secondary">' + estado + '</span>';
    }
}

async function cargarBusetas() {

    const buscar =
        encodeURIComponent(
            document.querySelector('#buscarB').value
        );

    const respuesta = await fetch(
        'controllers/clistb.php?buscar=' + buscar
    );

    const datos = await respuesta.json();

    const tbody =
        document.querySelector('#tablaB tbody');

    if (!datos.ok) {

        tbody.innerHTML = '';

        document.querySelector('#lbMsg').innerHTML = `
            <div class="alert alert-danger">
                ${datos.msg}
            </div>
        `;

        document.querySelector('#contadorB').textContent = '';

        return;
    }

    tbody.innerHTML = '';

    datos.data.forEach(function(item) {

        tbody.innerHTML += `
            <tr>

                <td>${item.id_buseta}</td>

                <td>${item.placa}</td>

                <td>${item.capacidad}</td>

                <td>${estadoBadge(item.estado)}</td>

                <td>${item.ruta || 'Sin ruta'}</td>

                <td>${item.empresa}</td>

                <td>

                    <a
                        href="index.php?pg=edib&id=${item.id_buseta}"
                        class="btn btn-sm btn-warning"
                    >
                        Editar
                    </a>

                    <a
                        href="index.php?pg=cameb&id=${item.id_buseta}"
                        class="btn btn-sm btn-secondary"
                    >
                        Cambiar estado
                    </a>

                    <button
                        type="button"
                        class="btn btn-sm btn-danger"
                        onclick="eliminarBuseta(${item.id_buseta}, '${(item.placa || '').replace(/'/g, "\\'")}')"
                    >
                        Eliminar
                    </button>

                </td>

            </tr>
        `;

    });

    document.querySelector('#contadorB').textContent =
        datos.data.length + ' buseta(s) encontrada(s)';

}


async function eliminarBuseta(id, placa) {

    if (
        !confirm(
            '¿Deseas eliminar la buseta con placa "' + placa + '"? Esta acción no se puede deshacer.'
        )
    ) {

        return;
    }

    const formulario =
        new FormData();

    formulario.append(
        'id_buseta',
        id
    );

    const respuesta = await fetch(
        'controllers/cdeleb.php',
        {
            method: 'POST',
            body: formulario
        }
    );

    const datos =
        await respuesta.json();

    document.querySelector('#lbMsg').innerHTML = `
        <div class="alert alert-${datos.ok ? 'success' : 'danger'}">
            ${datos.msg}
        </div>
    `;

    if (datos.ok) {

        cargarBusetas();
        refrescarDashboardFlota();

    }

}


async function refrescarDashboardFlota() {

    try {

        const respuesta = await fetch(
            'controllers/clistb.php?buscar='
        );

        const datos = await respuesta.json();

        if (!datos.ok || !datos.resumen) return;

        document.querySelector('#dashFlotaTotal').textContent =
            datos.resumen.total;

        document.querySelector('#dashFlotaActivas').textContent =
            datos.resumen.activas;

        document.querySelector('#dashFlotaInactivas').textContent =
            datos.resumen.inactivas;

        document.querySelector('#dashFlotaMantenimiento').textContent =
            datos.resumen.mantenimiento;

    } catch (error) {

        // El dashboard conserva los totales cargados con la vista.

    }

}


document.querySelector('#btnBuscarB')
.addEventListener('click', cargarBusetas);


document.querySelector('#buscarB')
.addEventListener('keyup', function(e) {

    if (e.key === 'Enter') {

        cargarBusetas();

    }

});


cargarBusetas();

</script>
