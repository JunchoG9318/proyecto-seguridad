function eliminarUsuario(id) {
  // constante url//
  const BASE_URL = "http://localhost/Proyectoseguridad/";
  Swal.fire({
    title: "¿ESTA SEGURO DE ELIMINAR ESTE USUARIO?",
    text: "!esta seguro de realizar esta accion¡",
    icon: "cuidado",
    showCancelButton: true,
    cancelbuttontext: "CANCELAR",
    confirmButtonColor: "#37ff00ff",
    cancelButtonColor: "#d33",
    confirmButtonText: "SI, deseo eliminar!",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = BASE_URL + "usuarios/usuarios/" + id;
    }
  });
}

function eliminarAmbiente(id) {
  const BASE_URL = "http://localhost/Proyectoseguridad/";
  Swal.fire({
    title: "¿Está seguro de eliminar este ambiente?",
    text: "Esta acción no se puede deshacer.",
    icon: "warning",
    showCancelButton: true,
    cancelButtonText: "Cancelar",
    confirmButtonColor: "#37ff00",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, eliminar",
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = BASE_URL + "ambientes/listarambientes/" + id;
    }
  });
}
