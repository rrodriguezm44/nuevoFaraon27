<?php
class SubCategoriasModel extends Query
{
    private $nombre_subcategoria, $id_categoria, $id_subcategoria, $estado;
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

    public function registrar(string $nombre_subcategoria, string $id_categoria)
    {
        $this->nombre_subcategoria = $nombre_subcategoria;
        $this->id_categoria = $id_categoria;
        $sql = "insert into subcategorias (nombre_subcategoria, id_categorias) values (?, ?)";
        $datos = array($this->nombre_subcategoria, $this->id_categoria);
        $data = $this->save($sql, $datos);
        if ($data == 1) {
            $res = "ok";
        } else {
            $res = "error";
        }
        return $res;
    }

    public function getSubCategoriaId(int $id)
    {
        $sql = "select * from subcategorias where subcategoria_id='" . $id . "'";
        $data = $this->select($sql);
        return $data;
    }

    public function modificar(string $nombre_subcategoria, string $id_categoria, int $id_subcategoria)
    {
        $this->nombre_subcategoria = $nombre_subcategoria;
        $this->id_categoria = $id_categoria;
        $this->id_subcategoria = $id_subcategoria;
        $sql = "update subcategorias set nombre_subcategoria=?, id_categorias=? where subcategorias_id=?";
        $datos = array($this->nombre_subcategoria, $this->id_categoria, $this->id_subcategoria);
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
        $this->id_subcategoria = $id;
        $this->estado = $estado;
        $sql = "update subcategorias set subcategoria_estado=? where id_subcategorias=?";
        $datos = array($this->estado, $this->id_subcategoria);
        $data = $this->save($sql, $datos);
        return $data;
    }
}
