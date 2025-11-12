let divLoading = document.querySelector("#divLoading");
function openModal(idviatico, emailSol,codigoSolicitud) {

  const modal = document.getElementById('modalFormValidacionuno');

   console.log(userData.email_jefe_superior);

     const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      // document.querySelector('#codigo_solicitud').value = codigoSolicitud;
         const inputCodigo = modal.querySelector('#codigo_solicitud');
if (inputCodigo) inputCodigo.value = codigoSolicitud || '';

      document.querySelector('#correo_solicitante').value = emailSol; // Aquí asignamos el correo
    //document.querySelector("#formViaticoAprobacionuno").reset();
    document.querySelector('#idviatico').value = idviatico;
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
    
    let ajaxUrl = base_url + '/vueloshoteles/respuestaPorJefatura';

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



function openModalValidatejefeSuperior(idviatico,emailSol,codigoSolicitud) {
  const modal = document.getElementById('modalFormValidacionjefaturaSuperior');
   //document.querySelector("#formViaticoAprobacionJefaturaSuperior").reset();
    document.querySelector('#idviaticoap').value = idviatico;
    // document.querySelector('#correo_solicitante_aprob_final').value = userData.email_usuario;
    // consoler.log(userData);

     const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante_aprob_final').value = emailSol; // Aquí asignamos el correo
    //document.querySelector('#email_jefe_superior').value =userData.email_jefe_superior;
//  document.querySelector('#codigo_solicitud').value = codigoSolicitud;

   const inputCodigo = modal.querySelector('#codigo_solicitud');
if (inputCodigo) inputCodigo.value = codigoSolicitud || '';
    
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
    let ajaxUrl = base_url + '/vueloshoteles/respuestaPorJefaturaSuperior';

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


function openModalValidateCompras(idviatico) {
   //document.querySelector("#formViaticoAprobacionJefaturaSuperior").reset();
    document.querySelector('#idviatico_comp').value = idviatico;
    // document.querySelector('#correo_solicitante_comp').value = userData.email_usuario;
    //document.querySelector('#email_jefe_superior').value =userData.email_jefe_superior;


    

         const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante_comp').value = emailSolicitante; // Aquí asignamos el correo
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Enviar decisión";
     
    document.querySelector('#titleModalCompras').innerHTML = "Finalizar Solicitud";
    $('#modalFormValidacionCompras').modal('show');

}



function openModalValidateComprasv2(idviatico, emailSolicitante, codigoSolicitud) {
  const modal = document.getElementById('modalFormValidacionVuelosCompras');

  // Selecciona los inputs DENTRO del modal (evita agarrar los <span> externos)
  const inputId = modal.querySelector('#idviatico_comp');
  const inputEmail = modal.querySelector('#email_solicitante');
  const inputCodigo = modal.querySelector('#codigo_solicitud');

  if (inputId)     inputId.value = idviatico || '';
  if (inputEmail)  inputEmail.value = emailSolicitante || '';
  if (inputCodigo) inputCodigo.value = codigoSolicitud || '';

  // UI del modal
  modal.querySelector('.modal-header')?.classList.replace("headerUpdate", "headerRegister");
  modal.querySelector('#btnActionForm')?.classList.replace("btn-info", "btn-primary");
  const btnText = modal.querySelector('#btnText'); if (btnText) btnText.textContent = "Enviar decisión";
  const title = modal.querySelector('#titleModalCompras'); if (title) title.textContent = "Finalizar Solicitud";

  $('#modalFormValidacionVuelosCompras').modal('show');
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
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/vueloshoteles/respuestaPorCompras';

    let formData = new FormData(formViaticoAprobacionCompras);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload();
                $('#modalFormValidacionCompras').modal("hide");
                formViaticoAprobacionCompras.reset();
                //swal("Viáticos", objData.msg, "success");
                swal({
                    title: "Viáticos",
                    text: objData.msg,
                    type: "success"
                }, function () {
                    //window.location.href = base_url + '/Viaticosgenerales';
                    location.reload(); // Recarga la página actual
                });


            } else {
                swal("Error", objData.msg, "error");
            }
        }
        divLoading.style.display = "none";
        return false;
    }
}




//IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE SUPERIOR
let formViaticoVuelosCompras = document.querySelector("#formViaticoVuelosCompras");
formViaticoVuelosCompras.onsubmit = function (e) {
    e.preventDefault();
    let strEstadoap = document.querySelector('#listStatus_comp').value;
     document.querySelector('#correo_solicitante_comp').value;
          document.querySelector('#codigo_solicitud').value;
                document.querySelector('#idviatico_comp').value;
          
    let strDescripcionap = document.getElementById('txtComentarios_comp').value.trim();

 
    if (strEstadoap == '0') {
        swal("Atención", "Todos los campos son obligatorios.", "error");
        return false;
    }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/vueloshoteles/respuestaPorComprasVuelos';

    let formData = new FormData(formViaticoVuelosCompras);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload();
                $('#modalFormValidacionVuelosCompras').modal("hide");
                formViaticoVuelosCompras.reset();
                //swal("Viáticos", objData.msg, "success");
                swal({
                    title: "Viáticos",
                    text: objData.msg,
                    type: "success"
                }, function () {
                    //window.location.href = base_url + '/Viaticosgenerales';
                    location.reload(); // Recarga la página actual
                });


            } else {
                swal("Error", objData.msg, "error");
            }
        }
        divLoading.style.display = "none";
        return false;
    }
}



    document.querySelectorAll('[data-file-target]').forEach(btn => {
      btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.fileTarget);
        if (input) input.click();
      });
    });

        // Mostrar preview temporal de archivos seleccionados
// Muestra vista previa de un archivo (PDF o imagen)
function mostrarPreview(inputId, previewId) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  preview.innerHTML = '';
  if (input.files && input.files[0]) {
    const file = input.files[0];
    const url = URL.createObjectURL(file);
    if (file.type.startsWith('image/')) {
      const img = document.createElement('img');
      img.src = url;
      img.style.maxWidth = '150px';
      img.style.marginTop = '0.5rem';
      preview.appendChild(img);
    } else if (file.type === 'application/pdf') {
      const a = document.createElement('a');
      a.href = url;
      a.target = '_blank';
      a.textContent = `Ver PDF: ${file.name}`;
      a.style.display = 'block';
        a.style.color = '#0136ff';
      a.style.marginTop = '0.5rem';
      a.style.textDecoration = 'underline';
      preview.appendChild(a);
    } else {
      const span = document.createElement('span');
      span.textContent = `Archivo: ${file.name}`;
      preview.appendChild(span);
    }
  }
}

function guardarComprobanteVuelo(tramoId, index, idviatico, emailsolicitante) {
  const comentario = document.getElementById(`comentario_vuelo_${index}`).value;
  const fileInput = document.getElementById(`comprobante_vuelo_${index}`);
    const folio = document.getElementById(`folio_vuelo_${index}`).value;
  const file = fileInput.files[0];
  const formData = new FormData();
  formData.append('tramo_id', tramoId);
  formData.append('comentario', comentario);
   formData.append('folio', folio);
      formData.append('idviatico', idviatico);
      formData.append('emailsolicitante', emailsolicitante);
  if (file) formData.append('comprobante', file);
    // Mostrar loading
  divLoading.style.display = "flex";
      let ajaxUrl = base_url + '/vueloshoteles/setComprobanteVuelo';
  fetch(ajaxUrl, {
    method: 'POST', body: formData
  }).then(res => res.json()).then(data => {
    // alert(data.status ? 'Vuelo guardado' : 'Error: ' + data.msg);
  // Ocultar loading
      divLoading.style.display = "none";
    //   swal("OK", data.msg ,"success");
swal({
  title: "¡Éxito!",
  text: data.msg,
  type: "success",
  timer: 2000, // 2 segundos
  showConfirmButton: false
});

setTimeout(function () {
  location.reload();
}, 2000);
  });
}

function guardarHotel(tramoId, index, idviatico, emailsolicitante) {
  const comentario = document.getElementById(`comentario_hotel_${index}`).value;
  const folio = document.getElementById(`folio_hotel_${index}`).value;
  const fileInput = document.getElementById(`comprobante_hotel_${index}`);



  const file = fileInput.files[0];
  const formData = new FormData();
  formData.append('tramo_id', tramoId);
  formData.append('comentario', comentario);
  formData.append('folio', folio);
        formData.append('idviatico', idviatico);
      formData.append('emailsolicitante', emailsolicitante);

      if (!folio || !file) {
    swal({
      title: "Campos requeridos",
      text: "Debes ingresar el folio y adjuntar el comprobante.",
      type: "warning",
      confirmButtonText: "Aceptar"
    });
    return;
  }



  if (file) formData.append('comprobante', file);
    // Mostrar loading
  divLoading.style.display = "flex";
     let ajaxUrl = base_url + '/vueloshoteles/setComprobanteHotel';
  fetch(ajaxUrl, {
    method: 'POST', body: formData
  }).then(res => res.json()).then(data => {
    // alert(data.status ? 'Hotel guardado' : 'Error: ' + data.msg);
    divLoading.style.display = "none";
    swal({
  title: "¡Éxito!",
  text: data.msg,
  type: "success",
  timer: 2000, // 2 segundos
  showConfirmButton: false
});

setTimeout(function () {
  location.reload();
}, 2000);
  });
}




