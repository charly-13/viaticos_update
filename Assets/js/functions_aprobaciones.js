function openModal(idviatico,codigoSolicitud) {

   // console.log(userData.email_usuario);

   const modal = document.getElementById('modalFormValidacionuno');

     const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante').value = emailSolicitante; // Aquí asignamos el correo
    //document.querySelector("#formViaticoAprobacionuno").reset();
    document.querySelector('#idviatico').value = idviatico;
      // document.querySelector('#codigo_solicitud').value = codigoSolicitud;
      
             const inputCodigo = modal.querySelector('#codigo_solicitud');
if (inputCodigo) inputCodigo.value = codigoSolicitud || '';
    //document.querySelector('#correo_solicitante').value = userData.email_usuario;
    document.querySelector('#email_jefe_superior').value = userData.email_jefe;
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Enviar decisión";

    document.querySelector('#titleModal').innerHTML = "Gestionar Solicitud de Viáticos";
    $('#modalFormValidacionuno').modal('show');

}
//IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE DIRECTO
let formViaticoAprobacionuno = document.querySelector("#formViaticoAprobacionuno");
formViaticoAprobacionuno.onsubmit = function (e) {
    e.preventDefault();
    let strEstado = document.querySelector('#listStatus').value;
    let strDescripcion = document.getElementById('txtComentarios').value.trim();


    if (strEstado == '0' || !strDescripcion) {
        swal("Atención", "Todos los campos son obligatorios.", "error");
        return false;
    }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/Viaticosgenerales/respuestaPorJefatura';

    let formData = new FormData(formViaticoAprobacionuno);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload(); 
                $('#modalFormValidacionuno').modal("hide");
                formViaticoAprobacionuno.reset();
                //swal("Viáticos", objData.msg, "success");
                swal({
                    title: "Viáticos",
                    text: objData.msg,
                    type: "success"
                }, function () {
                   location.reload(); // Recarga la página actual
        setTimeout(() => {
            window.history.back(); // Luego regresa a la anterior
        }, 500); // Pequeño retraso para asegurar que cargue primero
                });


            } else {
                swal("Error", objData.msg, "error");
            }
        }
        divLoading.style.display = "none";
        return false;
    }
}



function openModalValidatejefeSuperior(idviatico,codigoSolicitud) {
    const modal = document.getElementById('modalFormValidacionjefaturaSuperior');
   //document.querySelector("#formViaticoAprobacionJefaturaSuperior").reset();
    document.querySelector('#idviaticoap').value = idviatico;
    // document.querySelector('#correo_solicitante_aprob_final').value = userData.email_usuario;
    // consoler.log(userData);
    
                  const inputCodigo = modal.querySelector('#codigo_solicitud');
if (inputCodigo) inputCodigo.value = codigoSolicitud || '';

     const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante_aprob_final').value = emailSolicitante; // Aquí asignamos el correo
    //document.querySelector('#email_jefe_superior').value =userData.email_jefe_superior;
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Enviar decisión";
     
    document.querySelector('#titleModalC').innerHTML = "Gestionar Solicitud de Viáticos";
    $('#modalFormValidacionjefaturaSuperior').modal('show');

}


//IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE SUPERIOR
let formViaticoAprobacionJefaturaSuperior = document.querySelector("#formViaticoAprobacionJefaturaSuperior");
formViaticoAprobacionJefaturaSuperior.onsubmit = function (e) {
    e.preventDefault();
    let strEstadoap = document.querySelector('#listStatusap').value;
    let strDescripcionap = document.getElementById('txtComentariosap').value.trim();


    if (strEstadoap == '0' || !strDescripcionap) {
        swal("Atención", "Todos los campos son obligatorios.", "error");
        return false;
    }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/Viaticosgenerales/respuestaPorJefaturaSuperior';

    let formData = new FormData(formViaticoAprobacionJefaturaSuperior);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload();
                $('#modalFormValidacionjefaturaSuperior').modal("hide");
                formViaticoAprobacionJefaturaSuperior.reset();
                //swal("Viáticos", objData.msg, "success");
                swal({
                    title: "Viáticos",
                    text: objData.msg,
                    type: "success"
                }, function () {
                    //window.location.href = base_url + '/Viaticosgenerales';
                                  location.reload(); // Recarga la página actual
        // setTimeout(() => {
        //     window.history.back(); // Luego regresa a la anterior
        // }, 500); // Pequeño retraso para asegurar que cargue primero
                });


            } else {
                swal("Error", objData.msg, "error");
            }
        }
        divLoading.style.display = "none";
        return false;
    }
}


