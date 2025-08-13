<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Turno
{
	//Implementamos nuestro constructor
	public function __construct()
	{
	}
	//Implementamos un método para insertar registros
	public function insertar($nombre)
	{
		$sql="INSERT INTO turno (nombre,condicion)
		VALUES ('$nombre','1')";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para editar registros
	public function editar($idturno,$nombre)
	{
		$sql="UPDATE turno SET nombre='$nombre' WHERE idturno='$idturno'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para desactivar categorías
	public function desactivar($idturno)
	{
		$sql="UPDATE turno SET condicion='0' WHERE idturno='$idturno'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para activar categorías
	public function activar($idturno)
	{
		$sql="UPDATE turno SET condicion='1' WHERE idturno='$idturno'";
		return ejecutarConsulta($sql);
	}
	//Implementar un método para mostrar los datos de un registro a modificar
	public function mostrar($idturno)
	{
		$sql="SELECT * FROM turno WHERE idturno='$idturno'";
		return ejecutarConsultaSimpleFila($sql);
	}
	//Implementar un método para listar los registros
	public function listar()
	{
		$sql="SELECT * FROM turno";
		return ejecutarConsulta($sql);		
	}
}
?>