const elementoselecionado = document.getElementById("metodo_pago")
elementoselecionado.addEventListener('change', (event) => {
    const valorseleccionado = event.target.value
    if (valorseleccionado === '1') {
        $('#nro_tarjeta').prop('readonly', true)
    } else if (valorseleccionado === '2') {
        $('#nro_tarjeta').prop('readonly', false)
    }
})

function buscarCliente() {
    var codigoExcepcion
    let documentoid = document.getElementById("documentoid").value
    $.ajax({
        type: "POST",
        url: base_url + "Ventas/buscarCliente",
        data: { documentoid: documentoid },
        cache: false,
        dataType: "json",
        success: function (data) {
            if (data == "error") {
                Swal.fire({
                    title: "El cliente no existe",
                    icon: "error",
                    timer: 2000,
                    showConfirmButton: false
                })
            } else {
                document.getElementById("id_cliente").value = data['id_cliente']
                document.getElementById("tipo_documento").value = data['tipo_documento']
                document.getElementById("complemento").value = data['complementoid']
                document.getElementById("razon_social").value = data['razon_social']
                document.getElementById("cliente_email").value = data['cliente_email']
            }
        }
    })
    $.ajax({
        type: "GET",
        url: base_url + "Ventas/verificarNit/" + documentoid,
        cache: false,
        dataType: "json",
        success: function (data) {
            if (data.RespuestaVerificarNit.transaccion == false) {
                codigoExcepcion = 1
                document.getElementById("codigoEx").value = codigoExcepcion
            } else {
                codigoExcepcion = 0
                document.getElementById("codigoEx").value = codigoExcepcion
            }
        }
    })

}

function buscarProducto() {
    let codigo = document.getElementById("codigo").value
    $.ajax({
        type: "POST",
        url: base_url + "Ventas/buscarProducto",
        data: { codigo: codigo },
        cache: false,
        dataType: "json",
        success: function (data) {
            if (data == "error") {
                Swal.fire({
                    title: "El producto no existe",
                    icon: "error",
                    timer: 2000,
                    showConfirmButton: false
                })
            } else {
                document.getElementById("codigoSin").value = data['codigoProducto']
                document.getElementById("medidaSin").value = data['codigoMedida']
                document.getElementById("nombre_producto").value = data['nombre_producto']
                document.getElementById("precio_venta").value = data['precio_venta']
                document.getElementById("cantidad").value = "1.00"
                document.getElementById("descItem").value = "0.00"
                document.getElementById("sTotal").value = data['precio_venta']
            }
        }
    })
}

function calcularstotal() {
    let precio_venta = document.getElementById("precio_venta").value
    let cantidad = document.getElementById("cantidad").value
    let descItem = document.getElementById("descItem").value
    document.getElementById("sTotal").value = ((precio_venta * cantidad) - descItem).toFixed(2)
}

var arrayItems = []
function cargarItems() {
    let actividadEconomica = document.getElementById("actEconomica").value
    let codigoProductoSin = document.getElementById("codigoSin").value
    let codigo = document.getElementById("codigo").value
    let nombre_producto = document.getElementById("nombre_producto").value
    let unidadMedida = document.getElementById("medidaSin").value
    let precio_venta = parseFloat(document.getElementById("precio_venta").value).toFixed(2)
    let cantidad = parseFloat(document.getElementById("cantidad").value).toFixed(2)
    let descItem = parseFloat(document.getElementById("descItem").value).toFixed(2)
    let sTotal = parseFloat(document.getElementById("sTotal").value).toFixed(2)

    let itemsObj = {
        actividadEconomica: actividadEconomica,
        codigoProductoSin: codigoProductoSin,
        codigoProducto: codigo,
        descripcion: nombre_producto,
        cantidad: cantidad,
        unidadMedida: unidadMedida,
        precioUnitario: precio_venta,
        montoDescuento: descItem,
        subTotal: sTotal,
        numeroSerie: null,
        numeroImei: null
    }

    arrayItems.push(itemsObj)
    //console.log(arrayItems)
    armarCarrito()
    document.getElementById("codigo").value = ""
    document.getElementById("nombre_producto").value = ""
    document.getElementById("precio_venta").value = ""
    document.getElementById("cantidad").value = ""
    document.getElementById("descItem").value = ""
    document.getElementById("sTotal").value = ""
    $("#codigo").focus()
}

