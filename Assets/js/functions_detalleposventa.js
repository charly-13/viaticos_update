

document.addEventListener('DOMContentLoaded', function () {

  const form2 = document.getElementById('formMaterialesRechazados'); // ⬅️ NUEVO ID

allfntCentrosCosto();

const inpEstatus = document.getElementById('estatusSolicitudPosventa');
const estatus    = inpEstatus ? parseInt(inpEstatus.value, 10) : 0;


const idSolicitudStr = document.getElementById('idSolicitudVista').value || '0';
const intIdsolicitud = parseInt(idSolicitudStr, 10) || 0;

const idUsuarioVistaInt = document.getElementById('idUsuarioVista').value || '0';
const intidUsuarioVista = parseInt(idUsuarioVistaInt, 10) || 0;



const strCodigoSol   = document.getElementById('codigoSolicituVista').value || '';

const strAdjuntoFacturas   = document.getElementById('adjuntoFacturas').value || '';



if(userData.id_usuario==intidUsuarioVista){
  console.log('debería de abrirse');
  if (estatus === 4 || estatus === 7) {
      ensureTinyMCEReady(() => {
      openModalActualizarMateriales(intIdsolicitud, strCodigoSol);
    });

}else if(estatus === 8 && strAdjuntoFacturas =='NO'){
  openModal(intIdsolicitud, strCodigoSol);
 }
}else{
console.log('no debería de abrirse');
}



  function getVal(sel) {
    const el = document.querySelector(sel);
    return el ? el.value : '';
  }

  // ====== Helper de validación ======
  function markInvalid(el, invalid = true) {
    if (!el) return;
    el.classList.toggle('is-invalid', invalid);
    el.classList.toggle('invalid', invalid); // por si prefieres esta clase
  }

  // ====== Validación específica de MATERIALES ======
// ====== Validación específica de MATERIALES ======
function validateMaterialesYMarcar() {
  const tablaMat = document.getElementById('tablaMteriales');
  const tbody = tablaMat ? tablaMat.tBodies[0] : null;
  if (!tbody) {
    swal("Atención", "Agrega al menos un material.", "warning");
    return { ok: false, total: 0 };
  }

  let ok = true;
  let totalG = 0;
  let hayActivos = false; // Para saber si hay al menos una fila vigente

  tbody.querySelectorAll('tr').forEach(tr => {
    // 🔹 1) Leer estatus desde el data-estatus (por defecto 1 = activo)
    const estatus = tr.dataset.estatus ?? '1';

    // 🔹 2) Ver si está oculta
    const isHidden =
      tr.classList.contains('d-none') ||
      tr.style.display === 'none' ||
      tr.hidden === true;

    // 🔹 3) Si está eliminada (estatus 0) o escondida, NO se valida
    if (estatus === '0' || isHidden) {
      return;
    }

    hayActivos = true;

    const $desc   = tr.querySelector('.js-desc-mat');
    const $precio = tr.querySelector('.js-precio-mat');
    const $prov   = tr.querySelector('.js-prov-mat');

    // Limpia invalid
    [$desc, $precio, $prov].forEach(el => markInvalid(el, false));

    const descVal      = ($desc?.value || '').trim();
    const provVal      = ($prov?.value || '').trim();
    const precioTexto  = ($precio?.value || '').trim();
    const precioVal    = parseMoneyLikeInput($precio?.value); // admite ".99"

    // Validaciones
    if (!descVal) { markInvalid($desc, true); ok = false; }
    if (!provVal) { markInvalid($prov, true); ok = false; }

    // 🔴 Marca en rojo si está vacío, no numérico o $0.00
    if (
      isNaN(precioVal) ||
      precioTexto === '' ||
      precioTexto === '$0.00' ||
      precioVal <= 0
    ) {
      markInvalid($precio, true);
      ok = false;
    }

    const cantVal   = parseMoneyLikeInput(tr.querySelector('.js-cant-mat')?.value);
    const totalFila = cantVal * precioVal;
    totalG += (Number.isFinite(totalFila) ? totalFila : 0);
  });

  // Si todas las filas estaban eliminadas/ocultas, no permitimos continuar
  if (!hayActivos) {
    swal("Atención", "Agrega al menos un material activo.", "warning");
    return { ok: false, total: 0 };
  }

  return { ok, total: totalG };
}



  // ====== SUBMIT DEL FORMULARIO ======
  if (form2) {
    form2.addEventListener('submit', function (e) {
      e.preventDefault(); 

      const lugar_compra   = document.getElementById('lugar_compra');
      const txtDescripcion = document.getElementById('txtDescripcion');
      const motivo         = document.querySelector('#motivo')?.value || '0';

      markInvalid(lugar_compra, false);
      markInvalid(txtDescripcion, false);

      if (!lugar_compra.value.trim()) {
        markInvalid(lugar_compra, true);
        lugar_compra.focus();
        return swal("Atención", "El lugar de compra es obligatorio.", "warning");
      }

      // Si usas TinyMCE, asegura sincronización
      if (window.tinymce && tinymce.get('txtDescripcion')) {
        tinymce.get('txtDescripcion').save();
      }

      if (!txtDescripcion.value.trim()) {
        markInvalid(txtDescripcion, true);
        txtDescripcion.focus();
        return swal("Atención", "La descripción de la solicitud es obligatoria.", "warning");
      }

      if (motivo === '0') {
        return swal("Atención", "El motivo de la solicitud es obligatorio.", "warning");
      }

      // Validar tabla de materiales
      const valMat = validateMaterialesYMarcar();
      if (!valMat.ok) {
        return swal(
          "Atención",
          "Revisa la tabla de conceptos: Descripción, Precio estimado y Proveedor sugerido son obligatorios.",
          "warning"
        );
      }

      // Confirmación
      swal({
        title: "Enviar a aprobación",
        text: "¿Confirmas que revisaste la información y deseas enviarla para aprobación del jefe superior?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, enviar",
        cancelButtonText: "No, revisar",
        closeOnConfirm: false,
        closeOnCancel: true
      }, function (isConfirm) {
        if (!isConfirm) return;

        try { swal.close(); } catch (e) {}

        requestAnimationFrame(() => {
          if (typeof divLoading !== 'undefined' && divLoading) {
            divLoading.style.display = "flex";
          }

          // === Construir ARREGLO solicitado (un solo elemento) ===
const payloadMat = getMaterialesPayload(); // { total_general_materiales, materiales }

const materialesPlano = payloadMat.materiales.map(m => ({
  idmaterial:         m.idmaterial,
  cantidad:          m.cantidad,
  unidad:            m.unidad,
  descripcion:       m.descripcion,
  precio_estimado:   m.precio_estimado,
  proveedor_sugerido:m.proveedor_sugerido,
  total:             m.total_linea,
  estatus:           m.estatus ?? 1   // ⬅️ aquí
}));


          const arregloSolicitud = [{
            usuarioid:                    getVal('#usuarioid'),
            idviatico:                    getVal('#idviatico'),
            codigo_solicitud:             getVal('#codigo_solicitud'),
            idcc_area_inicial:            getVal('#idcc_area_inicial'),
            idjefedirecto:                getVal('#idjefedirecto'),
            idjefedirectosuperior:        getVal('#idjefedirectosuperior'),
            email_jefe_directo:           getVal('#email_jefe_directo'),
            email_jefe_directo_superior: (document.getElementById('email_jefe_directo_superior')?.value || '').trim(),
            descripcion:                  (document.getElementById('txtDescripcion')?.value || '').trim(),
            lugar_compra:                 (document.getElementById('lugar_compra')?.value || '').trim(),
            motivo:                       (document.getElementById('motivo')?.value || '').trim(),
            materiales:                   materialesPlano,
            totalMateriales:              Number(payloadMat.total_general_materiales.toFixed(2)) 
          }];

          // === Envío ===
          const formData = new FormData();
          formData.append('solicitud_materiales', JSON.stringify(arregloSolicitud));

          // Adjuntar archivos de cotización por fila
const tablaMat = document.getElementById('tablaMteriales');
const tbodyMat = tablaMat && tablaMat.tBodies[0] ? tablaMat.tBodies[0] : null;

if (tbodyMat) {
  const filas = tbodyMat.querySelectorAll('tr');
  filas.forEach((tr, idx) => {
    const inputFile = tr.querySelector('.input-cotizacion-file');
    if (inputFile && inputFile.files && inputFile.files[0]) {
      const file = inputFile.files[0];
      // La clave debe coincidir con lo que leeremos en PHP
      formData.append('cotizacion_' + idx, file);
    }
  });
}

          fetch(base_url + '/posventa/setSolicitudPosventaUpdate', {
            method: 'POST',
            body: formData
          })
          .then(r => r.json())
          .then(resp => {
            if (typeof divLoading !== 'undefined' && divLoading) {
              divLoading.style.display = "none";
            }

            if (resp.status) {
              if (typeof tableSolicitudesPosventa !== 'undefined' && tableSolicitudesPosventa.api) {
                tableSolicitudesPosventa.api().ajax.reload();
              }
              // swal("¡Bien!", resp.msg || "Solicitud enviada.", "success");
              // $('#modalFormSolicitudPosventa').modal('hide');


                  // swal("¡Bien!", resp.msg || "Solicitud enviada.", "success");

            swal({
            type: 'success',
            title: '¡Bien!',
            text: resp.msg
          }, function() {
            location.reload();
          });



    $('#modalFormCorregirMateriales').modal('hide');



            } else {
              swal("Error", resp.msg || "No se pudo enviar la solicitud.", "error");
            }
          })
          .catch(err => {
            if (typeof divLoading !== 'undefined' && divLoading) {
              divLoading.style.display = "none";
            }
            console.error(err);
            swal("Error", "Ocurrió un error al enviar la solicitud.", "error");
          });
        });
      });
    });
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

    let ajaxUrl = base_url + '/posventa/updateCentroViatico';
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









  // ====== TinyMCE ======
  if (window.tinymce) {
    tinymce.init({
      selector: '#txtDescripcion',
      width: "100%",
      height: 280,
      statusbar: true,
      plugins: [
        "advlist autolink link image lists charmap print preview hr anchor pagebreak",
        "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
        "save table contextmenu directionality emoticons template paste textcolor"
      ],
      toolbar: "insertfile undo redo | styleselect | bold italic | " +
               "alignleft aligncenter alignright alignjustify | " +
               "bullist numlist outdent indent | link image | " +
               "print preview media fullpage | forecolor backcolor emoticons",
    });
  }
});

function parseMoneyLikeInput(v){
  if (v == null) return 0;
  let s = String(v).trim();
  if (s.startsWith('.')) s = '0' + s;           // admite ".99"
  s = s.replace(/\$/g,'').replace(/,/g,'');
  const n = parseFloat(s);
  return Number.isFinite(n) ? n : 0;
}



// ====== Helper para leer tabla de materiales ======
function getMaterialesPayload() {
  const tablaMat = document.getElementById('tablaMteriales');
  if (!tablaMat) return { total_general_materiales: 0, materiales: [] };

  const tbody = (tablaMat.tBodies && tablaMat.tBodies[0]) ? tablaMat.tBodies[0] : null;
  if (!tbody) return { total_general_materiales: 0, materiales: [] };

  const materiales = [];
  let totalG = 0;

  tbody.querySelectorAll('tr').forEach(tr => {
    const sel    = tr.querySelector('.js-unidad-mat');
    const unidad = sel ? sel.value : '';
    const clave  = sel ? (sel.selectedOptions[0]?.dataset.code || '') : '';

    const idmaterial = (tr.querySelector('.js-idmaterial-mat')?.value || '').trim();

    const cantidad = parseMoneyLikeInput(tr.querySelector('.js-cant-mat')?.value);
    const desc     = (tr.querySelector('.js-desc-mat')?.value || '').trim();
    const prov     = (tr.querySelector('.js-prov-mat')?.value || '').trim();
    const precio   = parseMoneyLikeInput(tr.querySelector('.js-precio-mat')?.value);
    const total    = Number.isFinite(cantidad * precio) ? (cantidad * precio) : 0;

    // Estatus lógico de la fila (1 por defecto)
    const estatusFila = tr.dataset.estatus !== undefined ? Number(tr.dataset.estatus) : 1;

    // ¿Fila totalmente vacía?
    const filaVacia = (!cantidad && !precio && !desc && !prov);

    // 🔹 Caso especial:
    // Si está marcada como eliminada (estatus 0) pero tiene idmaterial,
    // la mandamos igual para que el backend la marque como baja lógica.
    if (filaVacia) {
      if (estatusFila === 0 && idmaterial) {
        materiales.push({
          idmaterial,
          cantidad: 0,
          unidad,
          clave_unidad_sat: clave,
          descripcion: desc,
          precio_estimado: 0,
          proveedor_sugerido: prov,
          total_linea: 0,
          estatus: estatusFila
        });
      }
      // Si está vacía y no tiene idmaterial, no se manda
      return;
    }

    // 🔹 Fila con datos (nueva o existente)
    materiales.push({
      idmaterial,
      cantidad,
      unidad,
      clave_unidad_sat: clave,
      descripcion:        desc,
      precio_estimado:    precio,
      proveedor_sugerido: prov,
      total_linea:        Number(total.toFixed(2)),
      estatus:            estatusFila
    });

    // Solo sumamos al total general los que siguen activos
    if (estatusFila !== 0) {
      totalG += total;
    }
  });

  return {
    total_general_materiales: Number(totalG.toFixed(2)),
    materiales
  };
}

window.getMaterialesPayload = getMaterialesPayload;




function evaluarMaterial(button, estado, idmaterial, idsolicitud,emailSolicitante) {
  // Fila y comentario
  const fila = button.closest('tr');
  const textarea = fila.querySelector('.comentariosJefaturasup'); 
  const comentario = textarea ? textarea.value.trim() : '';

  // 🔹 Validar solo si estado = 2 (rechazado)
  if (estado === '2' && comentario === '') {
    swal({
      type: 'warning',
      title: 'Validación',
      text: 'El comentario es obligatorio cuando se rechaza el material.'
    });
    return;
  }

  // Deshabilitar botones mientras procesa
  const tdAccion = button.closest('td');
  const botones = tdAccion.querySelectorAll('button');
  botones.forEach(b => b.disabled = true);

  const formData = new FormData();
  formData.append('idmaterial', idmaterial);
  formData.append('idsolicitud', idsolicitud);
  formData.append('estado', estado);
  formData.append('comentario', comentario);
  formData.append('emailSolicitante', emailSolicitante);

  const ajaxUrl = base_url + '/posventa/evaluarMaterial';

  fetch(ajaxUrl, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {

      if (data.status) {
        // Si el backend indica que ya completó todo
        if (data.completado === true && data.legend) {
          swal({
            type: data.notificado ? 'success' : 'warning',
            title: '¡Solicitud evaluada correctamente!',
            text: data.legend
          }, function() {
            location.reload();
          });
        }
      }

      if (!data || !data.status) {
        throw new Error(data?.msg || 'Error desconocido');
      }

      // 1) Reemplazar columna ACCIÓN por ícono
      if (estado === '3') {
        tdAccion.innerHTML = '<i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>';
      } else if (estado === '2') {
        tdAccion.innerHTML = '<i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>';
      }

      // 2) Actualizar ESTATUS (badge dentro de la fila)
      const badge = fila.querySelector('.badge-status');
      if (badge) {
        badge.classList.remove('pendiente','aprobado','rechazado');
        if (estado === '3') {
          badge.classList.add('aprobado');
          badge.textContent = 'Aprobado';
        } else if (estado === '2') {
          badge.classList.add('rechazado');
          badge.textContent = 'Rechazado';
        }
      }

      // 3) Bloquear textarea (mantener comentario)
      if (textarea) {
        textarea.value = comentario;
        textarea.setAttribute('readonly', true);
        textarea.classList.add('bg-light');
      }

    })
    .catch(err => {
      console.error(err);
      botones.forEach(b => b.disabled = false);
      swal({ type: 'error', title: 'Error', text: 'No se pudo actualizar: ' + err.message });
    });
}







function evaluarMaterialDirector(button, estado, idmaterial, idsolicitud) {
  const fila = button.closest('tr');
  const textarea = fila.querySelector('.comentariosJefaturaDirector');
  const comentario = textarea ? textarea.value.trim() : '';

  // Comentario obligatorio solo cuando se rechaza
  if (estado === '2' && comentario === '') {
    swal({
      type: 'warning',
      title: 'Validación',
      text: 'El comentario es obligatorio cuando se rechaza el material.'
    });
    return;
  }

  const tdAccion = button.closest('td');
  const botones = tdAccion.querySelectorAll('button');
  botones.forEach(b => b.disabled = true);

  const formData = new FormData();
  formData.append('idmaterial', idmaterial);
  formData.append('idsolicitud', idsolicitud);
  formData.append('estado', estado);
  formData.append('comentario', comentario);

  const ajaxUrl = base_url + '/posventa/evaluarMaterialDirector';

  fetch(ajaxUrl, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
      console.log('Respuesta evaluarMaterialDirector:', data);

      // 1) Validar respuesta
      if (!data || !data.status) {
        throw new Error(data?.msg || 'Error desconocido');
      }

      // 2) Actualizar columna ACCIÓN (ícono)
      if (estado === '3') {
        tdAccion.innerHTML = '<i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>';
      } else if (estado === '2') {
        tdAccion.innerHTML = '<i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>';
      }

      // 3) Actualizar ESTATUS (badge director)
      const badge = fila.querySelector('.badge-status-director');
      if (badge) {
        badge.classList.remove('pendiente', 'aprobado', 'rechazado');

        if (estado === '3') {
          badge.classList.add('aprobado');
          badge.textContent = 'Aprobado';
        } else if (estado === '2') {
          badge.classList.add('rechazado');
          badge.textContent = 'Rechazado';
        }
      }

      // 4) Bloquear textarea y mantener comentario
      if (textarea) {
        textarea.value = comentario;
        textarea.setAttribute('readonly', true);
        textarea.classList.add('bg-light');
      }

      // 5) Si ya se completaron todos los materiales
      if (data.completado && data.legend) {
        // Evitar que se dispare más de una vez cuando usas "Aprobar todo"
        if (!window.__posventaLegendMostrada) {
          window.__posventaLegendMostrada = true;

          swal({
            type: data.notificado ? 'success' : 'warning',
            title: '¡Solicitud evaluada correctamente!',
            text: data.legend
          }, function () {
            location.reload();
          });
        }
      }

    })
    .catch(err => {
      console.error(err);
      botones.forEach(b => b.disabled = false);
      swal({ type: 'error', title: 'Error', text: 'No se pudo actualizar: ' + err.message });
    });
}


 











