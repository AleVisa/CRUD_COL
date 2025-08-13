<?php
require "../config/Conexion.php";

class Usuario {
    public function __construct() {}

    public function insertar($nombre, $cedula, $direccion, $celular, $email, $cargo, $login, $clave, $imagen, $permiso) {
        $sql = "INSERT INTO usuario (nombre, cedula, direccion, celular, email, cargo, login, clave, imagen, condicion) 
                VALUES ('$nombre', '$cedula', '$direccion', '$celular', '$email', '$cargo', '$login', '$clave', '$imagen', '1')";
        $idusuarionew = ejecutarConsulta_retornarID($sql);

        $num_elements = 0;
        $sw = true;

        while ($num_elements < count($permiso)) {
            $sql_detalle = "INSERT INTO usuario_permiso(idusuario, idpermiso) VALUES('$idusuarionew', '$permiso[$num_elements]')";
            ejecutarConsulta($sql_detalle) or $sw = false;
            $num_elements++;
        }
        return $sw;
    }

    public function editar($idusuario, $nombre, $cedula, $direccion, $celular, $email, $cargo, $login, $clave, $imagen, $permiso) {
        $sql = "UPDATE usuario SET nombre='$nombre', cedula='$cedula', direccion='$direccion', celular='$celular', 
                email='$email', cargo='$cargo', login='$login', clave='$clave', imagen='$imagen' 
                WHERE idusuario='$idusuario'";
        ejecutarConsulta($sql);

        $sqldel = "DELETE FROM usuario_permiso WHERE idusuario='$idusuario'";
        ejecutarConsulta($sqldel);

        $num_elements = 0;
        $sw = true;

        while ($num_elements < count($permiso)) {
            $sql_detalle = "INSERT INTO usuario_permiso(idusuario, idpermiso) VALUES('$idusuario', '$permiso[$num_elements]')";
            ejecutarConsulta($sql_detalle) or $sw = false;
            $num_elements++;
        }
        return $sw;
    }

    public function desactivar($idusuario) {
        $sql = "UPDATE usuario SET condicion='0' WHERE idusuario='$idusuario'";
        return ejecutarConsulta($sql);
    }

    public function activar($idusuario) {
        $sql = "UPDATE usuario SET condicion='1' WHERE idusuario='$idusuario'";
        return ejecutarConsulta($sql);
    }

    public function mostrar($idusuario) {
        $sql = "SELECT * FROM usuario WHERE idusuario='$idusuario'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listar() {
        $sql = "SELECT * FROM usuario";
        return ejecutarConsulta($sql);
    }

    public function listarmarcados($idusuario) {
        $sql = "SELECT * FROM usuario_permiso WHERE idusuario='$idusuario'";
        return ejecutarConsulta($sql);
    }

    public function verificar($login, $clave) {
        $sql = "SELECT idusuario, nombre, cedula, celular, email, cargo, imagen, login FROM usuario 
                WHERE login='$login' AND clave='$clave' AND condicion='1'";
        return ejecutarConsulta($sql);
    }
}
?>