document.querySelectorAll('.input-xml-hotel').forEach(input => {
  input.addEventListener('change', function () {
    const hotelId = this.dataset.hotelId;
    const file = this.files[0];
    if (!file || !file.name.endsWith('.xml')) return;

    const formData = new FormData();
    formData.append('xmlFile', file);
    formData.append('hotel_id', hotelId);

     let ajaxUrl = base_url + '/vueloshoteles/procesarXMLHotelNuevo';

    fetch( ajaxUrl, {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      const infoDiv = document.getElementById('xmlInfo_' + hotelId);
       const totalComprobadoInput = document.getElementById('totalComprobado');
if (data.success) {

          const totalXML = parseFloat(data.total.replace(/,/g, '')) || 0;
    const totalActual = parseFloat(totalComprobadoInput.value) || 0;
    const nuevoTotal = totalActual + totalXML;

    totalComprobadoInput.value = nuevoTotal.toFixed(2);
   

console.log(data.total);

  infoDiv.innerHTML = `
    <div class="card border-success bg-white shadow-sm">
      <div class="card-body p-2">
        <h6 class="text-success mb-2">
          <i class="fa fa-check-circle me-1"></i> Datos extraídos del XML
        </h6>
        <ul class="mb-0 small">
 
 
       
      

           <li><strong>Proveedor:</strong> ${data.proveedor}</li>
            <li><strong>RFC:</strong> ${data.rfc_proveedor}</li>
                       <li><strong>Concepto:</strong> ${data.descripcion}</li>
                     <li><strong>Subtotal:</strong> $${data.subtotal}</li>
             <li><strong>Iva:</strong> ${data.iva}</li>
                      <li><strong>Total:</strong> $${data.total}</li>
              <li><strong>UUID:</strong> ${data.uuid}</li>
               <li><strong>Folio Factrura:</strong> ${data.folio_factura}</li>
                   <li><strong>Fecha:</strong> ${data.fecha_comprobante}</li>
                     <li><strong>Tipo Relación:</strong> ${data.tiporelacion}</li>
                      <li><strong>Cfdi relacionado:</strong> ${data.cfdirelacionado}</li>
        </ul>
      </div>
    </div>
  `;
} else {

            swal({
            type: "warning",
            title: "Factura no válidaaa",
            text: data.message || "Ocurrió un error al validar la factura.",
            confirmButtonText: "Aceptar"
          });



  // infoDiv.innerHTML = `
  //   <div class="card border-danger bg-white shadow-sm">
  //     <div class="card-body p-2">
  //       <h6 class="text-danger mb-2">
  //         <i class="fa fa-times-circle me-1"></i> Error al analizar XML
  //       </h6>
  //       <p class="mb-0 small text-danger">${data.message}</p>
  //     </div>
  //   </div>
  // `;
}

    })
    .catch(err => {
      console.error(err);
      document.getElementById('xmlInfo_' + hotelId).innerHTML = `<span class="text-danger">Error al procesar XML</span>`;
    });
  });
});



function guardarXMLHotel(tramoId, index, idViatico) {
  const fileInputXml = document.getElementById(`comprobante_xml_${index}`);
  const fileInputPdf = document.getElementById(`comprobante_pdf_${index}`);
  const totalComprobado = document.getElementById(`totalComprobadoHotel_${index}`);
  const fileXml = fileInputXml.files[0];
  const filePdf = fileInputPdf.files[0];

  // 🔴 Validación obligatoria de ambos archivos
  if (!fileXml || !filePdf) {
    swal("Error", "Debe adjuntar tanto el archivo XML como el PDF.", "error");
    return;
  }

  // Extraer datos desde el HTML (donde se mostraron los datos analizados)
  const infoDiv = document.getElementById(`xmlInfo_${index}`);

const lis = infoDiv.querySelectorAll("li");

const proveedor = lis[0]?.childNodes[1]?.textContent.trim() || "";
const rfc = lis[1]?.childNodes[1]?.textContent.trim() || "";
const concepto = lis[2]?.childNodes[1]?.textContent.trim() || "";
const subtotal = (lis[3]?.childNodes[1]?.textContent.trim().replace("$", "").replace(/,/g, "")) || "0";
const iva = (lis[4]?.childNodes[1]?.textContent.trim().replace("$", "").replace(/,/g, "")) || "0";
const total = parseFloat(lis[5]?.childNodes[1]?.textContent.trim().replace("$", "").replace(/,/g, "")) || 0;
const uuid = lis[6]?.childNodes[1]?.textContent.trim() || "";
const folio = lis[7]?.childNodes[1]?.textContent.trim() || "";
const fecha = lis[8]?.childNodes[1]?.textContent.trim() || "";
const tiporelacion = lis[9]?.childNodes[1]?.textContent.trim() || "";
const cfdirelacionado = lis[10]?.childNodes[1]?.textContent.trim() || "";





    // const totalComprobado = document.getElementById("totalComprobado").value;
  // const idViatico = document.getElementById("idviatico").value;

    // Calcular la suma total
      const totalComprobadoManual = parseFloat(totalComprobado.value) || 0;
  const totalFinal = total + totalComprobadoManual;

  // FormData
  const formData = new FormData();
  formData.append("xml", fileXml);
  if (filePdf) formData.append("pdf", filePdf);
  formData.append("tramo_id", tramoId);
  formData.append("totalComprobado", tramoId);
      formData.append("proveedor", proveedor);
      formData.append("rfc", rfc);
      formData.append("concepto", concepto);
    formData.append("subtotal", subtotal);
      formData.append("iva", iva);
  formData.append("total", total);
  formData.append("uuid", uuid);
    formData.append("folio", folio);
  formData.append("fecha", fecha);
    formData.append("tiporelacion", tiporelacion);
    formData.append("cfdirelacionado", cfdirelacionado);
  

  formData.append("idviatico", idViatico);
     formData.append("totalComprobado", totalFinal.toFixed(2));
  

  // Enviar por fetch
  divLoading.style.display = "flex";

  fetch(base_url + "/vueloshoteles/setFacturasHotel", {
    method: "POST",
    body: formData
  })
    .then((res) => res.json())
    .then((data) => {
      divLoading.style.display = "none";

      swal({
        title: "¡Éxito!",
        text: data.msg,
        type: "success",
        timer: 2000,
        showConfirmButton: false
      });

      setTimeout(() => location.reload(), 2000);
    });
}