// function evaluarFactura(button, estado, idmaterial, idsolicitud, codigoSolicitud) {
//   // Fila y comentario
//   const fila = button.closest('tr');
//   const textarea = fila.querySelector('.comentariosJefaturasup');
//   const comentario = textarea ? textarea.value.trim() : '';

//   if (comentario === '') {
//     swal({ type: 'warning', title: 'Validación', text: 'El comentario es obligatorio para aprobar o rechazar.' });
//     return;
//   }

//   // Deshabilitar botones mientras procesa
//   const tdAccion = button.closest('td');
//   const botones = tdAccion.querySelectorAll('button');
//   botones.forEach(b => b.disabled = true);

//   const formData = new FormData();
//   formData.append('idmaterial', idmaterial);
//     formData.append('idsolicitud', idsolicitud);
//   formData.append('estado', estado);
//   formData.append('comentario', comentario);
//   formData.append('codigoSolicitud', codigoSolicitud);

//   const ajaxUrl = base_url + '/posventa/evaluarFactura';

//   fetch(ajaxUrl, { method: 'POST', body: formData })
//     .then(r => r.json())
//     .then(data => {



//         if (data.status) {
//   // ... tu lógica de UI existente ...

//   // Si ya terminó y el backend envió leyenda, muéstrala de inmediato
//   if (data.completado === true) {
//     if (data.legend) {
//       // Puedes usar swal o un banner propio:
//     swal({
//       type: data.notificado ? 'success' : 'warning',
//       title: '¡Solicitud evaluada correctamente!',
//       text: data.legend
//     }, function() {
//       // 🔁 Recargar la página actual después de presionar OK
//       location.reload();
//     });

//     }


//   }
// }

//       if (!data || !data.status) {
//         throw new Error(data?.msg || 'Error desconocido');
//       }

//       // 1) Reemplazar columna ACCIÓN por el ícono
//       if (estado === '3') {
//         tdAccion.innerHTML = '<i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>';
//       } else if (estado === '2') {
//         tdAccion.innerHTML = '<i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>';
//       }

//       // 2) Actualizar ESTATUS (badge dentro de la fila)
//       const badge = fila.querySelector('.badge-status-compras');
//       if (badge) {
//         // Limpia clases previas
//         badge.classList.remove('pendiente','aprobado','rechazado');

//         if (estado === '3') {
//           badge.classList.add('aprobado');
//           badge.textContent = 'Aprobado';
//         } else if (estado === '2') {
//           badge.classList.add('rechazado');
//           badge.textContent = 'Rechazado';
//         }
//       }

//       // 3) Bloquear textarea (conservar comentario)
//       if (textarea) {
//         textarea.value = comentario;
//         textarea.setAttribute('readonly', true);
//         textarea.classList.add('bg-light');
//       }

//     })
//     .catch(err => {
//       console.error(err);
//       botones.forEach(b => b.disabled = false);
//       swal({ type: 'error', title: 'Error', text: 'No se pudo actualizar: ' + err.message });
//     });
// }





function evaluarFactura(button, estado, idfactura, idsolicitud, codigoSolicitud,emailSolicitante) {
  const estadoStr = String(estado);
  const fila = button.closest('tr');
  const textarea = fila.querySelector('.comentariosJefaturasup');
  const comentario = textarea ? textarea.value.trim() : '';

  // ✅ Solo obligatorio si RECHAZA
  if (estadoStr === '2' && comentario === '') {
    swal({
      type: 'warning',
      title: 'Validación',
      text: 'El comentario es obligatorio para rechazar.'
    });
    return;
  }

  const tdAccion = button.closest('td');
  const botones = tdAccion.querySelectorAll('button');

  // 🔹 Función interna para enviar el form
  const enviarEvaluacion = (solicitarReenvio) => {
    botones.forEach(b => b.disabled = true);

    const formData = new FormData();
    formData.append('idfactura', idfactura);
    formData.append('idsolicitud', idsolicitud);
    formData.append('estado', estadoStr);
    formData.append('comentario', comentario);
    formData.append('codigoSolicitud', codigoSolicitud);
     formData.append('emailSolicitante', emailSolicitante);
    formData.append('solicitar_reenvio', (estadoStr === '2') ? (solicitarReenvio ? '1' : '0') : '0');

    const ajaxUrl = base_url + '/posventa/evaluarFactura';

    fetch(ajaxUrl, { method: 'POST', body: formData })
      .then(r => r.json())
      .then(data => {
        if (!data || !data.status) throw new Error(data?.msg || 'Error desconocido');

        // 🔸 Actualizar ícono de acción
        if (estadoStr === '3') {
          tdAccion.innerHTML = '<i class="fas fa-check-circle" style="font-size:1.5rem;color:green;"></i>';
        } else if (estadoStr === '2') {
          tdAccion.innerHTML = '<i class="fas fa-times-circle" style="font-size:1.5rem;color:red;"></i>';
        }

        // 🔸 Badge de estatus
        const badge = fila.querySelector('.badge-status-compras');
        if (badge) {
          badge.classList.remove('pendiente', 'aprobado', 'rechazado');
          if (estadoStr === '3') {
            badge.classList.add('aprobado');
            badge.textContent = 'Aprobado';
          } else if (estadoStr === '2') {
            badge.classList.add('rechazado');
            badge.textContent = 'Rechazado';
          }
        }

        // 🔸 Bloquear textarea
        if (textarea) {
          textarea.value = comentario;
          textarea.setAttribute('readonly', true);
          textarea.classList.add('bg-light');
        }

        // 🔸 Mostrar confirmación final
        if (data.completado === true) {
          swal({
            type: data.notificado ? 'success' : 'warning',
            title: '¡Solicitud evaluada correctamente!',
            text: data.legend || 'La operación se completó exitosamente.',
            confirmButtonText: 'OK'
          }, function () {
            location.reload();
          });
        }
      })
      .catch(err => {
        console.error(err);
        botones.forEach(b => b.disabled = false);
        swal({ type: 'error', title: 'Error', text: 'No se pudo actualizar: ' + err.message });
      });
  };

  // 🔸 Si es RECHAZO → pregunta si notificar o no
  if (estadoStr === '2') {
   swal({
    title: "Rechazar Comprobante",
    text: "Se enviará una notificación al solicitante para que adjunte nuevamente el comprobante correcto.",
    type: "warning",
    showCancelButton: true,
    confirmButtonText: "Aceptar",
    cancelButtonText: "Cancelar",
    closeOnConfirm: false,
    closeOnCancel: true
  }, function (isConfirm) {
      swal.close();
      enviarEvaluacion(!!isConfirm);
    });
    return;
  }

  // ✅ Si APRUEBA (estado 3) → no mostrar swal, envía directo al endpoint
  if (estadoStr === '3') {
    enviarEvaluacion(false);
    return;
  }
}
















