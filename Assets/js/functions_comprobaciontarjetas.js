
// -----------------------------
// Código que depende de DOMContentLoaded
// -----------------------------
let tableComprobacionesT;
document.addEventListener('DOMContentLoaded', function () {

    // Botón agregar fila
//   document.getElementById('btnAgregarFactura').addEventListener('click', crearFila);
allfntCentrosCosto();
        const btnAgregarFactura = document.getElementById('btnAgregarFactura');
    if (btnAgregarFactura) {
        btnAgregarFactura.addEventListener('click', crearFila);
    }



      tableComprobacionesT = $('#tableComprobacionesT').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        },
 "ajax": {
    "url": " " + base_url + "/comprobaciontarjetas/getComprobaciones", // sin espacio, nombre correcto
    "dataSrc": ""
},
        "columns": [
            { "data": "codigo_solicitud" },
            // { "data": "nombre_centro" },
            { "data": "fecha_salida" },
            { "data": "fecha_regreso" },
            { "data": "fechacreacion" },
              //  { "data": "subtotal" },
            // {
            //     "data": "total",
            //     "render": function (data, type, row) {
            //         return formatNumberCurrency(data);
            //     }
            // },
            { "data": "estado_viatico" },
            { "data": "options" }
        ],
        'dom': 'lBfrtip',
        'buttons': [
            {
                "extend": "copyHtml5",
                "text": "<i class='far fa-copy'></i> Copiar",
                "titleAttr": "Copiar",
                "className": "btn btn-secondary"
            }, {
                "extend": "excelHtml5",
                "text": "<i class='fas fa-file-excel'></i> Excel",
                "titleAttr": "Exportar a Excel",
                "className": "btn btn-success"
            }, {
                "extend": "pdfHtml5",
                "text": "<i class='fas fa-file-pdf'></i> PDF",
                "titleAttr": "Exportar a PDF",
                "className": "btn btn-danger"
            }, {
                "extend": "csvHtml5",
                "text": "<i class='fas fa-file-csv'></i> CSV",
                "titleAttr": "Exportar a CSV",
                "className": "btn btn-info"
            }
        ],
        "resonsieve": "true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[0, "desc"]]
    });

    
  if (localStorage.getItem('abrirModalViaticosCC') === '1') {
    localStorage.removeItem('abrirModalViaticosCC'); // Evita que se abra siempre
    openModal();
  
  }
//   fntBancos();



      let form1 = document.getElementById('formViaticoAprobacionunoReembolso');
    let form2 = document.getElementById('formComprobacion');
        let form3 = document.getElementById('formViaticoAprobacionJefaturaSuperior');
         let form4 = document.getElementById('formViaticoAprobacionCompras');

        if (form1) {
        form1.addEventListener('submit', function (e) {
            e.preventDefault();
            // ... lógica aprobación jefe directo ...
 



  //IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE DIRECTO
// let formViaticoAprobacionunoReembolso = document.querySelector("#formViaticoAprobacionunoReembolso");
// formViaticoAprobacionunoReembolso.onsubmit = function (e) {
//     e.preventDefault();
    let strEstado = document.querySelector('#listStatus').value;
    let strDescripcion = document.getElementById('txtComentarios').value.trim();


    if (strEstado == '0' || !strDescripcion) {
        swal("Atención", "Todos los campos son obligatorios.", "error");
        return false;
    }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    
    let ajaxUrl = base_url + '/comprobaciontarjetas/respuestaPorJefatura';

    let formData = new FormData(formViaticoAprobacionunoReembolso);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload(); 
                $('#modalFormValidacionunoReembolso').modal("hide");
                formViaticoAprobacionunoReembolso.reset();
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
        });
    }



        // === Utilidades para dinero ===
