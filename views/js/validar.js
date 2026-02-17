//validar usuario con ajax
var usuarioExiste = false;
var emailExiste = false;

///FUNCION PARA VALIDAR REGISTRO USUARIO// 

/////VALIDAR USUARIO UNICO CON AJAX///
$("#nombreregistro").change(function () {
    var usuario = $("#nombreregistro").val();
    // console.log("El usuario digitado es: ", usuario);
    var datos = new FormData();
    datos.append('varusuario', usuario);
    $.ajax({
        url:'http://localhost/proyectoseguridad/views/modules/ajax.php',
        method: 'POST',
        data: datos,
        cache: false,
        contentType: false,
        processData: false,
        success: function (respuesta) {
            if(respuesta == 1){
                usuarioExiste = true;
                $("#error-nombre").html('Este Usuario Ya existe');
            }
            else{
              usuarioExiste=false;
                $("#error-nombre").html('');
            }
        }
    })
});

$("#emailregistro").change(function () {
    var email = $("#emailregistro").val();
    var dato = new FormData();
    dato.append('email', email);

        $.ajax({
            url:'http://localhost/proyectoseguridad/views/modules/ajax.php',
            method: 'POST',
            data: dato,
            cache: false,
            contentType: false,
            processData: false,
            success: function (respuesta) {
                if(respuesta == 1){
                    $("#error-email").html('Este Email Ya Existe');
                }
                else{
                  emailExiste=false;
                    $("#error-email").html('');
                }
            }
        })
    });
function validarRegistroUsuario() {
    var nombre = document.querySelector('#nombreregistro');
    var email = document.querySelector('#emailregistro');
    var clave = document.querySelector('#claveregistro');
    var terminos = document.querySelector('#terminos');

    ///EXPRESIONES///
    var nombreExpresion = /^[A-Za-z]{1,18}$/;
    var emailExpresion =  /^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/;
    var claveExpresion = /^(?=.\d)(?=.[a-z])(?=.*[A-Z]).{6,}$/;

    ///VALIDAR NOMBRE USUARIO///
    if (nombre.value.trim() !== '') {
        if (nombre.value.length > 18) {
            document.querySelector('#error-nombre').innerHTML = 'Por favor, digite maximo 18 caracteres.';
            return false;
        }
        if(!nombreExpresion.test(nombre.value)){
            document.querySelector('#error-nombre').innerHTML = 'Por favor, digite solo letras.'
            return false;
        }
    } else {
        document.querySelector("#error-nombre").innerHTML = '¡Este campo es OBLIGATORIO!';
    }

    ///VALIDAR EMAIL USUARIO///
    if (email.value.trim() == '') {
        document.querySelector("#error-email").innerHTML = '¡Este campo es OBLIGATORIO!';
    }
    else if(!emailExpresion.test(email.value)){
        document.querySelector("#error-email").innerHTML = 'Por favor, ingrese una direccion de correo valida';
        return false;
    }

    ///VALIDAR CLAVE USUARIO///
    if (clave.value.trim() == '') {
        document.querySelector("#error-clave").innerHTML = '¡Este campo es OBLIGATORIO!';
        return false;
    }
    else if(clave.value.length < 6) {
            document.querySelector('#error-clave').innerHTML = 'Por favor, digite minimo 6 caracteres.';
            return false;
    }
    else if(!claveExpresion.test(clave.value)){
        document.querySelector("#error-clave").innerHTML = 'Por favor, debe contener al menos un numero y una letra mayuscula y minuscula, y al menos 6 o mas caracteres.';
        return false;
    }

    ///VALIDAR TERMINOS Y CONDICIONES
    if(!terminos.checked){
        document.querySelector("#error-terminos").innerHTML = 'Debe aceptar los terminos y condiciones.';
        document.querySelector("#nombreregistro")=nombre;
        document.querySelector("#emailregistro")=email;
        return false;
    }
    if (usuarioExiste){
      return false;
    }
    if (emailExiste){
      return false;
    }
    return true;

    ///return false;

}
///FIN FUNCION VALIDAR USUARIO///

///LIMPIAR CAJAS DE ERROR
document.querySelector("#nombreregistro").addEventListener('input', function () {
    document.querySelector("#error-nombre").innerHTML = '';
})
document.querySelector("#emailregistro").addEventListener('input', function () {
    document.querySelector("#error-email").innerHTML = '';
})
document.querySelector("#claveregistro").addEventListener('input', function () {
    document.querySelector("#error-clave").innerHTML = '';
})



//funcion para validar el registro de usuario//
function validarRegistroUsuario() {
  var nombre = document.querySelector("#nombreregistro");
  var email = document.querySelector("#emailregistro");
  var clave = document.querySelector("#claveregistro");
  var terminos = document.querySelector("#terminos");

  ///expresiones
  var nombreexpresion = /^[A-Za-z]{1,12}$/;
  var emailexpresion = /^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/;
  var claveexpresion = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/;

  //fin expresiones

  // validar nombre//
  if (nombre.value.trim() !== "") {
    if (nombre.value.length > 15) {
      document.querySelector("#error-nombre").innerHTML =
        "El nombre no debe tener mas de 12 caracteres";
      return false;
    }
    if (!nombreexpresion.test(nombre.value)) {
      document.querySelector("#error-nombre").innerHTML =
        "por favor digite solo 12 letras";
      return false;
    }
  } else {
    document.querySelector("#error-nombre").innerHTML =
      "* Este campo es obligatorio";
    return false;
  }
  // fin de validar nombre//
  // validar email//
  if (email.value.trim() == "") {
    document.querySelector("#error-email").innerHTML = "#campo obligatorio";
    return false;
  }
  if (!emailexpresion.test(email.value)) {
    document.querySelector("#error-email").innerHTML =
      "por favor digite un email valido";
    return false;
  }
  // fin de validar email//
  // validar clave//
  if (clave.value.trim() == "") {
    document.querySelector("#error-clave").innerHTML = "#campo obligatorio";
    return false;
  } else if (clave.value.trim() == "") {
    if (clave.value.length < 6) {
      document.querySelector("#error-clave").innerHTML =
        "La clave debe tener al menos 6 caracteres";
      return false;
    } else if (!claveexpresion.test(clave.value)) {
      document.querySelector("#error-clave").innerHTML =
        "La clave debe tener al menos un numero, una letra mayuscula y una minuscula";
      return false;
    }
  }
  // fin de validar clave//
  //validar terminos//
  if (!terminos.checked) {
    document.querySelector("#error-terminos").innerHTML =
      "debe aceptar los terminos y condiciones";
    return false;
  }

  return false;
}
// fin funcion validar registro usuario//
//limpiar mensajes de error//
document
  .querySelector("#nombreregistro")
  .addEventListener("input", function () {
    document.querySelector("#error-nombre").innerHTML = "";
  });
