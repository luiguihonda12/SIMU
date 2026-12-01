<?php
/**
 * Listado de trabajadores - Personal y carnes
 */
?>

<link rel="stylesheet" href="css/carnet.css?v=3">
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="js/carnet.js"></script>

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-id-card"></i> Listado de trabajadores</h1>
            <p class="dash-subtitle">Personal registrado por empresa, cargo, carné y estado de su foto</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php?pg=registrarTrabajador" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Registrar trabajador
            </a>
            <a href="index.php?pg=solicitudesFoto" class="btn btn-outline-primary">
                <i class="fas fa-camera-retro"></i> Solicitudes de foto
            </a>
        </div>
    </header>

    <div class="dash-stats-row">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <span class="stat-value" id="statTrabajadores">0</span>
                <span class="stat-label">Trabajadores</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(34, 197, 94, 0.15); color: #16a34a; box-shadow: none;">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <span class="stat-value" id="statActivos">0</span>
                <span class="stat-label">Activos</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #2563eb; box-shadow: none;">
                <i class="fas fa-id-badge"></i>
            </div>
            <div>
                <span class="stat-value" id="statCarnets">0</span>
                <span class="stat-label">Carnés emitidos</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #d97706; box-shadow: none;">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div>
                <span class="stat-value" id="statPendientes">0</span>
                <span class="stat-label">Fotos pendientes</span>
            </div>
        </div>
    </div>

    <div class="dash-table-card mb-4">
        <div class="dash-table-header">
            <h3><i class="fas fa-filter"></i> Buscar y filtrar</h3>
        </div>
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-5">
                    <label class="form-label">Buscar</label>
                    <input type="search" id="fBuscar" class="form-control"
                        placeholder="Nombre, documento, número o código de carné">
                </div>
                <div class="col-12 col-sm-6 col-lg-3">
                    <label class="form-label">Empresa</label>
                    <select id="fEmpresa" class="form-select">
                        <option value="0">Todas las empresas</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-lg-2">
                    <label class="form-label">Estado</label>
                    <select id="fEstado" class="form-select">
                        <option value="">Todos</option>
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
                <div class="col-12 col-lg-2 d-grid">
                    <button type="button" id="btnLimpiar" class="btn btn-secondary">
                        <i class="fas fa-eraser"></i> Limpiar
                    </button>
                </div>
            </div>
            <div id="msgListado" class="mt-3"></div>
        </div>
    </div>

    <div class="dash-table-card">
        <div class="dash-table-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3><i class="fas fa-table"></i> Personal registrado</h3>
            <span class="badge bg-secondary" id="contadorTrabajadores">0 trabajador(es)</span>
        </div>
        <div class="table-responsive personal-lista-wrap">
            <table class="table align-middle personal-lista" id="tablaTrabajadores">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Trabajador</th>
                        <th>Empresa</th>
                        <th>Cargo</th>
                        <th>Carné</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Cargando trabajadores...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Modal: ver carné -->
<div class="modal fade" id="modalCarnet" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-id-card"></i> Carné del trabajador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="modalCarnetBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" id="btnImprimirCarnet">
                    <i class="fas fa-print"></i> Imprimir carné
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<!-- Modal: emitir carné -->
<div class="modal fade" id="modalEmitir" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="frmEmitir">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-id-badge"></i> Emitir carné</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="accion" value="emitir_carnet">
                    <input type="hidden" name="id_trabajador" id="emitirId">

                    <p class="text-muted small mb-3" id="emitirNombre"></p>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Fecha de expedición</label>
                            <input type="date" name="fecha_expedicion" id="emitirFecha" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Vigencia</label>
                            <input type="date" name="fecha_vigencia" id="emitirVigencia" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Autoridad que emite</label>
                            <input type="text" name="autoridad_nombre" id="emitirAutoridad" class="form-control"
                                placeholder="Nombre de quien autoriza">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Documento de la autoridad</label>
                            <input type="text" name="autoridad_documento" id="emitirAutoridadDoc" class="form-control"
                                placeholder="Identificación">
                        </div>
                    </div>

                    <div id="msgEmitir" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-id-badge"></i> Emitir carné
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Modal: reemplazar foto oficial -->
<div class="modal fade" id="modalFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="frmFoto" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-camera"></i> Reemplazar foto oficial</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="accion" value="reemplazar_foto">
                    <input type="hidden" name="id_trabajador" id="fotoId">

                    <p class="text-muted small" id="fotoNombre"></p>

                    <div class="alert alert-info">
                        <i class="fas fa-shield-halved me-1"></i>
                        Esta acción solo está disponible para administradores y queda registrada como foto aprobada.
                    </div>

                    <label class="form-label">Nueva foto (JPG, PNG o WEBP, máx. 5 MB)</label>
                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp" required>

                    <div id="msgFoto" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Actualizar foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
