<?php
require_once __DIR__ . '/../models/mgesr.php';

$modeloRoles = new mgesr();
$resumenRoles = $modeloRoles->resumen();
?>

<style>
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

    <header class="dash-header">
        <h1 class="dash-title"><i class="fas fa-user-shield"></i> Gestión de Roles</h1>
        <p class="dash-subtitle">Crea, edita y administra los roles de acceso del sistema SIMU</p>
    </header>

    <div class="dash-stats-row">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-user-shield"></i></div>
            <div>
                <span class="stat-value" id="dashRolesTotal"><?= (int)$resumenRoles['roles']; ?></span>
                <span class="stat-label">Roles Registrados</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(34, 197, 94, 0.15); color: #16a34a; box-shadow: none;">
                <i class="fas fa-user-check"></i>
            </div>
            <div>
                <span class="stat-value" id="dashRolesEnUso"><?= (int)$resumenRoles['en_uso']; ?></span>
                <span class="stat-label">Roles en Uso</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(245, 158, 11, 0.15); color: #d97706; box-shadow: none;">
                <i class="fas fa-user-slash"></i>
            </div>
            <div>
                <span class="stat-value" id="dashRolesSinAsignar"><?= (int)$resumenRoles['sin_asignar']; ?></span>
                <span class="stat-label">Roles sin Asignar</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: rgba(59, 130, 246, 0.15); color: #2563eb; box-shadow: none;">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <span class="stat-value" id="dashUsuariosTotal"><?= (int)$resumenRoles['usuarios']; ?></span>
                <span class="stat-label">Usuarios con Rol</span>
            </div>
        </div>
    </div>

    <div class="dash-table-card mb-4">
        <div class="dash-table-header">
            <h3><i class="fas fa-plus-circle"></i> Crear o Editar Rol</h3>
        </div>
        <div class="card-body">
            <form id="frmRol" class="row g-3 align-items-center">
                <input type="hidden" name="accion" id="rolAccion" value="crear">
                <input type="hidden" name="id_rol" id="rolId">

                <div class="col-md-8">
                    <input
                        type="text"
                        name="nombre_del_rol"
                        id="rolNombre"
                        class="form-control"
                        placeholder="Nombre del rol (ej: Supervisor)"
                        required
                    >
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary" id="btnRol">
                        Crear rol
                    </button>
                    <button type="button" class="btn btn-secondary d-none" id="btnCancelar">
                        Cancelar
                    </button>
                </div>
            </form>

            <div id="rolMsg" class="mt-3"></div>
        </div>
    </div>

    <div class="dash-table-card">
        <div class="dash-table-header">
            <h3><i class="fas fa-table"></i> Roles Registrados</h3>
        </div>
        <div class="table-responsive">
            <table class="table align-middle" id="tablaRol">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>

</div>


<script>

async function cargarRoles() {

    const respuesta = await fetch(
        'controllers/cgesr.php'
    );

    const datos = await respuesta.json();


    if (!datos.ok) {

        document.querySelector('#rolMsg').innerHTML =
            `<div class="alert alert-danger">
                ${datos.msg}
            </div>`;

        return;
    }


    if (datos.resumen) {

        document.querySelector('#dashRolesTotal').textContent =
            datos.resumen.roles;

        document.querySelector('#dashRolesEnUso').textContent =
            datos.resumen.en_uso;

        document.querySelector('#dashRolesSinAsignar').textContent =
            datos.resumen.sin_asignar;

        document.querySelector('#dashUsuariosTotal').textContent =
            datos.resumen.usuarios;

    }


    const tbody =
        document.querySelector(
            '#tablaRol tbody'
        );


    tbody.innerHTML = '';


    datos.data.forEach(function(item) {

        tbody.innerHTML += `
            <tr>

                <td>
                    ${item.id_rol}
                </td>

                <td>
                    ${item.nombre_del_rol}
                </td>

                <td>

                    <button
                        class="btn btn-sm btn-warning"
                        onclick="editarRol(
                            ${item.id_rol},
                            '${item.nombre_del_rol.replace(/'/g, "\\'")}'
                        )"
                    >
                        Editar
                    </button>


                    <button
                        class="btn btn-sm btn-danger"
                        onclick="eliminarRol(
                            ${item.id_rol}
                        )"
                    >
                        Eliminar
                    </button>

                </td>

            </tr>
        `;

    });

}


function editarRol(
    id,
    nombre
) {

    document.querySelector('#rolId').value =
        id;

    document.querySelector('#rolNombre').value =
        nombre;

    document.querySelector('#rolAccion').value =
        'editar';

    document.querySelector('#btnRol').textContent =
        'Guardar cambios';

    document.querySelector('#btnCancelar')
        .classList.remove('d-none');
}


document.querySelector('#btnCancelar')
.addEventListener('click', function() {

    document.querySelector('#frmRol').reset();

    document.querySelector('#rolId').value =
        '';

    document.querySelector('#rolAccion').value =
        'crear';

    document.querySelector('#btnRol').textContent =
        'Crear rol';

    this.classList.add('d-none');

});


async function eliminarRol(id) {

    if (
        !confirm(
            '¿Deseas eliminar este rol?'
        )
    ) {

        return;
    }


    const formulario =
        new FormData();

    formulario.append(
        'accion',
        'eliminar'
    );

    formulario.append(
        'id_rol',
        id
    );


    const respuesta = await fetch(
        'controllers/cgesr.php',
        {
            method: 'POST',
            body: formulario
        }
    );


    const datos =
        await respuesta.json();


    document.querySelector('#rolMsg').innerHTML = `
        <div class="alert alert-${datos.ok ? 'success' : 'danger'}">
            ${datos.msg}
        </div>
    `;


    if (datos.ok) {

        cargarRoles();

    }

}


document.querySelector('#frmRol')
.addEventListener('submit', async function(e) {

    e.preventDefault();


    const respuesta = await fetch(
        'controllers/cgesr.php',
        {
            method: 'POST',
            body: new FormData(this)
        }
    );


    const datos =
        await respuesta.json();


    document.querySelector('#rolMsg').innerHTML = `
        <div class="alert alert-${datos.ok ? 'success' : 'danger'}">
            ${datos.msg}
        </div>
    `;


    if (datos.ok) {

        document.querySelector('#btnCancelar')
            .click();

        cargarRoles();

    }

});


cargarRoles();

</script>