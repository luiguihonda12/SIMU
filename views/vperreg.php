<?php
/**
 * Registrar / editar trabajador - Personal y carnes
 */
require_once __DIR__ . '/../models/mpersonal.php';

$modelo = new mpersonal();

$idEditar = (int)($_GET['id'] ?? 0);
$editando = $idEditar > 0;
$trabajador = $editando ? $modelo->obtenerTrabajador($idEditar) : null;

$cargos = $modelo->listarCargos();
$empresas = $modelo->listarEmpresas();
$conductores = $modelo->listarConductoresDisponibles($idEditar);
?>

<link rel="stylesheet" href="css/carnet.css?v=3">

<div class="dashboard-container" style="max-width: 100%;">

    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title">
                <i class="fas <?= $editando ? 'fa-user-pen' : 'fa-user-plus'; ?>"></i>
                <?= $editando ? 'Editar trabajador' : 'Registrar trabajador'; ?>
            </h1>
            <p class="dash-subtitle">
                <?= $editando
                    ? 'Actualiza la ficha, el cargo o la cuenta vinculada del trabajador.'
                    : 'Registra a un conductor o a cualquier trabajador de la empresa. Cargo y rol en SIMU son campos distintos.'; ?>
            </p>
        </div>
        <a href="index.php?pg=listadoTrabajadores" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al listado
        </a>
    </header>

    <?php if ($editando && !$trabajador) { ?>

        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-1"></i>
            El trabajador solicitado no existe.
            <a href="index.php?pg=listadoTrabajadores" class="alert-link">Volver al listado</a>.
        </div>

    <?php } else { ?>

    <div class="row g-4">
        <div class="col-12 col-xl-8">
            <div class="dash-table-card">
                <div class="dash-table-header">
                    <h3><i class="fas fa-address-card"></i> Datos del trabajador</h3>
                </div>
                <div class="card-body">
                    <form id="frmTrabajador" enctype="multipart/form-data">
                        <input type="hidden" name="accion" value="<?= $editando ? 'editar' : 'crear'; ?>">
                        <input type="hidden" name="id_trabajador" value="<?= (int)$idEditar; ?>">
                        <input type="hidden" name="id_usuario" id="idUsuario" value="<?= (int)($trabajador['id_usuario'] ?? 0); ?>">

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                <i class="fas fa-link text-primary me-1"></i>
                                Vincular a una cuenta de conductor existente (opcional)
                            </label>
                            <select id="vincularConductor" class="form-select">
                                <option value="">Sin vincular / trabajador sin cuenta</option>
                                <?php foreach ($conductores as $conductor) { ?>
                                    <option
                                        value="<?= (int)$conductor['id_usuario']; ?>"
                                        data-nombre="<?= htmlspecialchars($conductor['nombre']); ?>"
                                        data-documento="<?= htmlspecialchars($conductor['documento']); ?>"
                                        data-correo="<?= htmlspecialchars($conductor['correo']); ?>"
                                        data-telefono="<?= htmlspecialchars($conductor['telefono']); ?>"
                                        data-empresa="<?= (int)$conductor['id_empresa']; ?>"
                                        <?= ((int)($trabajador['id_usuario'] ?? 0) === (int)$conductor['id_usuario']) ? 'selected' : ''; ?>
                                    >
                                        <?= htmlspecialchars($conductor['nombre']) ?>
                                        · <?= htmlspecialchars($conductor['documento'] ?? 'Sin documento') ?>
                                        <?= $conductor['empresa'] ? ' · ' . htmlspecialchars($conductor['empresa']) : ''; ?>
                                    </option>
                                <?php } ?>
                                <?php if ($editando && !empty($trabajador['id_usuario'])) { ?>
                                    <?php
                                    $yaListado = false;
                                    foreach ($conductores as $conductor) {
                                        if ((int)$conductor['id_usuario'] === (int)$trabajador['id_usuario']) {
                                            $yaListado = true;
                                            break;
                                        }
                                    }
                                    ?>
                                    <?php if (!$yaListado) { ?>
                                        <option value="<?= (int)$trabajador['id_usuario']; ?>" selected>
                                            Cuenta vinculada actualmente (ID <?= (int)$trabajador['id_usuario']; ?>)
                                        </option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                            <div class="form-text">
                                Se usa para que el conductor vea su propio carné en Mi perfil. No crea usuarios nuevos.
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-8">
                                <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                                <input type="text" name="nombre_completo" id="nombreCompleto" class="form-control"
                                    value="<?= htmlspecialchars($trabajador['nombre_completo'] ?? ''); ?>" required>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="form-label">Tipo de documento</label>
                                <?php $tipoDoc = $trabajador['tipo_documento'] ?? 'CC'; ?>
                                <select name="tipo_documento" class="form-select">
                                    <?php foreach (['CC', 'CE', 'TI', 'Pasaporte', 'NIT'] as $tipo) { ?>
                                        <option value="<?= $tipo; ?>" <?= $tipoDoc === $tipo ? 'selected' : ''; ?>><?= $tipo; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-6 col-md-4">
                                <label class="form-label">Número de documento <span class="text-danger">*</span></label>
                                <input type="text" name="documento" id="documentoTrabajador" class="form-control"
                                    value="<?= htmlspecialchars($trabajador['documento'] ?? ''); ?>" required>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label">Empresa <span class="text-danger">*</span></label>
                                <select name="id_empresa" id="empresaTrabajador" class="form-select" required>
                                    <option value="">Selecciona una empresa</option>
                                    <?php foreach ($empresas as $empresa) { ?>
                                        <option value="<?= (int)$empresa['id_empresa']; ?>"
                                            <?= ((int)($trabajador['id_empresa'] ?? 0) === (int)$empresa['id_empresa']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($empresa['nombre']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="form-label">Cargo <span class="text-danger">*</span></label>
                                <select name="id_cargo" id="cargoTrabajador" class="form-select" required>
                                    <option value="">Selecciona un cargo</option>
                                    <?php foreach ($cargos as $cargo) { ?>
                                        <option value="<?= (int)$cargo['id_cargo']; ?>"
                                            data-sangre="<?= (int)$cargo['requiere_sangre']; ?>"
                                            <?= ((int)($trabajador['id_cargo'] ?? 0) === (int)$cargo['id_cargo']) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($cargo['nombre']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                                <div class="form-text">El cargo aparece en el carné y no otorga acceso al panel.</div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="correo" id="correoTrabajador" class="form-control"
                                    value="<?= htmlspecialchars($trabajador['correo'] ?? ''); ?>">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" id="telefonoTrabajador" class="form-control"
                                    value="<?= htmlspecialchars($trabajador['telefono'] ?? ''); ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Dirección</label>
                                <input type="text" name="direccion" class="form-control"
                                    value="<?= htmlspecialchars($trabajador['direccion'] ?? ''); ?>">
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label">Grupo sanguíneo</label>
                                <?php $grupo = $trabajador['grupo_sanguineo'] ?? ''; ?>
                                <select name="grupo_sanguineo" class="form-select">
                                    <option value="">No aplica</option>
                                    <?php foreach (['A', 'B', 'AB', 'O'] as $g) { ?>
                                        <option value="<?= $g; ?>" <?= $grupo === $g ? 'selected' : ''; ?>><?= $g; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label">Factor Rh</label>
                                <?php $rh = $trabajador['factor_rh'] ?? ''; ?>
                                <select name="factor_rh" class="form-select">
                                    <option value="">No aplica</option>
                                    <option value="+" <?= $rh === '+' ? 'selected' : ''; ?>>+</option>
                                    <option value="-" <?= $rh === '-' ? 'selected' : ''; ?>>-</option>
                                </select>
                            </div>

                            <div class="col-6 col-md-3">
                                <label class="form-label">Estado</label>
                                <?php $estado = $trabajador['estado'] ?? 'activo'; ?>
                                <select name="estado" class="form-select">
                                    <option value="activo" <?= $estado === 'activo' ? 'selected' : ''; ?>>Activo</option>
                                    <option value="inactivo" <?= $estado === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label">
                                    Foto oficial
                                    <span class="text-muted fw-normal">(opcional)</span>
                                </label>
                                <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text">
                                    Si subes una foto desde aquí queda aprobada como foto oficial del carné.
                                    Para el flujo de revisión, el trabajador debe enviarla desde Mi carné.
                                </div>
                            </div>
                        </div>

                        <div id="msgTrabajador" class="mt-4"></div>

                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="fas fa-floppy-disk"></i>
                                <?= $editando ? 'Guardar cambios' : 'Registrar trabajador'; ?>
                            </button>
                            <a href="index.php?pg=listadoTrabajadores" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="dash-table-card mb-4">
                <div class="dash-table-header">
                    <h3><i class="fas fa-circle-info"></i> Cómo funciona</h3>
                </div>
                <div class="card-body">
                    <ul class="mb-0 ps-3 small text-muted" style="line-height: 1.7;">
                        <li>El <strong>cargo</strong> (Despachador, Conductor, Mantenimiento) se muestra en el carné.</li>
                        <li>El <strong>rol en SIMU</strong> (Administrador, Conductor, Cliente) controla el acceso al sistema.</li>
                        <li>Vincular una cuenta de conductor evita registros duplicados y habilita <strong>Mi carné</strong>.</li>
                        <li>La cédula y el grupo sanguíneo no viajan en el código de barras; solo el identificador del carné.</li>
                    </ul>
                </div>
            </div>

            <?php if ($editando && $trabajador) { ?>
                <div class="dash-table-card">
                    <div class="dash-table-header">
                        <h3><i class="fas fa-id-badge"></i> Estado del carné</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($trabajador['id_carnet'])) { ?>
                            <p class="mb-1"><strong>Número:</strong> <?= htmlspecialchars($trabajador['numero_interno']); ?></p>
                            <p class="mb-1"><strong>Código:</strong> <?= htmlspecialchars($trabajador['codigo_barras']); ?></p>
                            <p class="mb-1"><strong>Expedición:</strong> <?= htmlspecialchars($trabajador['fecha_expedicion']); ?></p>
                            <p class="mb-3"><strong>Vigencia:</strong> <?= htmlspecialchars($trabajador['fecha_vigencia'] ?? 'Sin definir'); ?></p>
                            <?php if (!empty($trabajador['foto_oficial'])) { ?>
                                <img src="<?= htmlspecialchars($trabajador['foto_oficial']); ?>" alt="Foto oficial"
                                    class="img-fluid rounded" style="max-height: 180px;">
                            <?php } else { ?>
                                <div class="alert alert-warning mb-3">El carné aún no tiene foto oficial aprobada.</div>
                            <?php } ?>
                            <a href="index.php?pg=listadoTrabajadores" class="btn btn-sm btn-outline-primary w-100">
                                Ver carné e imprimir
                            </a>
                        <?php } else { ?>
                            <div class="alert alert-info mb-0">
                                Este trabajador aún no tiene carné emitido. Emítelo desde el listado de trabajadores.
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <?php } ?>
</div>

<script>
(function () {
    var selectConductor = document.querySelector('#vincularConductor');
    var idUsuario = document.querySelector('#idUsuario');

    if (selectConductor) {
        selectConductor.addEventListener('change', function () {
            var opcion = this.options[this.selectedIndex];

            if (!this.value) {
                idUsuario.value = '0';
                return;
            }

            idUsuario.value = this.value;

            if (opcion.dataset.nombre) {
                document.querySelector('#nombreCompleto').value = opcion.dataset.nombre;
            }
            if (opcion.dataset.documento) {
                document.querySelector('#documentoTrabajador').value = opcion.dataset.documento;
            }
            if (opcion.dataset.correo) {
                document.querySelector('#correoTrabajador').value = opcion.dataset.correo;
            }
            if (opcion.dataset.telefono) {
                document.querySelector('#telefonoTrabajador').value = opcion.dataset.telefono;
            }
            if (opcion.dataset.empresa) {
                document.querySelector('#empresaTrabajador').value = opcion.dataset.empresa;
            }
        });
    }

    var form = document.querySelector('#frmTrabajador');

    if (!form) {
        return;
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        var boton = document.querySelector('#btnGuardar');
        boton.disabled = true;

        try {
            var respuesta = await fetch('controllers/cpersonal.php', {
                method: 'POST',
                body: new FormData(this)
            });
            var datos = await respuesta.json();

            document.querySelector('#msgTrabajador').innerHTML =
                '<div class="alert alert-' + (datos.ok ? 'success' : 'danger') + '">' +
                (datos.msg || '') + '</div>';

            if (datos.ok) {
                setTimeout(function () {
                    window.location.href = 'index.php?pg=listadoTrabajadores';
                }, 900);
            }
        } catch (error) {
            document.querySelector('#msgTrabajador').innerHTML =
                '<div class="alert alert-danger">No fue posible guardar. Revisa tu conexión.</div>';
        } finally {
            boton.disabled = false;
        }
    });
})();
</script>
