var lenguaje = {
  decimal: "",
  emptyTable: "No hay información",
  info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
  infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
  infoFiltered: "(Filtrado de _MAX_ total entradas)",
  infoPostFix: "",
  thousands: ",",
  lengthMenu: "Mostrar _MENU_ Entradas",
  loadingRecords: "Cargando...",
  processing: "Procesando...",
  search: "Buscar:",
  zeroRecords: "Sin resultados encontrados",
  paginate: {
    first: "Primero",
    last: "Ultimo",
    next: "Siguiente",
    previous: "Anterior",
  },
};
let tblUsuarios;
let tblCajas;
let tblClientes;
let tblCategorias;
let tblSubCategorias;
let tblMedidas;
let tblProductos;
let tblFacturas;
tblUsuarios = new DataTable("#tblUsuarios", {
  ajax: {
    url: base_url + "Usuarios/listar",
    dataSrc: "",
  },
  columns: [
    { data: "id_usuario" },
    { data: "nick" },
    { data: "nombre" },
    { data: "caja_nombre" },
    { data: "usuario_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblCajas = new DataTable("#tblCajas", {
  ajax: {
    url: base_url + "Cajas/listar",
    dataSrc: "",
  },
  columns: [
    { data: "id_caja" },
    { data: "caja_nombre" },
    { data: "caja_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblClientes = new DataTable("#tblClientes", {
  ajax: {
    url: base_url + "Clientes/listar",
    dataSrc: "",
  },
  columns: [
    { data: "razon_social" },
    { data: "documentoid" },
    { data: "complementoid" },
    { data: "cliente_email" },
    { data: "cliente_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblCategorias = new DataTable("#tblCategorias", {
  ajax: {
    url: base_url + "Categorias/listar",
    dataSrc: "",
  },
  columns: [
    { data: "id_categoria" },
    { data: "nombre_categoria" },
    { data: "codigoProducto" },
    { data: "categoria_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblSubCategorias = new DataTable("#tblSubCategorias", {
  ajax: {
    url: base_url + "SubCategorias/listar",
    dataSrc: "",
  },
  columns: [
    { data: "subcategoria_id" },
    { data: "nombre_subcategoria" },
    { data: "nombre_categoria" },
    { data: "subcategoria_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblMedidas = new DataTable("#tblMedidas", {
  ajax: {
    url: base_url + "Medidas/listar",
    dataSrc: "",
  },
  columns: [
    { data: "id_medida" },
    { data: "unidad_medida" },
    { data: "abreviatura" },
    { data: "codigoMedida" },
    { data: "medida_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblProductos = new DataTable("#tblProductos", {
  ajax: {
    url: base_url + "Productos/listar",
    dataSrc: "",
  },
  columns: [
    { data: "codigo" },
    { data: "codigoProducto" },
    { data: "nombre_producto" },
    { data: "costo_compra" },
    { data: "precio_venta" },
    { data: "nombre_categoria" },
    { data: "abreviatura" },
    { data: "producto_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

tblFacturas = new DataTable("#tblFacturas", {
  ajax: {
    url: base_url + "Ventas/listar",
    dataSrc: "",
  },
  columns: [
    { data: "numeroFactura" },
    { data: "razon_social" },
    { data: "documentoid" },
    { data: "fechaEmision" },
    { data: "montoTotal" },
    { data: "factura_estado" },
    { data: "acciones" },
  ],
  language: lenguaje,
});

//USUARIOS
function frmUsuarios() {
  document.getElementById("frmUsuarios").reset();
  document.getElementById("title").innerHTML = "Nuevo usuario";
  document.getElementById("claves").classList.remove("d-none");
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("id_usuario").value = "";
  $("#usuarioModal").modal("show");
}

function registroUsuario(e) {
  e.preventDefault();
  const nick = document.getElementById("nick");
  const nombre = document.getElementById("nombre");
  const clave = document.getElementById("clave");
  if (nick.value == "" || nombre.value == "" || clave.value == "") {
    //nick.classList.add("is-invalid")
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "Usuarios/registrar";
    const frm = document.getElementById("frmUsuarios");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#usuarioModal").modal("hide");
          tblUsuarios.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#usuarioModal").modal("hide");
          tblUsuarios.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarUsuario(id) {
  document.getElementById("title").innerHTML = "Editar usuario";
  document.getElementById("claves").classList.add("d-none");
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "Usuarios/getUsuarioId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("id_usuario").value = res.id_usuario;
      document.getElementById("nick").value = res.nick;
      document.getElementById("nombre").value = res.nombre;
      document.getElementById("id_caja").value = res.id_caja;
      document.getElementById("clave").value = 1;
      $("#usuarioModal").modal("show");
    }
  };
}

function btnInactivarUsuario(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Usuarios/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblUsuarios.ajax.reload();
        }
      };
    }
  });
}

function btnActivarUsuario(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Usuarios/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblUsuarios.ajax.reload();
        }
      };
    }
  });
}

//CAJAS
function frmCajas() {
  document.getElementById("frmCajas").reset();
  document.getElementById("title").innerHTML = "Nueva caja";
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("id_caja").value = "";
  $("#cajaModal").modal("show");
}

function registroCaja(e) {
  e.preventDefault();
  const caja_nombre = document.getElementById("caja_nombre");
  if (caja_nombre.value == "") {
    //nick.classList.add("is-invalid")
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "Cajas/registrar";
    const frm = document.getElementById("frmCajas");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#cajaModal").modal("hide");
          tblCajas.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#cajaModal").modal("hide");
          tblCajas.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarCaja(id) {
  document.getElementById("title").innerHTML = "Editar caja";
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "Cajas/getCajaId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("id_caja").value = res.id_caja;
      document.getElementById("caja_nombre").value = res.caja_nombre;
      $("#cajaModal").modal("show");
    }
  };
}

function btnInactivarCaja(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Cajas/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblCajas.ajax.reload();
        }
      };
    }
  });
}

function btnActivarCaja(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Cajas/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblCajas.ajax.reload();
        }
      };
    }
  });
}

