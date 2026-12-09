<?php
require_once("conexion.php");

class mUsuario extends Conexion {

    public function setUsuario($datos) {
        $con = $this->get_conexion();
        $sql = "INSERT INTO usuario (nombre, apellidos, correo, telefono, contrasena, codigo_verificacion, estado, id_rol)
                VALUES (:nombre, :apellidos, :correo, :telefono, :contrasena, :codigo_verificacion, :estado, :id_rol)";
        $st = $con->prepare($sql);
        return $st->execute([
            ':nombre'              => $datos['nombre'],
            ':apellidos'           => $datos['apellidos'],
            ':correo'              => $datos['correo'],
            ':telefono'            => $datos['telefono'],
            ':contrasena'          => $datos['contrasena'],
            ':codigo_verificacion' => $datos['codigo_verificacion'] ?? null,
            ':estado'              => $datos['estado'] ?? 0,
            ':id_rol'              => $datos['id_rol']
        ]);
    }

    public function existeCorreo($correo) {
        $con = $this->get_conexion();
        $sql = "SELECT COUNT(*) AS total FROM usuario WHERE correo = :correo";
        $st = $con->prepare($sql);
        $st->execute([':correo' => $correo]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'] > 0;
    }

    public function getRoles() {
        $con = $this->get_conexion();
        $sql = "SELECT id_rol, nombre_del_rol AS rol FROM rol ORDER BY id_rol";
        $st = $con->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function existeRol($id) {
        $con = $this->get_conexion();
        $sql = "SELECT COUNT(*) AS total FROM rol WHERE id_rol = :id";
        $st = $con->prepare($sql);
        $st->execute([':id' => $id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return (int)$row['total'] > 0;
    }

    public function getUsuario($id) {
        $con = $this->get_conexion();
        $sql = "SELECT u.id_usuario, u.nombre, u.apellidos, u.correo, u.telefono,
                       u.estado, u.id_rol, r.nombre_del_rol AS rol
                FROM usuario u
                INNER JOIN rol r ON r.id_rol = u.id_rol
                WHERE u.id_usuario = :id";
        $st = $con->prepare($sql);
        $st->execute([':id' => $id]);
        return $st->fetch(PDO::FETCH_ASSOC);
    }

    public function getUsuariosConductores() {
        $con = $this->get_conexion();
        $sql = "SELECT u.id_usuario, CONCAT(u.nombre, ' ', u.apellidos) AS nombre
                FROM usuario u
                INNER JOIN rol r ON u.id_rol = r.id_rol
                WHERE u.id_rol = 2 OR LOWER(r.nombre_del_rol) = 'conductor'
                ORDER BY u.nombre, u.apellidos";
        $st = $con->prepare($sql);
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function esUsuarioConductor($idUsuario) {
        $con = $this->get_conexion();
        $sql = "SELECT COUNT(*) AS total
                FROM usuario u
                INNER JOIN rol r ON u.id_rol = r.id_rol
                WHERE u.id_usuario = :id AND (u.id_rol = 2 OR LOWER(r.nombre_del_rol) = 'conductor')";
        $st = $con->prepare($sql);
        $st->execute([':id' => (int)$idUsuario]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0) > 0;
    }

    public function setConductor($datos) {
        $con = $this->get_conexion();
        $sql = "INSERT INTO conductor (nombre, documento, telefono, correo, licencia, tipo_licencia, estado, jornada, id_usuario)
                VALUES (:nombre, :documento, :telefono, :correo, :licencia, :tipo_licencia, :estado, :jornada, :id_usuario)";
        $st = $con->prepare($sql);
        return $st->execute([
            ':nombre'        => $datos['nombre'],
            ':documento'     => $datos['documento'],
            ':telefono'      => $datos['telefono'],
            ':correo'        => $datos['correo'],
            ':licencia'      => $datos['licencia'],
            ':tipo_licencia' => $datos['tipo_licencia'],
            ':estado'        => $datos['estado'],
            ':jornada'       => $datos['jornada'],
            ':id_usuario'    => $datos['id_usuario']
        ]);
    }
}