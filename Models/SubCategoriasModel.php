<?php
class SubCategoriasModel extends Query
{
    private $nombre_subcategoria, $codigoProducto, $id_subcategoria, $estado;
    public function __construct()
    {
        parent::__construct();
    }

    public function getSubCategorias()
    {
        //$sql = "select * from subcategorias";
        $sql = "select s.*, c.nombre_categoria 
        from subcategorias s 
        inner join categorias c on c.id_categoria=s.id_categorias";
        $data = $this->selectAll($sql);
        return $data;
    }

    public function getCategorias()
    {
        $sql = "select * from categorias";
        $data = $this->selectAll($sql);
        return $data;
    }

    // public function registrar(string $nombre_categoria, string $codigoProducto)
    // {
    //     $this->nombre_categoria = $nombre_categoria;
    //     $this->codigoProducto = $codigoProducto;
    //     $sql = "insert into subcategorias (nombre_categoria) values (?)";
    //     $datos = array($this->nombre_categoria, $this->codigoProducto);
    //     $data = $this->save($sql, $datos);
    //     if ($data == 1) {
    //         $res = "ok";
    //     } else {
    //         $res = "error";
    //     }
    //     return $res;
    // }

    // public function getCategoriaId(int $id)
    // {
    //     $sql = "select * from categorias where id_categoria='" . $id . "'";
    //     $data = $this->select($sql);
    //     return $data;
    // }

    // public function modificar(string $nombre_categoria, string $codigoProducto, int $id_categoria)
    // {
    //     $this->nombre_categoria = $nombre_categoria;
    //     $this->codigoProducto = $codigoProducto;
    //     $this->id_categoria = $id_categoria;
    //     $sql = "update categorias set nombre_categoria=?, codigoProducto=? where id_categoria=?";
    //     $datos = array($this->nombre_categoria, $this->codigoProducto, $this->id_categoria);
    //     $data = $this->save($sql, $datos);
    //     if ($data == 1) {
    //         $res = "modificado";
    //     } else {
    //         $res = "error";
    //     }
    //     return $res;
    // }

    // public function cambio_estado($estado, $id)
    // {
    //     $this->id_categoria = $id;
    //     $this->estado = $estado;
    //     $sql = "update categorias set categoria_estado=? where id_categoria=?";
    //     $datos = array($this->estado, $this->id_categoria);
    //     $data = $this->save($sql, $datos);
    //     return $data;
    // }
}