/* ================================
   POSVENTA - Comprobantes (JS)
   ================================ */

/* ===== Estado y helpers base ===== */
const rowFiles = new Map();
const rowUuidByIndex = new Map();   // idx -> uuid normalizado
const seenUUIDs = new Set();        // set global de uuids normalizados

const isXml = (f) => f && /\.xml$/i.test(f.name);
const isPdf = (f) => f && /\.pdf$/i.test(f.name);

// Formato moneda MXN
const toMoney  = (n)=> Number(n ?? 0).toLocaleString('es-MX',{style:'currency',currency:'MXN', minimumFractionDigits:2});
const toNumber = (v)=> Number(String(v ?? '').replace(/[^\d.-]/g,'')) || 0;

function getRawFromTd(tr, colAttr) {
  const td = tr.querySelector(`td[data-col="${colAttr}"]`);
  if (!td) return 0;
  const attr =
    colAttr === 'subtotal' ? 'data-subtotal-raw' :
    colAttr === 'iva'      ? 'data-iva-raw' :
    'data-total-raw';
  const raw = td.getAttribute(attr);
  return Number(raw ?? 0) || 0;
}

const MULTIPLY_XML_BY_QTY   = false; 
const MULTIPLY_TICKET_BY_QTY= true;  



/* ===== Inyectar CSS: ocultar XML chooser en modo ticket ===== */
(function ensureTicketCSS(){
  const id = 'posventa-ticket-css';
  if (document.getElementById(id)) return;
  const style = document.createElement('style');
  style.id = id;
  style.textContent = `
    /* Cuando la fila está en modo ticket, oculta el chooser de XML */
    #tabla-facturas tr[data-ticket="1"] td[data-col="xml"] .xml-chooser { 
      display: none !important; 
    }
    /* Fila en rojo */
    #tabla-facturas tr.table-danger td { 
      background-color: #f8d7da !important; 
    }
  `;
  document.head.appendChild(style);
})();

/* ===== Utilidades UI ===== */
function showRowError(rowIndex, msgList = []) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  tr.classList.add('table-danger');
  const tdXml = tr.querySelector('td[data-col="xml"] .status-area');
  if (tdXml && msgList.length) {
    tdXml.innerHTML = `<small class="text-danger">${msgList.join('<br>')}</small>`;
  }
}

function clearRowError(rowIndex) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  tr.classList.remove('table-danger');
  const s1 = tr.querySelector('td[data-col="xml"] .status-area');
  const s2 = tr.querySelector('td[data-col="pdf"] .status-area');
  if (s1) s1.innerHTML = '';
  if (s2) s2.innerHTML = '';
}

function swalError(msg){
  try { swal('Error', msg, 'error'); } catch(e) { alert(msg); }
}

/* ===== Preview temporal de archivos ===== */
function setPreviewLink(rowIndex, type, file) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  const td = tr.querySelector(`td[data-col="${type}"]`);
  if (!td) return;
  const container = td.querySelector('.preview-links');
  if (!container) return;

  container.innerHTML = '';
  if (!file) return;

  const url = URL.createObjectURL(file);
  const st = rowFiles.get(rowIndex) || {};
  if (type === 'xml') {
    if (st.xmlUrl) URL.revokeObjectURL(st.xmlUrl);
    st.xmlUrl = url;
  } else {
    if (st.pdfUrl) URL.revokeObjectURL(st.pdfUrl);
    st.pdfUrl = url;
  }
  rowFiles.set(rowIndex, st);

  const isTicket = tr.dataset.ticket === '1';
  const label = (type === 'xml') ? 'Ver XML' : (isTicket ? 'Ver ticket' : 'Ver PDF');

  const a = document.createElement('a');
  a.href = url;
  a.target = '_blank';
  a.rel = 'noopener';
  a.textContent = label;
  a.className = 'small';
  container.appendChild(a);
}

function clearPreviewLink(rowIndex, type) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  const td = tr.querySelector(`td[data-col="${type}"]`);
  const container = td?.querySelector('.preview-links');
  if (container) container.innerHTML = '';

  const st = rowFiles.get(rowIndex) || {};
  if (type === 'xml' && st.xmlUrl) { URL.revokeObjectURL(st.xmlUrl); delete st.xmlUrl; }
  if (type === 'pdf' && st.pdfUrl) { URL.revokeObjectURL(st.pdfUrl); delete st.pdfUrl; }
  rowFiles.set(rowIndex, st);
}

/* ===== UI del PDF según modo ticket ===== */
function setPdfUiByMode(rowIndex, isTicket) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  const tdPdf = tr.querySelector('td[data-col="pdf"]');
  if (!tdPdf) return;

  const labelBtn = tdPdf.querySelector('.pdf-label-text');
  const input = tdPdf.querySelector('input[type="file"].pdf-input');
  const hint = tdPdf.querySelector('.ticket-hint');

  if (labelBtn) labelBtn.textContent = isTicket ? 'Elegir foto (ticket)' : 'Elegir PDF';
  if (input) input.setAttribute('accept', isTicket ? '.pdf,image/*' : '.pdf');
  if (hint) hint.classList.toggle('d-none', !isTicket);
}

/* ===== Limpiar SOLO el XML de una fila ===== */
function clearRowXml(rowIndex) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  // limpiar input de archivo
  const input = tr.querySelector('td[data-col="xml"] input[type="file"][accept=".xml"]');
  if (input) input.value = '';
  // limpiar nombre y preview
  const name = tr.querySelector('td[data-col="xml"] .file-name');
  if (name) name.textContent = '';
  clearPreviewLink(rowIndex, 'xml');
  // limpiar status
  const status = tr.querySelector('td[data-col="xml"] .status-area');
  if (status) status.innerHTML = '';

  // limpiar totales/desc/proveedor SOLO si venían del XML
  // (no toco total-raw si el usuario ya lo modificó por ticket)
  const isTicket = tr.dataset.ticket === '1';
  if (!isTicket) {
    const tdSub = tr.querySelector('td[data-col="subtotal"]');
    const tdIva = tr.querySelector('td[data-col="iva"]');
    const tdTot = tr.querySelector('td[data-col="total"]');
    if (tdSub) { tdSub.setAttribute('data-subtotal-raw', ''); tdSub.textContent = ''; }
    if (tdIva) { tdIva.setAttribute('data-iva-raw', ''); tdIva.textContent = ''; }
    if (tdTot) { tdTot.setAttribute('data-total-raw', ''); const d=tdTot.querySelector('.total-display'); if (d) d.textContent=''; }
    const tdDesc = tr.querySelector('td[data-col="desc"]'); if (tdDesc) tdDesc.textContent = '';
    const tdProv = tr.querySelector('td[data-col="proveedor"]'); if (tdProv) tdProv.textContent = '';
  }

  // limpiar estado en rowFiles
  const st = rowFiles.get(rowIndex) || {};
  delete st.xmlFile;
  delete st.xmlResult;
  if (st.xmlUrl) { URL.revokeObjectURL(st.xmlUrl); delete st.xmlUrl; }
  rowFiles.set(rowIndex, st);

  // desregistrar UUID de esta fila (si tenía)
  const prev = rowUuidByIndex.get(rowIndex);
  if (prev) {
    rowUuidByIndex.delete(rowIndex);
    seenUUIDs.delete(prev);
  }

  recalcTotals();
}

/* ===== Modo ticket ===== */
function setTicketMode(rowIndex, enabled) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  tr.dataset.ticket = enabled ? '1' : '0'; // CSS se encarga de ocultar el botón XML

  // PDF cell UI
  setPdfUiByMode(rowIndex, enabled);

  // Subtotal / IVA
  const tdSub = tr.querySelector('td[data-col="subtotal"]');
  const tdIva = tr.querySelector('td[data-col="iva"]');
  if (tdSub && tdIva) {
    if (enabled) {
      tdSub.setAttribute('data-subtotal-raw', '0'); tdSub.textContent = '—';
      tdIva.setAttribute('data-iva-raw', '0');      tdIva.textContent = '—';
    } else {
      const rawSub = Number(tdSub.getAttribute('data-subtotal-raw') || 0);
      const rawIva = Number(tdIva.getAttribute('data-iva-raw') || 0);
      tdSub.textContent = rawSub ? toMoney(rawSub) : '';
      tdIva.textContent = rawIva ? toMoney(rawIva) : '';
    }
  }

  // Total: alterna display vs input
  const tdTot = tr.querySelector('td[data-col="total"]');
  if (tdTot) {
    const disp  = tdTot.querySelector('.total-display');
    const input = tdTot.querySelector('.total-input');
    if (disp)  disp.classList.toggle('d-none', enabled);
    if (input) input.classList.toggle('d-none', !enabled);

    if (!enabled) {
      const rawTot = Number(tdTot.getAttribute('data-total-raw') || 0);
      if (disp) disp.textContent = rawTot ? toMoney(rawTot) : '';
    } else {
      if (input) {
        input.value = '';
        tdTot.setAttribute('data-total-raw', '0');
      }
    }
  }

  // Si activo ticket, limpiar XML por completo
  if (enabled) clearRowXml(rowIndex);

  recalcTotals();
  validateRow(rowIndex);
}

function onTicketToggle(rowIndex, checked) {
  setTicketMode(rowIndex, checked);
}

/* ===== Input de total manual (ticket) ===== */
function onManualTotalInput(ev, rowIndex) {
  const input = ev.target;
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;
  const tdTot = tr.querySelector('td[data-col="total"]');
  if (!tdTot) return;
  const val = toNumber(input.value);
  tdTot.setAttribute('data-total-raw', String(val));
  recalcTotals();
  input.onblur = () => { input.value = val ? toMoney(val) : ''; };
  validateRow(rowIndex);
}

/* ===== Mensajes en celdas ===== */
function setCellStatus(rowIndex, type, msg, ok = true) {
  const td = document.querySelector(`#fila-${rowIndex} td[data-col="${type}"]`);
  if (!td) return;
  td.querySelector('.status-area').innerHTML =
    `<small class="${ok ? 'text-success' : 'text-danger'}">${msg}</small>`;
}

/* ===== Render de nombre + preview link ===== */
function renderChosenFile(rowIndex, type, file) {
  const td = document.querySelector(`#fila-${rowIndex} td[data-col="${type}"]`);
  if (!td) return;
  const name = file ? file.name : '';
  td.querySelector('.file-name').textContent = name || '';
  if (file) setPreviewLink(rowIndex, type, file);
  else clearPreviewLink(rowIndex, type);
}

/* ===== Totales de tfoot ===== */
function recalcTotals(){
  let sumSub=0, sumIva=0, sumTot=0;

  document.querySelectorAll('#tabla-facturas tr[data-row="concepto"]').forEach(tr=>{
    const qty    = Number(tr.getAttribute('data-qty')) || 0;
    const ticket = tr.dataset.ticket === '1';

    if (ticket) {
      // Ticket: solo existe TOTAL manual
      const tot = getRawFromTd(tr, 'total');
      sumTot += (MULTIPLY_TICKET_BY_QTY ? (qty * tot) : tot);
    } else {
      // XML: vienen SUBTOTAL, IVA y TOTAL del XML
      const sub = getRawFromTd(tr, 'subtotal');
      const iva = getRawFromTd(tr, 'iva');
      const tot = getRawFromTd(tr, 'total');

      if (MULTIPLY_XML_BY_QTY) {
        sumSub += qty * sub;
        sumIva += qty * iva;
        sumTot += qty * tot;
      } else {
        sumSub += sub;
        sumIva += iva;
        sumTot += tot;
      }
    }
  });

  const $sub = document.getElementById('sumSubtotal');
  const $iva = document.getElementById('sumIva');
  const $tot = document.getElementById('sumTotal');
  if ($sub) $sub.value = toMoney(sumSub);
  if ($iva) $iva.value = toMoney(sumIva);
  if ($tot) $tot.value = toMoney(sumTot);
}


