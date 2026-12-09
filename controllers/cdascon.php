<?php
require_once __DIR__ . '/../models/mdascon.php';
require_once __DIR__ . '/../models/mcondu.php';
require_once __DIR__ . '/cseguridad_api.php';

class Cdascon
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Mdascon();
    }

    public function index()
    {
        $ctx = simuContextoConductor();
        $idUsuario = $ctx['idUsuario'];
        $esConductor = $ctx['esConductor'];

        if (!$ctx['autorizado']) {
            return [
                "esConductor" => false,
                "autorizado" => false,
                "conductor" => null,
                "listaConductores" => [],
                "resumen" => $this->modelo->obtenerResumen(0),
                "rutaActual" => null,
                "proximasRutas" => [],
                "alertas" => [],
                "idSeleccionado" => null
            ];
        }

        $conductor = null;
        $listaConductores = [];
        $idConductorGet = $_GET['id'] ?? null;
        $errorBd = false;

        try {
            if ($esConductor) {
                // El conductor autenticado solo puede consultar su propio dashboard;
                // se ignora cualquier parámetro ?id= en la petición.
                $modeloCondu = new Mcondu();
                $modeloCondu->sincronizarConductorUsuario($idUsuario);
                $conductor = $this->modelo->obtenerConductorPorUsuario($idUsuario);
            } else {
                // Administrador u operador: conserva el selector de conductores.
                $listaConductores = $this->modelo->listarTodosConductores();
                if ($idConductorGet !== null && $idConductorGet !== '') {
                    $conductor = $this->modelo->obtenerConductorPorId((int)$idConductorGet);
                } elseif ($idUsuario > 0) {
                    $conductor = $this->modelo->obtenerConductorPorUsuario($idUsuario);
                }
            }

            $idConductor = (int)($conductor['id'] ?? 0);
            $resumen = $this->modelo->obtenerResumen($idConductor);
            $rutaActual = $this->modelo->obtenerRutaActual($idConductor);
            $proximasRutas = $this->modelo->obtenerProximasRutas($idConductor);
            $alertas = $this->modelo->obtenerAlertas($idConductor);
        } catch (Throwable $e) {
            $errorBd = true;
            $idConductor = 0;
            $resumen = [
                "rutasCompletadas" => 0,
                "rutasProgramadas" => 0,
                "paradasRealizadas" => 0,
                "paradasTotales" => 0,
                "tiempoConduccion" => "00h 00m",
                "kilometros" => "0.0 km"
            ];
            $rutaActual = null;
            $proximasRutas = [];
            $alertas = [];
        }

        return [
            "esConductor" => $esConductor,
            "autorizado" => true,
            "errorBd" => $errorBd,
            "conductor" => $conductor,
            "listaConductores" => $listaConductores,
            "resumen" => $resumen,
            "rutaActual" => $rutaActual,
            "proximasRutas" => $proximasRutas,
            "alertas" => $alertas,
            "idSeleccionado" => $esConductor ? ($idConductor ?: null) : ($idConductorGet ?: ($conductor['id'] ?? null))
        ];
    }
}