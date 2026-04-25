<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>CRUD PERSONA</title>

<!-- BOOTSTRAP 4 (NO CAMBIAR) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ICONOS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

<!-- JQUERY (IMPORTANTE) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="bg-light">

<div class="d-flex">

  <!-- SIDEBAR -->
  <div class="bg-white border-right vh-100 p-3" style="width:220px; position:fixed;">
    <h5 class="font-weight-bold">CRUD PERSONA</h5>
    <hr>

    <button class="btn btn-primary btn-block text-left">
      Personas
    </button>
  </div>

  <!-- CONTENIDO -->
  <div style="margin-left:220px; width:100%;">

    <!-- TOPBAR -->
    <div class="bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0">
        <span class="text-muted">Crud /</span> Personas
      </h6>

      <button class="btn btn-success" onclick="$('#nombre').focus()">
        + Nuevo
      </button>
    </div>

    <div class="p-4">

      <!-- FORMULARIO -->
      <div class="card mb-4">
        <div class="card-header">Registrar Persona</div>

        <div class="card-body">

          <form id="formPersona">
            <div class="row">

              <div class="col-md-3">
                <input type="text" id="nombre" class="form-control" placeholder="Nombre" required>
              </div>

              <div class="col-md-2">
                <input type="number" id="edad" class="form-control" placeholder="Edad" required>
              </div>

              <div class="col-md-3">
                <input type="text" id="telefono" class="form-control" placeholder="Teléfono" maxlength="9">
                <small id="msgTelefono"></small>
              </div>

              <div class="col-md-2">
                <input type="email" id="correo" class="form-control" placeholder="Correo">
                <small id="msgCorreo"></small>
              </div>

              <div class="col-md-2">
                <select id="estado" class="form-control">
                  <option value="1">Activo</option>
                  <option value="0">Inactivo</option>
                </select>
              </div>

            </div>

            <br>

            <button class="btn btn-success btn-block">
              <i class="fas fa-save"></i> Guardar
            </button>

          </form>

        </div>
      </div>

      <!-- TABLA -->
      <div class="card">
        <div class="card-header">
          LISTA DE PERSONAS
        </div>

        <div class="card-body">

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>EDAD</th>
                <th>TELÉFONO</th>
                <th>CORREO</th>
                <th>ESTADO</th>
                <th>ACCIONES</th>
              </tr>
            </thead>

            <tbody id="tablaPersona"></tbody>
          </table>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- ================= FOOTER ================= -->
<footer class="bg-white border-top mt-4">
  <div class="container-fluid py-3">
    <div class="row">

      <div class="col-12 text-right">
        <small class="text-muted">© 2026 Todos los derechos reservados</small><br>
        <small class="text-muted">Desarrollado por Juan Pablo Huanca Flores</small>
      </div>

    </div>
  </div>
</footer>

<!-- MODAL EDITAR -->
<div class="modal fade" id="modalEditar">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5>Editar Persona</h5>
      </div>

      <div class="modal-body">

        <input type="hidden" id="edit_id">

        <input type="text" id="edit_nombre" class="form-control mb-2">
        <input type="number" id="edit_edad" class="form-control mb-2">

        <input type="text" id="edit_telefono" class="form-control mb-2" maxlength="9">
        <small id="msgEditTelefono"></small>

        <input type="email" id="edit_correo" class="form-control mb-2">
        <small id="msgEditCorreo"></small>

        <select id="edit_estado" class="form-control">
          <option value="1">Activo</option>
          <option value="0">Inactivo</option>
        </select>

      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" onclick="actualizar()">Actualizar</button>
        <button class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>

    </div>
  </div>
</div>

<!-- MODAL ELIMINAR -->
<div class="modal fade" id="modalEliminar">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-danger text-white">
        <h5>Confirmar eliminación</h5>
      </div>

      <div class="modal-body">
        <input type="hidden" id="delete_id">
        ¿Seguro que deseas eliminar este registro?
      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button class="btn btn-danger" onclick="confirmarEliminar()">Eliminar</button>
      </div>

    </div>
  </div>
</div>

<!-- TU JS ORIGINAL -->
<script src="../js/persona.js"></script>

</body>
</html>