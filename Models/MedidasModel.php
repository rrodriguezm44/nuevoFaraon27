<?php
class MedidasModel extends Query
{
    private $unidad_medida, $abreviatura, $codigoMedida, $id_medida, $estado;
    public function __construct()
    {
        parent::__construct();
    }

    public function getMedidas()
    {
        $sql = "select * from medidas";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function registrar(string $unidad_medida, string $abreviatura, int $codigoMedida)
    {
        $this->unidad_medida = $unidad_medida;
        $this->abreviatura = $abreviatura;
        $this->codigoMedida = $codigoMedida;
        $sql = "insert into medidas (unidad_medida,abreviatura,codigoMedida) values (?,?,?)";
        $datos = array($this->unidad_medida, $this->abreviatura, $this->codigoMedida);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getMedidaId(int $id)
    {
        $sql = "select * from medidas where id_medida='" . $id . "'";
        $data = $this->select($sql);
        return $data;
    }

    public function modificar(string $unidad_medida, string $abreviatura, int $codigoMedida, int $id_medida)
    {
        $this->unidad_medida = $unidad_medida;
        $this->abreviatura = $abreviatura;
        $this->codigoMedida = $codigoMedida;
        $this->id_medida = $id_medida;
        $sql = "update medidas set unidad_medida=?, abreviatura=?, codigoMedida=? where id_medida=?";
        $datos = array($this->unidad_medida, $this->abreviatura, $this->codigoMedida, $this->id_medida);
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
        $this->id_medida = $id;
        $this->estado = $estado;
        $sql = "update medidas set medida_estado=? where id_medida=?";
        $datos = array($this->estado, $this->id_medida);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