document.querySelectorAll('.input-xml-vuelo').forEach(input => {
  input.addEventListener('change', function () {
    const vueloId = this.dataset.vueloId;
    console.log(vueloId);
    const file = this.files[0];
    if (!file || !file.name.endsWith('.xml')) return;

    const formData = new FormData();
    formData.append('xmlFile', file);
    formData.append('hotel_id', vueloId);

     let ajaxUrl = base_url + '/vueloshoteles/procesarXMLVuelo';

    fetch( ajaxUrl, {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      const infoDivVuelo = document.getElementById('xmlInfoVuelo_' + vueloId);
       const totalComprobadoInput = document.getElementById('totalComprobado');
if (data.success) {

          const totalXML = parseFloat(data.total.replace(/,/g, '')) || 0;
    const totalActual = parseFloat(totalComprobadoInput.value) || 0;
    const nuevoTotal = totalActual + totalXML;

    totalComprobadoInput.value = nuevoTotal.toFixed(2);
   

console.log(data.total);

  infoDivVuelo.innerHTML = `
    <div class="card border-success bg-white shadow-sm">
      <div class="card-body p-2">
        <h6 class="text-success mb-2">
          <i class="fa fa-check-circle me-1"></i> Datos extraídos del XML
        </h6>
        <ul class="mb-0 small">
          <li><strong>Total:</strong> $${data.total}</li>
          <li><strong>Subtotal:</strong> $${data.subtotal}</li>
          <li><strong>RFC Emisor:</strong> ${data.rfc_proveedor}</li>
          <li><strong>Fecha:</strong> ${data.fecha_comprobante}</li>
        </ul>
      </div>
    </div>
  `;
} else {
  infoDivVuelo.innerHTML = `
    <div class="card border-danger bg-white shadow-sm">
      <div class="card-body p-2">
        <h6 class="text-danger mb-2">
          <i class="fa fa-times-circle me-1"></i> Error al analizar XML
        </h6>
        <p class="mb-0 small text-danger">${data.message}</p>
      </div>
    </div>
  `;
}

    })
    .catch(err => {
      console.error(err);
      document.getElementById('xmlInfoVuelo_' + vueloId).innerHTML = `<span class="text-danger">Error al procesar XML</span>`;
    });
  });
});


function guardarXMLVuelo(tramoId, index, idViatico) {
  const fileInputXml = document.getElementById(`comprobante_xml_${index}`);
  const fileInputPdf = document.getElementById(`comprobante_pdf_${index}`);
  const totalComprobado = document.getElementById(`totalComprobadoVuelo_${index}`);
  const fileXml = fileInputXml.files[0];
  const filePdf = fileInputPdf.files[0];

  if (!fileXml) {
    swal("Error", "Debe adjuntar un archivo XML", "error");
    return;
  }

  // Extraer datos desde el HTML (donde se mostraron los datos analizados)
  const infoDiv = document.getElementById(`xmlInfoVuelo_${index}`);
  const lis = infoDiv.querySelectorAll("li");

  // Obtener texto sin símbolos y espacios
  const total = parseFloat(lis[0]?.textContent.split(":")[1]?.trim().replace("$", "").replace(/,/g, "")) || 0;
  const subtotal = lis[1]?.textContent.split(":")[1]?.trim().replace("$", "").replace(/,/g, "") || "0";
  const rfc_emisor = lis[2]?.textContent.split(":")[1]?.trim() || "";
  const fecha = lis[3]?.textContent.split(":")[1]?.trim() || "";

    // const totalComprobado = document.getElementById("totalComprobado").value;
  // const idViatico = document.getElementById("idviatico").value;

    // Calcular la suma total
      const totalComprobadoManual = parseFloat(totalComprobado.value) || 0;
  const totalFinal = total + totalComprobadoManual;

  // FormData
  const formData = new FormData();
  formData.append("xml", fileXml);
  if (filePdf) formData.append("pdf", filePdf);
  formData.append("tramo_id", tramoId);
  formData.append("totalComprobado", totalComprobado);
  formData.append("total", total);
  formData.append("subtotal", subtotal);
  formData.append("rfc_emisor", rfc_emisor);
  formData.append("fecha", fecha);

  formData.append("idviatico", idViatico);
   formData.append("idsolicitud", tramoId);
     formData.append("totalComprobado", totalFinal.toFixed(2));
  

  // Enviar por fetch
  divLoading.style.display = "flex";

  fetch(base_url + "/vueloshoteles/setFacturasVuelo", {
    method: "POST",
    body: formData
  })
    .then((res) => res.json())
    .then((data) => {
      divLoading.style.display = "none";

      swal({
        title: "¡Éxito!",
        text: data.msg,
        type: "success",
        timer: 2000,
        showConfirmButton: false
      });

      setTimeout(() => location.reload(), 2000);
    });
}