document.querySelector("#emailregistro").addEventListener("input", function () {
  document.querySelector("#error-email").innerHTML = "";
});
document.querySelector("#claveregistro").addEventListener("input", function () {
  document.querySelector("#error-clave").innerHTML = "";
});

//________________________/////__________________________////________________/////
//funcion para actualizar usuario//
function validarActualizarUsuario() {
  var nombre = document.querySelector("#nombreactualizar");
  var email = document.querySelector("#emailactualizar");
  var clave = document.querySelector("#claveactualizar");

  ///expresiones
  var nombreexpresion = /^[A-Za-z]{1,12}$/;
  var emailexpresion = /^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/;
  var claveexpresion = /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/;
  //fin de expresiones

  //validar nombre
  // validar nombre//
  if (nombre.value.trim() !== "") {
    if (nombre.value.length > 15) {
      document.querySelector("#error-nombre").innerHTML =
        "El nombre no debe tener mas de 12 caracteres";
      return false;
    }
    if (!nombreexpresion.test(nombre.value)) {
      document.querySelector("#error-nombre").innerHTML =
        "por favor digite solo 12 letras";
      return false;
    }
  } else {
    document.querySelector("#error-nombre").innerHTML =
      "* Este campo es obligatorio";
    return false;
  }
  // fin de validar nombre//
  // validar email//
  if (email.value.trim() == "") {
    document.querySelector("#error-email").innerHTML = "#campo obligatorio";
    return false;
  }
  if (!emailexpresion.test(email.value)) {
    document.querySelector("#error-email").innerHTML =
      "por favor digite un email valido";
    return false;
  }
  // fin de validar email//
  // validar clave//
  if (clave.value.trim() == "") {
    document.querySelector("#error-clave").innerHTML = "#campo obligatorio";
    return false;
  } else if (clave.value.trim() == "") {
    if (clave.value.length < 6) {
      document.querySelector("#error-clave").innerHTML =
        "La clave debe tener al menos 6 caracteres";
      return false;
    } else if (!claveexpresion.test(clave.value)) {
      document.querySelector("#error-clave").innerHTML =
        "La clave debe tener al menos un numero, una letra mayuscula y una minuscula";
      return false;
    }
  }
  // fin de validar clave//
  //validar terminos//
  if (!terminos.checked) {
    document.querySelector("#error-terminos").innerHTML =
      "debe aceptar los terminos y condiciones";
    return false;
  }

  return false;
}
document
  .querySelector("#nombreactualizar")
  .addEventListener("input", function () {
    document.querySelector("#error-nombre").innerHTML = "";
  });
document
  .querySelector("#emailactualizar")
  .addEventListener("input", function () {
    document.querySelector("#error-email").innerHTML = "";
  });
document
  .querySelector("#claveactualizar")
  .addEventListener("input", function () {
    document.querySelector("#error-clave").innerHTML = "";
  });

/// Ambientes validacion//-------------------------------------------////-----------

function validarAmbiente() {
  var nombre = document.querySelector("#nombre");
  var responsable = document.querySelector("#responsable");
  var observaciones = document.querySelector("#observaciones");
  ///expresiones
  var nombreexpresion = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}$/;
  var responsableexpresion = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{2,50}$/;
  var observacionesexpresion = /^[A-Za-z0-9ÁÉÍÓÚáéíóúÑñ\s.,;:()\-]{3,200}$/;
  // nombre validar
  if (nombre.value.trim() !== "") {
    if (nombre.value.length > 15) {
      document.querySelector("#error-nombre").innerHTML =
        "El nombre no debe tener mas de 12 caracteres";
      return false;
    }
    if (!nombreexpresion.test(nombre.value)) {
      document.querySelector("#error-nombre").innerHTML =
        "por favor digite solo 12 letras";
      return false;
    }
  } else {
    document.querySelector("#error-nombre").innerHTML =
      "* Este campo es obligatorio";
    return false;
  }
  // validar responsable
  if (responsable.value.trim() == "") {
    document.querySelector("#error-responsable").innerHTML =
      "#campo obligatorio";
    return false;
  }
  if (!emailexpresion.test(responsable.value)) {
    document.querySelector("#error-responsable").innerHTML =
      "por favor digite un responsable valido";
    return false;
  }
  if (!observacionesexpresion.test(observaciones.value)) {
    alert(
      "Las observaciones deben tener entre 3 y 200 caracteres y pueden incluir letras, números y signos básicos."
    );
    observaciones.focus();
    return false;
  }

  // Si todo está correcto
  return true;
}
