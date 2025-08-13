<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Materia
{
	//Implementamos nuestro constructor
	public function __construct()
	{
	}
	//Implementamos un método para insertar registros
	public function insertar($nombre)
	{
		$sql="INSERT INTO materia (nombre,condicion)
		VALUES ('$nombre','1')";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para editar registros
	public function editar($idmateria,$nombre)
	{
		$sql="UPDATE materia SET nombre='$nombre' WHERE idmateria='$idmateria'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para desactivar categorías
	public function desactivar($idmateria)
	{
		$sql="UPDATE materia SET condicion='0' WHERE idmateria='$idmateria'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para activar materias
	public function activar($idmateria)
	{
		$sql="UPDATE materia SET condicion='1' WHERE idmateria='$idmateria'";
		return ejecutarConsulta($sql);
	}
	//Implementar un método para mostrar los datos de un registro a modificar
	public function mostrar($idmateria)
	{
		$sql="SELECT * FROM materia WHERE idmateria='$idmateria'";
		return ejecutarConsultaSimpleFila($sql);
	}
	//Implementar un método para listar los registros
	public function listar()
	{
		$sql="SELECT * FROM materia";
		return ejecutarConsulta($sql);		
	}
	public function select()
	{
		$sql="SELECT * FROM materia where condicion=1";
		return ejecutarConsulta($sql);		
	}
}
?>