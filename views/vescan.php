<?php
/**
 * Escanear carné - Personal y carnes
 */
?>

<link rel="stylesheet" href="css/carnet.css?v=3">
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-barcode"></i> Escanear carné</h1>
            <p class="dash-subtitle">Lee el código de barras Code 128 del carné y registra la entrada o salida del trabajador</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="index.php?pg=listadoTrabajadores" class="btn btn-secondary">
                <i class="fas fa-users"></i> Trabajadores
            </a>
            <a href="index.php?pg=solicitudesFoto" class="btn btn-outline-primary">
                <i class="fas fa-camera-retro"></i> Solicitudes
            </a>
        </div>
    </header>

    <div class="row g-4">
        <div class="col-12 col-xl-6">
            <div class="dash-table-card h-100">
                <div class="dash-table-header">
                    <h3><i class="fas fa-camera"></i> Cámara</h3>
                </div>
                <div class="card-body">
                    <div class="scan-video-box" id="scanBox">
                        <div id="reader" style="width: 100%;"></div>
                        <div class="scan-placeholder" id="scanPlaceholder">
                            <i class="fas fa-camera"></i>
                            <span>La cámara está apagada</span>
                            <small class="text-muted">Abre la cámara y apunta al código de barras del carné.</small>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" class="btn btn-primary" id="btnAbrirCamara">
                            <i class="fas fa-video"></i> Abrir cámara
                        </button>
                        <button type="button" class="btn btn-secondary d-none" id="btnDetenerCamara">
                            <i class="fas fa-stop"></i> Detener
                        </button>
                    </div>

                    <div id="msgCamara" class="mt-3"></div>

                    <div class="alert alert-light border mt-3 mb-0 small text-muted">
                        <i class="fas fa-circle-info me-1"></i>
                        La lectura con cámara requiere permiso de cámara. En un celular conectado por red local debe abrirse con HTTPS.
                        Si la lectura falla, usa el campo de número de carné.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="dash-table-card h-100">
                <div class="dash-table-header">
                    <h3><i class="fas fa-keyboard"></i> Ingresar número de carné</h3>
                </div>
                <div class="card-body">
                    <form id="frmBuscarCarnet" class="row g-2 align-items-end">
                        <div class="col-12 col-sm-8">
                            <label class="form-label">Número interno o código del carné</label>
                            <input type="text" id="codigoManual" class="form-control"
                                placeholder="Ej: CAR-2026-0001 o SIMU-CAR-0001" autocomplete="off" required>
                        </div>
                        <div class="col-12 col-sm-4 d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-magnifying-glass"></i> Buscar
                            </button>
                        </div>
                    </form>

                    <div id="msgBusqueda" class="mt-3"></div>

                    <hr class="my-4">

                    <div id="panelResultado" class="d-none">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div id="resultadoFoto"></div>
                            <div>
                                <div class="h5 mb-0" id="resultadoNombre"></div>
                                <div class="text-muted" id="resultadoCargo"></div>
                                <div class="small text-muted" id="resultadoEmpresa"></div>
                            </div>
                        </div>

                        <dl class="row small mb-3">
                            <dt class="col-5">Documento</dt>
                            <dd class="col-7" id="resultadoDocumento"></dd>
                            <dt class="col-5">Carné</dt>
                            <dd class="col-7" id="resultadoCarnet"></dd>
                            <dt class="col-5">Último registro</dt>
                            <dd class="col-7" id="resultadoUltima"></dd>
                        </dl>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tipo de movimiento</label>
                            <div class="d-flex gap-2 flex-wrap" id="tiposMovimiento">
                                <input type="radio" class="btn-check" name="tipoMovimiento" id="tipoEntrada" value="entrada" checked>
                                <label class="btn btn-outline-success" for="tipoEntrada">
                                    <i class="fas fa-right-to-bracket"></i> Entrada
                                </label>

                                <input type="radio" class="btn-check" name="tipoMovimiento" id="tipoSalida" value="salida">
                                <label class="btn btn-outline-danger" for="tipoSalida">
                                    <i class="fas fa-right-from-bracket"></i> Salida
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Observación (opcional)</label>
                            <input type="text" id="observacionAsistencia" class="form-control" maxlength="255">
                        </div>

                        <button type="button" class="btn btn-primary w-100" id="btnConfirmarAsistencia">
                            <i class="fas fa-check-double"></i> Confirmar registro
                        </button>

                        <div id="msgAsistencia" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="dash-table-card mt-4">
        <div class="dash-table-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h3><i class="fas fa-clock-rotate-left"></i> Últimos registros de asistencia</h3>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="btnRefrescarAsistencias">
                <i class="fas fa-rotate"></i> Actualizar
            </button>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="tablaAsistencias">
                <thead>
                    <tr>
                        <th>Fecha y hora</th>
                        <th>Trabajador</th>
                        <th>Empresa</th>
                        <th>Cargo</th>
                        <th>Movimiento</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="5" class="text-center text-muted py-3">Cargando registros...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="js/carnet.js"></script>