var items = document.getElementById("items")
function armarCarrito() {
    items.innerHTML = ""
    arrayItems.forEach((item) => {
        let fila = document.createElement("tr")
        fila.innerHTML = '<td>' + item.codigoProducto + '</td>' +
            '<td>' + item.descripcion + '</td>' +
            '<td>' + item.precioUnitario + '</td>' +
            '<td>' + item.cantidad + '</td>' +
            '<td>' + item.montoDescuento + '</td>' +
            '<td>' + item.subTotal + '</td>'
        let tdE = document.createElement("td")
        let btnE = document.createElement("button")
        btnE.classList.add("btn", "btn-danger", "btn-sm")
        btnE.innerHTML = '<i class="fas fa-trash-alt"></i>'
        btnE.onclick = () => {
            eliminarItem(item.codigoProducto)
        }
        tdE.appendChild(btnE)
        fila.appendChild(tdE)
        items.appendChild(fila)
    })
    calculofinal()
}

function calculofinal() {
    let totalVenta = 0
    for (var i = 0; i < arrayItems.length; i++) {
        totalVenta += parseFloat(arrayItems[i].subTotal)
    }
    document.getElementById("subtotal").value = totalVenta.toFixed(2)
    let descAdicional = parseFloat(document.getElementById("descAdicional").value)
    document.getElementById("total").value = (totalVenta - descAdicional).toFixed(2)
}

function eliminarItem(codigo) {
    arrayItems = arrayItems.filter((item) => {
        if (codigo != item.codigoProducto) {
            return item
        }
    })
    armarCarrito()
}

//SIAT
function verificarComunicacion() {
    $.ajax({
        type: "POST",
        url: base_url + "Ventas/verificarComunicacion",
        cache: false,
        dataType: "json",
        success: function (data) {
            if (data != "soap:Server" && data != "WSDL") {
                if (data.RespuestaComunicacion.transaccion == true) {
                    document.getElementById("comunicacion").innerHTML = data.RespuestaComunicacion.mensajesList.descripcion
                    document.getElementById("comunicacion").className = "badge badge-success"
                } else {
                    document.getElementById("comunicacion").innerHTML = "DESCONECTADO"
                    document.getElementById("comunicacion").className = "badge badge-secondary"
                }
            } else {
                document.getElementById("comunicacion").innerHTML = "DESCONECTADO"
                document.getElementById("comunicacion").className = "badge badge-secondary"
            }

        }
    })
}

verificarComunicacion()

/*setInterval(()=>{
    verificarComunicacion()
}, 2000)*/

function cuis() {
    $.ajax({
        type: "POST",
        url: base_url + "Ventas/cuis",
        cache: false,
        dataType: "json",
        success: function (data) {
            if (data != "WSDL" && data != "SOAP:SERVER") {
                document.getElementById("pcuis").innerHTML = "CUIS: " + data.RespuestaCuis.codigo
                document.getElementById("pcuis").className = "badge badge-info"
            }
        }
    })
}

cuis()

function cufd() {
    $.ajax({
        $type: "POST",
        url: base_url + "Ventas/cufd",
        cache: false,
        dataType: "json",
        success: function (data) {
            if (data.RespuestaCufd.transaccion == true) {
                document.getElementById("pcufd").innerHTML = "CUFD Vigente: " + data.RespuestaCufd.fechaVigencia.substring(0, 16)
                document.getElementById("pcufd").className = "badge badge-primary"
            }
        }
    })
}

cufd()