/* ===== Selección de XML (swal en errores + anti-duplicados UUID) ===== */
/* ===== Selección de XML ===== */
async function onXmlSelected(ev, rowIndex) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  const divLoading = window.divLoading || document.getElementById('divLoading');

  if (tr?.dataset.ticket === '1') {
    ev.target.value = '';
    return;
  }

  const file = ev.target.files?.[0];
  if (!file || !isXml(file)) {
    swalError('Archivo no válido. Use un .xml');
    ev.target.value = '';
    clearRowXml(rowIndex);
    validateRow(rowIndex);
    return;
  }

  renderChosenFile(rowIndex, 'xml', file);
  setCellStatus(rowIndex, 'xml', 'Subiendo XML…', true);
  divLoading && (divLoading.style.display = 'flex');

  const st = rowFiles.get(rowIndex) || {};
  st.xmlFile = file;
  rowFiles.set(rowIndex, st);

  try {
    const response = await fetch(
      (window.base_url ? `${base_url}/viaticos/posventa/extraerXML` : '/viaticos/posventa/extraerXML'),
      {
        method: 'POST',
        body: (()=>{ const fd=new FormData(); fd.append('xmlFile', file); return fd; })(),
        credentials: 'same-origin'
      }
    );

    const text = await response.text();
    let json = {};
    try { json = JSON.parse(text); } catch(e) { json = {}; }

    if (!response.ok || json?.success === false) {
      swalError(json?.message || 'No se pudo procesar el XML.');
      ev.target.value = '';
      clearRowXml(rowIndex);
      validateRow(rowIndex);
      return;
    }

    // validaciones (uuid duplicado, etc.)
    const rawUuid = (json.uuid || '').trim();
    const uuid = rawUuid.toUpperCase();
    if (!uuid) {
      swalError('El XML no contiene UUID válido.');
      ev.target.value = '';
      clearRowXml(rowIndex);
      validateRow(rowIndex);
      return;
    }

    const prev = rowUuidByIndex.get(rowIndex);
    if (prev && prev !== uuid) seenUUIDs.delete(prev);

    if (seenUUIDs.has(uuid) && prev !== uuid) {
      swalError('Esta factura ya se encuentra cargada en esta pantalla.');
      ev.target.value = '';
      clearRowXml(rowIndex);
      showRowError(rowIndex, ['UUID duplicado']);
      validateRow(rowIndex);
      return;
    }

    rowUuidByIndex.set(rowIndex, uuid);
    seenUUIDs.add(uuid);

    // pintar datos
    const tdDesc = tr.querySelector('td[data-col="desc"]');
    if (tdDesc) tdDesc.textContent = json.descripcion ?? '';
    const tdSub = tr.querySelector('td[data-col="subtotal"]');
    if (tdSub) {
      const val = toNumber(json.subtotal);
      tdSub.setAttribute('data-subtotal-raw', String(val));
      tdSub.textContent = toMoney(val);
    }
    const tdIva = tr.querySelector('td[data-col="iva"]');
    if (tdIva) {
      const val = toNumber(json.iva);
      tdIva.setAttribute('data-iva-raw', String(val));
      tdIva.textContent = toMoney(val);
    }
    const tdTot = tr.querySelector('td[data-col="total"]');
    if (tdTot) {
      const val = toNumber(json.total);
      tdTot.setAttribute('data-total-raw', String(val));
      const spanDisp = tdTot.querySelector('.total-display');
      if (spanDisp) spanDisp.textContent = toMoney(val);
    }
    const tdProv = tr.querySelector('td[data-col="proveedor"]');
    if (tdProv) tdProv.textContent = json.proveedor ?? '';

    st.xmlResult = json;
    rowFiles.set(rowIndex, st);
    setCellStatus(rowIndex, 'xml', 'XML procesado ✔', true);
    recalcTotals();
    clearRowError(rowIndex);
    validateRow(rowIndex);

  } catch (err) {
    console.error(err);
    swalError(err?.message || 'Error al subir XML');
    ev.target.value = '';
    clearRowXml(rowIndex);
    validateRow(rowIndex);
  } finally {
    divLoading && (divLoading.style.display = 'none');
  }
}


/* ===== Selección de PDF / Foto (ticket) ===== */
function onPdfSelected(ev, rowIndex) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  const isTicket = tr?.dataset.ticket === '1';

  const file = ev.target.files?.[0];
  if (!file) {
    setCellStatus(rowIndex, 'pdf', 'Archivo no válido', false);
    ev.target.value = '';
    clearPreviewLink(rowIndex, 'pdf');
    validateRow(rowIndex);
    return;
  }

  const isPdfFile = isPdf(file);
  const isImgFile = /^image\//i.test(file.type);
  if (!(isPdfFile || (isTicket && isImgFile))) {
    setCellStatus(rowIndex, 'pdf', isTicket ? 'Use PDF o imagen' : 'Use .pdf', false);
    ev.target.value = '';
    clearPreviewLink(rowIndex, 'pdf');
    validateRow(rowIndex);
    return;
  }

  const st = rowFiles.get(rowIndex) || {};
  st.pdfFile = file;
  rowFiles.set(rowIndex, st);

  renderChosenFile(rowIndex, 'pdf', file);
  setCellStatus(rowIndex, 'pdf', isTicket ? 'Ticket listo ✔' : 'PDF listo ✔', true);

  clearRowError(rowIndex);
  validateRow(rowIndex);
}

/* ===== Carga de conceptos (filas) ===== */
/* ===== Carga de conceptos (filas) ===== */
async function fetchComprobantes(idsolicitud) {
  const tbody = document.getElementById('tabla-facturas');
  tbody.innerHTML = `<tr><td colspan="11" class="text-center">Cargando…</td></tr>`;

  const divLoading = window.divLoading || document.getElementById('divLoading');
  divLoading && (divLoading.style.display = 'flex');

  try {
    const fd = new FormData();
    fd.append('idsolicitud', idsolicitud);

    const resp = await fetch(base_url + '/posventa/conceptosListar', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    });

    const json = await resp.json().catch(()=> ({}));
    if (!resp.ok || !json?.success) {
      tbody.innerHTML = `<tr><td colspan="11" class="text-center text-danger">${json?.message || 'Error al cargar'}</td></tr>`;
      return;
    }

    if (!json.data.length) {
      tbody.innerHTML = `<tr><td colspan="11" class="text-center text-muted">Sin conceptos.</td></tr>`;
      document.getElementById('sumSubtotal').value = toMoney(0);
      document.getElementById('sumIva').value = toMoney(0);
      document.getElementById('sumTotal').value = toMoney(0);
      return;
    }

    rowFiles.clear();
    rowUuidByIndex.clear();
    seenUUIDs.clear();

const rows = json.data.map((it, i) => {
  const cantidad   = Number(it.cantidad ?? 1);
  const idmaterial = it.idmaterial;
  const detalle    = it.agrego_detalle;
  console.log(detalle);

  // Si detalle es 'SI', no mostramos el botón
  const botonDetalle = detalle == 'SI'
    ? ''
    : `
      <button type="button" class="btn btn-sm btn-outline-primary btn-agregar-detalle"
              onclick="openDetalleModal(${i})">
        <i class="fa fa-list-ul me-1"></i> Agregar detalle
      </button>
    `;

  return `
    <tr id="fila-${i}" data-row="concepto" data-qty="${cantidad}" data-ticket="0" data-row-index="${i}">
      <td>${it.descripcion ?? ''}</td>
      
      <td class="text-center" data-col="xml">
        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" id="ticket-${i}" onchange="onTicketToggle(${i}, this.checked)">
          <label class="form-check-label small" for="ticket-${i}">
            Adjuntar ticket sin XML
          </label>
        </div>
        <div class="xml-chooser d-flex flex-column align-items-center gap-1">
          <label class="btn btn-sm btn-outline-secondary mb-1">
            <i class="fa fa-file-code-o me-1"></i> Elegir XML
            <input type="file" accept=".xml" class="d-none" onchange="onXmlSelected(event, ${i})">
          </label>
          <div class="small text-truncate file-name" style="max-width:160px;"></div>
          <div class="preview-links mt-1"></div>
          <div class="status-area"></div>
        </div>
      </td>

      <td class="text-center" data-col="pdf">
        <div class="d-flex flex-column align-items-center gap-1">
          <label class="btn btn-sm btn-outline-secondary mb-1">
            <i class="fa fa-file-pdf-o me-1"></i> <span class="pdf-label-text">Elegir PDF</span>
            <input type="file" accept=".pdf" class="d-none pdf-input" onchange="onPdfSelected(event, ${i})">
          </label>
          <div class="small text-truncate file-name" style="max-width:160px;"></div>
          <div class="preview-links mt-1"></div>
          <div class="status-area"></div>
          <div class="ticket-hint small text-muted d-none">Adjuntar la foto del ticket</div>
        </div>
      </td>

      <td data-col="desc"></td>
      <td class="text-end" data-col="subtotal" data-subtotal-raw=""></td>
      <td class="text-end" data-col="iva" data-iva-raw=""></td>
      <td class="text-end" data-col="total" data-total-raw="">
        <span class="total-display"></span>
        <input type="text" class="form-control form-control-sm total-input d-none"
               placeholder="$0.00" oninput="onManualTotalInput(event, ${i})">
        <input type="hidden" class="form-control form-control-sm idconcepto-input"
               value="${idmaterial ?? ''}">
      </td>
      <td data-col="proveedor"></td>

      <!-- 🔹 Nueva columna Detalle -->
      <td class="text-center" data-col="detalle">
        ${botonDetalle}
      </td>
    </tr>`;
}).join('');


    tbody.innerHTML = rows;
    recalcTotals();
  } catch (err) {
    console.error(err);
    tbody.innerHTML = `<tr><td colspan="11" class="text-center text-danger">Error al cargar conceptos.</td></tr>`;
  } finally {
    divLoading && (divLoading.style.display = 'none');
  }
}


function openDetalleModal(rowIndex) {
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return;

  // Toma el texto de la primera celda como nombre del concepto
  const conceptName = tr.querySelector('td:first-child')?.textContent.trim() || `Concepto #${rowIndex + 1}`;
  const idConcepto  = tr.querySelector('.idconcepto-input')?.value || '';

  const $modal = $('#modalDetalleSolicitudPosventa');

  // Título del modal con el nombre del concepto
  $modal.find('.modal-title')
        .html(`<i class="fa fa-info-circle mr-2"></i> ${conceptName}`);

  // Guarda el índice de fila por si lo necesitas al guardar
  $modal.data('row-index', rowIndex);

  // Si tu modal tiene inputs ocultos para enlazar el concepto, setéalos aquí
  // (crea estos inputs dentro del modal si aún no existen)
  $modal.find('input[name="idmaterial_detalle"]').val(idConcepto);
  $modal.find('input[name="row_index_detalle"]').val(rowIndex);
let miIdColaborador = userData.id_colaborador;;

  $modal.data('id_colaborador', miIdColaborador);

  // Mostrar modal secundario sin cerrar el principal
  $modal.modal({
    backdrop: 'static',   // evita cerrar por clic fuera
    keyboard: false,      // evita cerrar con ESC
    show: true
  });
}



/* ===== Builders del payload ===== */
function getRowIdConcepto(tr){
  return tr.querySelector('.idconcepto-input')?.value?.trim() || 'valor';
}

function computeHeaderSums(){
  let sumSub=0, sumIva=0, sumTot=0;

  document.querySelectorAll('#tabla-facturas tr[data-row="concepto"]').forEach(tr=>{
    const qty    = Number(tr.getAttribute('data-qty')) || 0;
    const ticket = tr.dataset.ticket === '1';

    if (ticket){
      const tot = getRawFromTd(tr, 'total');
      sumTot += (MULTIPLY_TICKET_BY_QTY ? (qty * tot) : tot);
    } else {
      const sub = getRawFromTd(tr, 'subtotal');
      const iva = getRawFromTd(tr, 'iva');
      const tot = getRawFromTd(tr, 'total');

      if (MULTIPLY_XML_BY_QTY) {
        sumSub += qty * sub;
        sumIva += qty * iva;
        sumTot += qty * tot;
      } else {
        sumSub += sub;
        sumIva += iva;
        sumTot += tot;
      }
    }
  });

  return { subtotal: sumSub, iva: sumIva, total: sumTot };
}


