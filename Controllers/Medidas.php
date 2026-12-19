<?php
class Medidas extends Controller
{
    public function index()
    {
        if (isset($_SESSION['nick'])) {
            $this->views->getView($this, "index");
        }
    }

    public function listar()
    {
        $data = $this->model->getMedidas();
        for ($i = 0; $i < count($data); $i++) {
            if ($data[$i]['medida_estado'] == 1) {
                $data[$i]['medida_estado'] = '<span class="badge badge-success">Activo</span>';
                $data[$i]['acciones'] = '<button class="btn btn-warning btn-sm" type="button" onclick="btnEditarMedida(' . $data[$i]['id_medida'] . ')" title="Editar"><i class="fas fa-edit"></i></button> 
            <button class="btn btn-danger btn-sm" type="button" onclick="btnInactivarMedida(' . $data[$i]['id_medida'] . ')" title="Inactivar"><i class="fas fa-trash-alt"></i></button>';
            } else {
                $data[$i]['medida_estado'] = '<span class="badge badge-secondary">Inactivo</span>';
                $data[$i]['acciones'] = '<button class="btn btn-warning btn-sm" type="button" onclick="btnEditarMedida(' . $data[$i]['id_medida'] . ')" title="Editar"><i class="fas fa-edit"></i></button> 
            <button class="btn btn-success btn-sm" type="button" onclick="btnActivarMedida(' . $data[$i]['id_medida'] . ')" title="Activar"><i class="fas fa-arrow-alt-circle-up"></i></button>';
            }
        }
        echo json_encode($data);
        die();
    }

    public function registrar()
    {
        $id_medida = $_POST['id_medida'];
        $unidad_medida = $_POST['unidad_medida'];
        $abreviatura = $_POST['abreviatura'];
        $codigoMedida = $_POST['codigoMedida'];
        if (empty($unidad_medida) || empty($abreviatura) || empty($codigoMedida)) {
            $msg = "Todos los campos son obligatorios";
        } else {
            if ($id_medida == "") {
                $data = $this->model->registrar($unidad_medida, $abreviatura, $codigoMedida);
                if ($data == "ok") {
                    $msg = "si";
                } else {
                    $msg = "Error al registrar el dato";
                }
            } else {
                $data = $this->model->modificar($unidad_medida, $abreviatura, $codigoMedida, $id_medida);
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

    public function getMedidaId($id)
    {
        $data = $this->model->getMedidaId($id);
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