function openModalValidateCompras(idviatico,codigoSolicitud) {
  const modal = document.getElementById('modalFormValidacionCompras');
   //document.querySelector("#formViaticoAprobacionJefaturaSuperior").reset();
    document.querySelector('#idviatico_comp').value = idviatico;
        // document.querySelector('#codigo_solicitud').value = codigoSolicitud;
    // document.querySelector('#correo_solicitante_comp').value = userData.email_usuario;
    //document.querySelector('#email_jefe_superior').value =userData.email_jefe_superior;

             const inputCodigo = modal.querySelector('#codigo_solicitud');
if (inputCodigo) inputCodigo.value = codigoSolicitud || '';

         const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante_comp').value = emailSolicitante; // Aquí asignamos el correo
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Enviar decisión";
     
    document.querySelector('#titleModalCompras').innerHTML = "Finalizar Solicitud";
    $('#modalFormValidacionCompras').modal('show');

}



//IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE SUPERIOR
let formViaticoAprobacionCompras = document.querySelector("#formViaticoAprobacionCompras");
formViaticoAprobacionCompras.onsubmit = function (e) {
  e.preventDefault();
  let strEstadoap = document.querySelector('#listStatus_comp').value;
  let strDescripcionap = document.getElementById('txtComentarios_comp').value.trim();

  if (strEstadoap == '0') {
    swal("Atención", "Todos los campos son obligatorios.", "error");
    return false;
  }

  // ⬇️ Validación extra: si es Finalizar (10), exige archivo
  if (strEstadoap === '10') {
    const fileInput = document.getElementById('comprobante_pago');
    if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
      swal("Atención", "Debes adjuntar el comprobante de pago para finalizar.", "error");
      fileInput?.focus();
      return false;
    }
  }

  divLoading.style.display = "flex";
  let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
  let ajaxUrl = base_url + '/Viaticosgenerales/respuestaPorCompras';

  let formData = new FormData(formViaticoAprobacionCompras);
  request.open("POST", ajaxUrl, true);
  request.send(formData);
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      let objData = JSON.parse(request.responseText);
      if (objData.status) {
        $('#modalFormValidacionCompras').modal("hide");
        formViaticoAprobacionCompras.reset();
        swal({ title: "Viáticos", text: objData.msg, type: "success" }, function () {
          location.reload();
        });
      } else {
        swal("Error", objData.msg, "error");
      }
    }
    divLoading.style.display = "none";
    return false;
  }
}











document.addEventListener("DOMContentLoaded", function () {


    fntCentrosCos();

  const formDevolucion = document.getElementById("formDevolucion");

  if (formDevolucion) {
    formDevolucion.addEventListener("submit", function (e) {
      e.preventDefault();

      const formData = new FormData(this);
      formData.append("accion", "devolucion");

      // ✅ Validar que se haya adjuntado un comprobante
      const fileInput = this.querySelector('input[name="comprobante"]');
      const file = fileInput?.files[0];

      if (!file) {
        swal("Advertencia", "Por favor adjunta un comprobante (PDF o imagen).", "warning");
        return;
      }

      let ajaxUrl = base_url + '/conciliaciones/gestionDevolucionSolicitante';

      // Mostrar loading falso con swal clásico
      divLoading.style.display = "flex";

      fetch(ajaxUrl, {
        method: "POST",
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          // $('#modalGestionConciliacion').modal("hide");
          divLoading.style.display = "none";

          swal({
            title: "Conciliación",
            text: data.msg,
            type: "success"
          }, function () {
            location.reload();
          });
        })
        .catch(err => {
          divLoading.style.display = "none";
          console.error(err);
        });
    });
  }





const btnActualizarCC = document.getElementById("btnActualizarCC");
if (btnActualizarCC) {
  btnActualizarCC.addEventListener("click", function () {
    const $cc   = $('#listCentrosCosto');
    const $dir  = $('#listDirecciones');

    const idviatico     = document.getElementById("idviaticodos").value;
    const selectedCC    = $cc.val();
    const selectedDir   = $dir.val();

    // Textos “bonitos”
    const areaText      = $cc.find('option:selected').text().trim();        // ej. "300 - Área X"
    const direccionText = $dir.find('option:selected').text().trim();       // ej. "10 - Dirección Y"

    if (!selectedCC || selectedCC === "0") {
      swal("Advertencia", "Debes seleccionar un centro de costo.", "warning");
      return;
    }
    if (!selectedDir || selectedDir === "") {
      swal("Advertencia", "Debes seleccionar una dirección.", "warning");
      return;
    }

    const ajaxUrl  = base_url + '/viaticosgenerales/updateCentroViatico';
    const formData = new FormData();
    formData.append("idviatico", idviatico);
    formData.append("centroCostoId", selectedCC);
    formData.append("direccionId", selectedDir);
    // opcional: manda textos
    formData.append("areaText", areaText);
    formData.append("direccionText", direccionText);

    if (typeof divLoading !== 'undefined' && divLoading) divLoading.style.display = "flex";

    fetch(ajaxUrl, { method: "POST", body: formData })
      .then(res => res.json())
      .then(data => {
        if (typeof divLoading !== 'undefined' && divLoading) divLoading.style.display = "none";

        if (data.status) {
          swal("Éxito", data.msg, "success");

          // Actualiza el hidden con el nuevo CC
          document.getElementById("centroCostoSeleccionado").value = selectedCC;

          // Si usas otro hidden para dirección, actualízalo también
          const dirHidden = document.getElementById("direccionescentroCostoSeleccionado");
          if (dirHidden) dirHidden.value = selectedDir;

          // Actualiza inputs visibles (si existen)
          const ccAreaInput = document.getElementById('cc_area');
          const ccDirInput  = document.getElementById('cc_direccion');
          if (ccAreaInput) ccAreaInput.value = areaText;
          if (ccDirInput)  ccDirInput.value  = direccionText;

          // (Opcional) refresca selectpicker por si quieres mostrar seleccionado
          $cc.selectpicker('val', selectedCC);
          $dir.selectpicker('val', selectedDir);
        } else {
          swal("Error", data.msg || "No se pudo actualizar.", "error");
        }
      })
      .catch(err => {
        if (typeof divLoading !== 'undefined' && divLoading) divLoading.style.display = "none";
        console.error(err);
        swal("Error", "No se pudo actualizar el centro de costo/dirección.", "error");
      });
  });
}




});