function descargarZipAmbos(idviatico, folio) {


        let ajaxUrl = base_url + '/vueloshoteles/downloadZipAmbos';
        divLoading.style.display = "flex";

    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { idviatico: idviatico },
        xhrFields: {
            responseType: 'blob' // para recibir binarios (ZIP)
        },
        success: function(response, status, xhr) {
            const blob = new Blob([response], { type: 'application/zip' });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'documentos_folio_' + folio + '.zip';
            link.click();
            divLoading.style.display = "none";
        },
        error: function(xhr, status, error) {
            console.error('Error al descargar ZIP:', error);
            divLoading.style.display = "none";
        }
    });
}

function descargarZipVuelo(idviatico, folio) {


        let ajaxUrl = base_url + '/vueloshoteles/downloadZipVuelo';
        divLoading.style.display = "flex";

    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { idviatico: idviatico },
        xhrFields: {
            responseType: 'blob' // para recibir binarios (ZIP)
        },
        success: function(response, status, xhr) {
            const blob = new Blob([response], { type: 'application/zip' });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'documentos_folio_' + folio + '.zip';
            link.click();
            divLoading.style.display = "none";
        },
        error: function(xhr, status, error) {
            console.error('Error al descargar ZIP:', error);
            divLoading.style.display = "none";
        }
    });
}

function descargarZipHotel(idviatico, folio) {


        let ajaxUrl = base_url + '/vueloshoteles/downloadZipHotel';
        divLoading.style.display = "flex";

    $.ajax({
        url: ajaxUrl,
        method: 'POST',
        data: { idviatico: idviatico },
        xhrFields: {
            responseType: 'blob' // para recibir binarios (ZIP)
        },
        success: function(response, status, xhr) {
            const blob = new Blob([response], { type: 'application/zip' });
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(blob);
            link.download = 'documentos_folio_' + folio + '.zip';
            link.click();
            divLoading.style.display = "none";
        },
        error: function(xhr, status, error) {
            console.error('Error al descargar ZIP:', error);
            divLoading.style.display = "none";
        }
    });
}






// function gestionCompras(valor) {
//     const divDocumentos = document.getElementById('divDocumentos');
//     const inputDocumentos = document.getElementById('documentos');

//     if (valor == '5') {
//         divDocumentos.style.display = 'block';
//         inputDocumentos.disabled = false;
//     } else {
//         divDocumentos.style.display = 'none';
//         inputDocumentos.disabled = true;
//         inputDocumentos.value = ""; //
//     }
// }





/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////NUEVOS REQUERIMEINTOS COMPAS///////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////////////////////////////////////////////////////////////////






let contador = 0;



