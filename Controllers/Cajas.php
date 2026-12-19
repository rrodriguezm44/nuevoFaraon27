<?php
class Cajas extends Controller
{
    public function index()
    {
        if (isset($_SESSION['nick'])) {
            $this->views->getView($this, "index");
        }
    }

    public function listar()
    {
        $data = $this->model->getCajas();
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['caja_estado'] == 1) {
                $data[$i]['caja_estado'] = '<span class="badge badge-success">Activo</span>';
                $data[$i]['acciones'] = '<button class="btn btn-warning btn-sm" type="button" onclick="btnEditarCaja(' . $data[$i]['id_caja'] . ')" title="Editar"><i class="fas fa-edit"></i></button> 
            <button class="btn btn-danger btn-sm" type="button" onclick="btnInactivarCaja(' . $data[$i]['id_caja'] . ')" title="Inactivar"><i class="fas fa-trash-alt"></i></button>';
            } else {
                $data[$i]['caja_estado'] = '<span class="badge badge-secondary">Inactivo</span>';
                $data[$i]['acciones'] = '<button class="btn btn-warning btn-sm" type="button" onclick="btnEditarCaja(' . $data[$i]['id_caja'] . ')" title="Editar"><i class="fas fa-edit"></i></button> 
            <button class="btn btn-success btn-sm" type="button" onclick="btnActivarCaja(' . $data[$i]['id_caja'] . ')" title="Activar"><i class="fas fa-arrow-alt-circle-up"></i></button>';
            }
        }
        echo json_encode($data);
        die();
    }

    public function registrar()
    {
        $id_caja = $_POST['id_caja'];
        $caja_nombre = $_POST['caja_nombre'];
        if (empty($caja_nombre)) {
            $msg = "Todos los campos son obligatorios";
        } else {
            if ($id_caja == "") {
                $data = $this->model->registrar($caja_nombre);
                if ($data == "ok") {
                    $msg = "si";
                } else {
                    $msg = "Error al registrar el dato";
                }
            } else {
                $data = $this->model->modificar($caja_nombre, $id_caja);
                if ($data == "modificado") {
                    $msg = "modif";
                } else {
                    $msg = "Error al modificar el dato";
                }
            }
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function getCajaId($id)
    {
        $data = $this->model->getCajaId($id);
        echo json_encode($data);
        die();
    }

    public function inactivar(int $id)
    {
        $this->model->cambio_estado(0, $id);
    }

    public function activar(int $id)
    {
        $this->model->cambio_estado(1, $id);
    }
}
