<?php 
require_once "../modelos/Aula.php";
$aula=new Aula();

$idaula=isset($_POST["idaula"])? limpiarCadena($_POST["idaula"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($idaula)){
			$rspta=$aula->insertar($nombre);
			echo $rspta ? "aula registrada" : "aula no se pudo registrar";
		}
		else {
			$rspta=$aula->editar($idaula,$nombre);
			echo $rspta ? "aula actualizada" : "aula no se pudo actualizar";
		}
	break;

	case 'desactivar':
		$rspta=$aula->desactivar($idaula);
 		echo $rspta ? "aula Desactivada" : "aula no se puede desactivar";
 		break;
	break;

	case 'activar':
		$rspta=$aula->activar($idaula);
 		echo $rspta ? "aula activada" : "aula no se puede activar";
 		break;
	break;

	case 'mostrar':
		$rspta=$aula->mostrar($idaula);
 		//Codificar el resultado utilizando json
 		echo json_encode($rspta);
 		break;
	break;

	case 'listar':
		$rspta=$aula->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar
				('.$reg->idaula.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->idaula.')">
					<i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->idaula.')">
					<i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->idaula.')">
					<i class="fa fa-check"></i></button>',
 				"1"=>$reg->nombre,
 				"2"=>($reg->condicion)?'<span class="label bg-green">Activado</span>':
 				'<span class="label bg-red">Desactivado</span>'
 				);
 		}
 		$results = array(
 			"sEcho"=>1, //Información para el datatables
 			"iTotalRecords"=>count($data), //enviamos el total registros al datatable
 			"iTotalDisplayRecords"=>count($data), //enviamos el total registros a visualizar
 			"aaData"=>$data);
 		echo json_encode($results);

	break;
}
?>