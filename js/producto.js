const url = "../Controllers/ProductoController.php";

/* LISTAR */
function listar(){
    $.get(url+"?op=listar", function(data){

        let html="";
        data.forEach(p=>{
            html+=`
            <tr>
                <td>${p.id}</td>
                <td>${p.nombre}</td>
                <td>${p.descripcion ?? ''}</td>
                <td>${p.precio}</td>
                <td>${p.categoria}</td>
                <td>${p.stock}</td>
                <td>
                    ${p.estado==1 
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
            </tr>`;
        });

        $("#tablaProducto").html(html);
    },"json");
}

/* GUARDAR */
$("#formProducto").submit(function(e){
    e.preventDefault();

    $.post(url+"?op=guardar",{
        nombre:$("#nombre").val(),
        descripcion:$("#descripcion").val(),
        precio:$("#precio").val(),
        categoria:$("#categoria").val(),
        stock:$("#stock").val(),
        estado:$("#estado").val()
    },function(){
        $("#formProducto")[0].reset();
        listar();
    });
});

/* EDITAR */
function editar(id){
    $.get(url+"?op=obtener&id="+id,function(data){

        $("#edit_id").val(data.id);
        $("#edit_nombre").val(data.nombre);
        $("#edit_descripcion").val(data.descripcion);
        $("#edit_precio").val(data.precio);
        $("#edit_categoria").val(data.categoria);
        $("#edit_stock").val(data.stock);
        $("#edit_estado").val(data.estado);

        $("#modalEditar").modal("show");
    },"json");
}

/* ACTUALIZAR */
function actualizar(){
    $.post(url+"?op=actualizar",{
        id:$("#edit_id").val(),
        nombre:$("#edit_nombre").val(),
        descripcion:$("#edit_descripcion").val(),
        precio:$("#edit_precio").val(),
        categoria:$("#edit_categoria").val(),
        stock:$("#edit_stock").val(),
        estado:$("#edit_estado").val()
    },function(){
        $("#modalEditar").modal("hide");
        listar();
    });
}

/* ELIMINAR */
function abrirEliminar(id){
    $("#delete_id").val(id);
    $("#modalEliminar").modal("show");
}

function confirmarEliminar(){
    $.post(url+"?op=eliminar",{ id:$("#delete_id").val() },function(){
        $("#modalEliminar").modal("hide");
        listar();
    });
}

$(document).ready(function(){
    listar();
});