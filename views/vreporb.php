<style>
@media print {
    .sidebar, nav, .navbar, .dash-header .btn,
    #btnRep, .no-print, .dash-table-card.mb-4 {
        display: none !important;
    }
    body {
        background: #fff !important;
        color: #000 !important;
    }
    .dashboard-container {
        padding: 0 !important;
    }
    .dash-table-card, .card {
        border: 1px solid #ccc !important;
        box-shadow: none !important;
    }
    .table {
        background: #fff !important;
        color: #000 !important;
    }
    .table th, .table td {
        color: #000 !important;
        border-color: #ccc !important;
    }
    #printHeader {
        display: block !important;
        text-align: center;
        margin-bottom: 20px;
    }
    #repResumen {
        display: block !important;
        color: #000 !important;
    }
    .badge {
        border: 1px solid #999 !important;
        color: #000 !important;
        background: #eee !important;
    }
}
</style>

<div id="printHeader" style="display:none;">
    <h2>Reporte de Busetas — SIMU</h2>
    <p id="printFecha"></p>
    <hr>
</div>

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-chart-bar"></i> Reporte de Busetas</h1>
            <p class="dash-subtitle">Filtra, visualiza e imprime el estado general de la flota</p>
        </div>
        <button onclick="imprimirReporte()" class="btn btn-secondary no-print">
            <i class="fas fa-print"></i> Imprimir Reporte
        </button>
    </header>

    <div class="dash-table-card mb-4 no-print">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-5 col-lg-4">
                    <label for="fEstado" class="form-label">Filtrar por estado</label>
                    <select id="fEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="activa">Activas</option>
                        <option value="inactiva">Inactivas</option>
                        <option value="mantenimiento">En mantenimiento</option>
                    </select>
                </div>
                <div class="col-md-3 col-lg-2">
                    <button id="btnRep" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Aplicar filtro
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="repResumen" class="mb-3"></div>

    <div class="dash-table-card">
        <div class="dash-table-header">
            <h3><i class="fas fa-table"></i> Resultados del Reporte</h3>
        </div>
        <div class="table-responsive">
            <table class="table align-middle" id="tablaRep">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Placa</th>
                        <th>Capacidad</th>
                        <th>Estado</th>
                        <th>Ruta</th>
                        <th>Empresa</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>


<script>

function estadoBadgeRep(estado) {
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

function obtenerTextoFiltro() {
    var select = document.querySelector('#fEstado');
    return select.options[select.selectedIndex].textContent.trim();
}

function fechaActual() {
    var ahora = new Date();
    var dia = String(ahora.getDate()).padStart(2, '0');
    var mes = String(ahora.getMonth() + 1).padStart(2, '0');
    var anio = ahora.getFullYear();
    var hora = String(ahora.getHours()).padStart(2, '0');
    var min = String(ahora.getMinutes()).padStart(2, '0');
    return dia + '/' + mes + '/' + anio + ' ' + hora + ':' + min;
}

function imprimirReporte() {
    document.querySelector('#printFecha').textContent = 'Fecha: ' + fechaActual();
    window.print();
}

async function generarReporte() {

    const estado =
        encodeURIComponent(
            document.querySelector('#fEstado').value
        );


    const respuesta = await fetch(
        'controllers/creporb.php?estado=' + estado
    );


    const datos = await respuesta.json();


    const tbody =
        document.querySelector(
            '#tablaRep tbody'
        );


    if (!datos.ok) {

        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted">
                    ${datos.msg}
                </td>
            </tr>
        `;

        document.querySelector('#repResumen').innerHTML = '';

        return;
    }


    var textoFiltro = obtenerTextoFiltro();
    var fecha = fechaActual();
    var total = datos.data.length;

    document.querySelector('#repResumen').innerHTML = `
        <div class="alert alert-info py-2 mb-3">
            <strong>Filtro:</strong> ${textoFiltro}
            &nbsp;|&nbsp;
            <strong>Total de resultados:</strong> ${total} buseta(s)
            &nbsp;|&nbsp;
            <strong>Consultado:</strong> ${fecha}
        </div>
    `;


    tbody.innerHTML = '';

    if (total === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                    No se encontraron busetas con el filtro aplicado.
                </td>
            </tr>
        `;
        return;
    }


    datos.data.forEach(function(item) {

        tbody.innerHTML += `
            <tr>

                <td>${item.id_buseta}</td>

                <td>${item.placa}</td>

                <td>${item.capacidad}</td>

                <td>${estadoBadgeRep(item.estado)}</td>

                <td>${item.ruta}</td>

                <td>${item.empresa}</td>

            </tr>
        `;

    });

}


document.querySelector('#btnRep')
.addEventListener(
    'click',
    generarReporte
);


generarReporte();

</script>