function buildFacturaForRow(idx){
  const tr = document.getElementById(`fila-${idx}`);
  if (!tr) return null;

  const isTicket   = tr.dataset.ticket === '1';
  const idconcepto = getRowIdConcepto(tr);
  const st = rowFiles.get(idx) || {};

  if (isTicket){
    const total = Number(tr.querySelector('[data-col="total"]')?.getAttribute('data-total-raw')||0);
    return {
      tipo: "ticket",
      idconcepto,
      uuid: "",
      folio_factura: "",
      fecha_comprobante: "",
      total: total,
      subtotal: 0,
      iva: 0,
      descripcion: "",
      rfc_proveedor: "",
      proveedor: "",
      tiporelacion: "",
      cfdirelacionado: "",
      lugarexpedicion: "",
      hasXml: null,
      hasPdf: !!st.pdfFile
    };
  } else {
    const td = (sel)=> tr.querySelector(sel);
    const tdSub = td('[data-col="subtotal"]');
    const tdIva = td('[data-col="iva"]');
    const tdTot = td('[data-col="total"]');
    const tdDesc = td('[data-col="desc"]');
    const tdProv = td('[data-col="proveedor"]');

    const subtotal = Number(tdSub?.getAttribute('data-subtotal-raw')||0);
    const iva      = Number(tdIva?.getAttribute('data-iva-raw')||0);
    const total    = Number(tdTot?.getAttribute('data-total-raw')||0);

    const stRow = rowFiles.get(idx) || {};
    const xml = stRow.xmlResult || {};

    return {
      tipo: "xml",
      idconcepto,
      uuid: xml.uuid ?? "",
      folio_factura: xml.folio_factura ?? "",
      fecha_comprobante: xml.fecha_comprobante ?? "",
      total,
      subtotal,
      iva,
      descripcion: (xml.descripcion ?? tdDesc?.textContent?.trim() ?? ""),
      rfc_proveedor: xml.rfc_proveedor ?? "",
      proveedor: (xml.proveedor ?? tdProv?.textContent?.trim() ?? ""),
      tiporelacion: xml.tiporelacion ?? "",
      cfdirelacionado: xml.cfdirelacionado ?? "",
      lugarexpedicion: xml.lugarexpedicion ?? "",
      hasXml: !!stRow.xmlFile,
      hasPdf: !!stRow.pdfFile
    };
  }
}

function buildFinalPayload(idsolicitud){
  const { subtotal, iva, total } = computeHeaderSums();

  const facturas = [];
  document.querySelectorAll('#tabla-facturas tr[data-row="concepto"]').forEach(tr=>{
    const idx = Number(tr.id.split('-')[1]||0);
    const f = buildFacturaForRow(idx);
    if (f) facturas.push(f);
  });

  return {
    idsolicitud: String(idsolicitud ?? ''),
    subtotal,
    iva,
    total,
    facturas
  };
}

/* ===== VALIDACIÓN de filas ===== */
function validateRow(rowIndex){
  const tr = document.getElementById(`fila-${rowIndex}`);
  if (!tr) return true;

  const isTicket = tr.dataset.ticket === '1';
  const st = rowFiles.get(rowIndex) || {};
  let ok = true;
  const errs = [];

  if (isTicket) {
    const tot = Number(tr.querySelector('[data-col="total"]')?.getAttribute('data-total-raw') || 0);
    if (!st.pdfFile) { ok=false; errs.push('Falta ticket (PDF/FOTO)'); }
    if (!(tot > 0))  { ok=false; errs.push('Falta total del ticket'); }
  } else {
    // Normal: requiere XML + PDF
    if (!st.xmlFile) { ok=false; errs.push('Falta XML'); }
    if (!st.pdfFile) { ok=false; errs.push('Falta PDF'); }
    // y si hay UUID duplicado, invalida
    const uuid = rowUuidByIndex.get(rowIndex);
    if (uuid) {
      // contar cuántas filas lo tienen
      let count = 0;
      rowUuidByIndex.forEach(u => { if (u === uuid) count++; });
      if (count > 1) { ok=false; errs.push('UUID duplicado'); }
    }
  }

  if (!ok) showRowError(rowIndex, errs);
  else clearRowError(rowIndex);

  return ok;
}



function validateAllRows(){
  // 1) validación básica por fila
  const trs = [...document.querySelectorAll('#tabla-facturas tr[data-row="concepto"]')];
  let allOk = true;
  const msgs = [];

  trs.forEach(tr=>{
    const idx = Number(tr.id.split('-')[1]||0);
    const ok = validateRow(idx);
    if (!ok) {
      allOk = false;
      const ticket = tr.dataset.ticket === '1';
      msgs.push(`Fila ${idx+1}: ${ticket ? 'Requiere ticket (PDF/FOTO) y total > 0' : 'Requiere XML y PDF / UUID único'}`);
    }
  });

  // 2) anti-duplicados global por UUID
  const seen = new Set();
  const dupRows = [];
  rowUuidByIndex.forEach((uuid, idx)=>{
    if (!uuid) return;
    if (seen.has(uuid)) dupRows.push(idx);
    else seen.add(uuid);
  });
  if (dupRows.length) {
    allOk = false;
    dupRows.forEach(idx=>{
      showRowError(idx, ['UUID duplicado']);
      clearRowXml(idx); // limpiar ese xml duplicado
    });
    msgs.push('Existen facturas duplicadas (UUID) en distintas filas.');
  }

  if (!allOk) {
    swalError('Revisa las filas marcadas en rojo:\n\n' + msgs.join('\n'));
  }
  return allOk;
}






async function guardarComprobantes() {
  if (!validateAllRows()) return;

    const pendientes = getPendingDetalleButtons();
  if (pendientes.length > 0) {
    const msg = `Aún hay ${pendientes.length} fila(s) sin detalle. Debes agregar el detalle en cada fila antes de enviar a compras.`;
    swal('Pendiente', msg, 'warning');
    focusFirstPendingRow();
    return; // bloquea el envío
  }

  // 🔹 Confirmación antes de enviar
  swal({
    title: "Enviar comprobantes",
    text: "¿Estás seguro de enviar tus comprobantes al área de compras?\n\nUna vez enviados no podrás eliminar ni modificar esta operación.",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, enviar",
    cancelButtonText: "Cancelar",
    closeOnConfirm: false,
    closeOnCancel: true
  }, async function(isConfirm) {
    if (!isConfirm) return false;

    const divLoading = window.divLoading || document.getElementById('divLoading');
    divLoading && (divLoading.style.display = 'flex');

    const idsolicitud = document.getElementById('idviatico')?.value || '';
        const codigoSolicitud  = document.getElementById('codigo_solicitud')?.value || '';
    const payload = buildFinalPayload(idsolicitud);

    const fd = new FormData();
    fd.append('payload', JSON.stringify(payload));
      fd.append('codigo_solicitud', codigoSolicitud);

    payload.facturas.forEach((f, i) => {
      const st = rowFiles.get(i) || {};
      if (st.pdfFile) fd.append(`facturas[${i}][pdf]`, st.pdfFile, st.pdfFile.name);
      if (f.tipo === 'xml' && st.xmlFile) {
        fd.append(`facturas[${i}][xml]`, st.xmlFile, st.xmlFile.name);
      }
    });

    const ajaxUrl = base_url + '/posventa/guardarComprobantes';
    try {
      const resp = await fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' });
      const text = await resp.text();
      let json = {};
      try { json = JSON.parse(text); } catch (e) {}

      if (!resp.ok || json?.success === false) {
        swal("Error", json?.message || "No se pudo guardar comprobantes", "error");
        return;
      }

      // ✅ Éxito
      swal({
        title: "Listo",
        text: "Comprobantes enviados correctamente al área de compras.",
        type: "success"
      }, function() {
        location.reload();
        setTimeout(() => {
          window.history.back();
        }, 500);
      });

    } catch (err) {
      swal("Error", err?.message || "Error al guardar comprobantes", "error");
    } finally {
      divLoading && (divLoading.style.display = 'none');
    }
  });
}









async function actualizarComprobantes() {
  if (!validateAllRows()) return;

  // 🔹 Confirmación antes de enviar
  swal({
    title: "Enviar comprobantes",
    text: "¿Estás seguro de enviar tus comprobantes al área de compras?\n\nUna vez enviados no podrás eliminar ni modificar esta operación.",
    type: "warning",
    showCancelButton: true,
    confirmButtonColor: "#3085d6",
    cancelButtonColor: "#d33",
    confirmButtonText: "Sí, enviar",
    cancelButtonText: "Cancelar",
    closeOnConfirm: false,
    closeOnCancel: true
  }, async function(isConfirm) {
    if (!isConfirm) return false;

    const divLoading = window.divLoading || document.getElementById('divLoading');
    divLoading && (divLoading.style.display = 'flex');

    const idsolicitud = document.getElementById('idviatico')?.value || '';
        const codigoSolicitud  = document.getElementById('codigo_solicitud')?.value || '';
    const payload = buildFinalPayload(idsolicitud);

    const fd = new FormData();
    fd.append('payload', JSON.stringify(payload));
      fd.append('codigo_solicitud', codigoSolicitud);

    payload.facturas.forEach((f, i) => {
      const st = rowFiles.get(i) || {};
      if (st.pdfFile) fd.append(`facturas[${i}][pdf]`, st.pdfFile, st.pdfFile.name);
      if (f.tipo === 'xml' && st.xmlFile) {
        fd.append(`facturas[${i}][xml]`, st.xmlFile, st.xmlFile.name);
      }
    });

    const ajaxUrl = base_url + '/posventa/actualizarComprobantesRechazados';
    try {
      const resp = await fetch(ajaxUrl, { method: 'POST', body: fd, credentials: 'same-origin' });
      const text = await resp.text();
      let json = {};
      try { json = JSON.parse(text); } catch (e) {}

      if (!resp.ok || json?.success === false) {
        swal("Error", json?.message || "No se pudo guardar comprobantes", "error");
        return;
      }

      // ✅ Éxito
      swal({
        title: "Listo",
        text: "Comprobantes enviados correctamente al área de compras.",
        type: "success"
      }, function() {
        location.reload();
        setTimeout(() => {
          window.history.back();
        }, 500);
      });

    } catch (err) {
      swal("Error", err?.message || "Error al guardar comprobantes", "error");
    } finally {
      divLoading && (divLoading.style.display = 'none');
    }
  });
}



