function agregarFila(index) {
  const tabla = document.querySelector(`#tablaFacturas${index}`);
  const tbody = tabla.querySelector("tbody");
  const filas = tbody.querySelectorAll("tr");

  // Validar que la última fila tenga XML y PDF
  if (filas.length > 0) {
    const ultimaFila = filas[filas.length - 1];
    const xmlInput = ultimaFila.querySelector('.xml');
    const pdfInput = ultimaFila.querySelector('.pdf');

    if (!xmlInput.files.length || !pdfInput.files.length) {
      // ❌ XML o PDF vacío
      swal({
        type: 'warning',
        title: 'Archivo requerido',
        text: 'Para agregar una nueva fila, primero adjunta el XML y PDF en la fila actual.',
      });
      return;
    }
  }

  // ✅ Si pasa la validación, se agrega la nueva fila
  contador++;
  const fila = document.createElement("tr");
  fila.setAttribute("data-id", contador);
  fila.innerHTML = `
    <td>${contador}</td>
    <td><input type="file" class="form-control form-control-sm input-xml xml" accept=".xml"></td>
    <td><input type="file" class="form-control form-control-sm pdf" accept=".pdf"></td>
    <td><input type="text" class="form-control form-control-sm descripcion" readonly>

    <input type="hidden" class="form-control form-control-sm fecha_comprobante" readonly>
    <input type="hidden" class="form-control form-control-sm folio_factura" readonly>
    <input type="hidden" class="form-control form-control-sm proveedor" readonly>
       <input type="hidden" class="form-control form-control-sm rfc_proveedor" readonly>
          <input type="hidden" class="form-control form-control-sm uuid" readonly>
             <input type="hidden" class="form-control form-control-sm tiporelacion" readonly>
             <input type="hidden" class="form-control form-control-sm cfdirelacionado" readonly>
    
    </td>
    <td><input type="text" class="form-control form-control-sm subtotal" readonly></td>
    <td><input type="text" class="form-control form-control-sm iva" readonly></td>
    <td><input type="text" class="form-control form-control-sm total" readonly></td>
    <td>
      <button class="btn btn-sm btn-danger" onclick="eliminarFila(this)">
        <i class="fa fa-trash"></i>
      </button>
    </td>
  `;
  tbody.appendChild(fila);

  // Eventos para actualizar objeto cuando seleccionan archivos
  const inputXml = fila.querySelector(".xml");
  const inputPdf = fila.querySelector(".pdf");

  inputXml.addEventListener("change", () => {
    actualizarObjetos(tabla);
  });

  inputPdf.addEventListener("change", () => {
    actualizarObjetos(tabla);
  });
}



function eliminarFila(btn) {
  const fila = btn.closest("tr");
  const tabla = fila.closest("table");
  fila.remove();
  calcularTotalesPorTabla(tabla);
  actualizarObjetos(tabla); // ✅ Se actualiza tras cada XML exitoso
}

// Manejo dinámico de XML en cualquier tabla
document.addEventListener("change", function (e) {
  if (e.target.classList.contains("input-xml")) {
    const input = e.target;
    const fila = input.closest("tr");
    const tabla = input.closest("table");
    const hotelId = fila.dataset.id;
    const file = input.files[0];

    if (!file || !file.name.endsWith(".xml")) return;

    // Verificar duplicado en TODAS las tablas
    // const archivoYaExiste = Array.from(document.querySelectorAll(".input-xml")).some(otherInput => {
    //   if (otherInput === input) return false;
    //   const otherFile = otherInput.files?.[0];
    //   return otherFile && otherFile.name === file.name;
    // });

        const archivoYaExiste = Array.from(tabla.querySelectorAll(".input-xml")).some(otherInput => {
      if (otherInput === input) return false;
      const otherFile = otherInput.files?.[0];
      return otherFile && otherFile.name === file.name;
    });

    if (archivoYaExiste) {
      swal({
        type: "warning",
        title: "Archivo duplicado",
        text: "Este archivo XML ya fue adjuntado en otra fila.",
        confirmButtonText: "Aceptar"
      });
      input.value = "";
      return;
    }

    // Procesar archivo XML
    const formData = new FormData();
    formData.append("xmlFile", file);
    formData.append("hotel_id", hotelId);

    fetch(base_url + "/vueloshoteles/procesarXMLHotel", {
      method: "POST",
      body: formData,
    })
      .then((res) => res.json())
      .then((data) => {
        if (data.success) {
          const descripcion = fila.querySelector(".descripcion");
          const totalInput = fila.querySelector(".total");
          const subtotalInput = fila.querySelector(".subtotal");
          const ivaInput = fila.querySelector(".iva");


           const fecha_comprobanteInput = fila.querySelector(".fecha_comprobante");
            const folio_facturaInput = fila.querySelector(".folio_factura");
             const proveedorInput = fila.querySelector(".proveedor");
              const rfc_proveedorInput = fila.querySelector(".rfc_proveedor");
               const uuidInput = fila.querySelector(".uuid");
                   const tiporelacion = fila.querySelector(".tiporelacion");
                   const cfdirelacionado = fila.querySelector(".cfdirelacionado");
  
           



          const total = parseFloat(data.total.replace(/,/g, "")) || 0;
          const subtotal = parseFloat(data.subtotal.replace(/,/g, "")) || 0;
          const iva = parseFloat((total - subtotal).toFixed(2));

          descripcion.value = data.descripcion || '';
          totalInput.value = `$${total.toFixed(2)}`;
          subtotalInput.value = `$${subtotal.toFixed(2)}`;
          ivaInput.value = `$${iva.toFixed(2)}`;

           fecha_comprobanteInput.value = data.fecha_comprobante || '';
            folio_facturaInput.value = data.folio_factura || '';
             proveedorInput.value = data.proveedor || '';
              rfc_proveedorInput.value = data.rfc_proveedor || '';
               uuidInput.value = data.uuid || '';
                tiporelacion.value = data.tiporelacion || '';
                cfdirelacionado.value = data.cfdirelacionado || '';

          calcularTotalesPorTabla(tabla);
          actualizarObjetos(tabla); // ✅ Se actualiza tras cada XML exitoso
        } else {
          swal({
            type: "warning",
            title: "Factura no válida",
            text: data.message || "Ocurrió un error al validar la factura.",
            confirmButtonText: "Aceptar"
          });
          input.value = "";
        }
      })
      .catch((err) => {
        console.error("Error procesando XML:", err);
        swal({
          icon: "error",
          title: "Error",
          text: "Error al procesar el archivo XML.",
          confirmButtonText: "Aceptar"
        });
      });
  }
});

