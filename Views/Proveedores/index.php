<?php require "Views/Templates/header.php"; ?>
<h1>Proveedores</h1>
<button class="btn btn-success btn-sm" type="button" onclick="frmProveedores()"><i class="fas fa-plus"></i> Nuevo Proveedor</button>
<table class="table" id="tblProveedores">
    <thead class="thead-dark">
        <tr>
            <th>Razón social</th>
            <th>CI/NIT</th>
            <th>Empresa</th>
            <th>Telefono</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="proveedorModal" tabindex="-1" role="dialog" aria-labelledby="proveedorModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Nuevo proveedor</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="frmProveedores">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="razon_social" class="col-form-label">Razón social:</label>
                        <input type="hidden" id="proveedor_id" name="proveedor_id">
                        <input type="text" class="form-control" id="razon_social" name="razon_social">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nit" class="col-form-label">NIC/CI:</label>
                                <input type="text" class="form-control" id="nit" name="nit">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombre_empresa" class="col-form-label">Empresa:</label>
                                <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa">
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tipo_documento" class="col-form-label">Tipo documento:</label>
                                <select name="tipo_documento" id="tipo_documento" class="form-control">
                                    <option value="1">CI</option>
                                    <option value="5">NIT</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telefono" class="col-form-label">Telefono:</label>
                                <input type="text" class="form-control" id="telefono" name="telefono">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="boton" class="btn btn-primary" onclick="registroProveedores(event)">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require "Views/Templates/footer.php"; ?>