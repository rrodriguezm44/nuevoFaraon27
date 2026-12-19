<?php require "Views/Templates/header.php"; ?>
<div class="card">
    <div class="card-header">
        <div class="card-title">VENTAS</div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="row col-md-9">
                <div class="form-group col-md-3">
                    <label for="nroFactura">Nro. Factura</label>
                    <input type="hidden" id="usuario" name="usuario" value="<?=$_SESSION['nombre']?>">
                    <input type="hidden" id="codigoEx" name="codigoEx">
                    <input type="number" id="nroFactura" name="nroFactura" class="form-control" value="<?= $data['numero'] ?>">
                </div>
                <div class="form-group col-md-3">
                    <label for="actEconomica">Act. Económica</label>
                    <input type="number" id="actEconomica" name="actEconomica" class="form-control" value="6920000" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="documentoid">NIT/CI</label>
                    <div class="input-group">
                        <input type="number" id="documentoid" name="documentoid" class="form-control">
                        <button class="btn btn-outline-secondary" type="button" onclick="buscarCliente()"><i class="fas fa-search"></i></button>
                    </div>
                </div>
                <div class="form-group col-md-3">
                    <label for="metodo_pago">Metodo de pago</label>
                    <select name="metodo_pago" id="metodo_pago" class="form-control">
                        <option value="1">EFECTIVO</option>
                        <option value="2">TARJETA</option>
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="razon_social">Razón social</label>
                    <input type="hidden" id="tipo_documento" name="tipo_documento">
                    <input type="hidden" id="complemento" name="complemento">
                    <input type="hidden" id="id_cliente" name="id_cliente">
                    <input type="text" id="razon_social" name="razon_social" class="form-control" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="cliente_email">Correo Electrónico</label>
                    <input type="email" id="cliente_email" name="cliente_email" class="form-control" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="nro_tarjeta">Nro. Tarjeta</label>
                    <input type="text" id="nro_tarjeta" name="nro_tarjeta" class="form-control" readonly>
                </div>
                <div class="form-group col-md-3">
                    <label for="giftcard">GiftCard</label>
                    <input type="number" step="0.01" id="giftcard" name="giftcard" class="form-control" value="0.00">
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="input-group">
                        <span class="input-group-text">Sub Total</span>
                        <input type="number" class="form-control" id="subtotal" name="subtotal" value="0.00" style="text-align: right;" readonly>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text">Desc. Adicional</span>
                        <input type="number" step="0.01" class="form-control" id="descAdicional" name="descAdicional" value="0.00" style="text-align: right;" onchange="calculofinal()" onkeyup="calculofinal()">
                    </div>
                    <div class="input-group">
                        <span class="input-group-text">Total</span>
                        <input type="number" step="0.01" class="form-control" id="total" name="total" value="0.00" style="text-align: right;" readonly>
                    </div>
                    <div>
                        <span id="comunicacion" class="badge badge-secondary">DESCONECTADO</span><br>
                        <span id="pcuis" class="badge badge-secondary">CUIS inexistente</span><br>
                        <span id="pcufd" class="badge badge-secondary">CUFD invalido</span>
                        <?php if (isset($_SESSION['scufd'])) { ?>
                        <input type="hidden" id="cufd" name="cufd" value="<?= $_SESSION['scufd'] ?>">
                        <input type="hidden" id="direccion" name="direccion" value="<?= $_SESSION['sdireccion'] ?>">
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header">
        <div class="card-title">
            Agregar productos
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="form-group col-md-2">
                <label for="codigo">Cod. producto</label>
                <div class="input-group">
                    <input type="text" id="codigo" name="codigo" class="form-control">
                    <button class="btn btn-outline-secondary" type="button" onclick="buscarProducto()"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <div class="form-group col-md-3">
                <label for="nombre_producto">Producto</label>
                <input type="hidden" id="codigoSin" name="codigoSin">
                <input type="hidden" id="medidaSin" name="medidaSin">
                <input type="text" id="nombre_producto" name="nombre_producto" class="form-control">
            </div>
            <div class="form-group col-md-1">
                <label for="precio_venta">Precio</label>
                <input type="number" step="0.01" id="precio_venta" name="precio_venta" class="form-control" onkeyup="calcularstotal()" onchange="calcularstotal()">
            </div>
            <div class="form-group col-md-2">
                <label for="cantidad">Cantidad</label>
                <input type="number" step="0.01" id="cantidad" name="cantidad" class="form-control" onkeyup="calcularstotal()" onchange="calcularstotal()">
            </div>
            <div class="form-group col-md-1">
                <label for="descItem">Descuento</label>
                <input type="number" step="0.01" id="descItem" name="descItem" class="form-control" onkeyup="calcularstotal()" onchange="calcularstotal()">
            </div>
            <div class="form-group col-md-2">
                <label for="sTotal">S. total</label>
                <input type="number" step="0.01" id="sTotal" name="sTotal" class="form-control" readonly style="text-align: right;">
            </div>
            <div class="form-group col-md-1">
                <label for="agregar">&nbsp;</label><br>
                <button class="btn btn-primary" type="button" onclick="cargarItems()"><i class="fas fa-plus"></i> </button>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button class="btn btn-success btn-sm" type="button" onclick="emitirFactura()">Emitir Factura</button>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Descuento</th>
                    <th>Sub total</th>
                </tr>
            </thead>
            <tbody id="items">

            </tbody>
        </table>
    </div>
</div>
<?php require "Views/Templates/footer.php"; ?>
<script src="<?= base_url ?>Assets/js/facturacion.js"></script>