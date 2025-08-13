<?php 
require_once "../modelos/Carrera.php";
$carrera=new Carrera();

$idcarrera=isset($_POST["idcarrera"])? limpiarCadena($_POST["idcarrera"]):"";
$nombre=isset($_POST["nombre"])? limpiarCadena($_POST["nombre"]):"";

switch ($_GET["op"]){
	case 'guardaryeditar':
		if (empty($idcarrera)){
			$rspta=$carrera->insertar($nombre);
			echo $rspta ? "Carrera registrada" : "Carrera no se pudo registrar";
		}
		else {
			$rspta=$carrera->editar($idcarrera,$nombre);
			echo $rspta ? "Carrera actualizada" : "Carrera no se pudo actualizar";
		}
	break;

	case 'desactivar':
		$rspta=$carrera->desactivar($idcarrera);
 		echo $rspta ? "Carrera Desactivada" : "Carrera no se puede desactivar";
 		break;
	break;

	case 'activar':
		$rspta=$carrera->activar($idcarrera);
 		echo $rspta ? "Carrera activada" : "Carrera no se puede activar";
 		break;
	break;

	case 'mostrar':
		$rspta=$carrera->mostrar($idcarrera);
 		//Codificar el resultado utilizando json
 		echo json_encode($rspta);
 		break;
	break;

	case 'listar':
		$rspta=$carrera->listar();
 		//Vamos a declarar un array
 		$data= Array();

 		while ($reg=$rspta->fetch_object()){
 			$data[]=array(
 				"0"=>($reg->condicion)?'<button class="btn btn-warning" onclick="mostrar
				('.$reg->idcarrera.')"><i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-danger" onclick="desactivar('.$reg->idcarrera.')">
					<i class="fa fa-close"></i></button>':
 					'<button class="btn btn-warning" onclick="mostrar('.$reg->idcarrera.')">
					<i class="fa fa-pencil"></i></button>'.
 					' <button class="btn btn-primary" onclick="activar('.$reg->idcarrera.')">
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