document.addEventListener("change", function (e) {
  if (e.target.classList.contains("pdf")) {
    actualizarObjetos(tabla); // ✅ Se actualiza si se cambia un PDF
  }
});


function calcularTotalesPorTabla(tabla) {
  let total = 0, subtotal = 0, iva = 0;

  tabla.querySelectorAll("tbody tr").forEach(row => {
    const t = parseFloat(row.querySelector(".total")?.value.replace('$','')) || 0;
    const s = parseFloat(row.querySelector(".subtotal")?.value.replace('$','')) || 0;
    const i = parseFloat(row.querySelector(".iva")?.value.replace('$','')) || 0;

    total += t;
    subtotal += s;
    iva += i;
  });

  tabla.querySelector(".totalGeneral").textContent = `$${total.toFixed(2)}`;
  tabla.querySelector(".subtotalGeneral").textContent = `$${subtotal.toFixed(2)}`;
  tabla.querySelector(".ivaGeneral").textContent = `$${iva.toFixed(2)}`;

    // Obtener el input sumatoriaTotal
  const sumatoriaTotal = tabla.querySelector("#sumatoriaTotal");
   const inputSumatoria = tabla.querySelector("#totalComprobado");

  if(inputSumatoria){
    // Obtener valor actual del input, parsear a número
    const valorActual = parseFloat(inputSumatoria.value) || 0;
    console.log(total);
    // Sumar el total calculado dinámicamente
    const nuevoValor = valorActual + total;

    // console.log(nuevoValor);
    // Actualizar el input con el nuevo valor, con dos decimales
    sumatoriaTotal.value = nuevoValor.toFixed(2);
  }

  
}




function actualizarObjetos(tabla) {
  const resultados = [];

  if (!tabla) return resultados; // Previene errores si tabla es null

  const tramoid = tabla.querySelector(".tramoid")?.value;
  const filas = tabla.querySelectorAll("tbody tr");

  let subtotal = 0, iva = 0, total = 0;
  const facturas = [];

  filas.forEach(row => {
    const xml = row.querySelector(".xml")?.files?.[0] || null;
    const pdf = row.querySelector(".pdf")?.files?.[0] || null;
    const descripcion = row.querySelector(".descripcion")?.value || '';
    const s = parseFloat(row.querySelector(".subtotal")?.value.replace('$', '')) || 0;
    const i = parseFloat(row.querySelector(".iva")?.value.replace('$', '')) || 0;
    const t = parseFloat(row.querySelector(".total")?.value.replace('$', '')) || 0;

        const fecha_comprobante = row.querySelector(".fecha_comprobante")?.value || '';
            const folio_factura = row.querySelector(".folio_factura")?.value || '';
                const proveedor = row.querySelector(".proveedor")?.value || '';
                    const rfc_proveedor = row.querySelector(".rfc_proveedor")?.value || '';
                        const uuid = row.querySelector(".uuid")?.value || '';
                            const tiporelacion = row.querySelector(".tiporelacion")?.value || '';
                             const cfdirelacionado = row.querySelector(".cfdirelacionado")?.value || '';


    // Solo agrega si hay algún dato real
    if (xml || pdf || descripcion.trim() !== '') {
      subtotal += s;
      iva += i;
      total += t;

      facturas.push({ xml, pdf, descripcion, subtotal: s, iva: i, total: t, fecha_comprobante, folio_factura, proveedor, rfc_proveedor, uuid, tiporelacion, cfdirelacionado });
    }
  });

      const inputSumatoria = tabla.querySelector('tfoot .sumatoriaTotal'); //Total actualizado para actualizar la tabla principal
const tcGlobal = inputSumatoria ? parseFloat(inputSumatoria.value.replace('$', '').replace(',', '')) || 0 : 0;

      const idvitico = tabla.querySelector('tfoot .viaticoid').value; //Total actualizado para actualizar la tabla principal


  // Agrega al resultado solo si hay al menos una factura
  if (facturas.length > 0) {
    resultados.push({
      idvitico,
      tramoid,
      subtotal,
      iva,
      total,
      tcGlobal,
      facturas
    });
  }

  console.log(resultados);
  return resultados;
}