function fntCentrosCos() {
  const $cc = $('#listCentrosCosto');
  if (!$cc.length) return;

  const ajaxUrl = base_url + '/Ccostos/getSelectCentrosCostoDirecciones/';
  const request = (window.XMLHttpRequest)
      ? new XMLHttpRequest()
      : new ActiveXObject('Microsoft.XMLHTTP');

  request.open("GET", ajaxUrl, true);
  request.send();
  request.onreadystatechange = function () {
    if (request.readyState === 4 && request.status === 200) {

      $cc.html(request.responseText);
      $cc.selectpicker('destroy').selectpicker();
      const selectedValue = $('#centroCostoSeleccionado').val();
      if (selectedValue) {
        $cc.selectpicker('val', selectedValue);
        $('#ccSeleccionado').val(selectedValue);

        cargarAreasPorCC(selectedValue);
      } else {
        const firstVal = $('#listCentrosCosto option:first').val();
 
        if (firstVal) {
          $cc.selectpicker('val', firstVal);
          $('#ccSeleccionado').val(firstVal);
          cargarAreasPorCC(firstVal);
        }
      }

      $cc.on('changed.bs.select', function (e, clickedIndex, isSelected, previousValue) {
        const nuevoCC = $(this).val();
        $('#ccSeleccionado').val(nuevoCC); 
        cargarAreasPorCC(nuevoCC);  
      });

      $cc.on('change', function () {
        const nuevoCC = $(this).val();
        $('#ccSeleccionado').val(nuevoCC);
        cargarAreasPorCC(nuevoCC);
      });
    }
  };
}


function cargarAreasPorCC(id_cc, opts = {}) {
  const forzarPrimera = !!opts.forzarPrimera;
  const $dir = $('#listDirecciones');
  if (!$dir.length) return;

  $dir.html('<option value="">Cargando...</option>');
  $dir.selectpicker('destroy').selectpicker();

  const ajaxUrl = base_url + '/Ccostos/getSelectAreasByCCDirecciones';
  const formData = new FormData();
  formData.append('id_cc', id_cc);

  fetch(ajaxUrl, { method: 'POST', body: formData })
    .then(r => r.text())
    .then(htmlOptions => {
      $dir.html(htmlOptions);

      $dir.selectpicker('destroy').selectpicker();

      const dirGuardada = $('#direccionescentroCostoSeleccionado').val();
      if (!forzarPrimera && dirGuardada && $dir.find(`option[value="${dirGuardada}"]`).length) {
        $dir.selectpicker('val', dirGuardada).trigger('changed.bs.select');
        return;
      }

      let firstVal = $dir.find('option[value!=""]:first').val()
                  || $dir.find('option:first').val()
                  || '';

      if (firstVal !== undefined && firstVal !== null) {
        $dir.selectpicker('val', firstVal).trigger('changed.bs.select');
      } else {
        $dir.selectpicker('val', '').trigger('changed.bs.select');
      }
    })
    .catch(() => {
      $dir.html('<option value="">Sin resultados</option>');
      $dir.selectpicker('destroy').selectpicker();
    });
}


$('#listCentrosCosto').on('changed.bs.select', function () {
  const nuevoCC = $(this).val();
  $('#ccSeleccionado').val(nuevoCC);
  cargarAreasPorCC(nuevoCC, { forzarPrimera: true });
});

$('#listCentrosCosto').on('change', function () {
  const nuevoCC = $(this).val();
  $('#ccSeleccionado').val(nuevoCC);
  cargarAreasPorCC(nuevoCC, { forzarPrimera: true });
});


