<?php
class Ventas extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->views->getView($this, "index");
    }

    public function listar()
    {
        $data = $this->model->getFacturas();
        for ($i = 0; $i < count($data); $i++) {
            $data[$i]['factura_estado'] = '<a href="https://pilotosiat.impuestos.gob.bo/consulta/QR?nit=4247012018&cuf=' . $data[$i]['cuf'] . '&numero=' . $data[$i]['numeroFactura'] . '&t=2" target="_blank"><span class="badge badge-success">Valida</span></a>';
            $data[$i]['acciones'] = '<a href="' . base_url . 'Ventas/imprimirFactura/' . $data[$i]['id_factura'] . '" class="btn btn-primary btn-sm" title="Imprimir" target="_blank"><i class="fas fa-print"></i></a>';
        }
        echo json_encode($data);
        die();
    }

    public function nueva_venta()
    {
        $nro = $this->model->getNro();
        if ($nro) {
            $data['numero'] = $nro['numeroFactura'] + 1;
        } else {
            $data['numero'] = 1;
        }
        $this->views->getView($this, "nueva_venta", $data);
    }

    public function buscarCliente()
    {
        $documentoid = $_POST['documentoid'];
        $data = $this->model->buscarCliente($documentoid);
        if ($data) {
            echo json_encode($data);
        } else {
            $msg = "error";
            echo json_encode($msg);
        }
        die();
    }

    public function buscarProducto()
    {
        $codigo = $_POST['codigo'];
        $data = $this->model->buscarProducto($codigo);
        if ($data) {
            echo json_encode($data);
        } else {
            $msg = "error";
            echo json_encode($msg);
        }
        die();
    }

    public function verificarComunicacion()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->verificarComunicacion();
        echo json_encode($res);
    }

    public function cuis()
    {
        if (!isset($_SESSION['scuis'])) {
            require "Siat.php";
            $siat = new Siat();
            $res = $siat->cuis();
            $_SESSION['scuis'] = $res->RespuestaCuis->codigo;
            $_SESSION['sfechaVigenciaCuis'] = $res->RespuestaCuis->fechaVigencia;
        } else {
            $res['RespuestaCuis']['codigo'] = $_SESSION['scuis'];
            $res['RespuestaCuis']['fechaVigencia'] = $_SESSION['sfechaVigenciaCuis'];
        }

        echo json_encode($res);
    }

    public function cufd()
    {
        if (!isset($_SESSION['scufd'])) {
            require "Siat.php";
            $siat = new Siat();
            $res = $siat->cufd();
            if ($res->RespuestaCufd->transaccion == true) {
                $_SESSION['scufd'] = $res->RespuestaCufd->codigo;
                $_SESSION['scodigoControl'] = $res->RespuestaCufd->codigoControl;
                $_SESSION['sdireccion'] = $res->RespuestaCufd->direccion;
                $_SESSION['sfechaVigenciaCufd'] = $res->RespuestaCufd->fechaVigencia;
            }
        } else {
            $res['RespuestaCufd']['transaccion'] = true;
            $res['RespuestaCufd']['codigo'] = $_SESSION['scufd'];
            $res['RespuestaCufd']['codigoControl'] = $_SESSION['scodigoControl'];
            $res['RespuestaCufd']['direccion'] = $_SESSION['sdireccion'];
            $res['RespuestaCufd']['fechaVigencia'] = $_SESSION['sfechaVigenciaCufd'];
        }

        echo json_encode($res);
    }

    public function sincronizarActividades()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->sincronizarActividades();
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function sincronizarListaProductosServicios()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->sincronizarListaProductosServicios();
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function sincronizarParametricaUnidadMedida()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->sincronizarParametricaUnidadMedida();
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function sincronizarParametricaTipoDocumentoIdentidad()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->sincronizarParametricaTipoDocumentoIdentidad();
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function sincronizarParametricaTipoMetodoPago()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->sincronizarParametricaTipoMetodoPago();
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function sincronizarListaLeyendasFactura()
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->sincronizarListaLeyendasFactura();
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function verificarNit($nitRecibido)
    {
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->verificarNit($nitRecibido);
        echo json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    public function emitirFactura()
    {
        $datos = $_POST['factura'];
        $v = $datos[0]['cabecera'];
        $nitEmisor = str_pad($v['nitEmisor'], 13, "0", STR_PAD_LEFT);
        $fechaEmision = $v['fechaEmision'];
        $fechafinal = str_replace("-", "", $fechaEmision);
        $fechafinal = str_replace("T", "", $fechafinal);
        $fechafinal = str_replace(":", "", $fechafinal);
        $fechafinal = str_replace(".", "", $fechafinal);
        $sucursal = str_pad($v['codigoSucursal'], 4, "0", STR_PAD_LEFT);
        $modalidad = 2;
        $tipoEmision = 1;
        $tipoFactura = 1;
        $tipoDocSector = str_pad(1, 2, "0", STR_PAD_LEFT);
        $numeroFactura = str_pad($v['numeroFactura'], 10, "0", STR_PAD_LEFT);
        $puntoVenta = str_pad($v['codigoPuntoVenta'], 4, "0", STR_PAD_LEFT);
        $cadena = $nitEmisor . $fechafinal . $sucursal . $modalidad . $tipoEmision . $tipoFactura . $tipoDocSector . $numeroFactura . $puntoVenta;
        $modulo11 = $this->obtenerModulo11($cadena);
        $cadena .= $modulo11;
        $base16 = $this->base16($cadena);
        $cuf = $base16 . $_SESSION['scodigoControl'];
        $datos[0]['cabecera']['cuf'] = $cuf;
        $v = $datos[0]['cabecera'];
        $xml_temporal = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<facturaComputarizadaCompraVenta xsi:noNamespaceSchemaLocation="facturaComputarizadaCompraVenta.xsd" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"></facturaComputarizadaCompraVenta>');
        $this->array2xml($datos, $xml_temporal);
        $xml_temporal->asXML("docs/factura.xml");
        $data = file_get_contents("docs/factura.xml");
        $gzdata = gzencode($data, 9);
        file_put_contents("docs/factura.xml.zip", $gzdata);
        $archivo = $gzdata;
        $hashArchivo = hash('sha256', $gzdata);
        require "Siat.php";
        $siat = new Siat();
        $res = $siat->recepcionFactura($archivo, $fechaEmision, $hashArchivo);
        if ($res->RespuestaServicioFacturacion->transaccion == true) {
            $id_cliente = $_POST['id_cliente'];
            $numeroFactura = $v['numeroFactura'];
            $cuf = $cuf;
            $fechaEmision = $fechaEmision;
            $codigoMetotoPago = $v['codigoMetodoPago'];
            $montoTotal = $v['montoTotal'];
            $descuentoAdicional = $v['descuentoAdicional'];
            $xml = $data;
            $codigoRecepcion = $res->RespuestaServicioFacturacion->codigoRecepcion;
            $data = $this->model->guardarFactura($id_cliente, $numeroFactura, $cuf, $fechaEmision, $codigoMetotoPago, $montoTotal, $descuentoAdicional, $xml, $codigoRecepcion);
            if ($data == "error") {
                $res['RespuestaServicioFacturacion']['transaccion'] = false;
                $res['RespuestaServicioFacturacion']['mensajesList']['descripcion'] = "No se guardo la factura en la base de datos";
            }
        }
        echo json_encode($res);
        die();
    }

    public function calculaDigitoMod11(string $cadena, int $numDig, int $limMult, bool $x10): string
    {
        if (!$x10) {
            $numDig = 1;
        }

        for ($n = 1; $n <= $numDig; $n++) {
            $suma = 0;
            $mult = 2;
            for ($i = strlen($cadena) - 1; $i >= 0; $i--) {
                $suma += ($mult * substr($cadena, $i, 1));
                if (++$mult > $limMult) {
                    $mult = 2;
                }
            }

            if ($x10) {
                $dig = (($suma * 10) % 11) % 10;
            } else {
                $dig = $suma % 11;
            }

            if ($dig == 10) {
                $cadena .= "1";
            }

            if ($dig == 11) {
                $cadena .= "0";
            }

            if ($dig < 10) {
                $cadena .= $dig;
            }
        }

        return substr($cadena, strlen($cadena) - $numDig, strlen($cadena));
    }

    public function obtenerModulo11(string $cadena): string
    {
        $vDigito = $this->calculaDigitoMod11($cadena, 1, 9, false);
        return $vDigito;
    }

    public function base16($cadena): string
    {
        $valoresHex = array('0', '1', '2', '3', '4', '5', '6', '7', '8', '9', 'A', 'B', 'C', 'D', 'E', 'F');
        $valor16 = '';
        while ($cadena != '0') {
            $valor16 = $valoresHex[bcmod($cadena, '16')] . $valor16;
            $cadena = bcdiv($cadena, '16', 0);
        }
        return $valor16;
    }

    public function array2xml($datos, $xml_temporal)
    {
        $xsi = "http://www.w3.org/2001/XMLSchema-instance";
        foreach ($datos as $llave => $valor) {
            if (is_array($valor)) {
                if (!is_numeric($llave)) {
                    $subnodo = $xml_temporal->addChild("$llave");
                    $this->array2xml($valor, $subnodo);
                } else {
                    $this->array2xml($valor, $xml_temporal);
                }
            } else {
                if ($valor == null && $valor != 0) {
                    $nodo = $xml_temporal->addChild("$llave", "$valor");
                    $nodo->addAttribute('xsi:nil', 'true', $xsi);
                } else {
                    $xml_temporal->addChild("$llave", "$valor");
                }
            }
        }
    }

    public function imprimirFactura($id)
    {
        $data = $this->model->getFactura($id);
        $xml = $data['xml'];
        $archivoxml = new SimpleXMLElement($xml);
        $v = $archivoxml->cabecera[0];
        $razonSocialEmisor = $v->razonSocialEmisor;
        $nitEmisor = $v->nitEmisor;
        $codigoSucursal = $v->codigoSucursal;
        $numeroFactura = $v->numeroFactura;
        $codigoPuntoVenta = $v->codigoPuntoVenta;
        $cuf = $v->cuf;
        $direccion = $v->direccion;
        $telefono = $v->telefono;
        $municipio = $v->municipio;
        require('Assets/fpdf/fpdf.php');
        $pdf = new FPDF('P', 'mm', 'Letter');
        $pdf->SetTopMargin(8.6);
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(60, 4, utf8_decode($razonSocialEmisor), 0, 0, 'C');
        $pdf->Cell(68, 4, '', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(37, 4, utf8_decode('NIT'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 4, utf8_decode($nitEmisor), 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(60, 4, utf8_decode('SUCURSAL N. ' . $codigoSucursal), 0, 0, 'C');
        $pdf->Cell(68, 4, '', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(37, 4, utf8_decode('FACTURA N°'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 4, utf8_decode($numeroFactura), 0, 1, 'L');

        $pdf->Cell(60, 4, utf8_decode('No. Punto de Venta ' . $codigoPuntoVenta), 0, 0, 'C');
        $pdf->Cell(68, 4, '', 0, 0, 'C');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(37, 4, utf8_decode('CÓD. AUTORIZACIÓN'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 8);
        $y = $pdf->GetY();
        $pdf->MultiCell(0, 3, utf8_decode($cuf), 0, 'L');
        $pdf->SetY($y + 4);
        $pdf->MultiCell(60, 4, utf8_decode($direccion), 0, 'C');
        $pdf->Cell(60, 4, utf8_decode('Teléfono: ' . $telefono), 0, 1, 'C');
        $pdf->Cell(60, 4, utf8_decode($municipio), 0, 1, 'C');

        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Ln(10);
        $pdf->Cell(0, 6, utf8_decode('FACTURA'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 6, utf8_decode('(Con Derecho a Crédito Fiscal)'), 0, 1, 'C');

        $fechaEmision = $v->fechaEmision;
        $numeroDocumento = $v->numeroDocumento;
        $complemento = $v->complemento;
        if ($complemento != "") {
            $nitcliente = $numeroDocumento . '-' . $complemento;
        } else {
            $nitcliente = $numeroDocumento;
        }
        $nombreRazonSocial = $v->nombreRazonSocial;
        $codigoCliente = $v->codigoCliente;
        $pdf->Ln(6);
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(41, 5, utf8_decode('Fecha:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(98, 5, utf8_decode($fechaEmision), 0, 0, 'L');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(28, 5, utf8_decode('NIT/CI/CEX:    '), 0, 0, 'R');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($nitcliente), 0, 1, 'L');

        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(41, 5, utf8_decode('Nombre/Razón Social:'), 0, 0, 'L');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(98, 5, utf8_decode($nombreRazonSocial), 0, 0, 'L');
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->Cell(28, 5, utf8_decode('Cod. Cliente:    '), 0, 0, 'R');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(0, 5, utf8_decode($codigoCliente), 0, 1, 'L');

        $pdf->Ln(6);
        $pdf->SetFont('Arial', 'B', 8);
        $y = $pdf->GetY();
        $pdf->MultiCell(29, 4, utf8_decode("CÓDIGO PRODUCTO / SERVICIO"), 1, 'C');
        $pdf->SetY($y);
        $pdf->SetX(39);
        $pdf->MultiCell(21, 4, utf8_decode("\nCANTIDAD\n "), 1, 'C');
        $pdf->SetY($y);
        $pdf->SetX(60);
        $pdf->MultiCell(19, 4, utf8_decode("UNIDAD DE MEDIDA\n "), 1, 'C');
        $pdf->SetY($y);
        $pdf->SetX(79);
        $pdf->MultiCell(52, 4, utf8_decode("\nDESCRIPCIÓN\n "), 1, 'C');
        $pdf->SetY($y);
        $pdf->SetX(131);
        $pdf->MultiCell(24, 4, utf8_decode("PRECIO UNITARIO\n "), 1, 'C');
        $pdf->SetY($y);
        $pdf->SetX(155);
        $pdf->MultiCell(25, 4, utf8_decode("\nDESCUENTO\n "), 1, 'C');
        $pdf->SetY($y);
        $pdf->SetX(180);
        $pdf->MultiCell(0, 4, utf8_decode("\nSUBTOTAL\n "), 1, 'C');

        $pdf->SetFont('Arial', '', 8);

        $lista_items = $archivoxml->detalle;
        $subtotali = 0;
        foreach ($lista_items as $li) {
            $pdf->Cell(29, 8, utf8_decode($li->codigoProducto), 1, 0, 'L');
            $pdf->Cell(21, 8, utf8_decode($li->cantidad), 1, 0, 'R');
            $pdf->Cell(19, 8, utf8_decode('PIEZAS'), 1, 0, 'L');
            $pdf->Cell(52, 8, utf8_decode($li->descripcion), 1, 0, 'L');
            $pdf->Cell(24, 8, utf8_decode($li->precioUnitario), 1, 0, 'R');
            $pdf->Cell(25, 8, utf8_decode($li->montoDescuento), 1, 0, 'R');
            $pdf->Cell(0, 8, utf8_decode($li->subTotal), 1, 1, 'R');
            $subtotali += floatval($li->subTotal);
        }

        $descuentoAdicional=$v->descuentoAdicional;
        $montoGiftCard = $v->montoGiftCard;
        $pdf->Cell(121, 4, '', 0, 0, 'L');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell(49, 4, 'SUBTOTAL Bs', 1, 0, 'R');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 4, number_format($subtotali,2), 1, 1, 'R');

        $pdf->Cell(121, 4, '', 0, 0, 'L');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell(49, 4, 'DESCUENTO Bs', 1, 0, 'R');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 4, $descuentoAdicional, 1, 1, 'R');

        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(121, 4, 'Son: Trescientos nueve 51/100 Bolivianos', 0, 0, 'L');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell(49, 4, 'TOTAL Bs', 1, 0, 'R');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 4, number_format($subtotali - $descuentoAdicional,2), 1, 1, 'R');

        $pdf->Cell(121, 4, '', 0, 0, 'L');
        $pdf->SetFont('Arial', '', 7);
        $pdf->Cell(49, 4, 'MONTO GIFT CARD Bs ', 1, 0, 'R');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 4, $montoGiftCard, 1, 1, 'R');

        $pdf->Cell(121, 4, '', 0, 0, 'L');
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Cell(49, 4, 'MONTO A PAGAR Bs', 1, 0, 'R');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(0, 4, number_format($subtotali - $descuentoAdicional,2), 1, 1, 'R');

        $pdf->Cell(121, 4, '', 0, 0, 'L');
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->Cell(49, 4, utf8_decode('IMPORTE BASE CRÉDITO FISCAL'), 1, 0, 'R');
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(0, 4, number_format(($subtotali - $descuentoAdicional)-$montoGiftCard,2), 1, 1, 'R');

        $pdf->Ln(7);
        $pdf->SetFont('Arial', '', 7);
        $y = $pdf->GetY();
        $pdf->Cell(170, 7, utf8_decode('ESTA FACTURA CONTRIBUYE AL DESARROLLO DEL PAÍS, EL USO ILÍCITO SERÁ SANCIONADO PENALMENTE DE ACUERDO A LEY'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(170, 6, utf8_decode('Ley N° 453: El proveedor deberá entregar el producto en las modalidades y términos ofertados o convenidos.'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 7.5);
        $pdf->Cell(170, 6, utf8_decode('"Este documento es la Representación Gráfica de un Documento Fiscal Digital emitido en una modalidad de facturación en línea"'), 0, 1, 'C');
        $pdf->Image("Assets/img/qrfactura.png", 182, $y, 22);

        $pdf->Output();
    }
}
