var tabla;

function init() {
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function(e) {
        guardaryeditar(e);
    });

    $("#imagenmuestra").hide();
    $.post("../ajax/usuario.php?op=permisos&id=", function(r) {
        $("#permisos").html(r);
    });

    // Eventos para validar inputs al perder foco o al enfocarlos
    document.getElementById('nombre').addEventListener('focus', () => ocultarError('nombre'));
    document.getElementById('nombre').addEventListener('blur', validarNombre);

    document.getElementById('cedula').addEventListener('focus', () => ocultarError('cedula'));
    document.getElementById('cedula').addEventListener('blur', validarCedula);

    // Puedes agregar más eventos para otros campos aquí
}

function limpiar() {
    $("#nombre").val("");
    $("#cedula").val("");
    $("#direccion").val("");
    $("#celular").val("");
    $("#email").val("");
    $("#cargo").val("");
    $("#login").val("");
    $("#clave").val("");
    $("#imagenmuestra").attr("src", "");
    $("#imagenactual").val("");
    $("#idusuario").val("");

    // Ocultar errores al limpiar
    ocultarError('nombre');
    ocultarError('cedula');
    // Ocultar otros errores si agregas más
}

function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

function cancelarform() {
    limpiar();
    mostrarform(false);
}

function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdf'],
        "ajax": {
            url: '../ajax/usuario.php?op=listar',
            type: 'get',
            dataType: 'json',
            error: function(e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5,
        "order": [[0, "desc"]]
    }).DataTable();
}

function mostrarError(idInput, mensaje) {
    const errorElem = document.getElementById('error-' + idInput);
    if (errorElem) {
        errorElem.textContent = mensaje;
        errorElem.style.display = 'block';
    }
}

function ocultarError(idInput) {
    const errorElem = document.getElementById('error-' + idInput);
    if (errorElem) {
        errorElem.textContent = '';
        errorElem.style.display = 'none';
    }
}

// Validación específica para nombre: solo letras y espacios
function validarNombre() {
    const nombre = document.getElementById('nombre').value.trim();
    const regexTexto = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
    if (nombre === '') {
        mostrarError('nombre', 'El nombre es obligatorio');
        return false;
    }
    if (!regexTexto.test(nombre)) {
        mostrarError('nombre', 'Solo se permiten letras y espacios');
        return false;
    }
    ocultarError('nombre');
    return true;
}

// Validación específica para cédula: solo números
function validarCedula() {
    const cedula = document.getElementById('cedula').value.trim();
    const regexNumero = /^[0-9]+$/;
    if (cedula === '') {
        mostrarError('cedula', 'La cédula es obligatoria');
        return false;
    }
    if (!regexNumero.test(cedula)) {
        mostrarError('cedula', 'Solo se permiten números');
        return false;
    }
    ocultarError('cedula');
    return true;
}

// Puedes agregar más funciones de validación para otros campos si quieres

// Validación general antes de enviar
function validarFormulario() {
    const validNombre = validarNombre();
    const validCedula = validarCedula();
    // Agrega más validaciones aquí y combínalas con &&
    return validNombre && validCedula;
}

function guardaryeditar(e) {
    e.preventDefault();

    if (!validarFormulario()) {
        bootbox.alert("Por favor corrija los errores en el formulario antes de enviar.");
        return;
    }

    $("#btnGuardar").prop("disabled", true);
    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../ajax/usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(datos) {
            bootbox.alert(datos);
            mostrarform(false);
            tabla.ajax.reload();
        }
    });
    limpiar();
}

function mostrar(idusuario) {
    $.post("../ajax/usuario.php?op=mostrar", {idusuario: idusuario}, function(data, status) {
        data = JSON.parse(data);
        mostrarform(true);
        $("#nombre").val(data.nombre);
        $("#cedula").val(data.cedula);
        $("#direccion").val(data.direccion);
        $("#celular").val(data.celular);
        $("#email").val(data.email);
        $("#cargo").val(data.cargo);
        $("#login").val(data.login);
        $("#clave").val(data.clave);
        $("#imagenmuestra").show();
        $("#imagenmuestra").attr("src", "../files/usuarios/" + data.imagen);
        $("#imagenactual").val(data.imagen);
        $("#idusuario").val(data.idusuario);
    });
    $.post("../ajax/usuario.php?op=permisos&id=" + idusuario, function(r) {
        $("#permisos").html(r);
    });
}

function desactivar(idusuario) {
    bootbox.confirm("¿Está Seguro de desactivar el usuario?", function(result) {
        if (result) {
            $.post("../ajax/usuario.php?op=desactivar", {idusuario: idusuario}, function(e) {
                bootbox.alert(e);
                tabla.ajax.reload();
            });
        }
    })
}

function activar(idusuario) {
    bootbox.confirm("¿Está Seguro de activar el Usuario?", function(result) {
        if (result) {
            $.post("../ajax/usuario.php?op=activar", {idusuario: idusuario}, function(e) {
                bootbox.alert(e);
                tabla.ajax.reload();
            });
        }
    })
}

init();
