<?php
require_once("conexion.php");

class Mdascon extends Conexion
{
    public function obtenerConductorPorUsuario($idUsuario)
    {
        $con = $this->get_conexion();
        $sql = "SELECT id_conductor AS id, nombre, documento, licencia, estado, jornada, id_usuario
                FROM conductor WHERE id_usuario = :idUsuario LIMIT 1";
        $st = $con->prepare($sql);
        $st->execute([':idUsuario' => (int)$idUsuario]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerConductorPorId($idConductor)
    {
        $con = $this->get_conexion();
        $sql = "SELECT id_conductor AS id, nombre, documento, licencia, estado, jornada, id_usuario
                FROM conductor WHERE id_conductor = :idConductor LIMIT 1";
        $st = $con->prepare($sql);
        $st->execute([':idConductor' => (int)$idConductor]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function listarTodosConductores()
    {
        $con = $this->get_conexion();
        $sql = "SELECT id_conductor AS id, nombre, licencia FROM conductor ORDER BY id_conductor ASC";
        $st = $con->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtiene las rutas asignadas exclusivamente al conductor indicado.
     */
    private function obtenerRutasAsignadas($idConductor)
    {
        $idConductor = (int)$idConductor;
        if ($idConductor <= 0) {
            return [];
        }

        $con = $this->get_conexion();
        $sql = "SELECT r.id_ruta, r.nombre, r.origen, r.destino, r.horario,
                       COALESCE(bCond.placa, bRuta.placa, CONCAT('BUS-', LPAD(7800 + r.id_ruta, 4, '0'))) AS vehiculo
                FROM conductor c
                INNER JOIN conductor_ruta cr ON cr.id_conductor = c.id_conductor
                INNER JOIN ruta r ON r.id_ruta = cr.id_ruta
                LEFT JOIN buseta bCond ON bCond.id_buseta = c.id_buseta
                LEFT JOIN buseta bRuta ON bRuta.id_ruta = r.id_ruta
                WHERE c.id_conductor = :idConductor
                ORDER BY r.horario ASC, r.id_ruta ASC";
        $st = $con->prepare($sql);
        $st->execute([':idConductor' => $idConductor]);
        $rutas = $st->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rutas as &$ruta) {
            $stP = $con->prepare("SELECT id_paradero, nombre, ubicacion FROM paradero WHERE id_ruta = :idRuta ORDER BY id_paradero ASC");
            $stP->execute([':idRuta' => (int)$ruta['id_ruta']]);
            $ruta['paraderos'] = $stP->fetchAll(PDO::FETCH_ASSOC);
        }

        return $rutas;
    }

    public function obtenerResumen($idConductor = 0)
    {
        $idConductor = (int)$idConductor;
        if ($idConductor <= 0) {
            return [
                "rutasCompletadas" => 0,
                "rutasProgramadas" => 0,
                "paradasRealizadas" => 0,
                "paradasTotales" => 0,
                "tiempoConduccion" => "00h 00m",
                "kilometros" => "0.0 km"
            ];
        }

        $rutas = $this->obtenerRutasAsignadas($idConductor);
        $rutasProgramadas = count($rutas);
        $paradasTotales = 0;
        foreach ($rutas as $ruta) {
            $paradasTotales += count($ruta['paraderos'] ?? []);
        }

        return [
            "rutasCompletadas" => 0,
            "rutasProgramadas" => $rutasProgramadas,
            "paradasRealizadas" => 0,
            "paradasTotales" => $paradasTotales,
            "tiempoConduccion" => "00h 00m",
            "kilometros" => "0.0 km"
        ];
    }

    public function obtenerRutaActual($idConductor = 0)
    {
        $rutas = $this->obtenerRutasAsignadas($idConductor);
        if (empty($rutas)) {
            return null;
        }

        $actual = $rutas[0];
        $paraderos = $actual['paraderos'] ?? [];
        $paradaActual = $paraderos[0]['nombre'] ?? $actual['origen'];
        $proximaParada = $paraderos[1]['nombre'] ?? $actual['destino'];
        $horaInicio = !empty($actual['horario']) ? date('h:i A', strtotime($actual['horario'])) : '--:--';

        return [
            "nombre" => $actual['nombre'],
            "vehiculo" => $actual['vehiculo'],
            "estado" => "Asignada",
            "progreso" => 0,
            "paradaActual" => $paradaActual,
            "proximaParada" => $proximaParada,
            "tiempoProximaParada" => "--",
            "velocidad" => "0 km/h",
            "tiempoRuta" => "00h 00m",
            "horaInicio" => $horaInicio
        ];
    }

    public function obtenerProximasRutas($idConductor = 0)
    {
        $rutas = $this->obtenerRutasAsignadas($idConductor);
        if (count($rutas) <= 1) {
            return [];
        }

        $proximas = [];
        foreach (array_slice($rutas, 1) as $ruta) {
            $proximas[] = [
                "hora" => !empty($ruta['horario']) ? date('h:i A', strtotime($ruta['horario'])) : '--:--',
                "ruta" => $ruta['nombre'],
                "vehiculo" => $ruta['vehiculo'],
                "estado" => "Programada"
            ];
        }

        return $proximas;
    }

    public function obtenerAlertas($idConductor = 0)
    {
        $idConductor = (int)$idConductor;
        if ($idConductor <= 0) {
            return [];
        }

        $conductor = $this->obtenerConductorPorId($idConductor);
        if (!$conductor) {
            return [];
        }

        $alertas = [];
        if (($conductor['licencia'] ?? '') === 'Sin licencia' || ($conductor['documento'] ?? '') === 'Sin documento') {
            $alertas[] = [
                "tipo" => "informacion",
                "titulo" => "Perfil operativo incompleto",
                "descripcion" => "Tu documento o número de licencia aún está pendiente de actualización por administración.",
                "hora" => "Hoy"
            ];
        }

        return $alertas;
    }
}