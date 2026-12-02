<?php

/**
 * ============================================================
 * MODELO: MENÚ PRINCIPAL ADMINISTRADOR
 * Proporciona los módulos principales del sistema
 * ============================================================
 */
class Mmenuadmin
{
    public function obtenerOpciones()
    {
        return [

            [
                'nombre'      => 'Gestión de Usuarios',
                'descripcion' => 'Consulta, filtra y administra los usuarios registrados.',
                'icono'       => 'fas fa-users-cog',
                'url'         => 'index.php?pg=dashboard',
                'color'       => 'admin-hub-card--usuarios'
            ],

            [
                'nombre'      => 'Conductor',
                'descripcion' => 'Administra conductores, licencias y busetas asignadas.',
                'icono'       => 'fas fa-id-card',
                'url'         => 'index.php?pg=conductor',
                'color'       => 'admin-hub-card--conductor'
            ],

            [
                'nombre'      => 'Personal y Carnés',
                'descripcion' => 'Gestiona trabajadores, carnés y solicitudes de foto.',
                'icono'       => 'fas fa-users',
                'url'         => 'index.php?pg=listadoTrabajadores',
                'color'       => 'admin-hub-card--personal'
            ],

            [
                'nombre'      => 'Busetas y Vehículos',
                'descripcion' => 'Controla busetas, estados, mantenimiento y reportes.',
                'icono'       => 'fas fa-bus',
                'url'         => 'index.php?pg=listadoBusetas',
                'color'       => 'admin-hub-card--busetas'
            ],

            [
                'nombre'      => 'Rutas y Horarios',
                'descripcion' => 'Consulta rutas, paraderos y horarios del servicio.',
                'icono'       => 'fas fa-route',
                'url'         => 'index.php?pg=listadoRutas',
                'color'       => 'admin-hub-card--rutas'
            ],

            [
                'nombre'      => 'PQRS',
                'descripcion' => 'Atiende peticiones, quejas, reclamos y sugerencias.',
                'icono'       => 'fas fa-comments',
                'url'         => 'index.php?pg=gestionPQRS',
                'color'       => 'admin-hub-card--pqrs'
            ]

        ];
    }
}
