<?php
class ClientesModel extends Query
{
    private $documentoid,$complementoid,$tipo_documento,$razon_social,$cliente_email, $id_cliente, $estado;
    public function __construct()
    {
        parent::__construct();
    }

    public function getClientes()
    {
        $sql = "select * from clientes";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function registrar(string $documentoid,string $complementoid,int $tipo_documento,string $razon_social,string $cliente_email)
    {
        $this->documentoid = $documentoid;
        $this->complementoid = $complementoid;
        $this->tipo_documento = $tipo_documento;
        $this->razon_social = $razon_social;
        $this->cliente_email = $cliente_email;
        $sql = "insert into clientes (documentoid,complementoid,tipo_documento,razon_social,cliente_email) values (?,?,?,?,?)";
        $datos = array($this->documentoid,$this->complementoid,$this->tipo_documento,$this->razon_social,$this->cliente_email);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getClienteId(int $id)
    {
        $sql = "select * from clientes where id_cliente='" . $id . "'";
        $data = $this->select($sql);
        return $data;
    }

    public function modificar(string $documentoid,string $complementoid,int $tipo_documento,string $razon_social,string $cliente_email, int $id_cliente)
    {
        $this->documentoid = $documentoid;
        $this->complementoid = $complementoid;
        $this->tipo_documento = $tipo_documento;
        $this->razon_social = $razon_social;
        $this->cliente_email = $cliente_email;
        $this->id_cliente = $id_cliente;
        $sql = "update clientes set documentoid=?, complementoid=?, tipo_documento=?, razon_social=?, cliente_email=? where id_cliente=?";
        $datos = array($this->documentoid,$this->complementoid,$this->tipo_documento,$this->razon_social,$this->cliente_email, $this->id_cliente);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "modificado";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function cambio_estado($estado, $id)
    {
        $this->id_cliente = $id;
        $this->estado = $estado;
        $sql = "update clientes set cliente_estado=? where id_cliente=?";
        $datos = array($this->estado, $this->id_cliente);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
