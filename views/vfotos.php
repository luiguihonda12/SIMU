<?php
/**
 * Solicitudes de foto - Personal y carnes
 */
?>

<link rel="stylesheet" href="css/carnet.css?v=3">

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-camera-retro"></i> Solicitudes de foto</h1>
            <p class="dash-subtitle">Aprueba, rechaza o revisa las fotos que envían los trabajadores para su carné</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php?pg=listadoTrabajadores" class="btn btn-secondary">
                <i class="fas fa-users"></i> Trabajadores
            </a>
            <a href="index.php?pg=escanearCarnet" class="btn btn-outline-primary">
                <i class="fas fa-barcode"></i> Escanear carné
            </a>
        </div>
    </header>

    <div class="dash-table-card mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label class="form-label">Estado de la solicitud</label>
                    <select id="fEstadoFoto" class="form-select">
                        <option value="">Todas</option>
                        <option value="pendiente" selected>Pendientes</option>
                        <option value="aprobada">Aprobadas</option>
                        <option value="rechazada">Rechazadas</option>
                    </select>
                </div>
                <div class="col-12 col-md-8 d-flex align-items-end gap-2">
                    <span class="badge bg-warning text-dark fs-6" id="badgePendientes">0 pendientes</span>
                    <button type="button" class="btn btn-outline-secondary" id="btnRefrescarFotos">
                        <i class="fas fa-rotate"></i> Actualizar
                    </button>
                </div>
            </div>
            <div id="msgFotos" class="mt-3"></div>
        </div>
    </div>

    <div id="listaSolicitudes" class="row g-4">
        <div class="col-12 text-center text-muted py-4">Cargando solicitudes...</div>
    </div>
</div>


<!-- Modal: ver foto -->
<div class="modal fade" id="modalVerFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-image"></i> Foto enviada</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoGrande" src="" alt="Foto enviada" class="img-fluid rounded" style="max-height: 60vh;">
                <p id="fotoGrandeInfo" class="text-muted mt-3 mb-0"></p>
            </div>
        </div>
    </div>
</div>


<!-- Modal: rechazar -->
<div class="modal fade" id="modalRechazo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="frmRechazo">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-circle-xmark text-danger"></i> Rechazar foto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="accion" value="rechazar_foto">
                    <input type="hidden" name="id_solicitud" id="rechazoId">
                    <p class="text-muted small" id="rechazoNombre"></p>
                    <label class="form-label">Motivo del rechazo <span class="text-danger">*</span></label>
                    <textarea name="motivo" class="form-control" rows="3" required
                        placeholder="Ej: la foto está borrosa o no corresponde al trabajador"></textarea>
                    <div id="msgRechazo" class="mt-3"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-circle-xmark"></i> Rechazar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<script>