(function () {
    var trabajadores = {};
    var modalCarnet = null;
    var modalEmitir = null;
    var modalFoto = null;

    function textoEstado(estado) {
        if (estado === 'activo') {
            return '<span class="badge bg-success">Activo</span>';
        }
        return '<span class="badge bg-secondary">Inactivo</span>';
    }

    function textoFoto(estado, pendientes) {
        if (pendientes > 0) {
            return '<span class="badge bg-warning text-dark">Pendiente</span>';
        }

        if (estado === 'aprobada') {
            return '<span class="badge bg-success">Aprobada</span>';
        }

        if (estado === 'rechazada') {
            return '<span class="badge bg-danger">Rechazada</span>';
        }

        return '<span class="badge bg-light text-dark">Sin foto</span>';
    }

    function fotoCelda(item) {
        var ruta = item.foto_oficial;
        var estadoFoto = textoFoto(item.ultima_solicitud, parseInt(item.pendientes || 0, 10));
        var imagen = ruta
            ? '<img src="' + SimuCarnet.esc(ruta) + '" class="simu-photo-thumb" alt="Foto de ' + SimuCarnet.esc(item.nombre_completo) + '">'
            : '<div class="simu-photo-thumb-placeholder">' + SimuCarnet.esc(SimuCarnet.iniciales(item.nombre_completo)) + '</div>';

        return '<div class="personal-foto">'
            + imagen
            + '<div class="personal-foto-estado">' + estadoFoto + '</div>'
            + '</div>';
    }

    function accionesEscritorio(item) {
        return '<div class="personal-acciones-escritorio">'
            + '<button class="btn btn-sm btn-outline-primary" title="Ver carné" data-accion="ver" data-id="' + item.id_trabajador + '"><i class="fas fa-id-card"></i></button>'
            + '<a class="btn btn-sm btn-outline-secondary" title="Editar" href="index.php?pg=registrarTrabajador&id=' + item.id_trabajador + '"><i class="fas fa-pen"></i></a>'
            + '<button class="btn btn-sm btn-outline-success" title="Emitir carné" data-accion="emitir" data-id="' + item.id_trabajador + '"><i class="fas fa-id-badge"></i></button>'
            + '<button class="btn btn-sm btn-outline-warning" title="Reemplazar foto" data-accion="foto" data-id="' + item.id_trabajador + '"><i class="fas fa-camera"></i></button>'
            + '<button class="btn btn-sm btn-outline-danger" title="Eliminar" data-accion="eliminar" data-id="' + item.id_trabajador + '"><i class="fas fa-trash"></i></button>'
            + '</div>';
    }

    function accionesMovil(item) {
        return '<details class="personal-acciones-movil">'
            + '<summary class="btn btn-sm btn-outline-primary">'
            + '<i class="fas fa-ellipsis-h"></i> Acciones <i class="fas fa-chevron-down personal-acciones-flecha"></i>'
            + '</summary>'
            + '<div class="personal-acciones-menu">'
            + '<button type="button" class="btn btn-sm btn-outline-primary" data-accion="ver" data-id="' + item.id_trabajador + '"><i class="fas fa-id-card"></i> Ver carné</button>'
            + '<a class="btn btn-sm btn-outline-secondary" href="index.php?pg=registrarTrabajador&id=' + item.id_trabajador + '"><i class="fas fa-pen"></i> Editar</a>'
            + '<button type="button" class="btn btn-sm btn-outline-success" data-accion="emitir" data-id="' + item.id_trabajador + '"><i class="fas fa-id-badge"></i> Emitir carné</button>'
            + '<button type="button" class="btn btn-sm btn-outline-warning" data-accion="foto" data-id="' + item.id_trabajador + '"><i class="fas fa-camera"></i> Gestionar foto</button>'
            + '<button type="button" class="btn btn-sm btn-outline-danger" data-accion="eliminar" data-id="' + item.id_trabajador + '"><i class="fas fa-trash"></i> Eliminar</button>'
            + '</div>'
            + '</details>';
    }

    function cargarEmpresas(empresas) {
        var select = document.querySelector('#fEmpresa');
        var valorActual = select.value;

        select.innerHTML = '<option value="0">Todas las empresas</option>';

        empresas.forEach(function (empresa) {
            select.innerHTML += '<option value="' + empresa.id_empresa + '">' + SimuCarnet.esc(empresa.nombre) + '</option>';
        });

        select.value = valorActual || '0';
    }

    async function cargarTrabajadores() {
        var params = new URLSearchParams({
            buscar: document.querySelector('#fBuscar').value.trim(),
            empresa: document.querySelector('#fEmpresa').value,
            estado: document.querySelector('#fEstado').value
        });

        try {
            var respuesta = await fetch('controllers/cpersonal.php?' + params.toString());
            var datos = await respuesta.json();

            if (!datos.ok) {
                throw new Error(datos.msg || 'No fue posible cargar el listado.');
            }

            if (datos.cargos && !document.querySelector('#fEmpresa').dataset.cargado) {
                cargarEmpresas(datos.empresas || []);
                document.querySelector('#fEmpresa').dataset.cargado = '1';
            }

            if (datos.resumen) {
                document.querySelector('#statTrabajadores').textContent = datos.resumen.trabajadores;
                document.querySelector('#statActivos').textContent = datos.resumen.activos;
                document.querySelector('#statCarnets').textContent = datos.resumen.carnets;
                document.querySelector('#statPendientes').textContent = datos.resumen.pendientes;
            }

            trabajadores = {};

            var tbody = document.querySelector('#tablaTrabajadores tbody');
            tbody.innerHTML = '';

            if (!datos.data.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No se encontraron trabajadores con esos filtros.</td></tr>';
            }

            datos.data.forEach(function (item) {
                trabajadores[item.id_trabajador] = item;

                var carnet = item.numero_interno
                    ? '<span class="fw-semibold personal-carnet-num">' + SimuCarnet.esc(item.numero_interno) + '</span><small class="text-muted personal-carnet-codigo">' + SimuCarnet.esc(item.codigo_barras) + '</small>'
                    : '<span class="text-muted">Sin emitir</span>';

                tbody.innerHTML += ''
                    + '<tr>'
                    + '  <td class="personal-td-foto">' + fotoCelda(item) + '</td>'
                    + '  <td class="personal-td-trabajador">'
                    + '    <div class="personal-nombre">' + SimuCarnet.esc(item.nombre_completo) + '</div>'
                    + '    <small class="text-muted personal-documento" data-label="Documento">' + SimuCarnet.esc(item.tipo_documento + ' ' + item.documento) + '</small>'
                    + '  </td>'
                    + '  <td class="personal-td-empresa" data-label="Empresa">' + SimuCarnet.esc(item.empresa) + '</td>'
                    + '  <td class="personal-td-cargo" data-label="Cargo">' + SimuCarnet.esc(item.cargo) + '</td>'
                    + '  <td class="personal-td-carnet" data-label="Número de carné">' + carnet + '</td>'
                    + '  <td class="personal-td-estado">' + textoEstado(item.estado) + '</td>'
                    + '  <td class="personal-td-acciones">' + accionesEscritorio(item) + accionesMovil(item) + '</td>'
                    + '</tr>';
            });

            document.querySelector('#contadorTrabajadores').textContent = datos.data.length + ' trabajador(es)';
            document.querySelector('#msgListado').innerHTML = '';
        } catch (error) {
            document.querySelector('#msgListado').innerHTML = '<div class="alert alert-danger mb-0">' + SimuCarnet.esc(error.message) + '</div>';
        }
    }

    function abrirCarnet(id) {
        var item = trabajadores[id];

        if (!item) {
            return;
        }

        var carnet = {
            numero_interno: item.numero_interno,
            codigo_barras: item.codigo_barras,
            foto_oficial: item.foto_oficial,
            fecha_expedicion: item.fecha_expedicion,
            fecha_vigencia: item.fecha_vigencia,
            autoridad_nombre: item.autoridad_nombre,
            autoridad_documento: item.autoridad_documento
        };

        document.querySelector('#modalCarnetBody').innerHTML = SimuCarnet.html(item, carnet);
        modalCarnet.show();
        SimuCarnet.renderBarcodes(document.querySelector('#modalCarnetBody'));
    }

    function abrirEmitir(id) {
        var item = trabajadores[id];

        if (!item) {
            return;
        }

        document.querySelector('#emitirId').value = id;
        document.querySelector('#emitirNombre').textContent = item.nombre_completo + ' · ' + item.empresa + ' · ' + item.cargo;
        document.querySelector('#msgEmitir').innerHTML = '';

        var hoy = new Date();
        var anio = new Date(hoy.getFullYear() + 1, hoy.getMonth(), hoy.getDate());

        document.querySelector('#emitirFecha').value = item.fecha_expedicion || hoy.toISOString().substring(0, 10);
        document.querySelector('#emitirVigencia').value = item.fecha_vigencia || anio.toISOString().substring(0, 10);
        document.querySelector('#emitirAutoridad').value = item.autoridad_nombre || '';
        document.querySelector('#emitirAutoridadDoc').value = item.autoridad_documento || '';

        modalEmitir.show();
    }

    function abrirFoto(id) {
        var item = trabajadores[id];

        if (!item) {
            return;
        }

        document.querySelector('#fotoId').value = id;
        document.querySelector('#fotoNombre').textContent = item.nombre_completo + ' · ' + item.empresa;
        document.querySelector('#msgFoto').innerHTML = '';
        document.querySelector('#frmFoto').reset();
        document.querySelector('#fotoId').value = id;

        modalFoto.show();
    }

    async function eliminar(id) {
        var item = trabajadores[id];

        if (!item || !confirm('¿Eliminar a ' + item.nombre_completo + '? También se eliminará su carné y sus fotos.')) {
            return;
        }

        var fd = new FormData();
        fd.append('accion', 'eliminar');
        fd.append('id_trabajador', id);

        var respuesta = await fetch('controllers/cpersonal.php', { method: 'POST', body: fd });
        var datos = await respuesta.json();

        document.querySelector('#msgListado').innerHTML = '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + SimuCarnet.esc(datos.msg) + '</div>';

        if (datos.ok) {
            cargarTrabajadores();
        }
    }

    document.querySelector('#tablaTrabajadores').addEventListener('click', function (event) {
        var boton = event.target.closest('button[data-accion]');

        if (!boton) {
            return;
        }

        var id = boton.getAttribute('data-id');
        var accion = boton.getAttribute('data-accion');

        var menuMovil = boton.closest('details.personal-acciones-movil');
        if (menuMovil) {
            menuMovil.removeAttribute('open');
        }

        if (accion === 'ver') abrirCarnet(id);
        if (accion === 'emitir') abrirEmitir(id);
        if (accion === 'foto') abrirFoto(id);
        if (accion === 'eliminar') eliminar(id);
    });

    document.querySelector('#fBuscar').addEventListener('input', function () {
        clearTimeout(this._temporizador);
        this._temporizador = setTimeout(cargarTrabajadores, 350);
    });

    document.querySelector('#fEmpresa').addEventListener('change', cargarTrabajadores);
    document.querySelector('#fEstado').addEventListener('change', cargarTrabajadores);

    document.querySelector('#btnLimpiar').addEventListener('click', function () {
        document.querySelector('#fBuscar').value = '';
        document.querySelector('#fEmpresa').value = '0';
        document.querySelector('#fEstado').value = '';
        cargarTrabajadores();
    });

    document.querySelector('#frmEmitir').addEventListener('submit', async function (event) {
        event.preventDefault();

        var respuesta = await fetch('controllers/cpersonal.php', {
            method: 'POST',
            body: new FormData(this)
        });
        var datos = await respuesta.json();

        document.querySelector('#msgEmitir').innerHTML = '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + SimuCarnet.esc(datos.msg) + '</div>';

        if (datos.ok) {
            setTimeout(function () {
                modalEmitir.hide();
                cargarTrabajadores();
            }, 700);
        }
    });

    document.querySelector('#frmFoto').addEventListener('submit', async function (event) {
        event.preventDefault();

        var respuesta = await fetch('controllers/cpersonal.php', {
            method: 'POST',
            body: new FormData(this)
        });
        var datos = await respuesta.json();

        document.querySelector('#msgFoto').innerHTML = '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + SimuCarnet.esc(datos.msg) + '</div>';

        if (datos.ok) {
            setTimeout(function () {
                modalFoto.hide();
                cargarTrabajadores();
            }, 700);
        }
    });

    document.querySelector('#btnImprimirCarnet').addEventListener('click', function () {
        window.print();
    });

    document.addEventListener('DOMContentLoaded', function () {
        modalCarnet = new bootstrap.Modal(document.querySelector('#modalCarnet'));
        modalEmitir = new bootstrap.Modal(document.querySelector('#modalEmitir'));
        modalFoto = new bootstrap.Modal(document.querySelector('#modalFoto'));
        cargarTrabajadores();
    });
})();
</script>
