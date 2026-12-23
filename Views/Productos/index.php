<?php require "Views/Templates/header.php"; ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
<h1>Productos</h1>
<button class="btn btn-success btn-sm" type="button" onclick="frmProductos()"><i class="fas fa-plus"></i> Nuevo producto</button>
<table class="table" id="tblProductos">
    <thead class="thead-dark">
        <tr>
            <th>Código</th>
            <th>Código SIN</th>
            <th>Nombre de producto</th>
            <th>Costo</th>
            <th>Precio</th>
            <th>Categoría</th>
            <th>U. Medida</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="productoModal" tabindex="-1" role="dialog" aria-labelledby="productoModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Nuevo producto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="frmProductos">
                <div class="modal-body">

                    <div class="form-group">
                        <label for="nombre_producto" class="col-form-label">Nombre de producto:</label>
                        <input type="hidden" id="id_producto" name="id_producto">
                        <input type="text" class="form-control" id="nombre_producto" name="nombre_producto">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="codigo" class="col-form-label">Código interno:</label>
                                <input type="text" class="form-control" id="codigo" name="codigo">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cantidad" class="col-form-label">Cantidad:</label>
                                <input type="number" class="form-control" id="cantidad" name="cantidad">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="costo_compra" class="col-form-label">Costo:</label>
                                <input type="number" step="0.01" class="form-control" id="costo_compra" name="costo_compra">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="precio_venta" class="col-form-label">Precio:</label>
                                <input type="number" step="0.01" class="form-control" id="precio_venta" name="precio_venta">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_categoria" class="col-form-label">Seleccionar categoria:</label>
                                <select name="id_categoria" id="id_categoria" class="form-control">
                                    <?php foreach ($data['categorias'] as $c) { ?>
                                        <option value="<?= $c['id_categoria'] ?>"><?= $c['nombre_categoria'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_medida" class="col-form-label">Seleccionar U. medida:</label>
                                <select name="id_medida" id="id_medida" class="form-control">
                                    <?php foreach ($data['medidas'] as $c) { ?>
                                        <option value="<?= $c['id_medida'] ?>"><?= $c['unidad_medida'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="boton" class="btn btn-primary" onclick="registroProducto(event)">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js" defer></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        $("#id_categoria, #id_medida").select2({
            dropdownParent: $("#productoModal"),
            width: "100%"
        });
    });
</script>
<?php require "Views/Templates/footer.php"; ?>