//CLIENTES
function frmClientes() {
  document.getElementById("frmClientes").reset();
  document.getElementById("title").innerHTML = "Nuevo cliente";
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("id_cliente").value = "";
  $("#clienteModal").modal("show");
}

function registroCliente(e) {
  e.preventDefault();
  const documentoid = document.getElementById("documentoid");
  const razon_social = document.getElementById("razon_social");
  if (documentoid.value == "" || razon_social.value == "") {
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "Clientes/registrar";
    const frm = document.getElementById("frmClientes");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#clienteModal").modal("hide");
          tblClientes.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#clienteModal").modal("hide");
          tblClientes.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarCliente(id) {
  document.getElementById("title").innerHTML = "Editar cliente";
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "Clientes/getClienteId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("id_cliente").value = res.id_cliente;
      document.getElementById("documentoid").value = res.documentoid;
      document.getElementById("complementoid").value = res.complementoid;
      document.getElementById("tipo_documento").value = res.tipo_documento;
      document.getElementById("razon_social").value = res.razon_social;
      document.getElementById("cliente_email").value = res.cliente_email;
      $("#clienteModal").modal("show");
    }
  };
}

function btnInactivarCliente(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Clientes/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblClientes.ajax.reload();
        }
      };
    }
  });
}

function btnActivarCliente(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Clientes/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblClientes.ajax.reload();
        }
      };
    }
  });
}

//CATEGORIAS
function frmCategorias() {
  document.getElementById("frmCategorias").reset();
  document.getElementById("title").innerHTML = "Nueva categoria";
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("id_categoria").value = "";
  $("#categoriaModal").modal("show");
}

function registroCategoria(e) {
  e.preventDefault();
  const nombre_categoria = document.getElementById("nombre_categoria");
  const codigoProducto = document.getElementById("codigoProducto");
  if (nombre_categoria.value == "" || codigoProducto.value == "") {
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "Categorias/registrar";
    const frm = document.getElementById("frmCategorias");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#categoriaModal").modal("hide");
          tblCategorias.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#categoriaModal").modal("hide");
          tblCategorias.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarCategoria(id) {
  document.getElementById("title").innerHTML = "Editar categoria";
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "Categorias/getCategoriaId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("id_categoria").value = res.id_categoria;
      document.getElementById("nombre_categoria").value = res.nombre_categoria;
      document.getElementById("codigoProducto").value = res.codigoProducto;
      $("#categoriaModal").modal("show");
    }
  };
}

function btnInactivarCategoria(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Categorias/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblCategorias.ajax.reload();
        }
      };
    }
  });
}

function btnActivarCategoria(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Categorias/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblCategorias.ajax.reload();
        }
      };
    }
  });
}

//SUBCATEGORIAS
function frmSubCategorias() {
  document.getElementById("frmSubCategorias").reset();
  document.getElementById("title").innerHTML = "Nueva Subcategoria";
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("subcategoria_id").value = "";
  $("#subcategoriaModal").modal("show");
}

function registroSubCategoria(e) {
  e.preventDefault();
  const nombre_categoria = document.getElementById("nombre_subcategoria");
  const id_categoria = document.getElementById("id_categoria");
  if (nombre_subcategoria.value == "" || id_categoria.value == "") {
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "SubCategorias/registrar";
    const frm = document.getElementById("frmSubCategorias");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#subcategoriaModal").modal("hide");
          tblSubCategorias.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#subcategoriaModal").modal("hide");
          tblSubCategorias.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarSubCategoria(id) {
  document.getElementById("title").innerHTML = "Editar subcategoria";
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "SubCategorias/getSubCategoriaId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("subcategoria_id").value = res.subcategorias_id;
      document.getElementById("nombre_subcategoria").value =
        res.nombre_subcategoria;
      document.getElementById("id_categoria").value = res.id_categorias;
      $("#subcategoriaModal").modal("show");
    }
  };
}

function btnInactivarSubCategoria(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "SubCategorias/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblSubCategorias.ajax.reload();
        }
      };
    }
  });
}

