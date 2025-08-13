<?php
require 'header.php';
?>
<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h1 class="box-title">Usuario <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i> Agregar</button></h1>
                        <div class="box-tools pull-right">
                        </div>
                    </div>
                    <div class="panel-body table-responsive" id="listadoregistros">
                        <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                            <thead>
                                <th>Opciones</th>
                                <th>Nombre</th>
                                <th>Cedula</th>
                                <th>Celular</th>
                                <th>Email</th>
                                <th>Login</th>
                                <th>Foto</th>
                                <th>Estado</th>
                            </thead>
                            <tbody></tbody>
                            <tfoot>
                                <th>Opciones</th>
                                <th>Nombre</th>
                                <th>Cedula</th>
                                <th>Celular</th>
                                <th>Email</th>
                                <th>Login</th>
                                <th>Foto</th>
                                <th>Estado</th>
                            </tfoot>
                        </table>
                    </div>
                    <div class="panel-body" id="formularioregistros">
                        <form name="formulario" id="formulario" method="POST" enctype="multipart/form-data">
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Nombre(*):</label>
                                <input type="hidden" name="idusuario" id="idusuario">
                                <input
                                    type="text"
                                    class="form-control"
                                    name="nombre"
                                    id="nombre"
                                    maxlength="100"
                                    placeholder="Nombre"
                                    required
                                    title="Ingrese su nombre completo (solo texto)"
                                    pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
                                    oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '')">
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                <label>Dirección(*):</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="direccion"
                                    id="direccion"
                                    maxlength="20"
                                    placeholder="Dirección"
                                    required
                                    title="Ingrese su dirección completa (texto y números permitidos)">
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Cédula(*):</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    name="cedula"
                                    id="cedula"
                                    maxlength="20"
                                    placeholder="Cedula"
                                    required
                                    title="Ingrese su número de cédula (solo números)">
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Celular:</label>
                                <input
                                    type="number"
                                    class="form-control"
                                    name="celular"
                                    id="celular"
                                    placeholder="Celular"
                                    maxlength="70"
                                    title="Ingrese su número de celular (solo números)">
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Email:</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    name="email"
                                    id="email"
                                    maxlength="50"
                                    placeholder="Email"
                                    title="Ingrese su correo electrónico válido">
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Cargo:</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="cargo"
                                    id="cargo"
                                    maxlength="20"
                                    placeholder="Cargo"
                                    title="Ingrese el cargo que ocupa (solo texto)"
                                    pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+"
                                    oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ\s]/g, '')">
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Login (*):</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="login"
                                    id="login"
                                    maxlength="20"
                                    placeholder="Login"
                                    required
                                    title="Ingrese un nombre de usuario (solo texto y números permitidos)"
                                    pattern="[A-Za-z0-9]+"
                                    oninput="this.value = this.value.replace(/[^A-Za-z0-9]/g, '')">
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Clave (*):</label>
                                <input
                                    type="password"
                                    class="form-control"
                                    name="clave"
                                    id="clave"
                                    maxlength="64"
                                    placeholder="Clave"
                                    required
                                    title="Ingrese una contraseña segura">
                            </div>
                            <div class="form-group col-lg-3 col-md-3 col-sm-3 col-xs-12">
                                <label>Permisos:</label>
                                <ul style="list-style: none;" id="permisos" title="Seleccione los permisos necesarios"></ul>
                            </div>
                            <div class="form-group col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <label>Imagen:</label>
                                <input type="file" class="form-control" name="imagen" id="imagen" title="Seleccione una imagen">
                                <input type="hidden" name="imagenactual" id="imagenactual">
                                <img src="" width="150px" height="120px" id="imagenmuestra">
                            </div>
                            <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
                                <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
                            </div>
                        </form>
                    </div>


                </div>
            </div>
        </div>
    </section>
</div>
<?php
require 'footer.php';
?>
<script type="text/javascript" src="scripts/usuario.js"></script>