(function () {
    var modalVer = null;
    var modalRechazo = null;
    var solicitudes = {};

    function esc(valor) {
        return String(valor == null ? '' : valor)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function fechaHora(valor) {
        if (!valor) return '—';
        var d = new Date(String(valor).replace(' ', 'T'));
        if (isNaN(d.getTime())) return valor;
        return d.toLocaleDateString('es-CO') + ' ' + d.toLocaleTimeString('es-CO', { hour: '2-digit', minute: '2-digit' });
    }

    function badgeEstado(estado) {
        if (estado === 'aprobada') return '<span class="badge bg-success">Aprobada</span>';
        if (estado === 'rechazada') return '<span class="badge bg-danger">Rechazada</span>';
        return '<span class="badge bg-warning text-dark">Pendiente</span>';
    }

    async function cargar() {
        var estado = document.querySelector('#fEstadoFoto').value;

        try {
            var respuesta = await fetch('controllers/cpersonal.php?accion=solicitudes&estado=' + encodeURIComponent(estado));
            var datos = await respuesta.json();

            if (!datos.ok) {
                throw new Error(datos.msg || 'No fue posible cargar las solicitudes.');
            }

            solicitudes = {};
            var contenedor = document.querySelector('#listaSolicitudes');
            contenedor.innerHTML = '';

            var pendientes = 0;

            datos.data.forEach(function (item) {
                if (item.estado === 'pendiente') {
                    pendientes++;
                }
            });

            document.querySelector('#badgePendientes').textContent = pendientes + ' pendiente(s)';

            if (!datos.data.length) {
                contenedor.innerHTML = '<div class="col-12"><div class="alert alert-info mb-0">No hay solicitudes con el estado seleccionado.</div></div>';
                return;
            }

            datos.data.forEach(function (item) {
                solicitudes[item.id_solicitud] = item;

                var acciones = '';

                if (item.estado === 'pendiente') {
                    acciones = ''
                        + '<button class="btn btn-sm btn-success" data-accion="aprobar" data-id="' + item.id_solicitud + '"><i class="fas fa-check"></i> Aprobar</button> '
                        + '<button class="btn btn-sm btn-danger" data-accion="rechazar" data-id="' + item.id_solicitud + '"><i class="fas fa-xmark"></i> Rechazar</button>';
                } else {
                    acciones = '<span class="text-muted small">Revisada</span>';
                }

                var fotoActual = item.foto_oficial
                    ? '<div class="mt-2"><small class="text-muted d-block mb-1">Foto oficial vigente</small><img src="' + esc(item.foto_oficial) + '" class="simu-photo-thumb" alt="Foto oficial"></div>'
                    : '<div class="mt-2"><small class="text-muted">El carné aún no tiene foto oficial.</small></div>';

                var motivo = item.estado === 'rechazada' && item.motivo_rechazo
                    ? '<div class="alert alert-danger py-2 px-3 small mt-2 mb-0">Motivo: ' + esc(item.motivo_rechazo) + '</div>'
                    : '';

                contenedor.innerHTML += ''
                    + '<div class="col-12 col-md-6 col-xl-4">'
                    + '  <div class="card h-100 shadow-sm">'
                    + '    <img src="' + esc(item.ruta_foto) + '" class="card-img-top" alt="Foto de ' + esc(item.nombre_completo) + '" style="height: 240px; object-fit: cover; cursor: pointer;" data-accion="ver" data-id="' + item.id_solicitud + '">'
                    + '    <div class="card-body">'
                    + '      <div class="d-flex justify-content-between align-items-start gap-2 mb-2">'
                    + '        <div><div class="fw-semibold">' + esc(item.nombre_completo) + '</div>'
                    + '        <small class="text-muted">' + esc(item.documento) + '</small></div>'
                    + '        ' + badgeEstado(item.estado)
                    + '      </div>'
                    + '      <div class="small text-muted mb-1"><i class="fas fa-building me-1"></i>' + esc(item.empresa) + '</div>'
                    + '      <div class="small text-muted mb-1"><i class="fas fa-briefcase me-1"></i>' + esc(item.cargo) + '</div>'
                    + '      <div class="small text-muted"><i class="fas fa-clock me-1"></i>' + fechaHora(item.fecha_solicitud) + '</div>'
                    + '      ' + fotoActual
                    + '      ' + motivo
                    + '      <div class="d-flex flex-wrap gap-2 mt-3">' + acciones + '</div>'
                    + '    </div>'
                    + '  </div>'
                    + '</div>';
            });

            document.querySelector('#msgFotos').innerHTML = '';
        } catch (error) {
            document.querySelector('#msgFotos').innerHTML = '<div class="alert alert-danger mb-0">' + esc(error.message) + '</div>';
        }
    }

    async function aprobar(id) {
        if (!confirm('¿Aprobar esta foto como foto oficial del carné?')) {
            return;
        }

        var fd = new FormData();
        fd.append('accion', 'aprobar_foto');
        fd.append('id_solicitud', id);

        var respuesta = await fetch('controllers/cpersonal.php', { method: 'POST', body: fd });
        var datos = await respuesta.json();

        document.querySelector('#msgFotos').innerHTML = '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + esc(datos.msg) + '</div>';

        if (datos.ok) {
            cargar();
        }
    }

    document.querySelector('#listaSolicitudes').addEventListener('click', function (event) {
        var boton = event.target.closest('[data-accion]');

        if (!boton) {
            return;
        }

        var id = boton.getAttribute('data-id');
        var accion = boton.getAttribute('data-accion');
        var item = solicitudes[id];

        if (accion === 'ver' && item) {
            document.querySelector('#fotoGrande').src = item.ruta_foto;
            document.querySelector('#fotoGrandeInfo').textContent = item.nombre_completo + ' · ' + item.empresa + ' · ' + item.cargo;
            modalVer.show();
        }

        if (accion === 'aprobar') {
            aprobar(id);
        }

        if (accion === 'rechazar' && item) {
            document.querySelector('#rechazoId').value = id;
            document.querySelector('#rechazoNombre').textContent = item.nombre_completo + ' · ' + item.empresa;
            document.querySelector('#msgRechazo').innerHTML = '';
            document.querySelector('#frmRechazo').reset();
            document.querySelector('#rechazoId').value = id;
            modalRechazo.show();
        }
    });

    document.querySelector('#fEstadoFoto').addEventListener('change', cargar);
    document.querySelector('#btnRefrescarFotos').addEventListener('click', cargar);

    document.querySelector('#frmRechazo').addEventListener('submit', async function (event) {
        event.preventDefault();

        var respuesta = await fetch('controllers/cpersonal.php', {
            method: 'POST',
            body: new FormData(this)
        });
        var datos = await respuesta.json();

        document.querySelector('#msgRechazo').innerHTML = '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + esc(datos.msg) + '</div>';

        if (datos.ok) {
            setTimeout(function () {
                modalRechazo.hide();
                cargar();
            }, 600);
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        modalVer = new bootstrap.Modal(document.querySelector('#modalVerFoto'));
        modalRechazo = new bootstrap.Modal(document.querySelector('#modalRechazo'));
        cargar();
    });
})();
</script>
