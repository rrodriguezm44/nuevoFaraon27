<?php require "Views/Templates/header.php"; ?>
<h1>Facturas generadas</h1>
<a href="<?=base_url?>Ventas/nueva_venta" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Nueva venta</a>
<table class="table" id="tblFacturas">
    <thead class="thead-dark">
        <tr>
            <th>Nro.</th>
            <th>Razón social</th>
            <th>NIT/CI</th>
            <th>Fecha</th>
            <th>Monto</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
</table>
<?php require "Views/Templates/footer.php"; ?>