function parseMoneyStr(v) {
  if (v == null) return 0;
  // quita espacios y separadores de miles
  const clean = String(v).trim().replace(/\s+/g, '').replace(/,/g, '');
  const num = parseFloat(clean);
  return Number.isFinite(num) ? num : 0;
}
function getVal(sel) {
  const el = document.querySelector(sel);
  return el ? el.value : '';
}

           if (form2) {
        form2.addEventListener('submit', function (e) {
            e.preventDefault();

// document.getElementById('formFacturas').addEventListener('submit', function (e) {
//     e.preventDefault();

    tinyMCE.triggerSave();

    const mostrarAlerta = (mensaje) => {
        swal({ type: 'warning', title: 'Validación', text: mensaje });
    };

            const strDescripcion = document.getElementById('txtDescripcion').value.trim();

    // --- Validaciones ---
    // const listCentrosCosto = document.getElementById('listCentrosCosto');

    const cc_area = document.getElementById('cc_area');
     const idcc_area_inicial = document.getElementById('idcc_area_inicial');
      const cc_direccion = document.getElementById('cc_direccion');
      const idcc_direccion_final = document.getElementById('idcc_direccion_final');
    const lugar_destino = document.getElementById('lugar_destino');
    const fecha_salida = document.getElementById('fecha_salida');
    const fecha_regreso = document.getElementById('fecha_regreso');
    const motivo = document.getElementById('motivo');
    // const listBancos = document.getElementById('listBancos');
    // const titular = document.getElementById('biaticos_nombre_titular');
    // const nocuenta = document.getElementById('biaticos_numero_cuenta');
    // const nocuentaclave = document.getElementById('biaticos_clabe_interbancaria');

    // if (listCentrosCosto.value === '0' || !listCentrosCosto.value.trim()) return mostrarAlerta('Debe seleccionar un centro de costo.');
        if (!cc_area.value.trim()) return mostrarAlerta('La dirección del centro de costo es requerida.');
            if (!cc_direccion.value.trim()) return mostrarAlerta('El área del centro de costo es requerida.');
    if (!fecha_salida.value) return mostrarAlerta('La fecha de salida es requerida.');
    if (!fecha_regreso.value) return mostrarAlerta('La fecha de regreso es requerida.');
    if (motivo.value === '0' || !motivo.value.trim()) return mostrarAlerta('Debe seleccionar el motivo.');
    if (!lugar_destino.value.trim()) return mostrarAlerta('El lugar destino es requerido.');



    if (!strDescripcion) {
            swal("Atención", "Ingresa la descripción de las actividades a realizar.", "error");
            return false;

        }

          
    // if (listBancos.value === '0' || listBancos.value === '1' || !listBancos.value.trim()) return mostrarAlerta('Debe seleccionar un banco.');
    // if (!titular.value.trim()) return mostrarAlerta('El nombre del titular es requerido.');
    // if (!nocuenta.value.trim()) return mostrarAlerta('El número de cuenta es requerido.');
    // if (!nocuentaclave.value.trim()) return mostrarAlerta('La CLABE interbancaria es requerida.');


                // --- Validación de facturas obligatorias ---
        let filas = document.querySelectorAll('#tabla-facturas tr');
for (let i = 0; i < filas.length; i++) {
  const fila       = filas[i];
  const conceptoEl = fila.querySelector('.concepto');
  const xmlEl      = fila.querySelector('.xmlInput');
  const pdfEl      = fila.querySelector('.pdfInput');
  const totalEl    = fila.querySelector('.total');
  const chkTicket  = fila.querySelector('.chkTicket');

  // Si la fila no es de datos (ej. header/footer), sáltala
  if (!conceptoEl && !xmlEl && !pdfEl) continue;

  // Limpia estados de error visual
  [conceptoEl, xmlEl, pdfEl, totalEl].forEach(el => el?.classList.remove('is-invalid'));

  const concepto = conceptoEl?.value?.trim();
  const ticket   = !!chkTicket?.checked;
  const xmlFile  = xmlEl?.files?.[0] || null;
  const pdfFile  = pdfEl?.files?.[0] || null;
  const totalVal = totalEl?.value?.trim();

  // Concepto siempre obligatorio
  if (!concepto) {
    conceptoEl?.classList.add('is-invalid');
    return mostrarAlerta(`La fila ${i + 1} requiere un concepto.`);
  }

  if (ticket) {
    // Modo ticket: XML NO obligatorio, PDF SÍ, TOTAL SÍ
    if (!pdfFile) {
      pdfEl?.classList.add('is-invalid');
      return mostrarAlerta(`La fila ${i + 1} requiere un archivo PDF (adjuntar ticket).`);
    }
    if (!totalVal) {
      totalEl?.classList.add('is-invalid');
      return mostrarAlerta(`La fila ${i + 1} requiere el TOTAL cuando se adjunta ticket.`);
    }
  } else {
    // Modo normal: XML y PDF obligatorios (TOTAL viene del XML, no obligatorio aquí)
    if (!xmlFile) {
      xmlEl?.classList.add('is-invalid');
      return mostrarAlerta(`La fila ${i + 1} requiere un archivo XML.`);
    }
    if (!pdfFile) {
      pdfEl?.classList.add('is-invalid');
      return mostrarAlerta(`La fila ${i + 1} requiere un archivo PDF.`);
    }
  }
}



let enviando = false;
    swal({
    title: "Enviar solicitud",
    text: "¿Confirmas que la información es correcta? Al enviar, la solicitud se registrará y se notificará al área correspondiente para su seguimiento.",
    type: "warning",
    showCancelButton: true,
    confirmButtonText: "Sí, enviar",
    cancelButtonText: "No, revisar",
    closeOnConfirm: false, // mostramos un swal de proceso/éxito después
    closeOnCancel: true
  }, function (isConfirm) {
     if (!isConfirm) return false;
       if (enviando) return;        // ya se está enviando
  enviando = true;

  // Cierra el swal de inmediato para que no se “quede pasmado”
  try { swal.close(); } catch (e) {}

  // Espera un frame para que termine la animación del modal y luego muestra el loader
  requestAnimationFrame(() => {

    divLoading.style.display = "flex";

    // --- Crear FormData ---
    let formData = new FormData();

    // --- Datos principales ---
    formData.append('usuarioid', document.getElementById('usuarioid').value);
    formData.append('email_jefe_directo', document.getElementById('email_jefe_directo').value);
    formData.append('idjefedirecto', document.getElementById('idjefedirecto').value);
    formData.append('idjefedirectosuperior', document.getElementById('idjefedirectosuperior').value);
    // formData.append('idccosto', listCentrosCosto.value);
      formData.append('idcc_area_inicial', idcc_area_inicial.value);
    formData.append('idcc_direccion_final', idcc_direccion_final.value);
    formData.append('fecha_salida', fecha_salida.value);
    formData.append('fecha_regreso', fecha_regreso.value);
    formData.append('motivo', motivo.value);
    formData.append('destino', lugar_destino.value);
    formData.append('descripcion', document.getElementById('txtDescripcion').value);
    // formData.append('idbanco', listBancos.value);
    // formData.append('titular', titular.value);
    // formData.append('nocuenta', nocuenta.value);
    // formData.append('nocuentaclave', nocuentaclave.value);
    // formData.append('subtotal', document.getElementById('sumSubtotal').value);
    // formData.append('iva', document.getElementById('sumIva').value);
    // formData.append('total', document.getElementById('sumTotal').value);




    formData.append('subtotal', parseMoneyStr(getVal('#sumSubtotal')).toFixed(2));
formData.append('iva',      parseMoneyStr(getVal('#sumIva')).toFixed(2));
formData.append('total',    parseMoneyStr(getVal('#sumTotal')).toFixed(2));

    
// --- Facturas ---
    let facturas = [];
    document.querySelectorAll('#tabla-facturas tr').forEach((tr, index) => {
          const esTicket = !!tr.querySelector('.chkTicket')?.checked;
  const tipo = esTicket ? 'ticket' : 'factura';

        const factura = {
            concepto: tr.querySelector('.concepto')?.value || '',
            tipo,
            uuid: tr.dataset.uuid || '',
            folio_factura: tr.dataset.folio || '',
            fecha_comprobante: tr.dataset.fecha || '',
            // total: tr.querySelector('.total')?.value || '',
            // subtotal: tr.querySelector('.subtotal')?.value || '',
            // iva: tr.querySelector('.iva')?.value || '',
                        total:    parseMoneyStr(tr.querySelector('.total')?.value).toFixed(2),
subtotal: parseMoneyStr(tr.querySelector('.subtotal')?.value).toFixed(2),
iva:      parseMoneyStr(tr.querySelector('.iva')?.value).toFixed(2),
            descripcion: tr.querySelector('.descripcion')?.value || '',
            rfc_proveedor: tr.dataset.rfc || '',
            proveedor: tr.dataset.proveedor || '',
            tiporelacion: tr.dataset.tiporelacion || '',
            cfdirelacionado: tr.dataset.cfdirelacionado || '',
             lugarexpedicion: tr.dataset.lugarexpedicion || '',
            comentarios: tr.querySelector('.comentarios')?.value.trim() || ''
        };

        // Archivo XML
        const xmlFile = tr.querySelector('.xmlInput')?.files[0];
        if (xmlFile) {
            formData.append(`xmlFile_${index}`, xmlFile); // Nombre consistente
        }

        // Archivo PDF
        const pdfFile = tr.querySelector('.pdfInput')?.files[0];
        if (pdfFile) {
            formData.append(`pdfFile_${index}`, pdfFile); // Nombre consistente
        }

        facturas.push(factura);
    });

    formData.append('facturas_cargadas', JSON.stringify(facturas));

    // --- Enviar ---
    fetch(base_url + '/comprobaciontarjetas/setSolicitudReembolso', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(resp => {
        divLoading.style.display = "none";
        if (resp.status) {
               tableComprobacionesT.api().ajax.reload();
            swal("¡Bien!", resp.msg, "success");
            $('#modalFormcomprobaciontarjetasClara').modal('hide');
        } else {
            swal("Error", resp.msg, "error");
        }
    })
    .catch(err => { 
        divLoading.style.display = "none";
        console.error('Error:', err);
    })
           .finally(() => {
      enviando = false; 
    });

      });
    
          });

  return false;

    


});

tinymce.init({
    selector: '#txtDescripcion',
    width: "100%",
    height: 280,
    statubar: true,
    plugins: [
        "advlist autolink link image lists charmap print preview hr anchor pagebreak",
        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
        "save table contextmenu directionality emoticons template paste textcolor"
    ],
    toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons",
});




    }





    
//IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE SUPERIOR
// let formViaticoAprobacionJefaturaSuperior = document.querySelector("#formViaticoAprobacionJefaturaSuperior");
// formViaticoAprobacionJefaturaSuperior.onsubmit = function (e) {


     if (form3) {
        form3.addEventListener('submit', function (e) {
            e.preventDefault();
    let strEstadoap = document.querySelector('#listStatusap').value;
    let strDescripcionap = document.getElementById('txtComentariosap').value.trim();


    if (strEstadoap == '0' || !strDescripcionap) {
        swal("Atención", "Todos los campos son obligatorios.", "error");
        return false;
    }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/comprobaciontarjetas/respuestaPorJefaturaSuperior';

    let formData = new FormData(form3);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload();
                $('#modalFormValidacionjefaturaSuperior').modal("hide");
                form3.reset();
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

   })
}



    if (form4) {
        form4.addEventListener('submit', function (e) {
            e.preventDefault();
//IMPLEMENTAMOS FUNCIÓN PARA LA APROBACIÓN POR PARTE DEL JEFE SUPERIOR
// let formViaticoAprobacionCompras = document.querySelector("#formViaticoAprobacionCompras");
// formViaticoAprobacionCompras.onsubmit = function (e) {
    // e.preventDefault();
    let strEstadoap = document.querySelector('#listStatus_comp').value;
    let strDescripcionap = document.getElementById('txtComentarios_comp').value.trim();

 
    if (strEstadoap == '0') {
        swal("Atención", "Todos los campos son obligatorios.", "error");
        return false;
    }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/comprobaciontarjetas/respuestaPorCompras';

    let formData = new FormData(form4);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
        if (request.readyState == 4 && request.status == 200) {

            let objData = JSON.parse(request.responseText);
            if (objData.status) {

                //tableViaticos.api().ajax.reload();
                $('#modalFormValidacionCompras').modal("hide");
                form4.reset();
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
// }

   })
}







        const btnActualizarCC = document.getElementById("btnActualizarCC");
if (btnActualizarCC) {
  btnActualizarCC.addEventListener("click", function () {
    const $cc   = $('#listCentrosCosto');//DIRECCIÓN
    const $dir  = $('#listDirecciones');//ÁREA

    const idviatico     = document.getElementById("idviaticodos").value;
    const selectedCC    = $cc.val();
    const selectedDir   = $dir.val();

    // Textos “bonitos”
    const areaText      = $cc.find('option:selected').text().trim();        // ej. "300 - Área X"
    const direccionText = $dir.find('option:selected').text().trim();       // ej. "10 - Dirección Y"

    if (!selectedCC || selectedCC == "0") {
      swal("Advertencia", "Debes seleccionar una Dirección.", "warning");
      return;
    }
    if (!selectedDir || selectedDir == "") {
      swal("Advertencia", "Debes seleccionar una área.", "warning");
      return;
    }

    let ajaxUrl = base_url + '/comprobaciontarjetas/updateCentroViatico';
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













   
// }





});





// ==== Helpers de formato y suma ====
function toNumber(value) {
  if (value == null) return 0;
  // Quita comas/espacios y convierte a número
  const n = parseFloat(String(value).replace(/,/g, '').trim());
  return isNaN(n) ? 0 : n;
}

function formatMoney(n) {
  return Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Recalcula totales del tfoot recorriendo todas las filas
// function actualizarTotales() {
//   let sumSub = 0, sumIva = 0, sumTot = 0;
//   const filas = tabla.querySelectorAll('tr');
//   filas.forEach(tr => {
//     sumSub += toNumber(tr.querySelector('.subtotal')?.value);
//     sumIva += toNumber(tr.querySelector('.iva')?.value);
//     sumTot += toNumber(tr.querySelector('.total')?.value);
//   });

//   const $sub = document.getElementById('sumSubtotal');
//   const $iva = document.getElementById('sumIva');
//   const $tot = document.getElementById('sumTotal');
//   if ($sub) $sub.textContent = formatMoney(sumSub);
//   if ($iva) $iva.textContent = formatMoney(sumIva);
//   if ($tot) $tot.textContent = formatMoney(sumTot);
// }


// Vincula eventos a los inputs de dinero para formatear y sumar
function bindMoneyInputs(tr) {
  const moneyInputs = tr.querySelectorAll('.subtotal, .iva, .total');
  moneyInputs.forEach(inp => {
    // Recalcula totales al teclear
    inp.addEventListener('input', () => {
      // filtra caracteres no válidos (permite dígitos y punto)
      const cur = inp.value;
      const sane = cur.replace(/[^\d.]/g, '');
      if (cur !== sane) inp.value = sane;
      actualizarTotales();
    });
    // Formatea con miles al salir del campo
    inp.addEventListener('blur', () => {
      inp.value = formatMoney(toNumber(inp.value));
      actualizarTotales();
    });
    // Enter también formatea
    inp.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        inp.blur();
      }
    });
  });
}


















const tabla = document.getElementById('tabla-facturas'); // global
let divLoading = document.querySelector("#divLoading");

// -----------------------------
// Función global para crear fila
// -----------------------------

 const uuidsCargados = [];
// function crearFila() {

//   const filas = tabla.querySelectorAll('tr');
//   if (filas.length > 0) {
//     const ultimaFila = filas[filas.length - 1];
//       const conceptoUltimo = ultimaFila.querySelector('.concepto');
//     const xmlInputUltimo = ultimaFila.querySelector('.xmlInput');
//     const pdfInputUltimo = ultimaFila.querySelector('.pdfInput');

//     if (!conceptoUltimo.value || !xmlInputUltimo.value || !pdfInputUltimo.value) {
//       swal({
//         type: 'warning',
//         title: 'Campos obligatorios',
//         text: 'El CONCEPTO, XML y  PDF son campos obligatorios antes de agregar una nueva fila.',
//         confirmButtonText: 'Entendido' 
//       });
//       return; // No permite crear una nueva fila
//     }
//   }

//   const tr = document.createElement('tr');
//   tr.innerHTML = `
//     <td><input type="text" class="form-control concepto" placeholder="Concepto"></td>
//     <td>
//       <input type="file" class="form-control form-control-sm xmlInput" accept=".xml">
//       <a href="#" class="d-block mt-1 xmlPreview link-style" target="_blank" style="display:none;"></a>
//     </td>
//     <td>
//       <input type="file" class="form-control form-control-sm pdfInput" accept=".pdf">
//     <a href="#" class="d-block mt-1 pdfPreview link-style" target="_blank" style="display:none;"></a>
//     </td>
//     <td><input type="text" class="form-control descripcion" readonly></td>
//     <td><input type="text" class="form-control subtotal" readonly></td>
//     <td><input type="text" class="form-control iva" readonly></td>
//     <td><input type="text" class="form-control total" readonly></td>
//     <td><textarea class="form-control comentarios" rows="2" placeholder="Comentarios"></textarea></td>
//     <td class="text-center">
//       <button type="button" class="btn btn-danger btn-sm btnEliminar"><i class="fa fa-trash"></i></button>
//     </td>
//   `;
//   tabla.appendChild(tr);

//   // -------- Preview XML con AJAX --------
//   const xmlInput = tr.querySelector('.xmlInput');
//   const xmlPreview = tr.querySelector('.xmlPreview');
  

//   xmlInput.addEventListener('change', async (e) => {
//     const file = e.target.files[0];
//     if (!file) {
//       xmlPreview.style.display = 'none';
//       xmlPreview.href = '#';
//       xmlPreview.textContent = '';
//       return;
//     }

   

//     // Mostrar link "Ver XML" temporalmente
//     const fileURL = URL.createObjectURL(file);
//     xmlPreview.href = fileURL;
//     xmlPreview.style.display = 'block';
//     xmlPreview.textContent = "Ver XML";

//     // Preparar FormData para enviar por AJAX
//     const formData = new FormData();
//     formData.append('xmlFile', file);

//     try {
//       const response = await fetch('https://viaticos.ldrhumanresources.com/viaticos/comprobaciontarjetas/extraerXML', {
//         method: 'POST',
//         body: formData
//       });
//       const data = await response.json();

//       if (data.success) {

//             // Verificar si el UUID ya está cargado
//     if (uuidsCargados.includes(data.uuid)) {
//       swal({
//         type: 'warning',
//         title: 'Factura duplicada',
//         text: 'Esta factura ya se encuentra adjuntada.',
//         confirmButtonText: 'Entendido'
//       });

//       // Limpiar el input y link
//       xmlInput.value = '';
//       xmlPreview.style.display = 'none';
//       xmlPreview.href = '#';
//       xmlPreview.textContent = '';
//       return; // salir y no seguir llenando datos
//     }

//      uuidsCargados.push(data.uuid);
//      console.log(uuidsCargados);



//         tr.querySelector('.descripcion').value = data.descripcion;
//         tr.querySelector('.subtotal').value = parseFloat(data.subtotal).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
//         tr.querySelector('.iva').value = parseFloat(data.iva).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
//         tr.querySelector('.total').value = parseFloat(data.total).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});

//         tr.dataset.uuid = data.uuid;
// tr.dataset.folio = data.folio_factura;
// tr.dataset.fecha = data.fecha_comprobante;
// tr.dataset.rfc = data.rfc_proveedor;
// tr.dataset.proveedor = data.proveedor;
// tr.dataset.tiporelacion = data.tiporelacion;


//         actualizarTotales();
//       } else {
//         // alert(data.message || "Error al extraer XML");
//              swal("Atención!", data.message, "error");
//         tr.querySelector('.descripcion').value = '';
//         tr.querySelector('.subtotal').value = '';
//         tr.querySelector('.iva').value = '';
//         tr.querySelector('.total').value = '';
//         xmlInput.value = ''; // limpiar input
//             xmlPreview.style.display = 'none';
//       xmlPreview.href = '#';
//       xmlPreview.textContent = '';
//       }
//     } catch (err) {
//       swal("Atención!", objData.msg, "error");
//       console.error(err);
//     }
//   });

//   // -------- Preview PDF --------
//   const pdfInput = tr.querySelector('.pdfInput');
//   const pdfPreview = tr.querySelector('.pdfPreview');
//   pdfInput.addEventListener('change', (e) => {
//     const file = e.target.files[0];
//     if (!file) {
//       pdfPreview.style.display = 'none';
//       pdfPreview.href = '#';
//       pdfPreview.textContent = '';
//       return;
//     }
//     const fileURL = URL.createObjectURL(file);
//     pdfPreview.href = fileURL;
//     pdfPreview.style.display = 'block';
//     pdfPreview.textContent = "Ver PDF";
//   });

//   // -------- Botón eliminar fila --------
//   tr.querySelector('.btnEliminar').addEventListener('click', () => {
//     tr.remove();
//     actualizarTotales();
//   });
// }
// -----------------------------
// Función para actualizar totales
// -----------------------------


// ==== Crear fila con checkbox "Adjuntar ticket" ====
function crearFila() {
//   const filas = tabla.querySelectorAll('tr');
// ---- Validación de la última fila antes de crear una nueva ----
const filas = tabla.querySelectorAll('tr');
if (filas.length > 0) {
  const ultimaFila       = filas[filas.length - 1];
  const conceptoUltimo   = ultimaFila.querySelector('.concepto');
  const xmlInputUltimo   = ultimaFila.querySelector('.xmlInput');
  const pdfInputUltimo   = ultimaFila.querySelector('.pdfInput');
  const chkTicketUltimo  = ultimaFila.querySelector('.chkTicket');
//   const subUlt           = ultimaFila.querySelector('.subtotal');
  const totUlt           = ultimaFila.querySelector('.total');

  // Limpia estados previos
  [conceptoUltimo, xmlInputUltimo, pdfInputUltimo, totUlt].forEach(el => el?.classList.remove('is-invalid'));

  const ticketMarcado = !!chkTicketUltimo?.checked;

  const conceptoOK = !!conceptoUltimo && conceptoUltimo.value.trim() !== '';
  if (!conceptoOK) {
    conceptoUltimo?.classList.add('is-invalid');
    swal({ type: 'warning', title: 'Campos obligatorios', text: 'El CONCEPTO es obligatorio antes de agregar una nueva fila.', confirmButtonText: 'Entendido' });
    return; // No permite crear nueva fila
  }

  if (ticketMarcado) {
    // Modo ticket: XML NO obligatorio, pero PDF + SUBTOTAL + TOTAL SÍ
    const pdfOK = !!pdfInputUltimo?.value;
    // const subOK = !!subUlt?.value?.trim();
    const totOK = !!totUlt?.value?.trim();

    // if (!subOK) subUlt?.classList.add('is-invalid');
    if (!totOK) totUlt?.classList.add('is-invalid');
    if (!pdfOK) pdfInputUltimo?.classList.add('is-invalid');

    if (!(totOK && pdfOK)) {
      swal({
        type: 'warning',
        title: 'Campos obligatorios',
        text: 'Para adjuntar ticket: CONCEPTO, TOTAL y PDF son obligatorios antes de agregar una nueva fila.',
        confirmButtonText: 'Entendido'
      });
      return;
    }
  } else {
    // Modo normal: XML y PDF obligatorios
    const xmlOK = !!xmlInputUltimo?.value;
    const pdfOK = !!pdfInputUltimo?.value;

    if (!xmlOK) xmlInputUltimo?.classList.add('is-invalid');
    if (!pdfOK) pdfInputUltimo?.classList.add('is-invalid');

    if (!(xmlOK && pdfOK)) {
      swal({
        type: 'warning',
        title: 'Campos obligatorios',
        text: 'El CONCEPTO, XML y PDF son obligatorios antes de agregar una nueva fila.',
        confirmButtonText: 'Entendido'
      });
      return;
    }
  }
}


  const tr = document.createElement('tr');
  tr.innerHTML = `
    <td><input type="text" class="form-control form-control-sm concepto" placeholder="Ej. Gasolina"></td>

    <td>
      <div class="form-check mb-1">
        <input class="form-check-input chkTicket d-none" type="checkbox" id="chk_${Date.now()}">
        <label class="form-check-label d-none" for="chk_${Date.now()}">Adjuntar ticket (sin XML)</label>
      </div>
      <input type="file" class="form-control form-control-sm xmlInput" accept=".xml">
      <a href="#" class="d-block mt-1 xmlPreview link-style" target="_blank" style="display:none;"></a>
    </td>

    <td>
      <input type="file" class="form-control form-control-sm pdfInput" accept=".pdf, .jpg, .jpeg, .png, .gif, image/*">
      <a href="#" class="d-block mt-1 pdfPreview link-style" target="_blank" style="display:none;"></a>
    </td>

    <td><input type="text" class="form-control form-control-sm descripcion" readonly></td>
    <td><input type="text" class="form-control form-control-sm subtotal"  readonly></td>
    <td><input type="text" class="form-control form-control-sm iva"       readonly></td>
    <td><input type="text" class="form-control form-control-sm total"     readonly></td>
    <td><textarea class="form-control form-control-sm comentarios" rows="2" placeholder="Comentarios"></textarea></td>
    <td class="text-center">
      <button type="button" class="btn btn-danger btn-sm btnEliminar"><i class="fa fa-trash"></i></button>
    </td>
  `;
  tabla.appendChild(tr);

  // --- Enlaces a elementos de la fila ---
  const xmlInput   = tr.querySelector('.xmlInput');
  const xmlPreview = tr.querySelector('.xmlPreview');
  const pdfInput   = tr.querySelector('.pdfInput');
  const pdfPreview = tr.querySelector('.pdfPreview');
  const chkTicket  = tr.querySelector('.chkTicket');

    const strSubtotal   = tr.querySelector('.subtotal');
      const strIva   = tr.querySelector('.iva');

  const $desc = tr.querySelector('.descripcion');
  const $sub  = tr.querySelector('.subtotal');
  const $iva  = tr.querySelector('.iva');
  const $tot  = tr.querySelector('.total');

  // Vincular inputs monetarios para formateo/suma
  bindMoneyInputs(tr);

  // --- Toggle de "Adjuntar ticket" ---
  function aplicarModoTicket(activado) {
    if (activado) {

      // Oculta/limpia XML
      xmlInput.value = '';
      xmlInput.classList.add('d-none');
       strSubtotal.classList.add('d-none');
        strIva.classList.add('d-none');

      
      xmlPreview.style.display = 'none';
      xmlPreview.href = '#';
      xmlPreview.textContent = '';

      // Habilita edición de importes
      [$sub, $iva, $tot].forEach(inp => {
        inp.readOnly = false;
        inp.classList.add('manual'); // marca opcional
      });

      // Limpia descripción (no proviene de XML)
      if ($desc) $desc.value = '';
      // Recalcula por si el usuario empieza a capturar
      actualizarTotales();
    } else {
      // Muestra XML
      xmlInput.classList.remove('d-none');

           strSubtotal.classList.remove('d-none');
                strIva.classList.remove('d-none');

      // Vuelve a solo lectura importes (se llenarán por XML)
      [$sub, $iva, $tot].forEach(inp => {
        inp.readOnly = true;
        inp.classList.remove('manual');
        // Opcional: limpiar valores si no provienen de XML
        // inp.value = '';
      });
      actualizarTotales();
    }
  }

  chkTicket.addEventListener('change', (e) => {
    aplicarModoTicket(e.target.checked);
  });

  // -------- Preview XML con AJAX --------
  xmlInput.addEventListener('change', async (e) => {
    const file = e.target.files[0];
    if (!file) {
      xmlPreview.style.display = 'none';
      xmlPreview.href = '#';
      xmlPreview.textContent = '';
      return;
    }

    // Mostrar link "Ver XML" temporalmente
    const fileURL = URL.createObjectURL(file);
    xmlPreview.href = fileURL;
    xmlPreview.style.display = 'block';
    xmlPreview.textContent = "Ver XML";

    const formData = new FormData();
    formData.append('xmlFile', file);

    try {
      const response = await fetch('https://viaticos.ldrhumanresources.com/viaticos/comprobaciontarjetas/extraerXML', {
        method: 'POST',
        body: formData
      });
      const data = await response.json();

      if (data.success) {
        // Duplicados por UUID
        if (typeof uuidsCargados !== 'undefined' && uuidsCargados.includes(data.uuid)) {
          swal({
            type: 'warning',
            title: 'Factura duplicada',
            text: 'Esta factura ya se encuentra adjuntada.',
            confirmButtonText: 'Entendido'
          });
          // Limpiar input y link
          xmlInput.value = '';
          xmlPreview.style.display = 'none';
          xmlPreview.href = '#';
          xmlPreview.textContent = '';
          return;
        }
        if (typeof uuidsCargados !== 'undefined') {
          uuidsCargados.push(data.uuid);
        }

        $desc.value = data.descripcion || '';
        $sub.value  = formatMoney(parseFloat(data.subtotal));
        $iva.value  = formatMoney(parseFloat(data.iva));
        $tot.value  = formatMoney(parseFloat(data.total));

        // Guarda metadata útil en data-attrs
        tr.dataset.uuid         = data.uuid || '';
        tr.dataset.folio        = data.folio_factura || '';
        tr.dataset.fecha        = data.fecha_comprobante || '';
        tr.dataset.rfc          = data.rfc_proveedor || '';
        tr.dataset.proveedor    = data.proveedor || '';
        tr.dataset.tiporelacion = data.tiporelacion || '';
         tr.dataset.cfdirelacionado = data.cfdirelacionado || '';
         tr.dataset.lugarexpedicion = data.lugarexpedicion || '';

        actualizarTotales();
      } else {
        swal("Atención!", data.message || "Error al extraer XML", "error");
        $desc.value = '';
        $sub.value  = '';
        $iva.value  = '';
        $tot.value  = '';
        xmlInput.value = '';
        xmlPreview.style.display = 'none';
        xmlPreview.href = '#';
        xmlPreview.textContent = '';
        actualizarTotales();
      }
    } catch (err) {
      console.error(err);
      swal("Atención!", "Ocurrió un error al extraer el XML.", "error");
    }
  });

  // -------- Preview PDF --------
pdfInput.addEventListener('change', (e) => {
  const file = e.target.files[0];
  const tr = e.target.closest('tr'); // buscamos la fila de ese input
  const chkTicket = tr.querySelector('.chkTicket'); // checkbox de esa fila

  if (!file) {
    pdfPreview.style.display = 'none';
    pdfPreview.href = '#';
    pdfPreview.textContent = '';
    return;
  }

  const fileURL = URL.createObjectURL(file);
  pdfPreview.href = fileURL;
  pdfPreview.style.display = 'block';

  // ✅ Cambiar texto según el estado del checkbox
  if (chkTicket && chkTicket.checked) {
    pdfPreview.textContent = "Ver Ticket";
  } else {
    pdfPreview.textContent = "Ver PDF";
  }
});

  // -------- Botón eliminar fila --------
  tr.querySelector('.btnEliminar').addEventListener('click', () => {
      const uuid = tr.dataset.uuid;
  if (uuid && Array.isArray(uuidsCargados)) {
    const idx = uuidsCargados.indexOf(uuid);
    if (idx > -1) uuidsCargados.splice(idx, 1);
  }
    tr.remove();
    actualizarTotales();
      
    
  });
}





function actualizarTotales() {
  let sumSubtotal = 0, sumIva = 0, sumTotal = 0;

  tabla.querySelectorAll('tr').forEach(row => {
    const subtotalStr = (row.querySelector('.subtotal')?.value || '0').replace(/,/g, '');
    const ivaStr = (row.querySelector('.iva')?.value || '0').replace(/,/g, '');
    const totalStr = (row.querySelector('.total')?.value || '0').replace(/,/g, '');

    const subtotal = parseFloat(subtotalStr) || 0;
    const iva = parseFloat(ivaStr) || 0;
    const total = parseFloat(totalStr) || 0;

    sumSubtotal += subtotal;
    sumIva += iva;
    sumTotal += total;
  });

  // Mostrar resultados formateados con comas y dos decimales
  document.getElementById('sumSubtotal').value = sumSubtotal.toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
  document.getElementById('sumIva').value = sumIva.toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
  document.getElementById('sumTotal').value = sumTotal.toLocaleString('es-MX', {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2
  });
}




function formatNumberCurrency(value) {
    let cleaned = (typeof value === 'string') ? value.replace(/[^0-9.]/g, '') : value;
    let number = parseFloat(cleaned);
    if (isNaN(number)) return '';
    return number.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
}


// -----------------------------
// Función openModal
// -----------------------------
function openModal() {

  rowTable = "";
  document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
  document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
  document.querySelector('#btnText').innerHTML = "Solicitar";
  document.querySelector('#titleModal').innerHTML = '<i class="fa fa-file-alt mr-2"></i> Registro de Solicitud de Comprobación – Tarjeta Clara';

            document.querySelector('#fecha_salida').value = '';
        document.querySelector('#fecha_regreso').value = '';
         document.querySelector('#motivo').value = '0';
          document.querySelector('#lugar_destino').value = '';
            if (tinymce.get('txtDescripcion')) {
    tinymce.get('txtDescripcion').setContent('');
  }



  $('#modalFormcomprobaciontarjetasClara').modal('show');

   fntAreas();
       fntCentrosCosto(session_id_area);


  document.querySelector('#idjefedirecto').value = userData.id_colaborador_jefe;
  document.querySelector('#idjefedirectosuperior').value = userData.id_colaborador_jefe_superior;

  // Limpiar tabla y agregar primera fila
  if(tabla){
    tabla.innerHTML = "";
    crearFila();
  }

  
  // Bloquear fechas futuras en los inputs
  const today = new Date().toISOString().split('T')[0]; // obtiene fecha actual en formato YYYY-MM-DD
  document.querySelector('#fecha_salida').setAttribute('max', today);
  document.querySelector('#fecha_regreso').setAttribute('max', today);
}

function fntAreas() {
    if (document.querySelector('#listArea')) {
        let ajaxUrl = base_url + '/Areas/getSelectAreas';
        let request = (window.XMLHttpRequest) ?
            new XMLHttpRequest() :
            new ActiveXObject('Microsoft.XMLHTTP');
        request.open("GET", ajaxUrl, true);
        request.send();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                document.querySelector('#listArea').innerHTML = request.responseText;
                // $('#listArea').selectpicker('destroy');
                // Deshabilitar el input después de cargar las opciones
                document.querySelector('#listArea').disabled = true;
                // $('#listArea').selectpicker('render');
                // console.log(session_id_area);

                document.querySelector('#listArea').value = session_id_area;
                // $('#listArea').selectpicker('refresh');

            }
        }
    }
}

