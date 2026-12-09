<?php
// Cargar datos del controlador del dashboard (patrón MVC)
if (file_exists("controllers/cDashboard.php")) {
    @include_once("controllers/cDashboard.php");
}
?>

<div class="dashboard-container">
    <header class="dash-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="dash-title"><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <p class="dash-subtitle">Resumen general del Sistema Integrado de Movilidad Urbana (SIMU)</p>
        </div>
        <a href="index.php?pg=creaUsu" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Crear Usuario
        </a>
    </header>

    <!-- Estadísticas -->
    <div class="dash-stats-row">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div>
                <span class="stat-value"><?=$totalUsuarios;?></span>
                <span class="stat-label">Usuarios Registrados</span>
            </div>
        </div>

        <a href="index.php?pg=listb" class="stat-card" style="text-decoration:none; color:inherit;">
            <div class="stat-icon" style="background:rgba(40,167,69,0.15); color:#28a745;">
                <i class="fas fa-bus"></i>
            </div>
            <div>
                <span class="stat-value"><?=$totalBusetasActivas;?></span>
                <span class="stat-label">Busetas Activas</span>
            </div>
        </a>

        <a href="index.php?pg=listb" class="stat-card" style="text-decoration:none; color:inherit;">
            <div class="stat-icon" style="background:rgba(255,193,7,0.15); color:#ffc107;">
                <i class="fas fa-tools"></i>
            </div>
            <div>
                <span class="stat-value"><?=$totalBusetasMantenimiento;?></span>
                <span class="stat-label">Busetas en Mantenimiento</span>
            </div>
        </a>

        <a href="index.php?pg=listb" class="stat-card" style="text-decoration:none; color:inherit;">
            <div class="stat-icon" style="background:rgba(23,162,184,0.15); color:#17a2b8;">
                <i class="fas fa-route"></i>
            </div>
            <div>
                <span class="stat-value"><?=$totalRutas;?></span>
                <span class="stat-label">Rutas Registradas</span>
            </div>
        </a>
    </div>

    <!-- Filtro por rol -->
    <div class="dash-filter">
        <label for="filtroRol" class="dash-filter-label">
            <i class="fas fa-filter me-1"></i>Filtrar por rol:
        </label>
        <select id="filtroRol" class="form-select dash-filter-select" onchange="if(this.value){location.href='index.php?pg=dashboard&rol='+this.value;}else{location.href='index.php?pg=dashboard';}">
            <option value="">Todos los roles</option>
            <?php if (is_array($listaRoles)) { ?>
                <?php foreach ($listaRoles as $r) { ?>
                    <option value="<?=(int)$r['id_rol'];?>" <?=((int)$filtroRol === (int)$r['id_rol']) ? 'selected' : '';?>>
                        <?=htmlspecialchars($r['rol']);?>
                    </option>
                <?php } ?>
            <?php } ?>
        </select>
    </div>

    <!-- Tabla de usuarios -->
    <div class="dash-table-card">
        <div class="dash-table-header">
            <h3><i class="fas fa-table me-2"></i>Usuarios Registrados</h3>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (is_array($listaUsuarios) && count($listaUsuarios) > 0) { ?>
                        <?php foreach ($listaUsuarios as $u) { ?>
                            <tr>
                                <td class="text-muted"><?=$u['id_usuario'];?></td>
                                <td><strong><?=htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']);?></strong></td>
                                <td><?=htmlspecialchars($u['correo']);?></td>
                                <td><span class="rol-badge"><?=htmlspecialchars($u['rol']);?></span></td>
                                <td>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary btn-editar-usuario"
                                            data-id="<?=(int)$u['id_usuario'];?>"
                                            data-nombre="<?=htmlspecialchars($u['nombre']);?>"
                                            data-apellidos="<?=htmlspecialchars($u['apellidos']);?>"
                                            data-correo="<?=htmlspecialchars($u['correo']);?>"
                                            data-telefono="<?=htmlspecialchars($u['telefono'] ?? '');?>"
                                            data-id-rol="<?=(int)$u['id_rol'];?>"
                                            data-estado="<?=(int)$u['estado'];?>"
                                            title="Editar usuario"
                                        >
                                            <i class="fas fa-pen"></i> Editar
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger btn-eliminar-usuario"
                                            data-id="<?=(int)$u['id_usuario'];?>"
                                            data-nombre="<?=htmlspecialchars($u['nombre'] . ' ' . $u['apellidos']);?>"
                                            title="Eliminar usuario"
                                        >
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No hay usuarios registrados aún.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Editar Usuario -->
<div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalEditarUsuarioLabel">
                    <i class="fas fa-user-pen me-2 text-primary"></i>Editar Usuario
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="frmEditarUsuarioDash">
                <div class="modal-body">
                    <div id="editUserAlert" class="alert alert-danger py-2 small d-none" role="alert"></div>
                    <input type="hidden" id="editIdUsuario" name="id_usuario">

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="editNombre" class="form-label fw-semibold small">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editNombre" name="nombre" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="editApellidos" class="form-label fw-semibold small">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="editApellidos" name="apellidos" required>
                        </div>
                        <div class="col-12">
                            <label for="editCorreo" class="form-label fw-semibold small">Correo electrónico <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="editCorreo" name="correo" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="editTelefono" class="form-label fw-semibold small">Teléfono</label>
                            <input type="tel" class="form-control" id="editTelefono" name="telefono">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="editRol" class="form-label fw-semibold small">Rol <span class="text-danger">*</span></label>
                            <select class="form-select" id="editRol" name="id_rol" required>
                                <?php if (is_array($listaRoles)) { ?>
                                    <?php foreach ($listaRoles as $r) { ?>
                                        <option value="<?=(int)$r['id_rol'];?>"><?=htmlspecialchars($r['rol']);?></option>
                                    <?php } ?>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="editEstado" class="form-label fw-semibold small">Estado</label>
                            <select class="form-select" id="editEstado" name="estado">
                                <option value="1">Activo / Verificado</option>
                                <option value="0">Pendiente / Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarEditUsuario">
                        <i class="fas fa-save me-1"></i> Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modalEl = document.getElementById('modalEditarUsuario');
    const frmEditar = document.getElementById('frmEditarUsuarioDash');
    const editAlert = document.getElementById('editUserAlert');
    const btnGuardarEdit = document.getElementById('btnGuardarEditUsuario');
    const modalEditar = (modalEl && window.bootstrap) ? new bootstrap.Modal(modalEl) : null;

    document.querySelectorAll('.btn-editar-usuario').forEach(function (boton) {
        boton.addEventListener('click', function () {
            document.getElementById('editIdUsuario').value = this.getAttribute('data-id') || '';
            document.getElementById('editNombre').value = this.getAttribute('data-nombre') || '';
            document.getElementById('editApellidos').value = this.getAttribute('data-apellidos') || '';
            document.getElementById('editCorreo').value = this.getAttribute('data-correo') || '';
            document.getElementById('editTelefono').value = this.getAttribute('data-telefono') || '';
            document.getElementById('editRol').value = this.getAttribute('data-id-rol') || '';
            document.getElementById('editEstado').value = this.getAttribute('data-estado') || '1';
            if (editAlert) {
                editAlert.classList.add('d-none');
                editAlert.textContent = '';
            }
            if (modalEditar) {
                modalEditar.show();
            }
        });
    });

    if (frmEditar) {
        frmEditar.addEventListener('submit', function (e) {
            e.preventDefault();
            if (editAlert) editAlert.classList.add('d-none');
            if (btnGuardarEdit) btnGuardarEdit.disabled = true;

            const body = new URLSearchParams(new FormData(frmEditar)).toString();

            fetch('controllers/cactusu.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: body
            })
            .then(function (respuesta) {
                return respuesta.json();
            })
            .then(function (datos) {
                if (datos.ok) {
                    if (modalEditar) modalEditar.hide();
                    alert(datos.msg);
                    location.reload();
                } else if (editAlert) {
                    editAlert.textContent = datos.msg || 'No fue posible actualizar el usuario.';
                    editAlert.classList.remove('d-none');
                }
            })
            .catch(function () {
                if (editAlert) {
                    editAlert.textContent = 'Ocurrió un error al intentar actualizar el usuario.';
                    editAlert.classList.remove('d-none');
                }
            })
            .finally(function () {
                if (btnGuardarEdit) btnGuardarEdit.disabled = false;
            });
        });
    }

    const botones = document.querySelectorAll('.btn-eliminar-usuario');

    botones.forEach(function (boton) {

        boton.addEventListener('click', function () {

            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');

            if (!confirm('¿Estás seguro de eliminar al usuario "' + nombre + '"? Esta acción no se puede deshacer.')) {
                return;
            }

            fetch('controllers/celusu.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id_usuario=' + encodeURIComponent(id)
            })
            .then(function (respuesta) {
                return respuesta.json();
            })
            .then(function (datos) {
                alert(datos.msg);
                if (datos.ok) {
                    location.reload();
                }
            })
            .catch(function () {
                alert('Ocurrió un error al intentar eliminar el usuario.');
            });

        });

    });

});
</script>