document.querySelectorAll(".guardar-facturas").forEach(boton => {
  boton.addEventListener("click", function () {
    const index = this.dataset.index;
    const tabla = document.querySelector(`#tablaFacturas${index}`);
 const filas = tabla.querySelectorAll("tbody tr");

    // ⚠️ Validar que exista al menos una fila con XML y PDF
    const hayDatosCapturados = Array.from(filas).some(fila => {
      const xml = fila.querySelector('.xml')?.files?.length > 0;
      const pdf = fila.querySelector('.pdf')?.files?.length > 0;
      return xml && pdf;
    });

    if (!hayDatosCapturados) {
      swal("Advertencia", "Debe capturar al menos una factura con archivo XML y PDF para guardar.", "warning");
      return;
    }

    const datos = actualizarObjetos(tabla); // devuelve array con un objeto

    if (datos.length === 0) {
      swal("Advertencia", "No hay facturas para guardar", "warning");
      return;
    }

    divLoading.style.display = "flex";
    const formData = new FormData();

    // Solo se espera un objeto por tabla, así que usamos datos[0]
    const info = datos[0];

        formData.append("idvitico", info.idvitico);
    formData.append("tramoid", info.tramoid);
    formData.append("subtotal", info.subtotal);
    formData.append("iva", info.iva);
    formData.append("total", info.total);
        formData.append("tcGlobal", info.tcGlobal);
    formData.append("accion", "guardarFacturas");

    // Agregamos cada factura individual
    info.facturas.forEach((factura, i) => {
      if (factura.xml) formData.append(`facturas[${i}][xml]`, factura.xml);
      if (factura.pdf) formData.append(`facturas[${i}][pdf]`, factura.pdf);
      formData.append(`facturas[${i}][descripcion]`, factura.descripcion);


      formData.append(`facturas[${i}][fecha_comprobante]`, factura.fecha_comprobante);
      formData.append(`facturas[${i}][folio_factura]`, factura.folio_factura);
      formData.append(`facturas[${i}][proveedor]`, factura.proveedor);
      formData.append(`facturas[${i}][rfc_proveedor]`, factura.rfc_proveedor);
           formData.append(`facturas[${i}][uuid]`, factura.uuid);
             formData.append(`facturas[${i}][tiporelacion]`, factura.tiporelacion);
              formData.append(`facturas[${i}][cfdirelacionado]`, factura.cfdirelacionado);


      formData.append(`facturas[${i}][subtotal]`, factura.subtotal);
      formData.append(`facturas[${i}][iva]`, factura.iva);
      formData.append(`facturas[${i}][total]`, factura.total);
    });

    // Enviar por AJAX
    fetch(base_url + "/vueloshoteles/guardarFacturasTramo", {
      method: "POST",
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status) {
          divLoading.style.display = "none";
        swal("Éxito", data.msg || "Facturas guardadas correctamente", "success");
        setTimeout(function () {
  location.reload();
}, 2000);
      } else {
          divLoading.style.display = "none";
        swal("Error", data.msg || "Ocurrió un error", "error");
      }
    })
    .catch(err => {
      console.error(err);
      swal("Error", "No se pudo enviar la solicitud", "error");
    });
  });
});



function openModalImguno() {
 $('#modalImagenUno').modal('show');
}

  
  function guardarFacturas(idtramo) {

  }


  document.addEventListener("DOMContentLoaded", function () {


     fntCentrosCos();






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
      swal("Advertencia", "Debes seleccionar un dirección de costo.", "warning");
      return;
    }
    if (!selectedDir || selectedDir === "") {
      swal("Advertencia", "Debes seleccionar una área.", "warning");
      return;
    }

    // const ajaxUrl  = base_url + '/viaticosgenerales/updateCentroViatico';
     let ajaxUrl = base_url + '/vueloshoteles/updateCentroViatico';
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




function finalizarSolicitud(idviatico) {
    swal({
        title: "Finalizar solicitud",
        text: "¿Está seguro de finalizar la solicitud? Una vez finalizada ya no podrá adjuntar comprobantes de vuelo ni reservaciones de hotel.",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, finalizar",
        cancelButtonText: "No, cancelar",
        closeOnConfirm: false,   // para mostrar un swal de éxito después
        closeOnCancel: true
    }, function (isConfirm) {
        if (isConfirm) {
            // Crear FormData
            const formData = new FormData();
            formData.append('idviatico', idviatico);
            let ajaxUrl = base_url + '/vueloshoteles/finalizarSolicitud';

            fetch(ajaxUrl, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    swal("¡Solicitud finalizada!", data.msg, "success");
                    setTimeout(function () {
                        window.location.href = base_url + '/dashboard';
                    }, 2000);
                } else {
                    swal("Error", data.msg, "error");
                }
            })
            .catch(error => {
                console.error('Error:', error);
                swal("Error", "Hubo un problema al conectar con el servidor.", "error");
            });
        }
    });
}



