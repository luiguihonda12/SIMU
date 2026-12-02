<?php
require_once __DIR__ . '/../models/mmenuadmin.php';

/**
 * ============================================================
 * CONTROLADOR: MENÚ PRINCIPAL ADMINISTRADOR
 * ============================================================
 */
class Cmenuadmin
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Mmenuadmin();
    }

    public function index()
    {
        return [
            'opciones' => $this->modelo->obtenerOpciones(),
            'usuario'  => $_SESSION['usuario'] ?? 'Administrador'
        ];
    }
}
