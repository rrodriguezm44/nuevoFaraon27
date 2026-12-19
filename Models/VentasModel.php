<?php
class VentasModel extends Query
{
    private $id_cliente, $numeroFactura, $cuf, $fechaEmision, $codigoMetotoPago, $montoTotal, $descuentoAdicional, $xml, $codigoRecepcion;
    public function __construct()
    {
        parent::__construct();
    }

    public function buscarCliente($documentoid)
    {
        $sql = "select * from clientes where documentoid = '" . $documentoid . "' and cliente_estado='1'";
        $data = $this->select($sql);
        return $data;
    }

    public function buscarProducto($codigo)
    {
        $sql = "select p.*, c.codigoProducto, m.codigoMedida  
        from productos p 
        inner join categorias c on c.id_categoria=p.id_categoria 
        inner join medidas m on m.id_medida=p.id_medida 
        where p.codigo='" . $codigo . "' and p.producto_estado = '1'";
        $data = $this->select($sql);
        return $data;
    }

    public function getNro()
    {
        $sql = "select numeroFactura from facturas order by numeroFactura desc limit 1";
        $data = $this->select($sql);
        return $data;
    }

    public function getFacturas()
    {
        $sql = "select f.*, c.razon_social, c.documentoid  
        from facturas f 
        inner join clientes c on c.id_cliente=f.id_cliente";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function guardarFactura(int $id_cliente, int $numeroFactura, string $cuf, string $fechaEmision, int $codigoMetotoPago, float $montoTotal, float $descuentoAdicional, string $xml, string $codigoRecepcion)
    {
        $this->id_cliente = $id_cliente;
        $this->numeroFactura = $numeroFactura;
        $this->cuf = $cuf;
        $this->fechaEmision = $fechaEmision;
        $this->codigoMetotoPago = $codigoMetotoPago;
        $this->montoTotal = $montoTotal;
        $this->descuentoAdicional = $descuentoAdicional;
        $this->xml = $xml;
        $this->codigoRecepcion = $codigoRecepcion;
        $sql = "insert into facturas (id_cliente,numeroFactura,cuf,fechaEmision,codigoMetotoPago,montoTotal,descuentoAdicional,xml,codigoRecepcion) values (?,?,?,?,?,?,?,?,?)";
        $datos = array($this->id_cliente, $this->numeroFactura, $this->cuf, $this->fechaEmision, $this->codigoMetotoPago, $this->montoTotal, $this->descuentoAdicional, $this->xml, $this->codigoRecepcion);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getFactura(int $id)
    {
        $sql = "select * from facturas where id_factura='" . $id . "'";
        $data = $this->select($sql);
        return $data;
    }
}
