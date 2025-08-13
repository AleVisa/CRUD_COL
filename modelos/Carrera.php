<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Carrera
{
	//Implementamos nuestro constructor
	public function __construct()
	{
	}
	//Implementamos un método para insertar registros
	public function insertar($nombre)
	{
		$sql="INSERT INTO carrera (nombre,condicion)
		VALUES ('$nombre','1')";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para editar registros
	public function editar($idcarrera,$nombre)
	{
		$sql="UPDATE carrera SET nombre='$nombre' WHERE idcarrera='$idcarrera'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para desactivar categorías
	public function desactivar($idcarrera)
	{
		$sql="UPDATE carrera SET condicion='0' WHERE idcarrera='$idcarrera'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para activar categorías
	public function activar($idcarrera)
	{
		$sql="UPDATE carrera SET condicion='1' WHERE idcarrera='$idcarrera'";
		return ejecutarConsulta($sql);
	}
	//Implementar un método para mostrar los datos de un registro a modificar
	public function mostrar($idcarrera)
	{
		$sql="SELECT * FROM carrera WHERE idcarrera='$idcarrera'";
		return ejecutarConsultaSimpleFila($sql);
	}
	//Implementar un método para listar los registros
	public function listar()
	{
		$sql="SELECT * FROM carrera";
		return ejecutarConsulta($sql);		
	}
}
?>