<?php
//Activamos el alamacenamiento en el buffer
ob_start();
session_start();

if(!isset($_SESSION["nombre"]))
{
  header("Location: login.html");
}
else
{
  require'header.php';

  if($_SESSION['academico']==1)
{
?>
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h1 class="box-title">Estudiantes 
                            <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)">
                                <i class="fa fa-plus-circle"></i> Agregar
                            </button>
                        </h1>
                    </div>
                    <div class="panel-body table-responsive" id="listadoregistros">
                        <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                            <thead>
                                <th>Opciones</th>
                                <th>Nombre Completo</th>
                                <th>Cédula</th>
                                <th>Celular</th>
                                <th>Correo</th>
                                <th>Estado</th>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <th>Opciones</th>
                                <th>Nombre Completo</th>
                                <th>Cédula</th>
                                <th>Celular</th>
                                <th>Correo</th>
                                <th>Estado</th>
                            </tfoot>
                        </table>
                    </div>
                    <div class="panel-body" id="formularioregistros">
                        <form name="formulario" id="formulario" method="POST">
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Nombre:</label>
                                <input type="hidden" name="idestudiante" id="idestudiante">
                                <input type="text" class="form-control" name="nombre" id="nombre" maxlength="50" placeholder="Nombres" required>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Apellido:</label>
                                <input type="text" class="form-control" name="apellido" id="apellido" maxlength="50" placeholder="Apellidos" required>
                            </div>
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Edad:</label>
                                <input type="number" class="form-control" name="edad" id="edad" min="10" max="80" placeholder="Edad" required>
                            </div>
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Cédula:</label>
                                <input type="number" class="form-control" name="cedula" id="cedula" maxlength="10" placeholder="Cédula" required>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Dirección:</label>
                                <input type="text" class="form-control" name="direccion" id="direccion" maxlength="100" placeholder="Dirección" required>
                            </div>
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Celular:</label>
                                <input type="number" class="form-control" name="celular" id="celular" maxlength="10" placeholder="Celular" required>
                            </div>
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Correo:</label>
                                <input type="email" class="form-control" name="correo" id="correo" maxlength="70" placeholder="Correo electrónico" required>
                            </div>
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Fecha Nacimiento:</label>
                                <input type="text" class="form-control" name="fecha_nac" id="fecha_nac" placeholder="AAAA-MM-DD" required>
                            </div>
                            <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <button class="btn btn-primary" type="submit" id="btnGuardar">
                                    <i class="fa fa-save"></i> Guardar
                                </button>
                                <button class="btn btn-danger" onclick="cancelarform()" type="button">
                                    <i class="fa fa-arrow-circle-left"></i> Cancelar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php 
}
else
{
  require 'noacceso.php';
}
require 'footer.php';
?>
<script type="text/javascript" src="scripts/estudiante.js"></script>
<?php 
}
ob_end_flush();
?>