function emitirFactura() {
    let nitEmisor = "4247012018"
    let razonSocialEmisor = "INDEX INGENIERIA"
    let municipio = "Santa Cruz"
    let telefono = "71536202"
    let numeroFactura = document.getElementById("nroFactura").value
    let cuf = ""
    let cufd = document.getElementById("cufd").value
    let codigoSucursal = 0
    let direccion = document.getElementById("direccion").value
    let codigoPuntoVenta = 0
    var diferencia = new Date().getTimezoneOffset() * 60000
    let fechaEmision = new Date(Date.now() - diferencia).toISOString().slice(0, -1)
    let nombreRazonSocial = document.getElementById("razon_social").value
    let codigoTipoDocumentoIdentidad = document.getElementById("tipo_documento").value
    let numeroDocumento = document.getElementById("documentoid").value
    let complemento = document.getElementById("complemento").value
    let codigoCliente = document.getElementById("id_cliente").value
    let codigoMetodoPago = document.getElementById("metodo_pago").value
    let numeroTarjeta = document.getElementById("nro_tarjeta").value
    let montoTotal = parseFloat(document.getElementById("total").value).toFixed(2)
    let montoTotalSujetoIva = parseFloat(document.getElementById("total").value).toFixed(2)
    let montoGiftCard = parseFloat(document.getElementById("giftcard").value).toFixed(2)
    let descuentoAdicional = parseFloat(document.getElementById("descAdicional").value).toFixed(2)
    let codigoExcepcion = document.getElementById("codigoEx").value
    let cafc = null
    let codigoMoneda = 1
    let tipoCambio = 1
    let montoTotalMoneda = montoTotal * tipoCambio
    let leyenda = "Ley N° 453: El proveedor debe brindar atención sin discriminación, con respeto, calidez y cordialidad a los usuarios y consumidores."
    let usuario = document.getElementById("usuario").value
    let codigoDocumentoSector = 1

    var factura = []
    factura.push({
        cabecera: {
            nitEmisor: nitEmisor,
            razonSocialEmisor: razonSocialEmisor,
            municipio: municipio,
            telefono: telefono,
            numeroFactura: numeroFactura,
            cuf: cuf,
            cufd: cufd,
            codigoSucursal: codigoSucursal,
            direccion: direccion,
            codigoPuntoVenta: codigoPuntoVenta,
            fechaEmision: fechaEmision,
            nombreRazonSocial: nombreRazonSocial,
            codigoTipoDocumentoIdentidad: codigoTipoDocumentoIdentidad,
            numeroDocumento: numeroDocumento,
            complemento: complemento,
            codigoCliente: codigoCliente,
            codigoMetodoPago: codigoMetodoPago,
            numeroTarjeta: numeroTarjeta,
            montoTotal: montoTotal,
            montoTotalSujetoIva: montoTotalSujetoIva,
            codigoMoneda: codigoMoneda,
            tipoCambio: tipoCambio,
            montoTotalMoneda: montoTotalMoneda,
            montoGiftCard: montoGiftCard,
            descuentoAdicional: descuentoAdicional,
            codigoExcepcion: codigoExcepcion,
            cafc: cafc,
            leyenda: leyenda,
            usuario: usuario,
            codigoDocumentoSector: codigoDocumentoSector
        }
    })

    arrayItems.forEach((item) => {
        factura.push({
            detalle: item
        })
    })

    $.ajax({
        type: "POST",
        url: base_url + "Ventas/emitirFactura",
        cache: false,
        data: {
            factura: factura,
            id_cliente: codigoCliente
        },
        dataType: "json",
        success: function (data) {
            if (data.RespuestaServicioFacturacion.transaccion == true) {
                Swal.fire({
                    title: data.RespuestaServicioFacturacion.codigoDescripcion,
                    text: data.RespuestaServicioFacturacion.codigoRecepcion,
                    icon: "success",
                    timer: 2000,
                    showConfirmButton: false
                })
                window.location = base_url + "Ventas"
            }else{
                Swal.fire({
                    title: data.RespuestaServicioFacturacion.codigoDescripcion,
                    text: data.RespuestaServicioFacturacion.mensajesList.descripcion,
                    icon: "error"
                })
            }
        }
    })

}