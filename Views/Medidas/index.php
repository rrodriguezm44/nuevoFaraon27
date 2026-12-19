<?php require "Views/Templates/header.php"; ?>
<h1>Medidas</h1>
<button class="btn btn-success btn-sm" type="button" onclick="frmMedidas()"><i class="fas fa-plus"></i> Nueva medida</button>
<table class="table" id="tblMedidas">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>U. medida</th>
            <th>ABreviatura</th>
            <th>Código SIN</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="medidaModal" tabindex="-1" role="dialog" aria-labelledby="medidaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Nueva medida</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="frmMedidas">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="unidad_medida" class="col-form-label">Unidad de medida:</label>
                        <input type="hidden" id="id_medida" name="id_medida">
                        <input type="text" class="form-control" id="unidad_medida" name="unidad_medida">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="abreviatura" class="col-form-label">Abreviatura:</label>
                                <input type="text" class="form-control" id="abreviatura" name="abreviatura">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="codigoMedida" class="col-form-label">Código SIN:</label>
                                <input type="text" class="form-control" id="codigoMedida" name="codigoMedida">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="boton" class="btn btn-primary" onclick="registroMedida(event)">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require "Views/Templates/footer.php"; ?>