function fntCentrosCosto(session_id_area) {
    if (document.querySelector('#listCentrosCosto')) {
        let ajaxUrl = base_url + '/Ccostos/getSelectCentrosCosto/' + session_id_area;
        let request = (window.XMLHttpRequest) ?
            new XMLHttpRequest() :
            new ActiveXObject('Microsoft.XMLHTTP');
        request.open("GET", ajaxUrl, true);
        request.send();
        request.onreadystatechange = function () {
            if (request.readyState == 4 && request.status == 200) {
                document.querySelector('#listCentrosCosto').innerHTML = request.responseText;
                $('#listCentrosCosto').selectpicker('destroy');
                $('#listCentrosCosto').selectpicker('render');


            }
        }
    }
}




function allfntCentrosCosto() {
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


function fntBancos(){
    if(document.querySelector('#listBancos')){
        let ajaxUrl = base_url+'/Viaticosgenerales/getSelectBancos';
        let request = (window.XMLHttpRequest) ? 
                    new XMLHttpRequest() : 
                    new ActiveXObject('Microsoft.XMLHTTP');
        request.open("GET",ajaxUrl,true);
        request.send();
        request.onreadystatechange = function(){
            if(request.readyState == 4 && request.status == 200){
                document.querySelector('#listBancos').innerHTML = request.responseText;
                //$('#listBancos').selectpicker('render');
            }
        }
    }
}



//////////////////////////////////////////////////////////////////
/////////////////FUNCIÓN PARA INSERTAR ///////////////////////////
//////////////////////////////////////////////////////////////////





// document.getElementById('formFacturas').addEventListener('submit', function (e) {
//     e.preventDefault();

//     // --- Validaciones ---
//     const listCentrosCosto = document.getElementById('listCentrosCosto');
//     const lugar_destino = document.getElementById('lugar_destino');
//     const fecha_salida = document.getElementById('fecha_salida');
//     const fecha_regreso = document.getElementById('fecha_regreso');
//     const motivo = document.getElementById('motivo');
//     const listBancos = document.getElementById('listBancos');
//     const titular = document.getElementById('biaticos_nombre_titular');
//     const nocuenta = document.getElementById('biaticos_numero_cuenta');
//     const nocuentaclave = document.getElementById('biaticos_clabe_interbancaria');

//     const mostrarAlerta = (mensaje) => {
//         swal({
//             type: 'warning',
//             title: 'Validación',
//             text: mensaje
//         });
//     };

//     if (listCentrosCosto.value === '0' || listCentrosCosto.value.trim() === '') return mostrarAlerta('Debe seleccionar un centro de costo.');
//     if (!fecha_salida.value) return mostrarAlerta('La fecha de salida es requerida.');
//     if (!fecha_regreso.value) return mostrarAlerta('La fecha de regreso es requerida.');
//     if (motivo.value === '0' || motivo.value.trim() === '') return mostrarAlerta('Debe seleccionar el motivo.');
//     if (!lugar_destino.value.trim()) return mostrarAlerta('El lugar destino es requerido.');
//     if (listBancos.value === '0' || listBancos.value === '1' || listBancos.value.trim() === '') return mostrarAlerta('Debe seleccionar un banco.');
//     if (!titular.value.trim()) return mostrarAlerta('El nombre del titular es requerido.');
//     if (!nocuenta.value.trim()) return mostrarAlerta('El número de cuenta es requerido.');
//     if (!nocuentaclave.value.trim()) return mostrarAlerta('La CLABE interbancaria es requerida.');

//     divLoading.style.display = "flex";

//     // --- Crear FormData ---
//     let formData = new FormData();

//     // --- Agregar datos principales ---
//     formData.append('usuarioid', document.getElementById('usuarioid').value);
//     formData.append('email_jefe_directo', document.getElementById('email_jefe_directo').value);
//     formData.append('idjefedirecto', document.getElementById('idjefedirecto').value);
//     formData.append('idjefedirectosuperior', document.getElementById('idjefedirectosuperior').value);
//     formData.append('idccosto', listCentrosCosto.value);
//     formData.append('fecha_salida', fecha_salida.value);
//     formData.append('fecha_regreso', fecha_regreso.value);
//     formData.append('motivo', motivo.value);
//     formData.append('destino', lugar_destino.value);
//     formData.append('descripcion', document.getElementById('txtDescripcion').value);
//     formData.append('idbanco', listBancos.value);
//     formData.append('titular', titular.value);
//     formData.append('nocuenta', nocuenta.value);
//     formData.append('nocuentaclave', nocuentaclave.value);
//     formData.append('subtotal', document.getElementById('sumSubtotal').value);
//     formData.append('iva', document.getElementById('sumIva').value);
//     formData.append('total', document.getElementById('sumTotal').value);

//     // --- Recorrer tabla y agregar facturas ---
//     let facturas = [];
//     document.querySelectorAll('#tabla-facturas tr').forEach((tr, index) => {
//         const factura = {
//             concepto: tr.querySelector('.concepto')?.value || '',
//             uuid: tr.dataset.uuid || '',
//             folio_factura: tr.dataset.folio || '',
//             fecha_comprobante: tr.dataset.fecha || '',
//             total: tr.querySelector('.total')?.value || '',
//             subtotal: tr.querySelector('.subtotal')?.value || '',
//             iva: tr.querySelector('.iva')?.value || '',
//             descripcion: tr.querySelector('.descripcion')?.value || '',
//             rfc_proveedor: tr.dataset.rfc || '',
//             proveedor: tr.dataset.proveedor || '',
//             comentarios: tr.querySelector('.comentarios')?.value.trim() || '',
//             indexXML: `xml_${index}`,
//             indexPDF: `pdf_${index}`
//         };

//         // Agregar archivo XML
//         const xmlFile = tr.querySelector('.xmlInput')?.files[0];
//         if (xmlFile) {
//             formData.append(`xml_${index}`, xmlFile);
//         }

//         // Agregar archivo PDF
//         const pdfFile = tr.querySelector('.pdfInput')?.files[0];
//         if (pdfFile) {
//             formData.append(`pdf_${index}`, pdfFile);
//         }

//         facturas.push(factura);
//     });

//     // Agregar JSON con info de facturas
//     formData.append('facturas_cargadas', JSON.stringify(facturas));

//     // --- Enviar ---
//     let ajaxUrl = base_url + '/comprobaciontarjetas/setSolicitudReembolso';
//     fetch(ajaxUrl, {
//         method: 'POST',
//         body: formData
//     })
//     .then(res => res.json())
//     .then(resp => {
//         divLoading.style.display = "none";
//         if (resp.status) {
//             swal("¡Bien!", resp.msg, "success");
//             $('#modalFormcomprobaciontarjetasClara').modal('hide');
//         } else {
//             swal("Error", resp.msg, "error");
//         }
//     })
//     .catch(err => {
//         divLoading.style.display = "none";
//         console.error('Error:', err);
//     });
// });





function openModalReembolso(idviatico,codigoSolicitud) {

   console.log(userData);
     const modal = document.getElementById('modalFormValidacionunoReembolso');
    const inputCodigo = modal.querySelector('#codigo_solicitud');
    if (inputCodigo) inputCodigo.value = codigoSolicitud || '';

     const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante').value = emailSolicitante; // Aquí asignamos el correo
    //document.querySelector("#formViaticoAprobacionunoReembolso").reset();
    document.querySelector('#idviatico').value = idviatico;
    //document.querySelector('#correo_solicitante').value = userData.email_usuario;
    document.querySelector('#email_jefe_superior').value = userData.email_jefe;
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Enviar decisión";

    document.querySelector('#titleModal').innerHTML = "Gestionar Comprobación Clara";
    $('#modalFormValidacionunoReembolso').modal('show');

}


function openModalValidatejefeSuperior(idviatico,codigoSolicitud) {
       const modal = document.getElementById('modalFormValidacionjefaturaSuperior');
    const inputCodigo = modal.querySelector('#codigo_solicitud');
    if (inputCodigo) inputCodigo.value = codigoSolicitud || '';
   //document.querySelector("#formViaticoAprobacionJefaturaSuperior").reset();
    document.querySelector('#idviaticoap').value = idviatico;
    // document.querySelector('#correo_solicitante_aprob_final').value = userData.email_usuario;
    // consoler.log(userData);

     const emailSolicitante = document.querySelector('#email_solicitante').textContent.trim();
      document.querySelector('#correo_solicitante_aprob_final').value = emailSolicitante; // Aquí asignamos el correo
    //document.querySelector('#email_jefe_superior').value =userData.email_jefe_superior;
    document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
    document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
    document.querySelector('#btnText').innerHTML = "Enviar decisión";
     
    document.querySelector('#titleModalC').innerHTML = "Gestionar Comprobación Clara";
    $('#modalFormValidacionjefaturaSuperior').modal('show');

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






function evaluarComprobante(button, estado, idcomprobante) {
    // Buscar la fila (tr) y el textarea correspondiente
    let fila = button.closest('tr');
    let textarea = fila.querySelector('.comentariosCompras');
    let comentario = textarea ? textarea.value.trim() : '';

    // Validar que no esté vacío
    if (comentario === '') {
        swal({
            type: 'warning',
            title: 'Validación',
            text: 'El comentario es obligatorio para aprobar o rechazar.'
        });
        return; // Detener la función si está vacío
    }

    // Crear el objeto FormData
    const formData = new FormData();
    formData.append('idcomprobante', idcomprobante);
    formData.append('estado', estado);
    formData.append('comentario', comentario);

    let ajaxUrl = base_url + '/comprobaciontarjetas/evaluarComprobante';

    // Enviar por AJAX
    fetch(ajaxUrl, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status) {
            console.log(data);

            // Buscar el <td> contenedor de los botones
            let td = button.closest('td');

            // Reemplazar el contenido por ícono según estado
            if (estado == '3') {
                td.innerHTML = '<i class="fas fa-check-circle" style="font-size: 1.5rem; color: green;"></i>'; // aprobado
            } else if (estado == '2') {
                td.innerHTML = '<i class="fas fa-times-circle" style="font-size: 1.5rem; color: red;"></i>'; // rechazado
            }

                        textarea.value = comentario; 
            textarea.setAttribute('readonly', true); 
            textarea.classList.add('bg-light'); // opcional: lo "grisea"



        } else {
            swal({
                type: 'error',
                title: 'Error',
                text: 'Error al actualizar: ' + data.msg
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        swal({
            type: 'error',
            title: 'Error',
            text: 'Hubo un problema al conectar con el servidor.'
        });
    });
}







// function finalizarSolicitudClara(idviatico) { 
//     // Crear el objeto FormData
//     const formData = new FormData();
//     formData.append('idviatico', idviatico);
//     let ajaxUrl = base_url + '/comprobaciontarjetas/finalizarSolicitud';

//     // Enviar por AJAX
//     fetch(ajaxUrl, {
//         method: 'POST',
//         body: formData
//     })
//     .then(response => response.json())
//     .then(data => {
//         if (data.status) {

//        swal("Bien",data.msg, "success");
//  setTimeout(function () {
//     window.location.href = base_url + '/dashboard';
// }, 2000);

//         } else {
//             alert('Error al actualizar: ' + data.msg);
//         }
//     })
//     .catch(error => {
//         console.error('Error:', error);
//         alert('Hubo un problema al conectar con el servidor.');
//     });
// }


function finalizarSolicitudClara(idviatico,codigoSolicitud) {
    swal({
        title: "Finalizar solicitud",
        text: "¿Estás seguro de finalizar? Una vez finalizada **ya no podrás aprobar ni rechazar los documentos**.",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, finalizar",
        cancelButtonText: "Cancelar",
        closeOnConfirm: false,
        closeOnCancel: true
    }, function (isConfirm) {
        if (!isConfirm) return false;

        // ✅ Sólo si confirma se envía la solicitud
        const formData = new FormData();
        formData.append('idviatico', idviatico);
        formData.append('codigo_solicitud', idviatico);
        let ajaxUrl = base_url + '/comprobaciontarjetas/finalizarSolicitud';

        fetch(ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status) {
                swal("Bien", data.msg, "success");
                setTimeout(function () {
                    window.location.href = base_url + '/dashboard';
                }, 2000);
            } else {
                swal("Error", "Error al actualizar: " + data.msg, "error");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            swal("Error", "Hubo un problema al conectar con el servidor.", "error");
        });
    });
}



