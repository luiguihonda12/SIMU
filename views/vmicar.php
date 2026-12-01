<?php
/**
 * Mi carné - vista del trabajador / conductor autenticado.
 */
?>

<link rel="stylesheet" href="css/carnet.css?v=3">
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script src="js/carnet.js"></script>

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-id-card"></i> Mi carné</h1>
            <p class="dash-subtitle">Consulta tu carné institucional y envía una nueva foto para revisión</p>
        </div>
        <a href="index.php?pg=perfilUsuario" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a mi perfil
        </a>
    </header>

    <div id="msgMiCarnet"></div>

    <div id="contenidoMiCarnet" class="d-none">
        <div class="row g-4">
            <div class="col-12 col-xl-7">
                <div class="dash-table-card h-100">
                    <div class="dash-table-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h3><i class="fas fa-address-card"></i> Carné institucional</h3>
                        <span id="estadoCarnetBadge" class="badge bg-secondary">Sin emitir</span>
                    </div>
                    <div class="card-body">
                        <div id="miCarnetVisual"></div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-5">
                <div class="dash-table-card mb-4">
                    <div class="dash-table-header">
                        <h3><i class="fas fa-camera"></i> Foto para revisión</h3>
                    </div>
                    <div class="card-body">
                        <div id="estadoSolicitud" class="mb-3"></div>

                        <form id="frmMiFoto" enctype="multipart/form-data">
                            <input type="hidden" name="accion" value="subir_foto">
                            <label class="form-label">Selecciona una foto reciente</label>
                            <input type="file" name="foto" class="form-control mb-2"
                                accept="image/jpeg,image/png,image/webp" required>
                            <div class="form-text mb-3">
                                JPG, PNG o WEBP, máximo 5 MB. Mientras el administrador revisa la nueva foto,
                                tu foto oficial anterior seguirá visible en el carné.
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane"></i> Enviar foto para revisión
                            </button>
                        </form>

                        <div id="msgMiFoto" class="mt-3"></div>
                    </div>
                </div>

                <div class="dash-table-card">
                    <div class="dash-table-header">
                        <h3><i class="fas fa-clock-rotate-left"></i> Mi última asistencia</h3>
                    </div>
                    <div class="card-body" id="miAsistencia">
                        <span class="text-muted">Sin registros de asistencia.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var esc = SimuCarnet.esc;
    var datosActuales = null;

    function mostrarError(texto) {
        document.querySelector('#msgMiCarnet').innerHTML =
            '<div class="alert alert-warning"><i class="fas fa-circle-info me-1"></i>' + esc(texto) + '</div>';
    }

    function renderEstadoSolicitud(solicitud) {
        var contenedor = document.querySelector('#estadoSolicitud');

        if (!solicitud) {
            contenedor.innerHTML = '<div class="alert alert-light border mb-0">Aún no has enviado ninguna foto.</div>';
            return;
        }

        var fecha = SimuCarnet.fechaHora(solicitud.fecha_solicitud);

        if (solicitud.estado === 'pendiente') {
            contenedor.innerHTML = '<div class="alert alert-info mb-0"><i class="fas fa-hourglass-half me-1"></i><strong>Pendiente de revisión.</strong><br><small>Enviada el ' + esc(fecha) + ' · Tu foto oficial anterior sigue visible.</small></div>';
            return;
        }

        if (solicitud.estado === 'aprobada') {
            contenedor.innerHTML = '<div class="alert alert-success mb-0"><i class="fas fa-circle-check me-1"></i><strong>Foto aprobada.</strong><br><small>Aprobada el ' + esc(fecha) + '</small></div>';
            return;
        }

        if (solicitud.estado === 'rechazada') {
            contenedor.innerHTML = '<div class="alert alert-danger mb-0"><i class="fas fa-circle-xmark me-1"></i><strong>Foto rechazada.</strong><br><small>' + esc(solicitud.motivo_rechazo || 'Sin motivo indicado.') + '</small></div>';
            return;
        }
    }

    async function cargar() {
        try {
            var respuesta = await fetch('controllers/ccarnet.php?accion=mi_carnet');
            var datos = await respuesta.json();

            if (!datos.ok) {
                mostrarError(datos.msg || 'No fue posible cargar tu carné.');
                return;
            }

            datosActuales = datos;
            document.querySelector('#msgMiCarnet').innerHTML = '';
            document.querySelector('#contenidoMiCarnet').classList.remove('d-none');

            var trabajador = datos.trabajador;
            var carnet = datos.carnet || {};

            document.querySelector('#miCarnetVisual').innerHTML = SimuCarnet.html(trabajador, carnet);
            SimuCarnet.renderBarcodes(document.querySelector('#miCarnetVisual'));

            var badge = document.querySelector('#estadoCarnetBadge');

            if (carnet && carnet.estado === 'activo') {
                badge.className = 'badge bg-success';
                badge.textContent = 'Carné activo';
            } else {
                badge.className = 'badge bg-secondary';
                badge.textContent = 'Sin carné emitido';
            }

            renderEstadoSolicitud(datos.solicitud);

            var asistencia = document.querySelector('#miAsistencia');

            if (datos.asistencia) {
                asistencia.innerHTML = ''
                    + '<div class="d-flex justify-content-between align-items-center">'
                    + '  <span class="badge ' + (datos.asistencia.tipo === 'entrada' ? 'bg-success' : 'bg-danger') + '">'
                    + (datos.asistencia.tipo === 'entrada' ? 'Entrada' : 'Salida')
                    + '  </span>'
                    + '  <span class="text-muted small">' + esc(SimuCarnet.fechaHora(datos.asistencia.fecha_hora)) + '</span>'
                    + '</div>';
            } else {
                asistencia.innerHTML = '<span class="text-muted">Sin registros de asistencia.</span>';
            }
        } catch (error) {
            mostrarError('No fue posible cargar tu carné. Revisa tu conexión.');
        }
    }

    document.querySelector('#frmMiFoto').addEventListener('submit', async function (event) {
        event.preventDefault();

        var boton = this.querySelector('button[type="submit"]');
        boton.disabled = true;

        try {
            var respuesta = await fetch('controllers/ccarnet.php', {
                method: 'POST',
                body: new FormData(this)
            });
            var datos = await respuesta.json();

            document.querySelector('#msgMiFoto').innerHTML =
                '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + esc(datos.msg) + '</div>';

            if (datos.ok) {
                this.reset();
                setTimeout(cargar, 900);
            }
        } catch (error) {
            document.querySelector('#msgMiFoto').innerHTML =
                '<div class="alert alert-danger mb-0">No fue posible enviar la foto.</div>';
        } finally {
            boton.disabled = false;
        }
    });

    document.addEventListener('DOMContentLoaded', cargar);
})();
</script>
