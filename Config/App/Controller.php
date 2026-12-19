<?php
class Controller{
    public function __construct()
    {
        $this->views = new Views;
        $this->cargarModel();
    }

    public function cargarModel(){
        $modelo = get_class($this)."Model";
        $ruta="Models/".$modelo.".php";
        if(file_exists($ruta)){
            require_once $ruta;
            $this->model = new $modelo;
        }else{
            echo "No existe el modelo";
        }
    }
}