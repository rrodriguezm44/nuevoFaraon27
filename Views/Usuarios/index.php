<?php require "Views/Templates/header.php"; ?>
<h1>Usuarios</h1>
<button class="btn btn-success btn-sm" type="button" onclick="frmUsuarios()"><i class="fas fa-plus"></i> Nuevo usuario</button>
<table class="table" id="tblUsuarios">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Nick</th>
            <th>Nombre</th>
            <th>Caja</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="usuarioModal" tabindex="-1" role="dialog" aria-labelledby="usuarioModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="title">Nuevo usuario</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="frmUsuarios">
                <div class="modal-body">

                    <div class="form-group">
                        <label for="nick" class="col-form-label">Nick de usuario:</label>
                        <input type="hidden" id="id_usuario" name="id_usuario">
                        <input type="text" class="form-control" id="nick" name="nick">
                    </div>
                    <div class="form-group">
                        <label for="nombre" class="col-form-label">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" name="nombre">
                    </div>
                    <div id="claves" class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="clave" class="col-form-label">Contraseña:</label>
                                <input type="password" class="form-control" id="clave" name="clave">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirmar" class="col-form-label">Confirmar contraseña:</label>
                                <input type="password" class="form-control" id="confirmar" name="confirmar">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="id_caja" class="col-form-label">Seleccionar caja:</label>
                        <select name="id_caja" id="id_caja" class="form-control">
                            <?php foreach ($data['cajas'] as $c) { ?>
                                <option value="<?= $c['id_caja'] ?>"><?= $c['caja_nombre'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="boton" class="btn btn-primary" onclick="registroUsuario(event)">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require "Views/Templates/footer.php"; ?>