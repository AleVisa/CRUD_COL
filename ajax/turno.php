<?php 
require_once "../modelos/Turno.php";
$turno=new Turno();

$idturno=isset($_POST["idturno"])? limpiarCadena($_POST["idturno"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($idturno)){
			$rspta=$turno->insertar($nombre);
			echo $rspta ? "turno registrado" : "turno no se pudo registrar";
		}
		else {
			$rspta=$turno->editar($idturno,$nombre);
			echo $rspta ? "turno actualizado" : "turno no se pudo actualizar";
		}
	break;

	case 'desactivar':
		$rspta=$turno->desactivar($idturno);
 		echo $rspta ? "turno Desactivado" : "turno no se puede desactivar";
 		break;
	break;

	case 'activar':
		$rspta=$turno->activar($idturno);
 		echo $rspta ? "turno activado" : "turno no se puede activar";
 		break;
	break;

	case 'mostrar':
		$rspta=$turno->mostrar($idturno);
 		//Codificar el resultado utilizando json
 		echo json_encode($rspta);
 		break;
	break;

	case 'listar':
		$rspta=$turno->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar
				('.$reg->idturno.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->idturno.')">
					<i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->idturno.')">
					<i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->idturno.')">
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