<script>
(function () {
    var esc = SimuCarnet.esc;
    var html5Qr = null;
    var camaraActiva = false;
    var carnetActual = null;
    var procesando = false;

    function fechaHora(valor) {
        return SimuCarnet.fechaHora(valor);
    }

    function mostrarMensaje(id, tipo, texto) {
        document.querySelector('#' + id).innerHTML =
            '<div class="alert alert-' + tipo + ' mb-0">' + texto + '</div>';
    }

    function inicializarResultado(data) {
        var c = data.carnet;
        carnetActual = c;

        document.querySelector('#panelResultado').classList.remove('d-none');

        var fotoHTML = c.foto_oficial
            ? '<img src="' + esc(c.foto_oficial) + '" class="scan-result-photo" alt="Foto">'
            : '<div class="scan-result-photo-placeholder">' + esc(SimuCarnet.iniciales(c.nombre_completo)) + '</div>';

        document.querySelector('#resultadoFoto').innerHTML = fotoHTML;
        document.querySelector('#resultadoNombre').textContent = c.nombre_completo;
        document.querySelector('#resultadoCargo').textContent = c.cargo;
        document.querySelector('#resultadoEmpresa').textContent = c.empresa;
        document.querySelector('#resultadoDocumento').textContent = (c.tipo_documento || 'CC') + ' ' + c.documento;
        document.querySelector('#resultadoCarnet').textContent = c.numero_interno;
        document.querySelector('#resultadoUltima').textContent = data.asistencia
            ? (data.asistencia.tipo === 'entrada' ? 'Entrada' : 'Salida') + ' · ' + fechaHora(data.asistencia.fecha_hora)
            : 'Sin registros';

        document.querySelector('#tipoEntrada').checked = data.sugerido !== 'salida';
        document.querySelector('#tipoSalida').checked = data.sugerido === 'salida';
        document.querySelector('#observacionAsistencia').value = '';
        document.querySelector('#msgAsistencia').innerHTML = '';
    }

    async function buscar(codigo) {
        if (!codigo) {
            return;
        }

        mostrarMensaje('msgBusqueda', 'info', 'Buscando carné...');

        try {
            var respuesta = await fetch('controllers/ccarnet.php?accion=buscar&codigo=' + encodeURIComponent(codigo));
            var datos = await respuesta.json();

            if (!datos.ok) {
                document.querySelector('#panelResultado').classList.add('d-none');
                carnetActual = null;
                mostrarMensaje('msgBusqueda', 'danger', esc(datos.msg));
                return;
            }

            document.querySelector('#msgBusqueda').innerHTML = '';
            inicializarResultado(datos);
        } catch (error) {
            mostrarMensaje('msgBusqueda', 'danger', 'No fue posible consultar el carné.');
        }
    }

    async function iniciarCamara() {
        if (camaraActiva) {
            return;
        }

        if (typeof Html5Qrcode === 'undefined') {
            mostrarMensaje('msgCamara', 'danger', 'No se cargó el lector de códigos. Revisa la conexión a internet.');
            return;
        }

        try {
            var formatos = window.Html5QrcodeSupportedFormats
                ? [Html5QrcodeSupportedFormats.CODE_128]
                : undefined;

            html5Qr = new Html5Qrcode('reader', {
                formatsToSupport: formatos,
                verbose: false
            });

            document.querySelector('#scanPlaceholder').classList.add('d-none');

            await html5Qr.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 280, height: 170 } },
                function (texto) {
                    if (procesando) {
                        return;
                    }

                    procesando = true;
                    document.querySelector('#codigoManual').value = texto;

                    detenerCamara().then(function () {
                        buscar(texto);
                        procesando = false;
                    });
                }
            );

            camaraActiva = true;
            document.querySelector('#btnAbrirCamara').classList.add('d-none');
            document.querySelector('#btnDetenerCamara').classList.remove('d-none');
            mostrarMensaje('msgCamara', 'success', 'Cámara activa. Apunta al código de barras del carné.');
        } catch (error) {
            document.querySelector('#scanPlaceholder').classList.remove('d-none');
            mostrarMensaje('msgCamara', 'danger', 'No se pudo abrir la cámara: ' + esc(error && error.message ? error.message : 'permiso denegado.'));
        }
    }

    async function detenerCamara() {
        if (!html5Qr) {
            return;
        }

        try {
            if (camaraActiva) {
                await html5Qr.stop();
            }
            html5Qr.clear();
        } catch (error) {
            // La cámara ya estaba detenida.
        }

        camaraActiva = false;
        document.querySelector('#btnAbrirCamara').classList.remove('d-none');
        document.querySelector('#btnDetenerCamara').classList.add('d-none');
        document.querySelector('#scanPlaceholder').classList.remove('d-none');
    }

    async function cargarAsistencias() {
        try {
            var respuesta = await fetch('controllers/ccarnet.php?accion=asistencias');
            var datos = await respuesta.json();
            var tbody = document.querySelector('#tablaAsistencias tbody');

            if (!datos.ok) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger py-3">' + esc(datos.msg) + '</td></tr>';
                return;
            }

            tbody.innerHTML = '';

            if (!datos.data.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Aún no hay registros de asistencia.</td></tr>';
                return;
            }

            datos.data.forEach(function (item) {
                var badge = item.tipo === 'entrada'
                    ? '<span class="badge bg-success">Entrada</span>'
                    : '<span class="badge bg-danger">Salida</span>';

                tbody.innerHTML += ''
                    + '<tr>'
                    + '<td>' + fechaHora(item.fecha_hora) + '</td>'
                    + '<td>' + esc(item.nombre_completo) + '</td>'
                    + '<td>' + esc(item.empresa) + '</td>'
                    + '<td>' + esc(item.cargo) + '</td>'
                    + '<td>' + badge + '</td>'
                    + '</tr>';
            });
        } catch (error) {
            // Se mantiene la tabla con el último estado visible.
        }
    }

    document.querySelector('#btnAbrirCamara').addEventListener('click', iniciarCamara);
    document.querySelector('#btnDetenerCamara').addEventListener('click', function () {
        detenerCamara();
        document.querySelector('#msgCamara').innerHTML = '';
    });

    document.querySelector('#frmBuscarCarnet').addEventListener('submit', function (event) {
        event.preventDefault();
        buscar(document.querySelector('#codigoManual').value.trim());
    });

    document.querySelector('#btnConfirmarAsistencia').addEventListener('click', async function () {
        if (!carnetActual) {
            return;
        }

        var tipo = document.querySelector('input[name="tipoMovimiento"]:checked').value;
        var fd = new FormData();
        fd.append('accion', 'asistencia');
        fd.append('codigo', carnetActual.codigo_barras);
        fd.append('tipo', tipo);
        fd.append('observacion', document.querySelector('#observacionAsistencia').value.trim());

        var boton = this;
        boton.disabled = true;

        try {
            var respuesta = await fetch('controllers/ccarnet.php', { method: 'POST', body: fd });
            var datos = await respuesta.json();

            document.querySelector('#msgAsistencia').innerHTML =
                '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + ' mb-0">' + esc(datos.msg) + '</div>';

            if (datos.ok) {
                document.querySelector('#resultadoUltima').textContent = tipo.charAt(0).toUpperCase() + tipo.slice(1) + ' · ' + fechaHora(datos.asistencia.fecha_hora);
                cargarAsistencias();
            }
        } catch (error) {
            mostrarMensaje('msgAsistencia', 'danger', 'No fue posible registrar la asistencia.');
        } finally {
            boton.disabled = false;
        }
    });

    document.querySelector('#btnRefrescarAsistencias').addEventListener('click', cargarAsistencias);

    document.addEventListener('DOMContentLoaded', cargarAsistencias);
})();
</script>
