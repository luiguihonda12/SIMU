<?php
require_once __DIR__ . '/conexion.php';

/**
 * ============================================================
 * MODELO: MENÚ INICIAL CLIENTE
 * Proporciona las opciones de navegación y las rutas para el mapa en tiempo real
 * ============================================================
 */
class Mmenucli extends Conexion
{
    public function obtenerOpciones()
    {
        return [

            [
                'nombre'  => 'Consultar Rutas',
                'icono'   => 'fas fa-route',
                'url'     => 'index.php?pg=consultarRutas',
                'activos' => ['consultarRutas', 'vconsul']
            ],

            [
                'nombre'  => 'Ver Paraderos',
                'icono'   => 'fas fa-map-marker-alt',
                'url'     => 'index.php?pg=paraderos',
                'activos' => ['paraderos', 'vverpara']
            ],

            [
                'nombre'  => 'Consultar Horarios',
                'icono'   => 'fas fa-clock',
                'url'     => 'index.php?pg=horarios',
                'activos' => ['horarios', 'vconru']
            ],

            [
                'nombre'  => 'Historial de Viajes',
                'icono'   => 'fas fa-clipboard-list',
                'url'     => 'index.php?pg=historialViajes',
                'activos' => ['historialViajes', 'vhistovi']
            ],

            [
                'nombre'  => 'Enviar PQRS',
                'icono'   => 'fas fa-comment',
                'url'     => 'index.php?pg=nuevaPQRS',
                'activos' => ['nuevaPQRS']
            ],

            [
                'nombre'  => 'Mi Perfil',
                'icono'   => 'fas fa-user',
                'url'     => 'index.php?pg=perfilUsuario',
                'activos' => ['perfilUsuario', 'editarUsuario', 'vistaUsuario']
            ]

        ];
    }

    /**
     * Obtiene las rutas registradas con sus busetas activas y paraderos
     * para visualizarlas y seguirlas en el mapa en tiempo real.
     */
    public function obtenerRutasMapa()
    {
        try {
            $con = $this->get_conexion();
            $sql = "SELECT r.id_ruta AS id,
                           r.nombre,
                           r.origen,
                           r.destino,
                           r.horario,
                           COALESCE(
                               NULLIF(
                                   (SELECT GROUP_CONCAT(DISTINCT b.placa ORDER BY b.placa SEPARATOR ', ')
                                    FROM buseta b
                                    WHERE b.id_ruta = r.id_ruta AND b.estado = 'activa'),
                                   ''
                               ),
                               'Sin asignar'
                           ) AS vehiculo,
                           (SELECT COUNT(*)
                            FROM buseta b2
                            WHERE b2.id_ruta = r.id_ruta AND b2.estado = 'activa') AS busetas_activas
                    FROM ruta r
                    ORDER BY r.nombre ASC";

            $st = $con->prepare($sql);
            $st->execute();
            $rutas = $st->fetchAll(PDO::FETCH_ASSOC);

            $stParadas = $con->prepare(
                "SELECT id_paradero, nombre, ubicacion
                 FROM paradero
                 WHERE id_ruta = :id
                 ORDER BY id_paradero ASC"
            );

            foreach ($rutas as &$ruta) {
                $stParadas->execute([':id' => $ruta['id']]);
                $ruta['paradas'] = $stParadas->fetchAll(PDO::FETCH_ASSOC);
            }

            return $rutas;
        } catch (Throwable $e) {
            return [];
        }
    }
}
