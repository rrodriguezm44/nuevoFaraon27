<?php
class siat
{
    private $token = "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzUxMiJ9.eyJzdWIiOiJqdmlsbmV0QGhvdG1haWwuY29tIiwiY29kaWdvU2lzdGVtYSI6IjM3NEFERDkyNTlEOENBMEY2RjFFIiwibml0IjoiSDRzSUFBQUFBQUFBQURNeE1qRTNNRFF5TUxRQUFEYVlPLVlLQUFBQSIsImlkIjo1NzI2MDE0LCJleHAiOjE3OTU3MjY0ODQsImlhdCI6MTc5NTA0OTY1NCwibml0RGVsZWdhZG8iOjQyNDcwMTIwMTgsInN1YnNpc3RlbWEiOiJTRkUifQ.p1EohSmb4rkUypIJe3bRHxXdQVlCPtsmhVsIUd3krgs7W1yUd5UEBkjna1Jpoyeq8J6pwnrtPG8ljUaWG8Kc0A";
    public function verificarComunicacion()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionCodigos?wsdl";
        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->verificarComunicacion();
        } catch (SoapFault $e) {
            $res = $e->faultcode;
        }
        return $res;
    }

    public function cuis()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionCodigos?wsdl";

        $codigoAmbiente = 2;
        $codigoModalidad = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $nit = "4247012018";

        $parametros = array(
            'SolicitudCuis' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoModalidad' => $codigoModalidad,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->cuis($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function cufd()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionCodigos?wsdl";

        $codigoAmbiente = 2;
        $codigoModalidad = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudCufd' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoModalidad' => $codigoModalidad,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);
        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->cufd($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function sincronizarActividades()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionSincronizacion?wsdl";

        $codigoAmbiente = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudSincronizacion' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->sincronizarActividades($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function sincronizarListaProductosServicios()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionSincronizacion?wsdl";

        $codigoAmbiente = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudSincronizacion' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->sincronizarListaProductosServicios($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function sincronizarParametricaUnidadMedida()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionSincronizacion?wsdl";

        $codigoAmbiente = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudSincronizacion' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->sincronizarParametricaUnidadMedida($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function sincronizarParametricaTipoDocumentoIdentidad()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionSincronizacion?wsdl";

        $codigoAmbiente = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudSincronizacion' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->sincronizarParametricaTipoDocumentoIdentidad($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function sincronizarParametricaTipoMetodoPago()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionSincronizacion?wsdl";

        $codigoAmbiente = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudSincronizacion' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->sincronizarParametricaTipoMetodoPago($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function sincronizarListaLeyendasFactura()
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionSincronizacion?wsdl";

        $codigoAmbiente = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";

        $parametros = array(
            'SolicitudSincronizacion' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->sincronizarListaLeyendasFactura($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function verificarNit($nitRecibido)
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/FacturacionCodigos?wsdl";
        $codigoAmbiente = 2;
        $codigoModalidad = 2;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";
        $nitParaVerificacion = $nitRecibido;

        $parametros = array(
            'SolicitudVerificarNit' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoModalidad' => $codigoModalidad,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cuis' => $cuis,
                'nit' => $nit,
                'nitParaVerificacion' => $nitParaVerificacion
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE
                ]
            );
            $res = $cliente->verificarNit($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }

    public function recepcionFactura($archivo, $fechaEnvio, $hashArchivo)
    {
        $wsdl = "https://pilotosiatservicios.impuestos.gob.bo/v2/ServicioFacturacionCompraVenta?wsdl";
        $codigoAmbiente = 2;
        $codigoDocumentoSector = 1;
        $codigoEmision = 1;
        $codigoModalidad = 2;
        $codigoPuntoVenta = 0;
        $codigoSistema = "374ADD9259D8CA0F6F1E";
        $codigoSucursal = 0;
        $cufd = $_SESSION['scufd'];
        $cuis = $_SESSION['scuis'];
        $nit = "4247012018";
        $tipoFacturaDocumento = 1;
        $archivo = $archivo;
        $fechaEnvio = $fechaEnvio;
        $hashArchivo = $hashArchivo;

        $parametros = array(
            'SolicitudServicioRecepcionFactura' => array(
                'codigoAmbiente' => $codigoAmbiente,
                'codigoDocumentoSector' => $codigoDocumentoSector,
                'codigoEmision' => $codigoEmision,
                'codigoModalidad' => $codigoModalidad,
                'codigoPuntoVenta' => $codigoPuntoVenta,
                'codigoSistema' => $codigoSistema,
                'codigoSucursal' => $codigoSucursal,
                'cufd' => $cufd,
                'cuis' => $cuis,
                'nit' => $nit,
                'tipoFacturaDocumento' => $tipoFacturaDocumento,
                'archivo' => $archivo,
                'fechaEnvio' => $fechaEnvio,
                'hashArchivo' => $hashArchivo
            )
        );

        $header = array(
            'http' => array(
                'header' => "apikey: TokenApi " . $this->token,
                'timeout' => 5
            )
        );

        $contexto = stream_context_create($header);

        try {
            $cliente = new SoapClient(
                $wsdl,
                [
                    'stream_context' => $contexto,
                    'cache_wsdl' => WSDL_CACHE_NONE,
                    'compression' => SOAP_COMPRESSION_ACCEPT | SOAP_COMPRESSION_GZIP | SOAP_COMPRESSION_DEFLATE
                ]
            );
            $res = $cliente->recepcionFactura($parametros);
        } catch (SoapFault $e) {
            $res = $e;
        }
        return $res;
    }
}
