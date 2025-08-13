<?php 
//Incluímos inicialmente la conexión a la base de datos
require "../config/Conexion.php";

Class Aula
{
	//Implementamos nuestro constructor
	public function __construct()
	{
	}
	//Implementamos un método para insertar registros
	public function insertar($nombre)
	{
		$sql="INSERT INTO aula (nombre,condicion)
		VALUES ('$nombre','1')";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para editar registros
	public function editar($idaula,$nombre)
	{
		$sql="UPDATE aula SET nombre='$nombre' WHERE idaula='$idaula'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para desactivar categorías
	public function desactivar($idaula)
	{
		$sql="UPDATE aula SET condicion='0' WHERE idaula='$idaula'";
		return ejecutarConsulta($sql);
	}
	//Implementamos un método para activar categorías
	public function activar($idaula)
	{
		$sql="UPDATE aula SET condicion='1' WHERE idaula='$idaula'";
		return ejecutarConsulta($sql);
	}
	//Implementar un método para mostrar los datos de un registro a modificar
	public function mostrar($idaula)
	{
		$sql="SELECT * FROM aula WHERE idaula='$idaula'";
		return ejecutarConsultaSimpleFila($sql);
	}
	//Implementar un método para listar los registros
	public function listar()
	{
		$sql="SELECT * FROM aula";
		return ejecutarConsulta($sql);		
	}
}
?>