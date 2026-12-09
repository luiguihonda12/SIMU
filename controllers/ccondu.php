<?php
require_once __DIR__ . '/../models/mcondu.php';
require_once __DIR__ . '/cseguridad_api.php';

class Ccondu
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Mcondu();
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
                "rutas" => [],
                "listaConductores" => [],
                "idSeleccionado" => null
            ];
        }

        $conductor = null;
        $listaConductores = [];
        $rutas = [];
        $idConductorGet = $_GET['id'] ?? null;
        $errorBd = false;

        try {
            if ($esConductor) {
                // El conductor autenticado opera únicamente con su propio perfil;
                // no se permite seleccionar ni consultar otros conductores.
                $this->modelo->sincronizarConductorUsuario($idUsuario);
                $conductor = $this->modelo->obtenerConductorPorUsuario($idUsuario);
            } else {
                $listaConductores = $this->modelo->listarTodosConductores();
                if ($idConductorGet !== null && $idConductorGet !== '') {
                    $conductor = $this->modelo->obtenerConductorPorId((int)$idConductorGet);
                } elseif ($idUsuario > 0) {
                    $conductor = $this->modelo->obtenerConductorPorUsuario($idUsuario);
                }
            }

            $rutas = $this->modelo->obtenerRutas((int)($conductor['id'] ?? 0));
        } catch (Throwable $e) {
            $errorBd = true;
        }

        return [
            "esConductor" => $esConductor,
            "autorizado" => true,
            "errorBd" => $errorBd,
            "conductor" => $conductor,
            "rutas" => $rutas,
            "listaConductores" => $listaConductores,
            "idSeleccionado" => $esConductor ? ($conductor['id'] ?? null) : ($idConductorGet ?: ($conductor['id'] ?? null))
        ];
    }
}