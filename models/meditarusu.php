<?php
require_once("conexion.php");

class meditarusu extends Conexion
{
    public function obtenerUsuario($id_usuario)
    {
        $con = $this->get_conexion();

        $sql = "SELECT
                    u.id_usuario,
                    u.nombre,
                    u.apellidos,
                    u.correo,
                    u.telefono,
                    u.id_rol,
                    r.nombre_del_rol AS rol
                FROM usuario u
                INNER JOIN rol r ON u.id_rol = r.id_rol
                WHERE u.id_usuario = :id_usuario";

        $stmt = $con->prepare($sql);

        $stmt->execute([
            ':id_usuario' => $id_usuario
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function actualizarUsuario($datos)
    {
        $con = $this->get_conexion();

        $sql = "UPDATE usuario
                SET
                    nombre = :nombre,
                    apellidos = :apellidos,
                    correo = :correo,
                    telefono = :telefono
                WHERE id_usuario = :id_usuario";

        $stmt = $con->prepare($sql);

        return $stmt->execute([
            ':nombre'      => $datos['nombre'],
            ':apellidos'   => $datos['apellidos'],
            ':correo'      => $datos['correo'],
            ':telefono'    => $datos['telefono'],
            ':id_usuario'  => $datos['id_usuario']
        ]);
    }

    public function existeCorreoOtroUsuario($correo, $id_usuario)
    {
        $con = $this->get_conexion();
        $sql = "SELECT COUNT(*) AS total FROM usuario WHERE correo = :correo AND id_usuario <> :id_usuario";
        $stmt = $con->prepare($sql);
        $stmt->execute([
            ':correo'     => $correo,
            ':id_usuario' => (int)$id_usuario
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0) > 0;
    }

    public function existeRol($id_rol)
    {
        $con = $this->get_conexion();
        $sql = "SELECT COUNT(*) AS total FROM rol WHERE id_rol = :id_rol";
        $stmt = $con->prepare($sql);
        $stmt->execute([':id_rol' => (int)$id_rol]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)($row['total'] ?? 0) > 0;
    }

    public function actualizarUsuarioAdmin($datos)
    {
        $con = $this->get_conexion();

        $sql = "UPDATE usuario
                SET
                    nombre = :nombre,
                    apellidos = :apellidos,
                    correo = :correo,
                    telefono = :telefono,
                    id_rol = :id_rol,
                    estado = :estado
                WHERE id_usuario = :id_usuario";

        $stmt = $con->prepare($sql);

        return $stmt->execute([
            ':nombre'     => $datos['nombre'],
            ':apellidos'  => $datos['apellidos'],
            ':correo'     => $datos['correo'],
            ':telefono'   => $datos['telefono'],
            ':id_rol'     => (int)$datos['id_rol'],
            ':estado'     => (int)$datos['estado'],
            ':id_usuario' => (int)$datos['id_usuario']
        ]);
    }
}
?>
