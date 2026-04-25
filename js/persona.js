const url = "../Controllers/PersonaController.php";

/* ================= VALIDACIÓN TELÉFONO ================= */
function validarTelefono(selector, msgSelector) {

    $(selector).on("input", function () {

        this.value = this.value.replace(/[^0-9]/g, '');

        if (this.value.length > 9) {
            this.value = this.value.slice(0, 9);
        }

        if (this.value.length === 9) {
            $(msgSelector).html("Teléfono válido").css("color", "green");
            $(this).data("ok", true);
        } else {
            $(msgSelector).html("Debe tener 9 números").css("color", "red");
            $(this).data("ok", false);
        }
    });
}

/* ================= VALIDACIÓN CORREO ================= */
function validarCorreo(selector, msgSelector) {

    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    $(selector).on("input", function () {

        let valor = $(this).val();

        if (regex.test(valor)) {
            $(msgSelector).html("Correo válido").css("color", "green");
            $(this).data("ok", true);
        } else {
            $(msgSelector).html("Correo inválido").css("color", "red");
            $(this).data("ok", false);
        }
    });
}

/* ================= LIMPIAR TODO ================= */
function limpiarValidaciones() {

    $("#msgTelefono, #msgEditTelefono").html("");
    $("#msgCorreo, #msgEditCorreo").html("");

    $("#telefono, #correo, #edit_telefono, #edit_correo")
        .removeData("ok");
}

/* ================= VALIDAR FORM ================= */
function validarFormulario() {

    let nombre = $("#nombre").val().trim();
    let edad = $("#edad").val().trim();
    let telefono = $("#telefono").val().trim();
    let correo = $("#correo").val().trim();

    // 1. Campos vacíos
    if (nombre === "" || edad === "" || telefono === "" || correo === "") {
        alert("Todos los campos son obligatorios");
        return false;
    }

    // 2. Teléfono exacto
    if (telefono.length !== 9) {
        alert("El teléfono debe tener 9 dígitos");
        return false;
    }

    // 3. Validación real del correo
    if (!$("#correo").data("ok") || correo === "") {
        alert("Correo inválido");
        return false;
    }

    return true;
}

/* ================= LISTAR ================= */
function listar() {

    $.get(url + "?op=listar", function (data) {

        let html = "";

        data.forEach(p => {
            html += `
                <tr>
                    <td>${p.id}</td>
                    <td>${p.nombre}</td>
                    <td>${p.edad}</td>
                    <td>${p.telefono ?? ''}</td>
                    <td>${p.correo ?? ''}</td>
                    <td>
                        ${p.estado == 1 
                            ? '<span class="badge badge-success">Activo</span>' 
                            : '<span class="badge badge-secondary">Inactivo</span>'}
                    </td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="editar(${p.id})">
                            <i class="fas fa-edit"></i>
                        </button>

                        <button class="btn btn-danger btn-sm" onclick="abrirEliminar(${p.id})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        });

        $("#tablaPersona").html(html);

    }, "json");
}

/* ================= GUARDAR ================= */
$("#formPersona").submit(function (e) {
    e.preventDefault();

    if (!validarFormulario()) return;

    $.post(url + "?op=guardar", {
        nombre: $("#nombre").val(),
        edad: $("#edad").val(),
        telefono: $("#telefono").val(),
        correo: $("#correo").val(),
        estado: $("#estado").val()
    }, function () {

        $("#formPersona")[0].reset();

        limpiarValidaciones();

        listar();
    });
});

/* ================= EDITAR ================= */
function editar(id) {

    $.get(url + "?op=obtener&id=" + id, function (data) {

        $("#edit_id").val(data.id);
        $("#edit_nombre").val(data.nombre);
        $("#edit_edad").val(data.edad);
        $("#edit_telefono").val(data.telefono);
        $("#edit_correo").val(data.correo);
        $("#edit_estado").val(data.estado);

        limpiarValidaciones();

        $("#modalEditar").modal("show");

    }, "json");
}

/* ================= ACTUALIZAR ================= */
function actualizar() {

    $.post(url + "?op=actualizar", {
        id: $("#edit_id").val(),
        nombre: $("#edit_nombre").val(),
        edad: $("#edit_edad").val(),
        telefono: $("#edit_telefono").val(),
        correo: $("#edit_correo").val(),
        estado: $("#edit_estado").val()
    }, function () {

        $("#modalEditar").modal("hide");

        limpiarValidaciones();

        listar();
    });
}

/* ================= ELIMINAR ================= */
function abrirEliminar(id) {
    $("#delete_id").val(id);
    $("#modalEliminar").modal("show");
}

function confirmarEliminar() {

    $.post(url + "?op=eliminar", {
        id: $("#delete_id").val()
    }, function () {

        $("#modalEliminar").modal("hide");

        listar();
    });
}

/* ================= INICIO ================= */
$(document).ready(function () {

    listar();

    validarTelefono("#telefono", "#msgTelefono");
    validarTelefono("#edit_telefono", "#msgEditTelefono");

    validarCorreo("#correo", "#msgCorreo");
    validarCorreo("#edit_correo", "#msgEditCorreo");
});