/* ===== Abrir modal y cargar filas ===== */
async function openModal(idsolicitud,codigo_solicitud){
  console.log(idsolicitud);
  // Reset de estados/uuids SIEMPRE
  rowFiles.clear();
  rowUuidByIndex.clear();
  seenUUIDs.clear();

  // UI del modal
  rowTable = "";
  document.querySelector('.modal-header').classList.replace("headerUpdate","headerRegister");
  document.querySelector('#btnActionForm').classList.replace("btn-info","btn-primary");
  document.querySelector('#btnText').innerHTML = "Guardar";
  document.querySelector('#titleModal').innerHTML = '<i class="fa fa-file-alt mr-2"></i> Adjuntar Comprobantes de Gasto';
  $('#modalFormComprobantesPosventa').modal('show');
  document.querySelector('#idjefedirecto').value = userData.id_colaborador_jefe;
  document.querySelector('#idjefedirectosuperior').value = userData.id_colaborador_jefe_superior;

  document.getElementById('idviatico').value = idsolicitud;
   document.getElementById('codigo_solicitud').value = codigo_solicitud;

  fetchComprobantes(idsolicitud);
}


  if (window.tinymce) {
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



 
async function openModalActualizarMateriales(idsolicitud, codigoSolicitud) {
  const modal = document.getElementById('modalFormCorregirMateriales');
  const inputCodigo = modal.querySelector('#codigo_solicitud');
  const idsolicitudInput = modal.querySelector('#idviatico');

  if (inputCodigo)      inputCodigo.value      = codigoSolicitud || '';
  if (idsolicitudInput) idsolicitudInput.value = idsolicitud    || '';

  rowTable = "";
  document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
  document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
  document.querySelector('#btnText').innerHTML = "Guardar";

  // 👇 YA NO LIMPIAMOS TinyMCE AQUÍ
  // if (window.tinymce && tinymce.get('txtDescripcion')) tinymce.get('txtDescripcion').setContent('');

  $('#modalFormCorregirMateriales').modal('show');
  fntAreas();
  document.querySelector('#idjefedirecto').value         = userData.id_colaborador_jefe;
  document.querySelector('#idjefedirectosuperior').value = userData.id_colaborador_jefe_superior;

  fetchMaterialesRechazados(idsolicitud);  // aquí seguramente llenas la descripción
}

function ensureTinyMCEReady(callback) {
  if (window.tinymce && tinymce.get('txtDescripcion')) {
    callback(tinymce.get('txtDescripcion'));
  } else {
    // TinyMCE todavía no está listo, reintenta en 150ms
    setTimeout(() => ensureTinyMCEReady(callback), 150);
  }
}





async function fetchMaterialesRechazados(idsolicitud) {
  const tbody   = document.querySelector('#tablaMteriales tbody');
  const ftTotal = document.getElementById('ftTotal');

  if (!tbody) {
    console.error('No se encontró el tbody de #tablaMteriales');
    return;
  }

  // === Helpers de dinero ===
  const formatMoney = (n) => {
    if (typeof toMoney === 'function') {
      return toMoney(n);
    }
    return Number(n ?? 0).toLocaleString('es-MX', {
      style: 'currency',
      currency: 'MXN',
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  };

  const parseMoneyLikeInput = (v) => {
    if (typeof window.parseMoneyLikeInput === 'function') {
      return window.parseMoneyLikeInput(v);
    }
    const s = String(v ?? '').replace(/[^\d.-]/g, '');
    const num = parseFloat(s);
    return isNaN(num) ? 0 : num;
  };

  // Recalcula el total de una fila y regresa el número
  const recalcRowTotal = (tr) => {
    const cantInput   = tr.querySelector('.js-cant-mat');
    const precioInput = tr.querySelector('.js-precio-mat');
    const tdTotal     = tr.querySelector('.js-total-mat');

    const cantidad = parseMoneyLikeInput(cantInput?.value);
    const precio   = parseMoneyLikeInput(precioInput?.value);
    const total    = cantidad * precio;

    if (tdTotal) {
      tdTotal.textContent = formatMoney(Number.isFinite(total) ? total : 0);
    }
    return Number.isFinite(total) ? total : 0;
  };

  // Recalcula el total general de la tabla (solo estatus != 0)
  const recalcGeneralTotal = () => {
    let totalG = 0;
    tbody.querySelectorAll('tr').forEach(tr => {
      if (tr.dataset.estatus === '0') return; // ignorar "eliminados"
      totalG += recalcRowTotal(tr);
    });
    if (ftTotal) {
      ftTotal.textContent = formatMoney(totalG);
    }
  };

  // Asigna eventos a una fila
  const attachRowEvents = (tr) => {
    const cantInput   = tr.querySelector('.js-cant-mat');
    const precioInput = tr.querySelector('.js-precio-mat');

    if (cantInput) {
      cantInput.addEventListener('input', () => {
        recalcRowTotal(tr);
        recalcGeneralTotal();
      });
    }

    if (precioInput) {
      // Recalcular totales mientras escribe
      precioInput.addEventListener('input', () => {
        recalcRowTotal(tr);
        recalcGeneralTotal();
      });

      // Formatear a $X,XXX.XX cuando salga del campo
      precioInput.addEventListener('blur', () => {
        const val = parseMoneyLikeInput(precioInput.value);
        if (!isNaN(val)) {
          precioInput.value = formatMoney(val);
        } else {
          precioInput.value = '';
        }
      });
    }
  };

  // Mensaje de cargando
  tbody.innerHTML = `
    <tr>
      <td colspan="8" class="text-center">Cargando…</td>
    </tr>
  `; 
  if (ftTotal) ftTotal.textContent = formatMoney(0);

  const divLoading = window.divLoading || document.getElementById('divLoading');
  divLoading && (divLoading.style.display = 'flex');

  try {
    const fd = new FormData();
    fd.append('idsolicitud', idsolicitud);

    const resp = await fetch(base_url + '/posventa/getMaterialesRechazados', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    });

    const json = await resp.json().catch(() => ({}));
    console.log('JSON materiales rechazados:', json);

    // Error en respuesta
    if (!resp.ok || !json?.success) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="text-center text-danger">
            ${json?.message || 'Error al cargar materiales rechazados.'}
          </td>
        </tr>
      `;
      return;
    }

    // === Llenar datos de la solicitud en el formulario ===
    const sol = json.solicitud || {};
    console.log('Solicitud:', sol);

        const inpidviatico = document.getElementById('idviatico');
    if (inpidviatico && sol.codigo) inpidviatico.value = sol.idsolicitud;

    const inpCodigo = document.getElementById('codigo_solicitud');
    if (inpCodigo && sol.codigo) inpCodigo.value = sol.codigo;

    const selMotivo = document.getElementById('motivo');
    if (selMotivo && sol.motivo) {
      const valor = sol.motivo;
      const opt = Array.from(selMotivo.options).find(o => o.value === valor);
      if (opt) selMotivo.value = valor;
    }

    const inputCompra = document.getElementById('lugar_compra');
    if (inputCompra && sol.lugar_compra) inputCompra.value = sol.lugar_compra;


    

// Descripción (TinyMCE o textarea normal)
if (sol.descripcion) {
  if (window.tinymce && tinymce.get('txtDescripcion')) {
    // 🟢 TinyMCE está inicializado, usamos su API
    tinymce.get('txtDescripcion').setContent(sol.descripcion);
  } else {
    // 🔹 Fallback por si TinyMCE aún no está listo
    const txtarea = document.getElementById('txtDescripcion');
    if (txtarea) txtarea.value = sol.descripcion;
  }
}


    const inpNombreUsuario = document.getElementById('nombreusuario');
    if (inpNombreUsuario && sol.nombre_completo) inpNombreUsuario.value = sol.nombre_completo;

    // === Materiales ===
    const materiales = Array.isArray(json.data) ? json.data : [];
    console.log('Materiales rechazados:', materiales);

    if (!materiales.length) {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="text-center text-muted">
            No hay materiales rechazados para corregir.
          </td>
        </tr>
      `;
      if (ftTotal) ftTotal.textContent = formatMoney(0);
      return;
    }

    const unidadesCat = [
      ['Pieza',      'H87'],
      ['Unidad',     'E48'],
      ['Kilogramo',  'KGM'],
      ['Litro',      'LTR'],
      ['Metro',      'MTR'],
      ['Kit/Juego',  'KT'],
      ['Caja',       'BX'],
      ['Paquete',    'PK'],
    ];

    let totalGeneral = 0;



    const rowsHtml = materiales.map((it) => {
      const cantidad       = Number(it.cantidad ?? 1);
      const unidad         = it.unidad || 'Pieza';
      const descripcion    = it.descripcion ?? '';
      const precioEstimado = Number(it.precioestimado ?? 0);
      const proveedor      = it.proveedor ?? '';
      const comentario     = it.comentario ?? '';
      const idmaterial     = it.idmaterial;
      const totalLinea     = Number(
        (it.total !== undefined && it.total !== null)
          ? it.total
          : (cantidad * precioEstimado)
      );

      totalGeneral += totalLinea;

      const unidadOptions = unidadesCat.map(([value, code]) => {
        const selected = (value === unidad) ? ' selected' : '';
        return `<option value="${value}" data-code="${code}"${selected}>${value}</option>`;
      }).join('');

      const precioFormateado = precioEstimado ? formatMoney(precioEstimado) : '';

      return `
        <tr data-estatus="1">
          <!-- Cantidad -->
          <td>

          <input type="hidden" class="js-estatus-mat" value="1">



            <input type="number"
                   min="0"
                   step="any"
                   class="form-control form-control-sm js-cant-mat"
                   value="${cantidad}">
            <input type="hidden" class="js-idmaterial-mat" value="${idmaterial}">
          </td>

          <!-- Unidad -->
          <td>
            <select class="form-select form-control-sm form-select-sm js-unidad-mat">
              ${unidadOptions}
            </select>
          </td>

          <!-- Descripción -->
          <td>
            <input type="text"
                   class="form-control form-control-sm js-desc-mat"
                   placeholder="Ej. martillos, pinzas, tornillos..."
                   value="${descripcion}">
          </td>

          <!-- Precio estimado -->
          <td>
            <input type="text"
                   class="form-control form-control-sm js-precio-mat"
                   placeholder="$0.00"
                   value="${precioFormateado}">
          </td>

          <!-- Proveedor sugerido --> 
          <td>
            <input type="text"
                   class="form-control form-control-sm js-prov-mat"
                   placeholder="Proveedor sugerido"
                   value="${proveedor}">
          </td>

          <!-- Motivo de rechazo --> 
          <td>
   
                   <textarea class="form-control" style="width: 120%; max-width: 600px;" disabled rows="4">${comentario}</textarea>
          </td>

                    <td>
      <!-- <input type="file" class="form-control form-control-sm input-cotizacion-file" placeholder="Cotización" accept=".pdf,.jpg,.jpeg,.png">-->
<label 
  class="btn btn-sm mb-0" 
  style="
    background-color: #6c757d; 
    color: #fff; 
    border: none; 
    padding: 4px 10px; 
    font-size: 13px; 
    border-radius: 4px; 
    cursor: pointer; 
    display: inline-flex; 
    align-items: center;
    gap: 4px;
  ">
  <i class="fa fa-paperclip"></i> Agregar
  <input 
    type="file" 
    class="d-none input-cotizacion-file" 
    accept=".pdf,.jpg,.jpeg,.png"
    onchange="handleCotizacionChange(this)">
</label>
 <div class="mt-1 js-preview-cotizacion"></div>
          </td>

          <!-- Total línea -->
          <td class="js-total-mat text-end fw-semibold">
            ${formatMoney(totalLinea)}
          </td>

          <!-- Botón eliminar (lógico) -->
          <td class="text-center">
            <button type="button"
                    class="btn btn-sm btn-outline-danger js-del-mat"
                    title="Eliminar">
              ×
            </button>
          </td>
        </tr>
      `;
    }).join('');

    tbody.innerHTML = rowsHtml;

    // Eventos de inputs y cálculo inicial
    tbody.querySelectorAll('tr').forEach(tr => {
      attachRowEvents(tr);
    });

    // Delegado para eliminar filas (solo ocultar + estatus=0)
    tbody.addEventListener('click', (e) => {
      const btn = e.target.closest('.js-del-mat');
      if (!btn) return;
      const tr = btn.closest('tr');
      if (tr) {
        tr.dataset.estatus = '0';   // marcado como eliminado
        tr.classList.add('d-none'); // oculto visualmente
        recalcGeneralTotal();       // actualizar totales sin ese material
      }
    });

    // Total general inicial
    if (ftTotal) {
      ftTotal.textContent = formatMoney(totalGeneral);
    }

  } catch (err) {
    console.error('Error en fetchMaterialesRechazados:', err);
    tbody.innerHTML = `
      <tr>
        <td colspan="8" class="text-center text-danger">
          Error al cargar materiales rechazados.
        </td>
      </tr>
    `;
    if (ftTotal) ftTotal.textContent = formatMoney(0);
  } finally {
    divLoading && (divLoading.style.display = 'none');
  }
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


function handleCotizacionChange(input) {
  const file = input.files && input.files[0];
  const td = input.closest('td');
  if (!td) return;

  const previewDiv = td.querySelector('.js-preview-cotizacion');
  if (!previewDiv) return;

  if (!file) {
    // Si quitaron el archivo, limpiamos todo
    previewDiv.innerHTML = '';
    return;
  }

  // Creamos el link "Ver documento"
  previewDiv.innerHTML = `
    <a href="#" onclick="verCotizacionTemporal(this); return false;">
      Ver documento
    </a>
  `;
}

function verCotizacionTemporal(link) {
  const td = link.closest('td');
  if (!td) return;

  const input = td.querySelector('.input-cotizacion-file');
  if (!input || !input.files || !input.files[0]) return;

  const file = input.files[0];
  const blobUrl = URL.createObjectURL(file);
  window.open(blobUrl, '_blank');
}




/* ===== Carga de conceptos (filas) ===== */
/* ===== Carga de conceptos (filas) ===== */
async function fetchComprobantesUpdate(idsolicitud) {
  const tbody = document.getElementById('tabla-facturas');
  tbody.innerHTML = `<tr><td colspan="11" class="text-center">Cargando…</td></tr>`;

  const divLoading = window.divLoading || document.getElementById('divLoading');
  divLoading && (divLoading.style.display = 'flex');

  try {
    const fd = new FormData();
    fd.append('idsolicitud', idsolicitud);

    const resp = await fetch(base_url + '/posventa/conceptosListarUpdate', {
      method: 'POST',
      body: fd,
      credentials: 'same-origin'
    });

    const json = await resp.json().catch(()=> ({}));
    if (!resp.ok || !json?.success) {
      tbody.innerHTML = `<tr><td colspan="11" class="text-center text-danger">${json?.message || 'Error al cargar'}</td></tr>`;
      return;
    }

    if (!json.data.length) {
      tbody.innerHTML = `<tr><td colspan="11" class="text-center text-muted">Sin conceptos.</td></tr>`;
      document.getElementById('sumSubtotal').value = toMoney(0);
      document.getElementById('sumIva').value = toMoney(0);
      document.getElementById('sumTotal').value = toMoney(0);
      return;
    }

    rowFiles.clear();
    rowUuidByIndex.clear();
    seenUUIDs.clear();



    const rows = json.data.map((it, i) => {
      const cantidad   = Number(it.cantidad ?? 1);
      const idmaterial = it.idmaterial;
      return `
        <tr id="fila-${i}" data-row="concepto" data-qty="${cantidad}" data-ticket="0" data-row-index="${i}">
          <td>${it.decripcion_material ?? ''}</td>
          
          <td class="text-center" data-col="xml">
            <div class="form-check mb-2">
              <input class="form-check-input" type="checkbox" id="ticket-${i}" onchange="onTicketToggle(${i}, this.checked)">
              <label class="form-check-label small" for="ticket-${i}">
                Adjuntar ticket sin XML
              </label>
            </div>
            <div class="xml-chooser d-flex flex-column align-items-center gap-1">
              <label class="btn btn-sm btn-outline-secondary mb-1">
                <i class="fa fa-file-code-o me-1"></i> Elegir XML
                <input type="file" accept=".xml" class="d-none" onchange="onXmlSelected(event, ${i})">
              </label>
              <div class="small text-truncate file-name" style="max-width:160px;"></div>
              <div class="preview-links mt-1"></div>
              <div class="status-area"></div>
            </div>
          </td>
          <td class="text-center" data-col="pdf">
            <div class="d-flex flex-column align-items-center gap-1">
              <label class="btn btn-sm btn-outline-secondary mb-1">
                <i class="fa fa-file-pdf-o me-1"></i> <span class="pdf-label-text">Elegir PDF</span>
                <input type="file" accept=".pdf" class="d-none pdf-input" onchange="onPdfSelected(event, ${i})">
              </label>
              <div class="small text-truncate file-name" style="max-width:160px;"></div>
              <div class="preview-links mt-1"></div>
              <div class="status-area"></div>
              <div class="ticket-hint small text-muted d-none">Adjuntar la foto del ticket</div>
            </div>
          </td>
          <td data-col="desc"></td>
          <td class="text-end" data-col="subtotal" data-subtotal-raw=""></td>
          <td class="text-end" data-col="iva" data-iva-raw=""></td>
          <td class="text-end" data-col="total" data-total-raw="">
            <span class="total-display"></span>
            <input type="text" class="form-control form-control-sm total-input d-none"
                   placeholder="$0.00" oninput="onManualTotalInput(event, ${i})">
            <input type="hidden" class="form-control form-control-sm idconcepto-input"
                   placeholder="ID concepto" value="${idmaterial ?? ''}">
          </td>
          <td data-col="proveedor"></td>
            <td>${it.comentarios ?? ''}</td>
        </tr>`;
    }).join('');

    tbody.innerHTML = rows;
    recalcTotals();
  } catch (err) {
    console.error(err);
    tbody.innerHTML = `<tr><td colspan="11" class="text-center text-danger">Error al cargar conceptos.</td></tr>`;
  } finally {
    divLoading && (divLoading.style.display = 'none');
  }
}






/* ===== Abrir modal y cargar filas ===== */
async function openModalUpdate(idsolicitud,codigo_solicitud){
  // Reset de estados/uuids SIEMPRE
  rowFiles.clear();
  rowUuidByIndex.clear();
  seenUUIDs.clear();

  // UI del modal
  rowTable = "";
  document.querySelector('.modal-header').classList.replace("headerUpdate","headerRegister");
  document.querySelector('#btnActionForm').classList.replace("btn-info","btn-primary");
  document.querySelector('#btnText').innerHTML = "Guardar";
  document.querySelector('#titleModal').innerHTML = '<i class="fa fa-file-alt mr-2"></i> Adjuntar Comprobantes de Gasto';
  $('#modalFormComprobantesPosventaRechazados').modal('show');
  document.querySelector('#idjefedirecto').value = userData.id_colaborador_jefe;
  document.querySelector('#idjefedirectosuperior').value = userData.id_colaborador_jefe_superior;

  document.getElementById('idviatico').value = idsolicitud;
   document.getElementById('codigo_solicitud').value = codigo_solicitud;

  fetchComprobantesUpdate(idsolicitud);
}





function finalizarSolicitud(idsolicitud, estatus, codigoSolicitud, emailSolicitante) {
  // 🟠 Si el estatus es "NO", mostrar advertencia adicional
  if (estatus === "NO") {
    swal({
      title: "Solicitud con comprobantes pendientes",
      text: "El usuario tiene facturas o comprobantes en proceso por adjuntar.\n\n¿Realmente deseas finalizar esta solicitud o prefieres esperar a que el usuario complete los documentos pendientes para poder finalizar correctamente?",
      type: "warning",
      showCancelButton: true,
      confirmButtonText: "Sí, finalizar",
      cancelButtonText: "Esperar",
      closeOnConfirm: false,
      closeOnCancel: true
    }, function(isConfirm) {
      if (isConfirm) {
        ejecutarFinalizacion(idsolicitud, codigoSolicitud, emailSolicitante); // 🔹 Ejecuta el fetch
      }
    });
  } 
  // 🟢 Si el estatus es "SI", finalizar directamente
  else if (estatus === "SI") {
    ejecutarFinalizacion(idsolicitud, codigoSolicitud, emailSolicitante);
  }
}

function ejecutarFinalizacion(idsolicitud, codigoSolicitud, emailSolicitante) {
  swal({
    title: "Finalizar solicitud",
    text: "¿Estás seguro de finalizar? Una vez finalizada **ya no podrás aprobar ni rechazar los documentos**.",
    type: "warning",
    showCancelButton: true,
    confirmButtonText: "Sí, finalizar",
    cancelButtonText: "Cancelar",
    closeOnConfirm: false,
    closeOnCancel: true
  }, function(isConfirm) {
    if (!isConfirm) return false;

    // 🔄 Mostrar loader
    const divLoading = window.divLoading || document.getElementById('divLoading');
    divLoading && (divLoading.style.display = 'flex');

    const formData = new FormData();
    formData.append('idsolicitud', idsolicitud);
    formData.append('codigoSolicitud', codigoSolicitud);
    formData.append('emailSolicitante', emailSolicitante);

    const ajaxUrl = base_url + '/posventa/finalizarSolicitud';

    fetch(ajaxUrl, {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.status) {
        // ✅ Éxito: mensaje + recarga + regreso
        swal({
          title: "Listo",
          text: "La solicitud de posventa fue finalizada correctamente.",
          type: "success"
        }, function() {
          // Recarga la página y luego regresa una vez renderizado
          location.reload();
          setTimeout(() => {
            window.history.back();
          }, 500);
        });
      } else {
        swal("Error", "Error al actualizar: " + (data.msg || "Ocurrió un error inesperado."), "error");
      }
    })
    .catch(error => {
      console.error('Error:', error);
      swal("Error", "Hubo un problema al conectar con el servidor.", "error");
    })
    .finally(() => {
      // 🔄 Ocultar loader
      divLoading && (divLoading.style.display = 'none');
    });
  });
}


















// detalle-solicitud-posventa.js
(function () {
  const formId = 'formDetalleMaterial';

  const RESPONSABLES_ENDPOINT = 'https://viaticos.ldrhumanresources.com/viaticos/posventa/getSolicitantesPosventa';
  const ENDPOINT_VERIFICAR_UNIDAD = 'https://ldrflotillainterna.ldrhumanresources.com/Servidor/endpoints/verificar_asignacion_unidad_interna.php';
  const ajaxUrl = base_url + '/posventa/guardarDetalleMaterial';

  function qs(sel, ctx = document) { return ctx.querySelector(sel); }
  function qsa(sel, ctx = document) { return Array.from(ctx.querySelectorAll(sel)); }
  function getSelValueAndText(select) {
    if (!select) return { value: '', text: '' };
    const opt = select.selectedOptions && select.selectedOptions[0];
    return { value: select.value || '', text: opt ? (opt.textContent || '').trim() : '' };
  }
  function getRadioChecked(name, ctx = document) {
    const r = ctx.querySelector(`input[name="${name}"]:checked`);
    return r ? r.value : '';
  }

  // ===== Mostrar/Ocultar Cliente/Proyecto =====
  function updateVisibility(destination) {
    const grupoProyecto = qs('#grupoProyecto');
    const grupoCliente  = qs('#grupoCliente');
    const inputProyecto = qs('#nombre_proyecto');
    const selectCliente = qs('#cliente_asignado');

    inputProyecto && (inputProyecto.required = false);
    selectCliente && (selectCliente.required = false);

    if (destination === 'proyecto') {
      grupoProyecto?.classList.remove('d-none');
      grupoCliente?.classList.add('d-none');
      inputProyecto && (inputProyecto.required = true);
      if (selectCliente) selectCliente.value = '';
    } else if (destination === 'cliente') {
      grupoCliente?.classList.remove('d-none');
      grupoProyecto?.classList.add('d-none');
      selectCliente && (selectCliente.required = true);
      if (inputProyecto) inputProyecto.value = '';
    } else {
      grupoProyecto?.classList.add('d-none');
      grupoCliente?.classList.add('d-none');
    }
  }

  function bindRadioLogic(form) {
    if (form.dataset.radiosBound) return; // evita duplicar
    const radios = qsa('input[name="destino_material"]', form);
    radios.forEach(r => r.addEventListener('change', () => updateVisibility(r.value)));
    form.dataset.radiosBound = '1';
  }

  function resetForm(form) {
    form.reset();
    form.classList.remove('was-validated');
    updateVisibility(null);
    resetGrupoUnidades();
  }

  function loadHiddenContextFromModal(form) {
    const modal = $('#modalDetalleSolicitudPosventa');
    const idx = modal.data('row-index');
    if (typeof idx !== 'undefined') {
      const idxInput = qs('#row_index_detalle', form);
      if (idxInput) idxInput.value = idx;
    }
  }

function validarCamposObligatorios(form) {
  const selResp = qs('#responsable_material', form);
  const { value: respVal } = getSelValueAndText(selResp);
  if (!respVal) return { ok: false, msg: 'Selecciona un responsable del material.' };

  const destino = getRadioChecked('destino_material', form);
  if (!destino) return { ok: false, msg: 'Elige si el material es para Cliente o Proyecto.' };

  const selTipo = qs('#tipo_producto', form);
  const { value: tipoVal } = getSelValueAndText(selTipo);
  if (!tipoVal) return { ok: false, msg: 'Selecciona el tipo de producto.' };

  const vinTrabajado = (qs('#vin_trabajado', form)?.value || '').trim();
  if (!vinTrabajado) return { ok: false, msg: 'Escribe el VIN trabajado.' };

  if (destino === 'cliente') {
    const nomCliente = (qs('#cliente_asignado', form)?.value || '').trim();
    if (!nomCliente) return { ok: false, msg: 'Escribe el nombre del cliente.' };
  } else if (destino === 'proyecto') {
    const nomProy = (qs('#nombre_proyecto', form)?.value || '').trim();
    if (!nomProy) return { ok: false, msg: 'Escribe el nombre del proyecto.' };
  }

  // ===============================
  // Validación de UNIDADES
  // ===============================
  const grupoUni = document.getElementById('grupoUnidades');
  const selUni   = document.getElementById('unidad_asignada');

  if (grupoUni && !grupoUni.classList.contains('d-none') && selUni) {
    const { value: uniVal } = getSelValueAndText(selUni);

    // 1) Siempre debe seleccionar algo (unidad o "Otro")
    if (!uniVal) {
      return {
        ok: false,
        msg: 'Selecciona una unidad asignada al responsable o la opción "Otro".'
      };
    }

    // 2) Si eligió "otro", el campo unidad_otro es obligatorio
    if (uniVal === 'otro') {
      const unidadOtro = (qs('#unidad_otro', form)?.value || '').trim();
      if (!unidadOtro) {
        return {
          ok: false,
          msg: 'Escribe el VIN trabajado cuando seleccionas la opción "Otro".'
        };
      }
    }
  }

  return { ok: true };
}

  // ===== Envío (solo se vincula una vez) =====
  function handleSubmit(form) {
    if (form.dataset.submitBound) return; // 🔹 Evita doble listener
    form.dataset.submitBound = '1';

    form.addEventListener('submit', async function (e) {
      e.preventDefault();

      if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
      }
      const v = validarCamposObligatorios(form);
      if (!v.ok) {
        swal('Faltan datos', v.msg, 'warning');
        return;
      }

      const selResp = qs('#responsable_material', form);
      const selTipo = qs('#tipo_producto', form);
      const vinTrabajado = qs('#vin_trabajado', form);
      const unidadOtro = qs('#unidad_otro', form);
      const resp = getSelValueAndText(selResp);
      const selUni = qs('#unidad_asignada', form);
      const uni = getSelValueAndText(selUni);
      const destino = getRadioChecked('destino_material', form);
      const selCli = qs('#cliente_asignado', form);
      const cli = getSelValueAndText(selCli);
      const nomProy = (qs('#nombre_proyecto', form)?.value || '').trim();

      const payload = {
        idmaterial_detalle: qs('#idmaterial_detalle')?.value || '',
        row_index_detalle : qs('#row_index_detalle')?.value || '',
        responsable_id    : resp.value,
        responsable_nombre: resp.text,
        unidad_id         : uni.value || '',
        unidad_texto      : uni.text  || '',
        unidad_otro      : unidadOtro.value  || '',
        destino_material  : destino,
        cliente_value     : destino === 'cliente' ? cli.value : '',
        cliente_texto     : destino === 'cliente' ? cli.text  : '',
        nombre_proyecto   : destino === 'proyecto' ? nomProy : '',
        tipo_producto: selTipo.value,
        vin_trabajado: vinTrabajado.value
      };

      const divLoading = window.divLoading || document.getElementById('divLoading');

      try {
        divLoading && (divLoading.style.display = 'flex');
        const fd = new FormData();
        Object.entries(payload).forEach(([k, v]) => fd.append(k, v));

        const respFetch = await fetch(base_url + '/posventa/guardarDetalleMaterial', {
          method: 'POST',
          body: fd
        });
        const data = await respFetch.json().catch(() => ({}));
        if (!respFetch.ok) throw new Error('HTTP no OK');

        // if (data.status) {
        //   swal('Listo', data.msg || 'El detalle se guardó correctamente.', 'success');
        //   $('#modalDetalleSolicitudPosventa').modal('hide');
        // } else {
        //   swal('Atención', data.msg || 'No fue posible guardar el detalle.', 'warning');
        // }


        if (data.status) {
  swal('Listo', data.msg || 'El detalle se guardó correctamente.', 'success');
  $('#modalDetalleSolicitudPosventa').modal('hide');

  // 🔽🔽🔽 NUEVO: ocultar botón "Agregar detalle" de la fila afectada
  try {
    const idx = (qs('#row_index_detalle')?.value || '').toString();
    if (idx) {
      const tr = document.querySelector(`tr[data-row-index="${idx}"]`);
      if (tr) {
        const btn = tr.querySelector('.btn-agregar-detalle');
        btn && btn.classList.add('d-none'); // lo ocultamos

        // (Opcional) Marca visual de que la fila ya está completa
        tr.classList.add('detalle-ok'); 
        // (Opcional) Si tienes una columna para estado:
        const tdEstado = tr.querySelector('td[data-col="estado_detalle"]');
        if (tdEstado) tdEstado.innerHTML = '<span class="badge bg-success">Detalle agregado</span>';
      }
    }
  } catch (e) {
    console.warn('No se pudo ocultar el botón de la fila:', e);
  }
}








      } catch (err) {
        console.error('[guardarDetalleMaterial]', err);
        swal('Error', 'Ocurrió un problema al guardar el detalle.', 'error');
      } finally {
        divLoading && (divLoading.style.display = 'none');
      }
    });
  }

  // =========================
  // Catálogo de responsables
  // =========================
  function setSelectLoading(selectEl, isLoading) {
    if (!selectEl) return;
    if (isLoading) {
      selectEl.innerHTML = '<option value="" disabled selected>Cargando responsables…</option>';
    }
  }

  function normalizeFirstOption(optionsHtml) {
    return optionsHtml.replace(/<option\s+value=["']?0["']?[^>]*>/i, '<option value="0" disabled selected>');
  }

  async function loadResponsablesSelect(selectEl, preselectId = null) {
    if (!selectEl) return;
    setSelectLoading(selectEl, true);

    try {
      const resp = await fetch(RESPONSABLES_ENDPOINT, { method: 'GET' });
      const htmlOptions = await resp.text();
      if (!resp.ok || !htmlOptions) throw new Error('Respuesta no válida');
      const normalized = normalizeFirstOption(htmlOptions.trim());
      selectEl.innerHTML = normalized;

      if (preselectId) {
        selectEl.value = String(preselectId);
        selectEl.dispatchEvent(new Event('change', { bubbles: true }));
      }
    } catch (err) {
      console.error('[loadResponsablesSelect]', err);
      selectEl.innerHTML = '<option value="" disabled selected>No se pudo cargar el catálogo de responsables.</option>';
    }
  }

  // =========================
  // Unidades por responsable
  // =========================
  function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function resetGrupoUnidades() {
    const grupo = document.getElementById('grupoUnidades');
    const sel = document.getElementById('unidad_asignada');
    const help = document.getElementById('unidadesHelp');
    if (sel) {
      sel.innerHTML = '<option value="" selected disabled>Seleccione un responsable para consultar…</option>';
      sel.required = false;
    }
    if (help) {
      help.textContent = '';
      help.classList.add('d-none');
    }
    grupo && grupo.classList.add('d-none');
  }

  function setUnidadesLoading() {
    const grupo = document.getElementById('grupoUnidades');
    const sel = document.getElementById('unidad_asignada');
    if (sel) sel.innerHTML = '<option value="" selected disabled>Cargando unidades…</option>';
    grupo && grupo.classList.remove('d-none');
  }

 function handleUnidadChange() {
  const sel = document.getElementById('unidad_asignada');
  const divUnidadOtro = document.getElementById('divUnidadOtro');
  const inpOtro = document.getElementById('unidad_otro');
  if (!sel || !divUnidadOtro) return;

  const val = sel.value;

  if (val === '0') {
    // Mostrar captura manual
    divUnidadOtro.classList.remove('d-none');
    if (inpOtro) {
      inpOtro.required = true;
      inpOtro.focus();
    }
    sel.required = false; // ya no obligamos un id_unidad
  } else {
    // Ocultar captura manual
    divUnidadOtro.classList.add('d-none');
    if (inpOtro) {
      inpOtro.required = false;
      inpOtro.value = '';
    }
    sel.required = true;
  }
}

function renderUnidades(unidades) {
  const grupo = document.getElementById('grupoUnidades');
  const sel   = document.getElementById('unidad_asignada');
  const help  = document.getElementById('unidadesHelp');
  const divUnidadOtro = document.getElementById('divUnidadOtro');
  const inpOtro = document.getElementById('unidad_otro');

  if (!grupo || !sel) return;

  // Aseguramos el change sólo una vez
  if (!sel.dataset.hasUnidadChange) {
    sel.addEventListener('change', handleUnidadChange);
    sel.dataset.hasUnidadChange = '1';
  }

  // ==========================
  //  SIN UNIDADES ASIGNADAS
  // ==========================
  if (!Array.isArray(unidades) || !unidades.length) {
    // Solo opción "Otro", seleccionada por defecto
    sel.innerHTML = '<option value="0" selected>Otro…</option>';

    if (help) {
      help.textContent = 'El responsable seleccionado no tiene unidades asignadas. Capture el VIN trabajado en el campo de abajo.';
      help.classList.remove('d-none');
    }

    grupo.classList.remove('d-none');

    // Mostrar de inmediato el campo VIN Otro
    if (divUnidadOtro) {
      divUnidadOtro.classList.remove('d-none');
    }
    if (inpOtro) {
      inpOtro.required = true;
      inpOtro.focus();
    }
    sel.required = false; // porque ahora es obligatorio el VIN manual

    return;
  }

  // ==========================
  //  CON UNIDADES ASIGNADAS
  // ==========================

  const opts = ['<option value="" selected disabled>Seleccione una unidad…</option>']
    .concat(unidades.map(u => {
      const vin  = (u.vin ?? '').toString();
      const idU  = (u.id_unidad ?? '').toString();
      const title = [
        u.nombre_modelo ? `Modelo: ${u.nombre_modelo}` : '',
        u.placa        ? `Placa: ${u.placa}` : '',
        u.numero_motor ? `Motor: ${u.numero_motor}` : ''
      ].filter(Boolean).join(' · ');

      return `<option value="${idU}" title="${escapeHtml(title)}">${escapeHtml(vin)}</option>`;
    }))
    // 👉 opción "Otro" al final
    .concat('<option value="0">Otro…</option>')
    .join('');

  sel.innerHTML = opts;
  sel.required = true;

  if (help) {
    help.textContent = '';
    help.classList.add('d-none');
  }

  // Ocultamos el campo VIN Otro al inicio
  if (divUnidadOtro) {
    divUnidadOtro.classList.add('d-none');
  }
  if (inpOtro) {
    inpOtro.required = false;
    inpOtro.value = '';
  }

  grupo.classList.remove('d-none');
}



  async function verificarAsignacionPorResponsable(idColaborador) {
    const body = new URLSearchParams();
    body.append('id_colaborador', idColaborador);

    const resp = await fetch(ENDPOINT_VERIFICAR_UNIDAD, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
      body
    });
    const data = await resp.json();
    if (!resp.ok) throw new Error('HTTP no OK');
    return data;
  }

  // ===== Modal =====
  $(document).on('shown.bs.modal', '#modalDetalleSolicitudPosventa', function () {
    const form = qs('#' + formId);
    if (!form) return;

    resetForm(form);
    bindRadioLogic(form);
    handleSubmit(form); // ya no se duplica
    loadHiddenContextFromModal(form);

    const selectResp = form.querySelector('#responsable_material');
    const preselectedIdColaborador = $(this).data('id_colaborador') || null;

    loadResponsablesSelect(selectResp, preselectedIdColaborador);

    if (!selectResp.dataset.boundChange) {
      selectResp.addEventListener('change', async function () {
        const idColab = this.value;
        if (!idColab) {
          resetGrupoUnidades();
          return;
        }

        try {
          setUnidadesLoading();
          const result = await verificarAsignacionPorResponsable(idColab);
          if (result?.status === 'success' && result?.tiene_asignacion) {
            renderUnidades(result.unidades || []);
          } else {
            renderUnidades([]);
          }
        } catch (err) {
          console.error('[verificarAsignacionPorResponsable]', err);
          const sel = document.getElementById('unidad_asignada');
          const grupo = document.getElementById('grupoUnidades');
          if (sel) sel.innerHTML = '<option value="" selected disabled>Error al consultar unidades</option>';
          grupo && grupo.classList.remove('d-none');
        }
      });
      selectResp.dataset.boundChange = '1';
    }
  });

})();



// Devuelve los botones de "Agregar detalle" que aún están visibles (no ocultos)
function getPendingDetalleButtons() {
  return Array.from(document.querySelectorAll('.btn-agregar-detalle'))
    .filter(btn => !btn.classList.contains('d-none') && btn.offsetParent !== null);
}

// (Opcional) resalta la primera fila pendiente para guiar al usuario
function focusFirstPendingRow() {
  const pending = getPendingDetalleButtons();
  if (!pending.length) return;
  const btn = pending[0];
  const tr = btn.closest('tr');
  if (tr) {
    tr.classList.add('detalle-pendiente');
    tr.scrollIntoView({ behavior: 'smooth', block: 'center' });
    setTimeout(() => tr.classList.remove('detalle-pendiente'), 2000);
  }
}


// function aprobarTodos() {
//   const filas = document.querySelectorAll('#tablaConceptos tbody tr');
//   filas.forEach(tr => {

//     // Buscar los botones Aprobar en cada fila
//     const btn = tr.querySelector('.btn-success.btn-xxs');
//         console.log(btn);
//     if (btn && !btn.disabled) {
//       // Extraer idmaterial e idsolicitud desde el atributo onclick del botón
//       const onclickAttr = btn.getAttribute('onclick');
//       const matches = onclickAttr.match(/evaluarMaterialDirector\(this,\s*'(\d+)',\s*(\d+),\s*(\d+)\)/);

//       console.log(onclickAttr);

//       if (matches) {
//         const estado = matches[1];  // siempre será '3' para aprobar
//         const idmaterial = parseInt(matches[2]);
//         const idsolicitud = parseInt(matches[3]);
//         // Ejecutar directamente
//         evaluarMaterialDirector(btn, estado, idmaterial, idsolicitud);
//       }
//     }
//   });
// }


function aprobarTodos() {
  console.log('click aprobarTodos()');
  const filas = document.querySelectorAll('#tablaConceptos tbody tr');

  filas.forEach(tr => {
    // Botón verde DEL DIRECTOR en la fila
    const btnAprobarDir = tr.querySelector('button.btn-success.btn-xxs[onclick*="evaluarMaterialDirector"]');
    if (btnAprobarDir && !btnAprobarDir.disabled) {
      btnAprobarDir.click();
    }
  });
}

function rechazarTodos() {
  console.log('click rechazarTodos()');
  const filas = document.querySelectorAll('#tablaConceptos tbody tr');

  filas.forEach(tr => {
    // Botón rojo DEL DIRECTOR en la fila
    const btnRechazarDir = tr.querySelector('button.btn-danger.btn-xxs[onclick*="evaluarMaterialDirector"]');
    if (btnRechazarDir && !btnRechazarDir.disabled) {
      btnRechazarDir.click();
    }
  });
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

