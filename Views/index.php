<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>CRUD PRODUCTO</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body class="bg-light">

  <div class="d-flex">

    <!-- SIDEBAR -->
    <div class="bg-white border-right vh-100 p-3" style="width:220px; position:fixed;">
      <h5 class="font-weight-bold">CRUD PRODUCTO</h5>
      <hr>

      <button class="btn btn-primary btn-block text-left">
        Productos
      </button>
    </div>

    <!-- CONTENIDO -->
    <div style="margin-left:220px; width:100%;">
      <div class="p-4">

        <!-- FORMULARIO -->
        <div class="card mb-4">
          <div class="card-header">Registrar Producto</div>

          <div class="card-body">

            <form id="formProducto">
              <div class="row">

                <div class="col-md-3">
                  <input type="text" id="nombre" class="form-control" placeholder="Nombre" required>
                </div>

                <div class="col-md-3">
                  <input type="text" id="descripcion" class="form-control" placeholder="Descripción">
                </div>

                <div class="col-md-2">
                  <input type="number" id="precio" class="form-control" placeholder="Precio" required>
                </div>

                <div class="col-md-2">
                  <select id="categoria" class="form-control">
                    <option value="Tecnologia">Tecnología</option>
                    <option value="Muebles">Muebles</option>
                    <option value="Accesorios">Accesorios</option>
                  </select>
                </div>

                <div class="col-md-2">
                  <input type="number" id="stock" class="form-control" placeholder="Stock" required>
                </div>

                <div class="col-md-2 mt-2">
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
          <div class="card-header">LISTA DE PRODUCTOS</div>

          <div class="card-body">

            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>NOMBRE</th>
                  <th>DESCRIPCIÓN</th>
                  <th>PRECIO</th>
                  <th>CATEGORIA</th>
                  <th>STOCK</th>
                  <th>ESTADO</th>
                  <th>ACCIONES</th>
                </tr>
              </thead>

              <tbody id="tablaProducto"></tbody>

            </table>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="bg-white border-top mt-4">
    <div class="container-fluid py-3">
      <div class="row">
        <div class="col-12 text-right">
          <small class="text-muted">© 2026 Todos los derechos reservados</small><br>
          <small class="text-muted">Desarrollado por Juan Pablo Huanca Flores - V1</small>
        </div>
      </div>
    </div>
  </footer>

  <!-- MODAL EDITAR -->
  <div class="modal fade" id="modalEditar">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <h5>Editar Producto</h5>
        </div>

        <div class="modal-body">

          <input type="hidden" id="edit_id">

          <input type="text" id="edit_nombre" class="form-control mb-2">
          <input type="text" id="edit_descripcion" class="form-control mb-2">
          <input type="number" id="edit_precio" class="form-control mb-2">

          <select id="edit_categoria" class="form-control mb-2">
            <option value="Tecnologia">Tecnología</option>
            <option value="Muebles">Muebles</option>
            <option value="Accesorios">Accesorios</option>
          </select>

          <input type="number" id="edit_stock" class="form-control mb-2">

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
          ¿Seguro que deseas eliminar este producto?
        </div>

        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button class="btn btn-danger" onclick="confirmarEliminar()">Eliminar</button>
        </div>

      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="../js/producto.js"></script>

</body>

</html>