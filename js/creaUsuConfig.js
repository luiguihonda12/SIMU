/**
 * Configuración declarativa de campos por rol para el módulo "Crear cuenta" (SIMU).
 * Permite agregar o modificar campos de cada rol sin alterar la lógica del formulario.
 */
(function (global) {
    'use strict';

    const ROLE_SCHEMAS = {
        cliente: {
            key: 'cliente',
            idRol: 3,
            showRequiredAsterisk: false,
            hasPassword: true,
            fields: [
                {
                    id: 'nombre',
                    name: 'nombre',
                    label: 'Nombre',
                    type: 'text',
                    placeholder: 'Juan',
                    required: true,
                    rowGroup: 'cliente_nombre'
                },
                {
                    id: 'apellidos',
                    name: 'apellidos',
                    label: 'Apellidos',
                    type: 'text',
                    placeholder: 'Pérez',
                    required: true,
                    rowGroup: 'cliente_nombre'
                },
                {
                    id: 'email',
                    name: 'email',
                    label: 'Correo electrónico',
                    type: 'email',
                    placeholder: 'correo@ejemplo.com',
                    required: true
                },
                {
                    id: 'telefono',
                    name: 'telefono',
                    label: 'Teléfono',
                    optionalTag: '(Opcional)',
                    type: 'tel',
                    placeholder: '300 123 4567',
                    required: false
                },
                {
                    id: 'pass',
                    name: 'pass',
                    label: 'Contraseña',
                    type: 'password',
                    placeholder: 'Mín. 6 caracteres',
                    required: true,
                    passwordStrength: true
                }
            ]
        },

        conductor: {
            key: 'conductor',
            idRol: 2,
            showRequiredAsterisk: true,
            hasPassword: false,
            fields: [
                {
                    id: 'nombre_completo',
                    name: 'nombre_completo',
                    label: 'Nombre Completo',
                    type: 'text',
                    placeholder: 'Ej: María López',
                    required: true,
                    rowGroup: 'conductor_identidad'
                },
                {
                    id: 'documento',
                    name: 'documento',
                    label: 'Documento',
                    type: 'text',
                    placeholder: 'Ej: 1.000.000.002',
                    required: true,
                    rowGroup: 'conductor_identidad'
                },
                {
                    id: 'telefono',
                    name: 'telefono',
                    label: 'Teléfono',
                    type: 'tel',
                    placeholder: '322 222 2222',
                    required: true,
                    rowGroup: 'conductor_contacto'
                },
                {
                    id: 'email',
                    name: 'email',
                    label: 'Correo Electrónico',
                    type: 'email',
                    placeholder: 'conductor@simu.com',
                    required: true,
                    rowGroup: 'conductor_contacto'
                },
                {
                    id: 'id_usuario_vinculado',
                    name: 'id_usuario_vinculado',
                    label: 'Usuario Vinculado',
                    type: 'select',
                    required: false,
                    emptyOption: '-- Sin usuario vinculado --',
                    dynamicOptions: 'usuariosConductores',
                    helperText: 'El usuario seleccionado debe tener asignado el rol Conductor.'
                },
                {
                    id: 'licencia',
                    name: 'licencia',
                    label: 'Número de Licencia',
                    type: 'text',
                    placeholder: 'Ej: LIC67890',
                    required: false,
                    rowGroup: 'conductor_licencia'
                },
                {
                    id: 'tipo_licencia',
                    name: 'tipo_licencia',
                    label: 'Tipo de Licencia',
                    type: 'select',
                    required: false,
                    defaultValue: 'Servicio Público',
                    options: ['Servicio Público', 'Particular', 'Especial'],
                    rowGroup: 'conductor_licencia'
                },
                {
                    id: 'estado_conductor',
                    name: 'estado_conductor',
                    label: 'Estado',
                    type: 'select',
                    required: false,
                    defaultValue: 'Activo',
                    options: ['Activo', 'Inactivo', 'Suspendido'],
                    rowGroup: 'conductor_operativo'
                },
                {
                    id: 'jornada',
                    name: 'jornada',
                    label: 'Jornada',
                    type: 'select',
                    required: false,
                    defaultValue: 'Mañana',
                    options: ['Mañana', 'Tarde', 'Noche'],
                    rowGroup: 'conductor_operativo'
                }
            ]
        },

        admin: {
            key: 'admin',
            idRol: 1,
            showRequiredAsterisk: true,
            hasPassword: true,
            fields: [
                {
                    id: 'nombre',
                    name: 'nombre',
                    label: 'Nombre',
                    type: 'text',
                    placeholder: 'Luis',
                    required: true,
                    rowGroup: 'admin_nombre'
                },
                {
                    id: 'apellidos',
                    name: 'apellidos',
                    label: 'Apellidos',
                    type: 'text',
                    placeholder: 'Mateus',
                    required: true,
                    rowGroup: 'admin_nombre'
                },
                {
                    id: 'documento',
                    name: 'documento',
                    label: 'Documento',
                    type: 'text',
                    placeholder: 'Ej: 1.000.000.100',
                    required: true,
                    rowGroup: 'admin_contacto'
                },
                {
                    id: 'telefono',
                    name: 'telefono',
                    label: 'Teléfono',
                    type: 'tel',
                    placeholder: '300 123 4567',
                    required: true,
                    rowGroup: 'admin_contacto'
                },
                {
                    id: 'email',
                    name: 'email',
                    label: 'Correo electrónico',
                    type: 'email',
                    placeholder: 'admin@simu.com',
                    required: true
                },
                {
                    id: 'nivel_acceso',
                    name: 'nivel_acceso',
                    label: 'Nivel de permisos',
                    type: 'select',
                    required: true,
                    defaultValue: 'super_admin',
                    options: [
                        { value: 'super_admin', label: 'Super Administrador (Acceso total)' }
                    ],
                    rowGroup: 'admin_permisos'
                },
                {
                    id: 'area_responsable',
                    name: 'area_responsable',
                    label: 'Área responsable',
                    type: 'select',
                    required: false,
                    defaultValue: 'Dirección General',
                    options: [
                        'Dirección General',
                        'Gestión Operativa',
                        'Seguridad y Carnés',
                        'Atención al Usuario (PQRS)'
                    ],
                    rowGroup: 'admin_permisos'
                },
                {
                    id: 'pass',
                    name: 'pass',
                    label: 'Contraseña',
                    type: 'password',
                    placeholder: 'Mín. 6 caracteres',
                    required: true,
                    passwordStrength: true
                }
            ]
        }
    };

    function resolveRoleSchema(rolId, rolNombre) {
        const idNum = Number(rolId);
        const nombre = String(rolNombre || '').trim().toLowerCase();

        if (idNum === 1 || nombre.includes('admin')) {
            return ROLE_SCHEMAS.admin;
        }
        if (idNum === 2 || nombre.includes('conductor')) {
            return ROLE_SCHEMAS.conductor;
        }
        return ROLE_SCHEMAS.cliente;
    }

    global.SIMU_ROLE_SCHEMAS = ROLE_SCHEMAS;
    global.simuResolveRoleSchema = resolveRoleSchema;
})(window);