function btnActivarSubCategoria(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "SubCategorias/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblCategorias.ajax.reload();
        }
      };
    }
  });
}

//MEDIDAS
function frmMedidas() {
  document.getElementById("frmMedidas").reset();
  document.getElementById("title").innerHTML = "Nueva medida";
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("id_medida").value = "";
  $("#medidaModal").modal("show");
}

function registroMedida(e) {
  e.preventDefault();
  const unidad_medida = document.getElementById("unidad_medida");
  const abreviatura = document.getElementById("abreviatura");
  const codigoMedida = document.getElementById("codigoMedida");
  if (
    unidad_medida.value == "" ||
    abreviatura.value == "" ||
    codigoMedida.value == ""
  ) {
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "Medidas/registrar";
    const frm = document.getElementById("frmMedidas");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#medidaModal").modal("hide");
          tblMedidas.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#medidaModal").modal("hide");
          tblMedidas.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarMedida(id) {
  document.getElementById("title").innerHTML = "Editar medida";
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "Medidas/getMedidaId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("id_medida").value = res.id_medida;
      document.getElementById("unidad_medida").value = res.unidad_medida;
      document.getElementById("abreviatura").value = res.abreviatura;
      document.getElementById("codigoMedida").value = res.codigoMedida;
      $("#medidaModal").modal("show");
    }
  };
}

function btnInactivarMedida(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Medidas/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblMedidas.ajax.reload();
        }
      };
    }
  });
}

function btnActivarMedida(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Medidas/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblMedidas.ajax.reload();
        }
      };
    }
  });
}

//PRODUCTOS
function frmProductos() {
  document.getElementById("frmProductos").reset();
  document.getElementById("title").innerHTML = "Nuevo producto";
  document.getElementById("boton").innerHTML = "Guardar";
  document.getElementById("id_producto").value = "";
  $("#productoModal").modal("show");
}

function registroProducto(e) {
  e.preventDefault();
  const codigo = document.getElementById("codigo");
  const nombre_producto = document.getElementById("nombre_producto");
  const precio_venta = document.getElementById("precio_venta");
  if (
    codigo.value == "" ||
    nombre_producto.value == "" ||
    precio_venta.value == ""
  ) {
    Swal.fire({
      title: "Los campos son obligatorios",
      icon: "warning",
    });
  } else {
    const url = base_url + "Productos/registrar";
    const frm = document.getElementById("frmProductos");
    const http = new XMLHttpRequest();
    http.open("POST", url, true);
    http.send(new FormData(frm));
    http.onreadystatechange = function () {
      if (this.readyState == 4 && this.status == 200) {
        const res = JSON.parse(this.responseText);
        if (res == "si") {
          Swal.fire({
            title: "Datos registrados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#productoModal").modal("hide");
          tblProductos.ajax.reload();
        } else if (res == "modif") {
          Swal.fire({
            title: "Datos actualizados con éxito",
            icon: "success",
            showConfirmButton: false,
            timer: 2000,
          });
          $("#productoModal").modal("hide");
          tblProductos.ajax.reload();
        } else {
          Swal.fire({
            title: "ERROR...!",
            text: res,
            icon: "error",
          });
        }
      }
    };
  }
}

function btnEditarProducto(id) {
  document.getElementById("title").innerHTML = "Editar producto";
  document.getElementById("boton").innerHTML = "Actualizar";
  const url = base_url + "Productos/getProductoId/" + id;
  const http = new XMLHttpRequest();
  http.open("GET", url, true);
  http.send();
  http.onreadystatechange = function () {
    if (this.readyState == 4 && this.status == 200) {
      const res = JSON.parse(this.responseText);
      document.getElementById("id_producto").value = res.id_producto;
      document.getElementById("codigo").value = res.codigo;
      document.getElementById("nombre_producto").value = res.nombre_producto;
      document.getElementById("costo_compra").value = res.costo_compra;
      document.getElementById("precio_venta").value = res.precio_venta;
      document.getElementById("cantidad").value = res.cantidad;
      document.getElementById("id_categoria").value = res.id_categoria;
      document.getElementById("id_medida").value = res.id_medida;
      $("#productoModal").modal("show");
    }
  };
}

function btnInactivarProducto(id) {
  Swal.fire({
    title: "¿Esta seguro de inactivar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Productos/inactivar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro inactivado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblProductos.ajax.reload();
        }
      };
    }
  });
}

function btnActivarProducto(id) {
  Swal.fire({
    title: "¿Esta seguro de activar el registro?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Confirmar",
    cancelButtonText: "Cancelar",
  }).then((result) => {
    if (result.isConfirmed) {
      const url = base_url + "Productos/activar/" + id;
      const http = new XMLHttpRequest();
      http.open("GET", url, true);
      http.send();
      http.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
          Swal.fire({
            title: "Registro activado",
            icon: "success",
            timer: 2000,
            showConfirmButton: false,
          });
          tblProductos.ajax.reload();
        }
      };
    }
  });
}
