<?php require "Views/Templates/header.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
<h1>SubCategorias</h1>
<button class="btn btn-success btn-sm" type="button" onclick="frmSubCategorias()"><i class="fas fa-plus"></i> Nueva subcategoría</button>
<table class="table" id="tblSubCategorias">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>SubCategoría</th>
            <th>Categoria</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="subcategoriaModal" tabindex="-1" role="dialog" aria-labelledby="subcategoriaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Nueva subcategoría</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="frmSubCategorias">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nombre_subcategoria" class="col-form-label">Nombre de subcategoría:</label>
                        <input type="hidden" id="subcategoria_id" name="subcategoria_id">
                        <input type="text" class="form-control" id="nombre_subcategoria" name="nombre_subcategoria">
                    </div>
                    <!-- <div class="form-group">
                        <label for="codigoProducto" class="col-form-label">Código SIN:</label>
                        <input type="text" class="form-control" id="codigoProducto" name="codigoProducto">
                    </div> -->

                    <div class="form-group">
                        <label for="id_categoria" class="col-form-label">Seleccionar categoria:</label>
                        <select name="id_categoria" id="id_categoria" class="form-control">
                            <?php foreach ($data['categorias'] as $c) { ?>
                                <option value="<?= $c['id_categoria'] ?>"><?= $c['nombre_categoria'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="boton" class="btn btn-primary" onclick="registroSubCategoria(event)">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js" defer></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        $("#id_categoria").select2({
            dropdownParent: $("#subcategoriaModal"),
            width: "100%"
        });
    });
</script>
<?php require "Views/Templates/footer.php"; ?>