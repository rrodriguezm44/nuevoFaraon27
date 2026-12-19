<?php require "Views/Templates/header.php"; ?>
<h1>Categorias</h1>
<button class="btn btn-success btn-sm" type="button" onclick="frmCategorias()"><i class="fas fa-plus"></i> Nueva categoria</button>
<table class="table" id="tblCategorias">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Categoría</th>
            <th>Código SIN</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="categoriaModal" tabindex="-1" role="dialog" aria-labelledby="categoriaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Nueva categoria</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="frmCategorias">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nombre_categoria" class="col-form-label">Nombre de categoría:</label>
                        <input type="hidden" id="id_categoria" name="id_categoria">
                        <input type="text" class="form-control" id="nombre_categoria" name="nombre_categoria">
                    </div>
                    <div class="form-group">
                        <label for="codigoProducto" class="col-form-label">Código SIN:</label>
                        <input type="text" class="form-control" id="codigoProducto" name="codigoProducto">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="boton" class="btn btn-primary" onclick="registroCategoria(event)">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require "Views/Templates/footer.php"; ?>