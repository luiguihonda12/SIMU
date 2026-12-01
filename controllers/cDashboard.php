<?php
$totalUsuarios = 0;
$listaUsuarios = array();
$listaRoles = array();
$totalBusetasActivas = 0;
$totalBusetasMantenimiento = 0;
$totalRutas = 0;
$filtroRol = $_GET['rol'] ?? '';

if (file_exists(__DIR__ . "/../models/mDashboard.php")) {
    require_once(__DIR__ . "/../models/mDashboard.php");
    if (class_exists("mDashboard")) {
        $mDashboard = new mDashboard();
        $filtroRol = (int)$filtroRol;
        $totalUsuarios = $mDashboard->getTotalUsuarios($filtroRol);
        $listaUsuarios = $mDashboard->getUsuarios($filtroRol);
        $listaRoles = $mDashboard->getRoles();
        $totalBusetasActivas = $mDashboard->getTotalBusetasActivas();
        $totalBusetasMantenimiento = $mDashboard->getTotalBusetasMantenimiento();
        $totalRutas = $mDashboard->getTotalRutas();
    }
}
?>
