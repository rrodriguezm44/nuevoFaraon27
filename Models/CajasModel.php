<?php
class CajasModel extends Query
{
    private $caja_nombre, $id_caja, $estado;
    public function __construct()
    {
        parent::__construct();
    }

    public function getCajas()
    {
        $sql = "select * from cajas";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function registrar(string $caja_nombre)
    {
        $this->caja_nombre = $caja_nombre;
        $sql = "insert into cajas (caja_nombre) values (?)";
        $datos = array($this->caja_nombre);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getCajaId(int $id)
    {
        $sql = "select * from cajas where id_caja='" . $id . "'";
        $data = $this->select($sql);
        return $data;
    }

    public function modificar(string $caja_nombre, int $id_caja)
    {
        $this->caja_nombre = $caja_nombre;
        $this->id_caja = $id_caja;
        $sql = "update cajas set caja_nombre=? where id_caja=?";
        $datos = array($this->caja_nombre, $this->id_caja);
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
        $this->id_caja = $id;
        $this->estado = $estado;
        $sql = "update cajas set caja_estado=? where id_caja=?";
        $datos = array($this->estado, $this->id_caja);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
