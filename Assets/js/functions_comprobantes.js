  

// function modalAgregarComprobantes(idconcepto, idviatico, numDias, fechaInicial = null, total_comprobado) {
//   console.log(rfcEmpresa);
//   conceptoActual = idconcepto;
//     viaticoActual = idviatico;
//   // document.getElementById('titleModalComprobante').innerText = `Adjuntar Comprobantes - ${idconcepto}`;
//   document.getElementById('titleModalComprobante').innerText = `Adjuntar Comprobantes`;
//   const contenedor = document.getElementById('contenedorDias');
//   contenedor.innerHTML = '';

//     // ✅ Reiniciar el resumen y el input al abrir el modal
//   const resumenTotal = document.getElementById('resumenTotalGastos');
//   if (resumenTotal) resumenTotal.innerText = 'Total: $0.00';

//   // const inputTotal = document.getElementById('totalGastosFactura');
//   // if (inputTotal) inputTotal.value = '';

//     // ✅ Limpiar array/set de UUIDs
//   facturasAdjuntadas.clear();

//   let fechaBase;
//   if (fechaInicial) {
//     const [anio, mes, dia] = fechaInicial.split('-').map(Number);
//     fechaBase = new Date(anio, mes - 1, dia);
//   } else {
//     fechaBase = new Date();
//   }

//  const tipos = ['Desayuno', 'Comida', 'Cena'];

// for (let i = 0; i < numDias; i++) {
//   const fecha = new Date(fechaBase);
//   fecha.setDate(fechaBase.getDate() + i);
//   const fechaFormateada = fecha.toISOString().split('T')[0];

//   const div = document.createElement('div');
//   div.className = 'bg-section';

//   let contenido = `<strong>📅 Día ${i + 1} (${fecha.toLocaleDateString()})</strong><br>`;

//   tipos.forEach(tipo => {
//     contenido += `
//       <h3>${tipo}</h3>
//       <input type="hidden" name="fechas[]" value="${fechaFormateada}">
//       <input type="hidden" name="tipos[]" value="${tipo}"> <!-- 👈 INPUT OCULTO PARA EL TIPO -->

//       <div class="mb-2">
//         <label class="form-label fw-semibold">Archivo XML (obligatorio):</label>
//         <input type="file" class="form-control mb-2" accept=".xml" required onchange="procesarXMLDinamico(this)">
//         <div class="datos-xml mt-2"></div>
//       </div>

//       <div class="mb-2">
//         <label class="form-label fw-semibold">Archivo PDF o Imagen (opcional):</label>
//         <input type="file" class="form-control mb-2" accept="application/pdf,image/*">
//       </div>

//       <div>
//         <label class="form-label fw-semibold">Comentario:</label>
//         <textarea class="form-control" rows="2" placeholder="Comentario para este comprobante"></textarea>
//       </div>
//     `;
//   });

//   div.innerHTML = contenido;
//   contenedor.appendChild(div);
// }


//   document.querySelector('#idconcepto').value = idconcepto;
//     document.querySelector('#idviatico').value = idviatico;

//             // Establece el valor en el input con id="totalGastosFactura"
//   const inputTotald = document.getElementById('totalGastosFactura');
//   if (inputTotald) {
//     inputTotald.value = total_comprobado;
//   }else {
//   console.warn('No se encontró el input con id totalGastosFactura');
// }

//   $('#modalFormAddComprobantes').modal('show');


// }
  const divLoading = document.querySelector('#divLoading');
// Array global para guardar UUIDs ya adjuntados en este modal
    const facturasAdjuntadas = new Set();
// Objeto para almacenar temporalmente los datos de cada XML procesado por UUID
const datosFacturas = {};


const facturasAgregadas = new Set();


function procesarXMLDinamico(inputFile) {
  const archivo = inputFile.files[0];
  const formData = new FormData();
  formData.append('archivoXML', archivo);

  const idconcepto = document.getElementById('idconcepto').value;
  const idviatico = document.getElementById('idviatico').value;

    formData.append('idviatico', idviatico);

  const ajaxUrl = base_url + '/Comprobantesgenerales/procesarXML';
  const fila = inputFile.closest('tr');

  // Enlaces de preview: asegúralos ocultos por defecto
  const xmlPreview = getXmlPreview(fila);
  if (xmlPreview) {
    // Ocultar (se mostrará sólo si hay archivo válido)
    revokeBlob(xmlPreview);
    xmlPreview.classList.add('d-none');
    xmlPreview.removeAttribute('href');
    xmlPreview.textContent = 'Ver XML';
  }

  const divLoading = document.querySelector('#divLoading');
  if (divLoading) divLoading.style.display = 'flex';

  fetch(ajaxUrl, { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
      if (!data.success) {
        // ✋ Falló el procesamiento: limpiar input y ocultar link XML
        inputFile.value = '';
        if (xmlPreview) {
          revokeBlob(xmlPreview);
          xmlPreview.classList.add('d-none');
          xmlPreview.removeAttribute('href');
          xmlPreview.textContent = 'Ver XML';
        }

              limpiarFilaCompleta(fila, { limpiarXML: true });
        swal("Error", data.message || "Ocurrió un error inesperado.", "error");
        return;
      }

      const uuidNuevo = data.uuid;

      // Si la fila ya tenía UUID previo, retíralo del Set
      const uuidPrevio = fila.dataset.uuid;
      if (uuidPrevio && facturasAgregadas.has(uuidPrevio)) {
        facturasAgregadas.delete(uuidPrevio);
      }

      // Evitar duplicados
      if (facturasAgregadas.has(uuidNuevo)) {


              limpiarFilaCompleta(fila, { limpiarXML: true });
        swal("Atención", "La factura ya fue agregada anteriormente.", "warning");
        // Limpia el input actual y oculta el preview XML
        inputFile.value = '';
        if (xmlPreview) {
          revokeBlob(xmlPreview);
          xmlPreview.classList.add('d-none');
          xmlPreview.removeAttribute('href');
          xmlPreview.textContent = 'Ver XML';
        }
        return;
      }

      facturasAgregadas.add(uuidNuevo);
      fila.dataset.uuid = uuidNuevo;

      // Escribir montos
      const inputSubtotal    = fila.querySelector('input.subtotal');
      const inputIva         = fila.querySelector('input.iva');
      const inputTotal       = fila.querySelector('input.total');
      const inputDescripcion = fila.querySelector('textarea');

      const subNum = toNumberSafe(data.subtotal);
      const ivaNum = toNumberSafe(data.iva);
      const totNum = toNumberSafe(data.total);

      if (inputSubtotal)    inputSubtotal.value    = formatMonto(subNum);
      if (inputIva)         inputIva.value         = formatMonto(ivaNum);
      if (inputTotal)       inputTotal.value       = formatMonto(totNum);
      if (inputDescripcion) inputDescripcion.value = data.descripcion || inputDescripcion.value;

      // Mostrar link "Ver XML" sólo si hay archivo
      if (archivo) setBlobLink(xmlPreview, archivo, 'Ver XML');

      // Recalcular totales por día
      recalcularTotalesPorDia(fila.closest('table'));

      // Globales
      const globalSubtotal = document.getElementById('comprobado_subtotal');
      const globalIva      = document.getElementById('comprobado_iva');
      const globalTotal    = document.getElementById('comprobado_total');

      if (globalSubtotal) {
        const actual = toNumberSafe(globalSubtotal.value);
        globalSubtotal.value = formatMonto(actual + subNum);
      }
      if (globalIva) {
        const actual = toNumberSafe(globalIva.value);
        globalIva.value = formatMonto(actual + ivaNum);
      }
      if (globalTotal) {
        const actual = toNumberSafe(globalTotal.value);
        globalTotal.value = formatMonto(actual + totNum);
      }


            // 3) Guardar datos del XML en los inputs ocultos
      fila.querySelector('.xml-uuid')?.setAttribute('value', data.uuid ?? '');
      fila.querySelector('.xml-folio')?.setAttribute('value', data.folio_factura ?? '');
      fila.querySelector('.xml-fecha')?.setAttribute('value', data.fecha_comprobante ?? '');
      fila.querySelector('.xml-rfc')?.setAttribute('value', data.rfc_proveedor ?? '');
      fila.querySelector('.xml-proveedor')?.setAttribute('value', data.proveedor ?? '');
      fila.querySelector('.xml-tiporelacion')?.setAttribute('value', data.tiporelacion ?? '');
      fila.querySelector('.xml-cfdirelacionado')?.setAttribute('value', data.cfdirelacionado ?? '');
      fila.querySelector('.xml-lugarexpedicion')?.setAttribute('value', data.lugarexpedicion ?? '');

      // Payload hacia tu agregador
      const fecha = fila.querySelector('input[name="fechas[]"]').value || '';
      const archivoXML = inputFile.files[0];
      const inputPDF   = fila.querySelector('input[type="file"][accept="application/pdf,image/*"]');
      const archivoPDF = (inputPDF && inputPDF.files.length > 0) ? inputPDF.files[0] : null;
      const comentario = inputDescripcion ? inputDescripcion.value : '';

      const conceptoTexto = 
        fila.querySelector('input[name="tipos[]"]')?.value ||
        fila.querySelector('td:first-child input')?.value ||
        fila.querySelector('td:first-child').textContent.trim();

      // agregarFacturaAConcepto(
      //   idconcepto,
      //   idviatico,
      //   fecha,
      //   archivoXML,
      //   archivoPDF,
      //   comentario,
      //   subNum,
      //   ivaNum,
      //   totNum,
      //   conceptoTexto,
      //   data.uuid,
      //   data.folio_factura,
      //   data.fecha_comprobante,
      //   data.rfc_proveedor,
      //   data.proveedor,
      //   data.tiporelacion,
      //   data.cfdirelacionado,
      //   toNumberSafe(document.getElementById('comprobado_subtotal')?.value),
      //   toNumberSafe(document.getElementById('comprobado_iva')?.value),
      //   toNumberSafe(document.getElementById('comprobado_total')?.value)
      // );
    })
    .catch(err => {
      console.error(err);
      // En cualquier error de red/parse: limpiar input y ocultar link XML
      inputFile.value = '';
      const fila = inputFile.closest('tr');
      const xmlPreview = getXmlPreview(fila);
      if (xmlPreview) {
        revokeBlob(xmlPreview);
        xmlPreview.classList.add('d-none');
        xmlPreview.removeAttribute('href');
        xmlPreview.textContent = 'Ver XML';
      }
      swal("Error", "No se pudo procesar el XML. Inténtalo de nuevo.", "error");
    })
    .finally(() => {
      if (divLoading) divLoading.style.display = 'none';
    });
}





// function recalcularTotalesPorDia(tabla) {
//     let subtotal = 0, iva = 0, total = 0;

//     tabla.querySelectorAll('tbody input.subtotal').forEach(input => {
//         subtotal += parseFloat(input.value) || 0;
//     });
//     tabla.querySelectorAll('tbody input.iva').forEach(input => {
//         iva += parseFloat(input.value) || 0;
//     });
//     tabla.querySelectorAll('tbody input.total').forEach(input => {
//         total += parseFloat(input.value) || 0;
//     });

//     tabla.querySelector('.total-subtotal-dia').value = subtotal.toFixed(2);
//     tabla.querySelector('.total-iva-dia').value = iva.toFixed(2);
//     tabla.querySelector('.total-total-dia').value = total.toFixed(2);
// }

// function recalcularTotalesPorDia(tabla) {
//   let subtotal = 0, iva = 0, total = 0;

//   tabla.querySelectorAll('tbody input.subtotal').forEach(input => {
//     subtotal += parseFloat(input.value) || 0;
//   });
//   tabla.querySelectorAll('tbody input.iva').forEach(input => {
//     iva += parseFloat(input.value) || 0;
//   });
//   tabla.querySelectorAll('tbody input.total').forEach(input => {
//     total += parseFloat(input.value) || 0;
//   });

//   tabla.querySelector('.total-subtotal-dia').value = subtotal.toFixed(2);
//   tabla.querySelector('.total-iva-dia').value = iva.toFixed(2);
//   tabla.querySelector('.total-total-dia').value = total.toFixed(2);
// }

function recalcularTotalesPorDia(tabla) {
  let subtotal = 0, iva = 0, total = 0;

  tabla.querySelectorAll('tbody input.subtotal').forEach(input => {
    subtotal += toNumberSafe(input.value);
  });
  tabla.querySelectorAll('tbody input.iva').forEach(input => {
    iva += toNumberSafe(input.value);
  });
  tabla.querySelectorAll('tbody input.total').forEach(input => {
    total += toNumberSafe(input.value);
  });

  const outSub = tabla.querySelector('.total-subtotal-dia');
  const outIva = tabla.querySelector('.total-iva-dia');
  const outTot = tabla.querySelector('.total-total-dia');

  if (outSub) outSub.value = formatMonto(subtotal);
  if (outIva) outIva.value = formatMonto(iva);
  if (outTot) outTot.value = formatMonto(total);
}

// Convierte cadenas como "18,086.89", "$ 1,234.50", "1.234,56" → número JS
function toNumberSafe(v) {
  if (typeof v === 'number') return v;
  if (v == null) return 0;
  let s = String(v).trim();
  if (!s) return 0;

  // Deja solo dígitos, +-, punto y coma
  s = s.replace(/[^\d,.\-]/g, '');

  const hasComma = s.includes(',');
  const hasDot = s.includes('.');

  if (hasComma && hasDot) {
    // Si hay ambos, el ÚLTIMO separador suele ser decimal.
    const lastComma = s.lastIndexOf(',');
    const lastDot = s.lastIndexOf('.');
    const decimalIsComma = lastComma > lastDot;
    if (decimalIsComma) {
      s = s.replace(/\./g, ''); // puntos = miles
      s = s.replace(',', '.');  // coma = decimal
    } else {
      s = s.replace(/,/g, '');  // comas = miles
      // punto ya es decimal
    }
  } else if (hasComma && !hasDot) {
    // Solo coma: podría ser decimal o miles.
    // Heurística: si hay 1 coma y al final hay 1-2 dígitos → decimal.
    const parts = s.split(',');
    const last = parts[parts.length - 1];
    if (/^\d{1,2}$/.test(last)) {
      s = s.replace(/\./g, ''); // por si acaso hubiera puntos sueltos
      s = s.replace(/,/g, '.'); // coma = decimal
    } else {
      s = s.replace(/,/g, '');  // coma = miles
    }
  } else {
    // Solo punto o sin separadores → parse normal
  }

  const n = parseFloat(s);
  return isNaN(n) ? 0 : n;
}

// Formatea con miles y 2 decimales (estilo MX)
function formatMonto(n) {
  const num = toNumberSafe(n);
  return num.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}





// Habilita/inhabilita modo "ticket sin XML" en la fila
function toggleTicketFila(chk) {
  const fila = chk.closest('tr');

  const xmlInput     = fila.querySelector('.inputXml');
  const xmlPreview   = fila.querySelector('.preview-xml');
  const pdfInput     = fila.querySelector('.inputPdf');
  const pdfPreview   = fila.querySelector('.preview-pdf');

  const inputSubtotal = fila.querySelector('input.subtotal');
  const inputIva      = fila.querySelector('input.iva');
  const inputTotal    = fila.querySelector('input.total');
  const txtDesc       = fila.querySelector('textarea');

  const esTicket = chk.checked === true;

  // 🔹 Limpieza de valores
  if (xmlInput) xmlInput.value = '';
  if (pdfInput) pdfInput.value = '';
  if (inputSubtotal) inputSubtotal.value = '';
  if (inputIva) inputIva.value = '';
  if (inputTotal) inputTotal.value = '';
  if (txtDesc) txtDesc.value = '';

  // 🔹 Ocultar previews
  if (xmlPreview) {
    xmlPreview.classList.add('d-none');
    xmlPreview.removeAttribute('href');
    xmlPreview.textContent = 'Ver XML';
  }
  if (pdfPreview) {
    pdfPreview.classList.add('d-none');
    pdfPreview.removeAttribute('href');
    pdfPreview.textContent = 'Ver PDF';
  }

  if (esTicket) {
    // XML fuera de juego
    if (xmlInput) {
      xmlInput.required = false;
      xmlInput.disabled = true;
      xmlInput.classList.add('d-none');
    }

    // Ocultar SOLO los inputs de Subtotal/IVA
    if (inputSubtotal) inputSubtotal.classList.add('d-none');
    if (inputIva) inputIva.classList.add('d-none');

    // Habilitar textarea y total
    if (txtDesc) { txtDesc.readOnly = false; txtDesc.required = true; }
    if (inputTotal) { inputTotal.readOnly = false; inputTotal.required = true; }

    // PDF como "Ver Ticket" si se sube archivo
    if (pdfPreview && !pdfPreview.classList.contains('d-none')) {
      pdfPreview.textContent = 'Ver Ticket';
    }
  } else {
    // Reactivar XML
    if (xmlInput) {
      xmlInput.required = true;
      xmlInput.disabled = false;
      xmlInput.classList.remove('d-none');
    }

    // Mostrar inputs de Subtotal/IVA
    if (inputSubtotal) inputSubtotal.classList.remove('d-none');
    if (inputIva) inputIva.classList.remove('d-none');

    // Bloquear textarea y total
    if (txtDesc) { txtDesc.readOnly = true; txtDesc.required = false; }
    if (inputTotal) { inputTotal.readOnly = true; inputTotal.required = false; }

    // PDF vuelve a "Ver PDF"
    if (pdfPreview && !pdfPreview.classList.contains('d-none')) {
      pdfPreview.textContent = 'Ver PDF';
    }
  }

  const tabla = fila.closest('table');
  if (tabla && typeof recalcularTotalesPorDia === 'function') {
    recalcularTotalesPorDia(tabla);
  }
}





// Recalcula totales cuando se edita manualmente el TOTAL (modo ticket)
function onTotalManualInput(input) {
  const tabla = input.closest('table');
  recalcularTotalesPorDia(tabla);
}

document.addEventListener('blur', (e) => {
  if (e.target.matches('input.total') && !e.target.readOnly) {
    e.target.value = formatMonto(e.target.value);
  }
}, true);




// function modalAgregarComprobantes(idconcepto, idviatico, numDias, fechaInicial = null, conceptoNombre, comprobado_subtotal, comprobado_iva, comprobado_total) {
//   conceptoActual = idconcepto;
//   viaticoActual = idviatico;
//   // total_comprobado = total_comprobado;

//   document.getElementById('titleModalComprobante').innerText = `Adjuntar Comprobantes - ${conceptoNombre}`;
//   const contenedor = document.getElementById('contenedorDias');
//   contenedor.innerHTML = '';

//   const resumenTotal = document.getElementById('resumenTotalGastos');
//   if (resumenTotal) resumenTotal.innerText = '';

//   const inputTotal = document.getElementById('totalGastosFactura');
//   if (inputTotal) inputTotal.value = '';

//   facturasAdjuntadas.clear();

//   let fechaBase = fechaInicial
//     ? (() => {
//         const [anio, mes, dia] = fechaInicial.split('-').map(Number);
//         return new Date(anio, mes - 1, dia);
//       })()
//     : new Date();

//   let tabla = `
//     <div class="legend-box mb-3">
//       📌 Adjunta los comprobantes XML (obligatorio) y PDF o imagen (opcional) por cada ${conceptoNombre === 'Alimentación' ? 'comida y día' : 'día'}. 
//       Al seleccionar un XML, se mostrará automáticamente la información extraída.
//     </div>

//     <div class="table-responsive">`;

//   for (let i = 0; i < numDias; i++) {
//     const fecha = new Date(fechaBase);
//     fecha.setDate(fechaBase.getDate() + i);
//     const fechaFormateada = fecha.toISOString().split('T')[0];

//     tabla += `
//       <table class="table table-bordered table-striped align-middle text-center mb-4">
//         <thead class="table-light">
//           <tr>
//             <th colspan="7" class="text-start fw-bold"><span style="font-size:20px!Important;">📅 Día ${i + 1} (${fecha.toLocaleDateString()})</span></th>
//           </tr>
//           <tr>
//             <th>Concepto</th>
//             <th>XML</th>
//             <th>PDF</th>
//             <th>Descripción</th>
//             <th>Subtotal</th>
//             <th>IVA</th>
//             <th>Total</th>
//           </tr>
//         </thead>
//         <tbody id="tabla-dia-modal-${i + 1}">`;

//     if (conceptoNombre === 'Alimentación') {
//       const tipos = ['Desayuno', 'Comida', 'Cena'];
//       tipos.forEach(tipo => {
//         tabla += `
//           <tr>
//             <td>${tipo}</td>
//             <td>
//               <input type="hidden" name="fechas[]" value="${fechaFormateada}">
//               <input type="hidden" name="tipos[]" value="${tipo}">
//               <input type="file"  class="form-control form-control-sm inputXml" accept=".xml" required
//                      data-dia="${i + 1}" data-tipo="${tipo}" onchange="procesarXMLDinamico(this)">

//                                <!--  <div class="datos-xml mb-1">Información XML aparecerá aquí...</div> -->
//             </td>
//             <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*"></td>
//             <td><textarea class="form-control form-control-sm" rows="4" placeholder="Descripción..." readonly></textarea></td>
//             <td><input type="text" class="form-control form-control-sm subtotal" readonly></td>
//             <td><input type="text" class="form-control form-control-sm iva" readonly></td>
//             <td><input type="text" class="form-control form-control-sm total" readonly></td>
//           </tr>`;
//       });
//     } else if(conceptoNombre === 'Otros (Especificar)') {
//       tabla += `
//         <tr>
//           <td>
          
//           <input type="text" class="form-control form-control-sm" placeholder="Concepto...">
//           </td>
//           <td>
//             <input type="hidden" name="fechas[]" value="${fechaFormateada}">
//             <input type="hidden" name="tipos[]" value="${conceptoNombre}">
//             <input type="file" class="form-control form-control-sm inputXml" accept=".xml" required
//                    data-dia="${i + 1}" data-tipo="${conceptoNombre}" onchange="procesarXMLDinamico(this)">
//           </td>
//           <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*"></td>
//           <td><textarea class="form-control form-control-sm" rows="4" placeholder="Descripción..." readonly></textarea></td>
//           <td><input type="text" class="form-control form-control-sm subtotal" readonly></td>
//           <td><input type="text" class="form-control form-control-sm iva" readonly></td>
//           <td><input type="text" class="form-control form-control-sm total" readonly></td>
//         </tr>`;
//     }else{
//               tabla += `
//         <tr>
//           <td>${conceptoNombre}</td>
//           <td>
//             <input type="hidden" name="fechas[]" value="${fechaFormateada}">
//             <input type="hidden" name="tipos[]" value="${conceptoNombre}">
//             <input type="file" class="form-control form-control-sm inputXml" accept=".xml" required
//                    data-dia="${i + 1}" data-tipo="${conceptoNombre}" onchange="procesarXMLDinamico(this)">
//           </td>
//           <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*"></td>
//           <td><textarea class="form-control form-control-sm" rows="4" placeholder="Descripción..." readonly></textarea></td>
//           <td><input type="text" class="form-control form-control-sm subtotal" readonly></td>
//           <td><input type="text" class="form-control form-control-sm iva" readonly></td>
//           <td><input type="text" class="form-control form-control-sm total" readonly></td>
//         </tr>`;
//     }

//     tabla += `
//         </tbody>
//         <tfoot>
//   <tr class="table-secondary fw-bold">
//     <td colspan="4" class="text-end">Totales Día ${i + 1}:</td>
//     <td><input type="text" class="form-control form-control-sm total-subtotal-dia" readonly>
//     </td>
//     <td><input type="text" class="form-control form-control-sm total-iva-dia"  readonly>
//     </td>
//     <td><input type="text" class="form-control form-control-sm total-total-dia"  readonly>
//   </tr>
// </tfoot>
//       </table>`;

//         if (conceptoNombre !== 'Alimentación') {
//   tabla += `
//     <div class="mb-4">
//       <button class="btn btn-sm btn-outline-primary" onclick="agregarFilaExtra(${i + 1}, '${conceptoNombre}', '${fechaFormateada}')">
//         ➕ Agregar Factura
//       </button>
//     </div>
//   `;
// }
//   }




//   tabla += `</div>`;
//   contenedor.innerHTML = tabla;




//   document.querySelector('#idconcepto').value = idconcepto;
//     document.querySelector('#idviatico').value = idviatico;

//       document.querySelector('#comprobado_subtotal').value = comprobado_subtotal;
//         document.querySelector('#comprobado_iva').value = comprobado_iva;
//           document.querySelector('#comprobado_total').value = comprobado_total;

//   $('#modalFormAddComprobantes').modal('show');
// }

function modalAgregarComprobantes(idconcepto, idviatico, numDias, fechaInicial = null, conceptoNombre, comprobado_subtotal, comprobado_iva, comprobado_total) {
  
    if (typeof facturasAgregadas !== 'undefined' && facturasAgregadas?.clear) facturasAgregadas.clear();
  if (typeof facturasAdjuntadas !== 'undefined' && facturasAdjuntadas?.clear) facturasAdjuntadas.clear();
  
    conceptoActual = idconcepto;
  viaticoActual = idviatico;

  document.getElementById('titleModalComprobante').innerText = `Adjuntar Comprobantes - ${conceptoNombre}`;
  const contenedor = document.getElementById('contenedorDias');
  contenedor.innerHTML = '';

  const resumenTotal = document.getElementById('resumenTotalGastos');
  if (resumenTotal) resumenTotal.innerText = '';

  const inputTotal = document.getElementById('totalGastosFactura');
  if (inputTotal) inputTotal.value = '';

  facturasAdjuntadas.clear();

  let fechaBase = fechaInicial
    ? (() => {
        const [anio, mes, dia] = fechaInicial.split('-').map(Number);
        return new Date(anio, mes - 1, dia);
      })()
    : new Date();

  let tabla = `
    <div class="legend-box mb-3">
      📌 Adjunta los comprobantes XML (obligatorio) y PDF o imagen (opcional) por cada ${conceptoNombre === 'Alimentación' ? 'comida y día' : 'día'}. 
      Al seleccionar un XML, se mostrará automáticamente la información extraída.
    </div>

    <div class="table-responsive">`;

  for (let i = 0; i < numDias; i++) {
    const fecha = new Date(fechaBase);
    fecha.setDate(fechaBase.getDate() + i);
    const fechaFormateada = fecha.toISOString().split('T')[0];

    tabla += `
      <table class="table table-bordered table-striped align-middle text-center mb-4">
        <thead class="table-light">
          <tr>
            <th colspan="7" class="text-start fw-bold"><span style="font-size:20px!Important;">📅 Día ${i + 1} (${fecha.toLocaleDateString()})</span></th>
          </tr>
          <tr>
            <th>Concepto</th>
            <th>XML</th>
            <th>PDF</th>
            <th>Descripción</th>
            <th>Subtotal</th>
            <th>IVA</th>
            <th>Total</th>
            <th>Limpiar Fila</th>
          </tr>
        </thead>
        <tbody id="tabla-dia-modal-${i + 1}">`;

    if (conceptoNombre === 'Alimentación') {
      const tipos = ['Desayuno', 'Comida', 'Cena'];
      tipos.forEach(tipo => {
        tabla += `
          <tr>
            <td>${tipo}</td>
            <td class="text-start">
              <input type="hidden" name="fechas[]" value="${fechaFormateada}">
              <input type="hidden" name="tipos[]" value="${tipo}">

              <!-- ✅ Check ticket sin XML -->
              <div class="form-check mb-2">
                <input class="form-check-input chkTicket d-none" type="checkbox" onchange="toggleTicketFila(this)">
                <label class="form-check-label small d-none">Adjuntar ticket (sin XML)</label>
              </div>

              <!-- XML -->
              <input type="file" class="form-control form-control-sm inputXml" accept=".xml" required
                     data-dia="${i + 1}" data-tipo="${tipo}" onchange="procesarXMLDinamico(this)">
                     <a class="preview-xml link-style d-none  d-block mt-1" target="_blank" rel="noopener">Ver XML</a>
              <!-- <div class="datos-xml mb-1">Información XML aparecerá aquí...</div> -->
            </td>
            <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*">
            <a class="preview-pdf d-none link-style  d-block mt-1" target="_blank" rel="noopener">Ver PDF</a>
            </td>
            <td><textarea class="form-control form-control-sm descripcion" rows="4" placeholder="Descripción..." readonly></textarea>
            
                        <input type="hidden" class="xml-uuid">
<input type="hidden" class="xml-folio">
<input type="hidden" class="xml-fecha">
<input type="hidden" class="xml-rfc">
<input type="hidden" class="xml-proveedor">
<input type="hidden" class="xml-tiporelacion">
<input type="hidden" class="xml-cfdirelacionado">
<input type="hidden" class="xml-lugarexpedicion">
            </td>
            <td class="td-subtotal"><input type="text" class="form-control form-control-sm subtotal" readonly></td>
            <td class="td-iva"><input type="text" class="form-control form-control-sm iva" readonly></td>
            <td><input type="text" class="form-control form-control-sm total" readonly oninput="onTotalManualInput(this)"></td>
            <td>
  <div class="input-group input-group-sm">
    <!-- Input total -->
    
    
    <!-- Botón limpiar con icono escoba -->
    <button class="btn btn-primary" type="button" onclick="limpiarFila(this)" title="Limpiar">
      <i class="fa fa-broom"></i>
    </button>
  </div>
</td>

          </tr>`;
      });
    } else if (conceptoNombre === 'Otros (Especificar)') {
      tabla += `
        <tr>
          <td>
            <input type="text" class="form-control form-control-sm concepto" placeholder="Concepto...">
          </td>
          <td class="text-start">
            <input type="hidden" name="fechas[]" value="${fechaFormateada}">
            <input type="hidden" name="tipos[]" value="${conceptoNombre}">

            <!-- ✅ Check ticket sin XML -->
            <div class="form-check mb-2">
              <input class="form-check-input chkTicket d-none" type="checkbox" onchange="toggleTicketFila(this)">
              <label class="form-check-label small d-none">Adjuntar ticket (sin XML)</label>
            </div>

            <!-- XML -->
            <input type="file" class="form-control form-control-sm inputXml" accept=".xml" required
                   data-dia="${i + 1}" data-tipo="${conceptoNombre}" onchange="procesarXMLDinamico(this)">
                   <a class="preview-xml d-none link-style  d-block mt-1" target="_blank" rel="noopener">Ver XML</a>
          </td>
          <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*">
          <a class="preview-pdf d-none  link-style d-block mt-1" target="_blank" rel="noopener">Ver PDF</a>
          </td>
          <td><textarea class="form-control form-control-sm descripcion" rows="4" placeholder="Descripción..." readonly></textarea>
          
          <input type="hidden" class="xml-uuid">
<input type="hidden" class="xml-folio">
<input type="hidden" class="xml-fecha">
<input type="hidden" class="xml-rfc">
<input type="hidden" class="xml-proveedor">
<input type="hidden" class="xml-tiporelacion">
<input type="hidden" class="xml-cfdirelacionado">
<input type="hidden" class="xml-lugarexpedicion">
          
          </td>
          <td class="td-subtotal"><input type="text" class="form-control form-control-sm subtotal" readonly></td>
          <td class="td-iva"><input type="text" class="form-control form-control-sm iva" readonly></td>
          <td><input type="text" class="form-control form-control-sm total" readonly oninput="onTotalManualInput(this)"></td>
          <td>
  <div class="input-group input-group-sm">
    <!-- Input total -->
    
    
    <!-- Botón limpiar con icono escoba -->
    <button class="btn btn-primary" type="button" onclick="limpiarFila(this)" title="Limpiar">
      <i class="fa fa-broom"></i>
    </button>
  </div>
</td>

        </tr>`;
    } else {
      tabla += `
        <tr>
          <td>${conceptoNombre}</td>
          <td class="text-start">
            <input type="hidden" name="fechas[]" value="${fechaFormateada}">
            <input type="hidden" name="tipos[]" value="${conceptoNombre}">

            <!-- ✅ Check ticket sin XML -->
            <div class="form-check mb-2">
              <input class="form-check-input chkTicket d-none" type="checkbox" onchange="toggleTicketFila(this)">
              <label class="form-check-label small d-none">Adjuntar ticket (sin XML)</label>
            </div>

            <!-- XML -->
            <input type="file" class="form-control form-control-sm inputXml" accept=".xml" required
                   data-dia="${i + 1}" data-tipo="${conceptoNombre}" onchange="procesarXMLDinamico(this)">
                   <a class="preview-xml d-none link-style  d-block mt-1" target="_blank" rel="noopener">Ver XML</a>
          </td>
          <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*">
          <a class="preview-pdf d-none  link-style d-block mt-1" target="_blank" rel="noopener">Ver PDF</a>

          </td>
          <td><textarea class="form-control form-control-sm descripcion" rows="4" placeholder="Descripción..." readonly></textarea>
          
          
          
          <input type="hidden" class="xml-uuid">
<input type="hidden" class="xml-folio">
<input type="hidden" class="xml-fecha">
<input type="hidden" class="xml-rfc">
<input type="hidden" class="xml-proveedor">
<input type="hidden" class="xml-tiporelacion">
<input type="hidden" class="xml-cfdirelacionado">
<input type="hidden" class="xml-lugarexpedicion">
          
          
          
          </td>
          <td class="td-subtotal"><input type="text" class="form-control form-control-sm subtotal" readonly></td>
          <td class="td-iva"><input type="text" class="form-control form-control-sm iva" readonly></td>
          <td><input type="text" class="form-control form-control-sm total" readonly oninput="onTotalManualInput(this)"></td>
          <td>
  <div class="input-group input-group-sm">
    <!-- Input total -->
    
    
    <!-- Botón limpiar con icono escoba -->
    <button class="btn btn-primary" type="button" onclick="limpiarFila(this)" title="Limpiar">
      <i class="fa fa-broom"></i>
    </button>
  </div>
</td>

        </tr>`;
    }

    tabla += `
        </tbody>
        <tfoot>
          <tr class="table-secondary fw-bold">
            <td colspan="4" class="text-end">Totales Día ${i + 1}:</td>
            <td><input type="text" class="form-control form-control-sm total-subtotal-dia" readonly></td>
            <td><input type="text" class="form-control form-control-sm total-iva-dia"  readonly></td>
            <td><input type="text" class="form-control form-control-sm total-total-dia"  readonly></td>
             <td></td>
          </tr>
        </tfoot>
      </table>`;

    if (conceptoNombre !== 'Alimentación') {
      tabla += `
        <div class="mb-4">
          <button class="btn btn-sm btn-outline-primary" onclick="agregarFilaExtra(${i + 1}, '${conceptoNombre}', '${fechaFormateada}')">
            ➕ Agregar Factura
          </button>
        </div>`;
    }
  }

  tabla += `</div>`;
  contenedor.innerHTML = tabla;

  document.querySelector('#idconcepto').value = idconcepto;
  document.querySelector('#idviatico').value = idviatico;

  document.querySelector('#comprobado_subtotal').value = comprobado_subtotal;
  document.querySelector('#comprobado_iva').value = comprobado_iva;
  document.querySelector('#comprobado_total').value = comprobado_total;

  $('#modalFormAddComprobantes').modal('show');
}


function limpiarFilaCompleta(fila, { limpiarXML = true } = {}) {
  if (!fila) return;

  // 1) Capturar montos ANTES de limpiar (para restarlos de globales)
  const inputSubtotal = fila.querySelector('input.subtotal');
  const inputIva      = fila.querySelector('input.iva');
  const inputTotal    = fila.querySelector('input.total');

  const subPrev = toNumberSafe(inputSubtotal?.value);
  const ivaPrev = toNumberSafe(inputIva?.value);
  const totPrev = toNumberSafe(inputTotal?.value);

  // 2) Limpiar inputs de la fila
  const inputXml  = fila.querySelector('.inputXml');
  const inputPdf  = fila.querySelector('.inputPdf');
  const txtDesc   = fila.querySelector('textarea');

  if (limpiarXML && inputXml) {
    inputXml.value = '';
    // si estaba en modo "ticket", quizá estaba disabled; no lo tocamos aquí
  }
  if (inputPdf) inputPdf.value = '';
  if (txtDesc)  txtDesc.value = '';

  if (inputSubtotal) inputSubtotal.value = '';
  if (inputIva)      inputIva.value      = '';
  if (inputTotal)    inputTotal.value    = '';

  // 3) Ocultar previews (XML y PDF/Ticket) + revocar blobs
  const xmlPreview = getXmlPreview(fila);
  const pdfPreview = getPdfPreview(fila);
  if (xmlPreview) {
    if (xmlPreview.dataset.blobUrl) { URL.revokeObjectURL(xmlPreview.dataset.blobUrl); delete xmlPreview.dataset.blobUrl; }
    xmlPreview.classList.add('d-none'); xmlPreview.style.display = 'none';
    xmlPreview.removeAttribute('href'); xmlPreview.textContent = 'Ver XML';
  }
  if (pdfPreview) {
    if (pdfPreview.dataset.blobUrl) { URL.revokeObjectURL(pdfPreview.dataset.blobUrl); delete pdfPreview.dataset.blobUrl; }
    pdfPreview.classList.add('d-none'); pdfPreview.style.display = 'none';
    pdfPreview.removeAttribute('href'); pdfPreview.textContent = 'Ver PDF';
  }

  // 4) Borrar UUID de la fila y del Set
  const uuid = fila.dataset.uuid;
  if (uuid && facturasAgregadas.has(uuid)) facturasAgregadas.delete(uuid);
  delete fila.dataset.uuid;

  // 5) Restar a globales lo que la fila tenía (si había algo)
  const gSub = document.getElementById('comprobado_subtotal');
  const gIva = document.getElementById('comprobado_iva');
  const gTot = document.getElementById('comprobado_total');

  if (gSub) gSub.value = formatMonto(Math.max(0, toNumberSafe(gSub.value) - subPrev));
  if (gIva) gIva.value = formatMonto(Math.max(0, toNumberSafe(gIva.value) - ivaPrev));
  if (gTot) gTot.value = formatMonto(Math.max(0, toNumberSafe(gTot.value) - totPrev));

  // 6) Recalcular totales del día
  const tabla = fila.closest('table');
  if (tabla && typeof recalcularTotalesPorDia === 'function') {
    recalcularTotalesPorDia(tabla);
  }
}




function getRow(el) { return el.closest('tr'); }
function getXmlInput(row) { return row.querySelector('.inputXml'); }
function getPdfInput(row) { return row.querySelector('.inputPdf'); }
function getXmlPreview(row) { return row.querySelector('.preview-xml'); }
function getPdfPreview(row) { return row.querySelector('.preview-pdf'); }

function setBlobLink(anchorEl, file, label) {
  if (!anchorEl) return;
  if (!file) {
    anchorEl.classList.add('d-none');
    anchorEl.removeAttribute('href');
    anchorEl.textContent = label || 'Ver';
    return;
  }
  const url = URL.createObjectURL(file);
  anchorEl.href = url;
  anchorEl.textContent = label || 'Ver';
  anchorEl.classList.remove('d-none');
  anchorEl.dataset.blobUrl = url;
}

function revokeBlob(anchorEl) {
  if (!anchorEl) return;
  const url = anchorEl.dataset.blobUrl;
  if (url) { URL.revokeObjectURL(url); delete anchorEl.dataset.blobUrl; }
}


// function limpiarFila(btn) {
//   const fila = getRow(btn);

//   // Revoca blobs y oculta enlaces
//   const xmlPrev = getXmlPreview(fila);
//   const pdfPrev = getPdfPreview(fila);
//   revokeBlob(xmlPrev);
//   revokeBlob(pdfPrev);
//   if (xmlPrev) { xmlPrev.classList.add('d-none'); xmlPrev.removeAttribute('href'); xmlPrev.textContent = 'Ver XML'; }
//   if (pdfPrev) { pdfPrev.classList.add('d-none'); pdfPrev.removeAttribute('href'); pdfPrev.textContent = 'Ver PDF'; }

//   // Limpia inputs
//   const xmlInput   = getXmlInput(fila);
//   const pdfInput   = getPdfInput(fila);
//   const txtDesc    = fila.querySelector('textarea');
//   const inputSubtotal = fila.querySelector('input.subtotal');
//   const inputIva      = fila.querySelector('input.iva');
//   const inputTotal    = fila.querySelector('input.total');
//   const tdSubtotal    = fila.querySelector('.td-subtotal');
//   const tdIva         = fila.querySelector('.td-iva');
//   const chkTicket     = fila.querySelector('.chkTicket');

//   if (pdfInput) pdfInput.value = '';
//   if (xmlInput) {
//     xmlInput.value = '';
//     xmlInput.required = true;
//     xmlInput.disabled = false;
//     xmlInput.classList.remove('d-none');
//   }

//   if (txtDesc) {
//     txtDesc.value = '';
//     txtDesc.readOnly = true;
//     txtDesc.required = false;
//   }
//   if (inputSubtotal) inputSubtotal.value = '';
//   if (inputIva)      inputIva.value = '';
//   if (inputTotal) {
//     inputTotal.value = '';
//     inputTotal.readOnly = true;
//     inputTotal.required = false;
//   }

//   if (tdSubtotal) tdSubtotal.classList.remove('d-none');
//   if (tdIva)      tdIva.classList.remove('d-none');

//   if (chkTicket) chkTicket.checked = false;

//   // Borra UUID de la fila del Set
//   const uuid = fila.dataset.uuid;
//   if (uuid && facturasAgregadas.has(uuid)) facturasAgregadas.delete(uuid);
//   delete fila.dataset.uuid;

//   // Recalcula totales del día
//   const tabla = fila.closest('table');
//   if (tabla && typeof recalcularTotalesPorDia === 'function') {
//     recalcularTotalesPorDia(tabla);
//   }
// }

function limpiarFila(btn) {
  const fila = getRow(btn);

  // Revoca blobs y oculta enlaces
  const xmlPrev = getXmlPreview(fila);
  const pdfPrev = getPdfPreview(fila);
  revokeBlob(xmlPrev);
  revokeBlob(pdfPrev);
  if (xmlPrev) { xmlPrev.classList.add('d-none'); xmlPrev.removeAttribute('href'); xmlPrev.textContent = 'Ver XML'; }
  if (pdfPrev) { pdfPrev.classList.add('d-none'); pdfPrev.removeAttribute('href'); pdfPrev.textContent = 'Ver PDF'; }

  // Limpia inputs
    const inputConcepto      = fila.querySelector('input.concepto');
  const xmlInput      = getXmlInput(fila);
  const pdfInput      = getPdfInput(fila);
  const txtDesc       = fila.querySelector('textarea');
  const inputSubtotal = fila.querySelector('input.subtotal');
  const inputIva      = fila.querySelector('input.iva');
  const inputTotal    = fila.querySelector('input.total');
  const chkTicket     = fila.querySelector('.chkTicket');

  if (pdfInput) pdfInput.value = '';
  if (xmlInput) {
    xmlInput.value = '';
    xmlInput.required = true;
    xmlInput.disabled = false;
    xmlInput.classList.remove('d-none');
  }

  if (txtDesc) {
    txtDesc.value = '';
    txtDesc.readOnly = true;
    txtDesc.required = false;
  }

  if (inputSubtotal) {
    inputSubtotal.value = '';
    inputSubtotal.classList.remove('d-none'); // 🔹 quitar oculto
  }
  if (inputIva) {
    inputIva.value = '';
    inputIva.classList.remove('d-none'); // 🔹 quitar oculto
  }

    if (inputConcepto) {
    inputConcepto.value = '';
    inputConcepto.classList.remove('d-none'); // 🔹 quitar oculto
  }

  if (inputTotal) {
    inputTotal.value = '';
    inputTotal.readOnly = true;
    inputTotal.required = false;
  }

  if (chkTicket) chkTicket.checked = false;

  // Borra UUID de la fila del Set
  const uuid = fila.dataset.uuid;
  if (uuid && facturasAgregadas.has(uuid)) facturasAgregadas.delete(uuid);
  delete fila.dataset.uuid;

  // Recalcula totales del día
  const tabla = fila.closest('table');
  if (tabla && typeof recalcularTotalesPorDia === 'function') {
    recalcularTotalesPorDia(tabla);
  }
}











function agregarFilaExtra(dia, conceptoNombre, fechaFormateada) {

//   if (!validarFilas(dia)) {
//     return; // detiene el envío
// }



  const tbody = document.getElementById(`tabla-dia-modal-${dia}`);
  const fila = document.createElement('tr');
  fila.innerHTML = `
    <td><input type="text" class="form-control form-control-sm concepto" placeholder="Concepto..."></td>
    <td>
      <input type="hidden" name="fechas[]" value="${fechaFormateada}" >
      <input type="hidden" name="tipos[]" value="">

                    <!-- ✅ Check ticket sin XML -->
              <div class="form-check mb-2">
                <input class="form-check-input chkTicket d-none" type="checkbox" onchange="toggleTicketFila(this)">
                <label class="form-check-label small d-none">Adjuntar ticket (sin XML)</label>
              </div>

      <input type="file" class="form-control form-control-sm inputXml" accept=".xml" required onchange="procesarXMLDinamico(this)">
      <a class="preview-xml link-style d-none  d-block mt-1" target="_blank" rel="noopener">Ver XML</a>
    </td>
    <td><input type="file" onchange="asociarPDFaFactura(this)" class="form-control form-control-sm inputPdf" accept="application/pdf,image/*">
    <a class="preview-pdf d-none link-style  d-block mt-1" target="_blank" rel="noopener">Ver PDF</a>
    
    </td>
    <td><textarea class="form-control form-control-sm descripcion" rows="2" placeholder="Comentario..." readonly></textarea></td>
    <td><input type="text" class="form-control form-control-sm subtotal" readonly></td>
    <td><input type="text" class="form-control form-control-sm iva" readonly></td>
    <td><input type="text" class="form-control form-control-sm total" readonly oninput="onTotalManualInput(this)"></td>
     <td>
  <div class="input-group input-group-sm">
    <!-- Input total -->
    
    
    <!-- Botón limpiar con icono escoba -->
    <button class="btn btn-primary" type="button" onclick="limpiarFila(this)" title="Limpiar">
      <i class="fa fa-broom"></i>
    </button>
  </div>
</td>
  `;
  tbody.appendChild(fila);
}






// function validarFilas(dia) {
//     const filas = document.querySelectorAll(`#tabla-dia-modal-${dia} tr`);
//     for (let i = 0; i < filas.length; i++) {
//         const fila = filas[i];
//         const inputXml = fila.querySelector('.inputXml');
//         const inputPdf = fila.querySelector('.inputPdf');

//         const tieneXml = inputXml && inputXml.files.length > 0;
//         const tienePdf = inputPdf && inputPdf.files.length > 0;

//         if (tieneXml && !tienePdf) {
//             swal({
//                 type: 'warning',
//                 title: 'Validación',
//                 text: `El PDF es obligatorio para la fila ${i + 1} donde se adjuntó XML.`
//             });
//             return false; // detiene el proceso
//         }

//         if (tienePdf && !tieneXml) {
//             swal({
//                 type: 'warning',
//                 title: 'Validación',
//                 text: `El XML es obligatorio para la fila ${i + 1} donde se adjuntó PDF.`
//             });
//             return false; // detiene el proceso
//         }
//     }
//     return true; // todo ok
// }


// function validarTablas() {
//     // Selecciona todas las tablas dentro del contenedor principal
//     const tablas = document.querySelectorAll('#contenedorDias table');

//     for (let t = 0; t < tablas.length; t++) {
//         const tabla = tablas[t];
//         const filas = tabla.querySelectorAll('tbody tr');

//         for (let i = 0; i < filas.length; i++) {
//             const fila = filas[i];
//             const inputXml = fila.querySelector('.inputXml');
//             const inputPdf = fila.querySelector('.inputPdf');

//             const tieneXml = inputXml && inputXml.files.length > 0;
//             const tienePdf = inputPdf && inputPdf.files.length > 0;

//             // Validación: si hay XML pero no PDF
//             if (tieneXml && !tienePdf) {
//                 swal({
//                     type: 'warning',
//                     title: 'Validación',
//                     text: `El PDF es obligatorio en la tabla ${t + 1}, fila ${i + 1} donde se adjuntó XML.`
//                 });
//                 return false;
//             }

//             // Validación: si hay PDF pero no XML
//             if (tienePdf && !tieneXml) {
//                 swal({
//                     type: 'warning',
//                     title: 'Validación',
//                     text: `El XML es obligatorio en la tabla ${t + 1}, fila ${i + 1} donde se adjuntó PDF.`
//                 });
//                 return false;
//             }
//         }
//     }

//     return true; // Todo ok si no hay errores
// }




function asociarPDFaFactura(input) {
  const fila = getRow(input);
  const file = input.files?.[0] || null;
  const esTicket = fila.querySelector('.chkTicket')?.checked === true;
  setBlobLink(getPdfPreview(fila), file, esTicket ? 'Ver Ticket' : 'Ver PDF');
}




let arregloFacturas = [];

// function agregarFacturaAConcepto(
//     conceptoId,
//     viaticoId,
//     dia,
//     archivoXML,
//     archivoPDF,
//     descripcion,
//     subtotal,
//     iva,
//     total,
//     conceptoTexto,
//     uuid,
//     folio_factura,
//     fecha_comprobante,
//     rfc_proveedor,
//     proveedor,
//     tiporelacion,
//     cfdirelacionado,
//     subtotalGlobal = null,
//     ivaGlobal = null,
//     totalGlobal = null
// ) {
//     const subtotalNum = parseFloat(subtotal) || 0;
//     const ivaNum = parseFloat(iva) || 0;
//     const totalNum = parseFloat(total) || 0;

//     // Buscar si ya existe el concepto
//     let concepto = arregloFacturas.find(c => c.conceptoid === conceptoId);

//     // Si no existe, lo creamos
//     if (!concepto) {
//         concepto = {
//             conceptoid: conceptoId,
//             viaticoId: viaticoId,
//             subtotal: 0,
//             iva: 0,
//             total: 0,
//             facturas: []
//         };
//         arregloFacturas.push(concepto);
//     }

//     // Agregamos la factura
//     concepto.facturas.push({
//         dia: dia,
//         conceptoid: conceptoId,
//         viaticoid: viaticoId,
//         conceptoTexto: conceptoTexto || '',
//         archivoXML: archivoXML,
//         archivoPDF: archivoPDF,
//         descripcion: descripcion,
//         subtotal: subtotalNum,
//         iva: ivaNum,
//         total: totalNum,
//             uuid,
//     folio_factura,
//     fecha_comprobante,
//     rfc_proveedor,
//     proveedor,
//     tiporelacion,
//     cfdirelacionado
//     });

//     // Si recibimos valores globales, usamos esos
//     if (subtotalGlobal !== null && ivaGlobal !== null && totalGlobal !== null) {
//         concepto.subtotal = subtotalGlobal;
//         concepto.iva = ivaGlobal;
//         concepto.total = totalGlobal;
//     } else {
//         // Si no, calculamos a partir de las facturas
//         concepto.subtotal = concepto.facturas.reduce((acc, f) => acc + (parseFloat(f.subtotal) || 0), 0);
//         concepto.iva = concepto.facturas.reduce((acc, f) => acc + (parseFloat(f.iva) || 0), 0);
//         concepto.total = concepto.facturas.reduce((acc, f) => acc + (parseFloat(f.total) || 0), 0);
//     }

//     console.log(arregloFacturas);
// }











function _leerNum(v) {
  if (v == null) return null;
  const s = String(v).replace(/[, ]/g, '');
  const n = parseFloat(s);
  return Number.isFinite(n) ? n : null;
}

function _txt(el) {
  return el ? (el.value ?? el.textContent ?? '').toString().trim() : '';
}

function _first(sel, root=document) {
  return root.querySelector(sel);
}

function _all(sel, root=document) {
  return Array.from(root.querySelectorAll(sel));
}








function construirArregloFacturasDesdeUI() {
  const filas = _all('#contenedorDias tbody tr');

  let sumaSubtotal = 0, sumaIva = 0, sumaTotal = 0;

  const facturas = filas
    .map((tr) => {
      const xmlInput   = _first('.inputXml', tr);
      const pdfInput   = _first('.inputPdf', tr);
      const descEl     = _first('.descripcion', tr);
      const subEl      = _first('.subtotal', tr);
      const ivaEl      = _first('.iva', tr);
      const totEl      = _first('.total', tr);
      const fechaEl    = _first('input[name="fechas[]"]', tr);
      const tipoEl     = _first('input[name="tipos[]"]', tr);
            const conceptoEl = _first('.concepto', tr);

      // 📌 Solo crear objeto si hay PDF cargado
      if (!pdfInput || pdfInput.files.length === 0) return null;

      // ✅ Verificar si está marcado "ticket"
      const esTicket = tr.querySelector('.chkTicket:checked') ? true : false;

      const archivoXML = esTicket ? null : (xmlInput?.files?.[0] ?? null);
      const archivoPDF = pdfInput?.files?.[0] ?? null;

      const subtotal = _leerNum(subEl?.value);
      const iva      = _leerNum(ivaEl?.value);
      const total    = _leerNum(totEl?.value);

      if (subtotal != null) sumaSubtotal += subtotal;
      if (iva      != null) sumaIva      += iva;
      if (total    != null) sumaTotal    += total;


       // --- Determinar conceptoTexto ---
      // Leer valor base del tipo (por value o por _txt como fallback)
      const tipoBase = (
        (typeof tipoEl?.value === 'string' ? tipoEl.value : _txt(tipoEl)) || ''
      ).trim();

      // Texto personalizado (input .concepto)
      const personalizado = (
        (_txt(conceptoEl) || conceptoEl?.value || '') + ''
      ).trim();

      let conceptoTextoValor = tipoBase || null;

      // Reglas:
      // 1) Si es "Otros (Especificar)" -> usar personalizado
      // 2) Si tipo está vacío -> usar personalizado
      if (
        tipoBase.toLowerCase() === 'otros (especificar)' ||
        tipoBase === ''
      ) {
        conceptoTextoValor = personalizado || null;
      }





      // 📌 Leer los campos ocultos del XML
      const uuid            = _txt(tr.querySelector('.xml-uuid')) || null;
      const folio_factura   = _txt(tr.querySelector('.xml-folio')) || null;
      const fecha_comp      = _txt(tr.querySelector('.xml-fecha')) || null;
      const rfc_proveedor   = _txt(tr.querySelector('.xml-rfc')) || null;
      const proveedor       = _txt(tr.querySelector('.xml-proveedor')) || null;
      const tiporelacion    = _txt(tr.querySelector('.xml-tiporelacion')) || null;
      const cfdirelacionado = _txt(tr.querySelector('.xml-cfdirelacionado')) || null;
        const lugarexpedicion = _txt(tr.querySelector('.xml-lugarexpedicion')) || null;

      return {
        dia: _txt(fechaEl) || null,
        conceptoid: Number(conceptoActual) || null,
        viaticoid: Number(viaticoActual) || null,
        // conceptoTexto: _txt(tipoEl) || null,

         conceptoTexto: conceptoTextoValor,   // 👈 aquí ya va el valor correcto

        descripcion: _txt(descEl) || null,

        uuid,
        folio_factura,
        fecha_comprobante: fecha_comp,
        rfc_proveedor,
        proveedor,
        tiporelacion,
        cfdirelacionado,
        lugarexpedicion,
        subtotal,
        iva,
        total,

        tipo: esTicket ? 'ticket' : 'factura',  // 👈 ahora sí correcto
        archivoXML,
        archivoPDF
      };
    })
    .filter(Boolean);

  return [{
    conceptoid: Number(conceptoActual) || null,
    viaticoId:  Number(viaticoActual) || null,
    subtotal:   Number.isFinite(sumaSubtotal) ? +sumaSubtotal.toFixed(2) : null,
    iva:        Number.isFinite(sumaIva)      ? +sumaIva.toFixed(2)      : null,
    total:      Number.isFinite(sumaTotal)    ? +sumaTotal.toFixed(2)    : null,
    facturas
  }];
}









function guardarComprobantes() {
  if (typeof validarTablas === 'function' && !validarTablas()) return;

  // 1) Construir el arreglo completo desde el DOM
  const arregloFacturas = construirArregloFacturasDesdeUI();

  // 2) Preparar FormData con archivos y JSON “sin archivos”
  const fd = new FormData();
  fd.append('concepto', conceptoActual);
  fd.append('viatico', viaticoActual);

  // Generar espejo SIN archivos y, a la vez, anexar archivos con índices
  const arregloSinArchivos = arregloFacturas.map((concepto, i) => {
    return {
      conceptoid: concepto.conceptoid,
      viaticoId:  concepto.viaticoId,
      subtotal:   concepto.subtotal,
      iva:        concepto.iva,
      total:      concepto.total,
      facturas:   concepto.facturas.map((f, j) => {
        // Cargar archivos con índices facturaXML_i_j y facturaPDF_i_j
        let indexXML = null, indexPDF = null;
        if (f.archivoXML) {
          indexXML = `facturaXML_${i}_${j}`;
          fd.append(indexXML, f.archivoXML);
        }
        if (f.archivoPDF) {
          indexPDF = `facturaPDF_${i}_${j}`;
          fd.append(indexPDF, f.archivoPDF);
        }

        // Regresar estructura uniforme (sin blobs), null si no hay
        return {
          dia: f.dia ?? null,
          conceptoid: f.conceptoid ?? null,
          viaticoid: f.viaticoid ?? null,
          conceptoTexto: f.conceptoTexto ?? null,
          descripcion: f.descripcion ?? null,

          uuid: f.uuid ?? null,
          folio_factura: f.folio_factura ?? null,
          fecha_comprobante: f.fecha_comprobante ?? null,
          rfc_proveedor: f.rfc_proveedor ?? null,
          proveedor: f.proveedor ?? null,
          tiporelacion: f.tiporelacion ?? null,
          cfdirelacionado: f.cfdirelacionado ?? null,
           lugarexpedicion: f.lugarexpedicion ?? null,
          subtotal: (f.subtotal ?? null),
          iva: (f.iva ?? null),
          total: (f.total ?? null),

          tipo: f.tipo ?? null,

          indexXML,   // ej. "facturaXML_0_2" o null
          indexPDF    // ej. "facturaPDF_0_2" o null
        };
      })
    };
  });

  fd.append('arregloFacturas', JSON.stringify(arregloSinArchivos));

    // --- Loading ON ---
  const divLoading = document.querySelector('#divLoading');
  if (divLoading) divLoading.style.display = 'flex';

  // 3) Enviar
  fetch(base_url + '/Comprobantesgenerales/guardarComprobantes', {
    method: 'POST',
    body: fd
  })
  .then(r => r.json())
  .then(data => {
  

  // Cierra el modal y limpia estructuras ANTES del swal de éxito
  $('#modalFormAddComprobantes').modal('hide');
  if (typeof facturasAdjuntadas?.clear === 'function') facturasAdjuntadas.clear();

  swal({
    title: 'Operación exitosa',
    text: data.msg,
    type: 'success',
    confirmButtonText: 'Aceptar'
  }, function () {
    location.reload();
  });
  })
  .catch(err => console.error('Error:', err));
}
























// function guardarComprobantes() {

//     if (!validarTablas()) {
//         return; // detiene el envío
//     }

//     const comprobantesData = new FormData();

//     comprobantesData.append('concepto', conceptoActual);
//     comprobantesData.append('viatico', viaticoActual);

//     // 📌 Vamos a generar un arreglo solo con la info que NO es archivo
//     const arregloSinArchivos = arregloFacturas.map((concepto, i) => {
//         return {
//             conceptoid: concepto.conceptoid,
//             viaticoId: concepto.viaticoId,
//             subtotal: concepto.subtotal,
//             iva: concepto.iva,
//             total: concepto.total,
//             facturas: concepto.facturas.map((factura, j) => {
//                 // Agregamos los archivos al FormData
//                 if (factura.archivoXML) {
//                     comprobantesData.append(`facturaXML_${i}_${j}`, factura.archivoXML);
//                 }
//                 if (factura.archivoPDF) {
//                     comprobantesData.append(`facturaPDF_${i}_${j}`, factura.archivoPDF);
//                 }

//                 return {
//                     dia: factura.dia,
//                     conceptoid: factura.conceptoid,
//                     viaticoid: factura.viaticoid,
//                     conceptoTexto: factura.conceptoTexto,
//                     descripcion: factura.descripcion,
//                     uuid: factura.uuid,
//                     folio_factura: factura.folio_factura,
//                     fecha_comprobante: factura.fecha_comprobante,
//                     rfc_proveedor: factura.rfc_proveedor,
//                     proveedor: factura.proveedor,
//                     tiporelacion: factura.tiporelacion,
//                     cfdirelacionado: factura.cfdirelacionado,
//                     subtotal: factura.subtotal,
//                     iva: factura.iva,
//                     total: factura.total,
//                     // Guardamos índices para asociar en PHP
//                     indexXML: factura.archivoXML ? `facturaXML_${i}_${j}` : null,
//                     indexPDF: factura.archivoPDF ? `facturaPDF_${i}_${j}` : null
//                 };
//             })
//         };
//     });

//     // Mandamos la versión del arreglo sin los archivos
//     comprobantesData.append('arregloFacturas', JSON.stringify(arregloSinArchivos));

//     fetch(base_url + '/Comprobantesgenerales/guardarComprobantess', {
//         method: 'POST',
//         body: comprobantesData
//     })
//         .then(response => response.json())
//         .then(data => {
//             if (data.status) {
//                 swal({
//                     title: "Comprobantes!",
//                     text: data.msg,
//                     type: "success"
//                 }, function () {
//                     location.reload();
//                 });
//                 $('#modalFormAddComprobantes').modal('hide');
//                 facturasAdjuntadas.clear();
//                 arregloFacturas.length = 0; // limpiar arreglo
//             } else {
//                 alert('Error: ' + data.message);
//             }
//         })
//         .catch(error => {
//             console.error('Error:', error);
//         });
// }

/* ==================== HELPERS ==================== */

/** Ajusta `required` por fila, según Ticket (chkTicket) o Factura */
function setRequiredStateForRow(fila) {
  const chk        = fila.querySelector('.chkTicket');
  const inputXml   = fila.querySelector('.inputXml');
  const inputPdf   = fila.querySelector('.inputPdf');
  const txtDesc    = fila.querySelector('textarea');
  const inputTotal = fila.querySelector('input.total');

  const esTicket = !!(chk && chk.checked);

  if (esTicket) {
    if (inputXml)   inputXml.required   = false;
    if (inputPdf)   inputPdf.required   = true;
    if (txtDesc)    txtDesc.required    = true;
    if (inputTotal) inputTotal.required = true;
  } else {
    if (inputXml)   inputXml.required   = true;
    if (inputPdf)   inputPdf.required   = true;
    if (txtDesc)    txtDesc.required    = false;
    if (inputTotal) inputTotal.required = false;
  }
}

/** Obtiene el input “Concepto” si existe (clase .concepto o primer input texto de la primera celda) */
function getConceptInput(fila) {
  return fila.querySelector('.concepto')
      || fila.querySelector('td:first-child input[type="text"]')
      || null;
}

/** Marca o desmarca invalid (borde rojo) de forma segura */
function markInvalid(el, on = true) {
  if (!el) return;
  el.classList.toggle('is-invalid', !!on);
}

/* ==================== VALIDACIÓN PARA GUARDAR ==================== */

function validarTablas() {
  const tablas = document.querySelectorAll('#contenedorDias table');

  // Para verificar que al menos exista UN archivo (XML o PDF) en todas las tablas
  let existeAlgunaEvidencia = false;

  for (let t = 0; t < tablas.length; t++) {
    const filas = tablas[t].querySelectorAll('tbody tr');

    for (let i = 0; i < filas.length; i++) {
      const fila       = filas[i];

      const chkTicket  = fila.querySelector('.chkTicket');
      const inputXml   = fila.querySelector('.inputXml');
      const inputPdf   = fila.querySelector('.inputPdf');
      const txtDesc    = fila.querySelector('textarea');
      const inputTotal = fila.querySelector('input.total');
      const inputConcepto = getConceptInput(fila);

      // Estado
      const esTicket = !!(chkTicket && chkTicket.checked);
      const tieneXml = !!(inputXml && inputXml.files && inputXml.files.length > 0);
      const tienePdf = !!(inputPdf && inputPdf.files && inputPdf.files.length > 0);
      const descTxt  = (txtDesc && txtDesc.value || '').trim();
      const totTxt   = (inputTotal && inputTotal.value || '').trim();
      const conceptoTxt = (inputConcepto && inputConcepto.value || '').trim();

      // Lleva el conteo global de si hay al menos un archivo en TODO el modal
      if (tieneXml || tienePdf) existeAlgunaEvidencia = true;

      // Mantener coherencia UX de requireds
      setRequiredStateForRow(fila);

      // Limpia marcas previas
      [inputXml, inputPdf, txtDesc, inputTotal, inputConcepto].forEach(el => el && markInvalid(el, false));

      // Fila totalmente vacía y sin ticket → se ignora al guardar
      const filaVacia = !esTicket && !tieneXml && !tienePdf && descTxt === '' && totTxt === '' && conceptoTxt === '';
      if (filaVacia) continue;

      // ✅ Regla nueva: si hay Concepto en la fila y adjuntan XML o PDF ⇒ Concepto obligatorio
      if (inputConcepto && (tieneXml || tienePdf) && !conceptoTxt) {
        markInvalid(inputConcepto, true);
        swal({
          type: 'warning',
          title: 'Validación',
          text: `Tabla ${t + 1}, fila ${i + 1}: el campo "Concepto" es obligatorio cuando adjuntas XML o PDF.`
        });
        inputConcepto?.focus();
        return false;
      }

      if (!esTicket) {
        // FACTURA: si hay XML ⇒ PDF obligatorio; si hay PDF ⇒ XML obligatorio
        if (tieneXml && !tienePdf) {
          markInvalid(inputPdf, true);
          swal({
            type: 'warning',
            title: 'Validación',
            text: `Tabla ${t + 1}, fila ${i + 1}: falta el PDF para la factura con XML.`
          });
          inputPdf?.focus();
          return false;
        }
        if (tienePdf && !tieneXml) {
          markInvalid(inputXml, true);
          swal({
            type: 'warning',
            title: 'Validación',
            text: `Tabla ${t + 1}, fila ${i + 1}: falta el XML para la factura con PDF.`
          });
          inputXml?.focus();
          return false;
        }
        // Si tiene ambos o ninguno (y no es fila totalmente vacía) ⇒ ok
      } else {
        // TICKET: PDF + descripción + total obligatorios
        const faltan = [];
        if (!tienePdf)   { markInvalid(inputPdf, true);   faltan.push('PDF'); }
        if (!descTxt)    { markInvalid(txtDesc, true);    faltan.push('descripción'); }
        if (!totTxt)     { markInvalid(inputTotal, true); faltan.push('total'); }

        if (faltan.length) {
          swal({
            type: 'warning',
            title: 'Validación',
            text: `Tabla ${t + 1}, fila ${i + 1}: faltan ${faltan.join(', ')}.`
          });
          (inputPdf && !tienePdf ? inputPdf :
           txtDesc   && !descTxt ? txtDesc  :
           inputTotal && !totTxt ? inputTotal : null)?.focus();
          return false;
        }
      }
    }
  }

  // 🔴 Regla global: si no hay NINGÚN XML ni PDF en todo el modal, bloquear
  if (!existeAlgunaEvidencia) {
    swal({
      type: 'error',
      title: 'Error',
      text: 'No puedes mandar la información vacía. Adjunta al menos un XML o un PDF.'
    });
    return false;
  }

  return true; // ✅ Todo OK
}








// ========================= Helpers (una sola vez) =========================
// function _hasFile(inp){ return !!(inp && inp.files && inp.files.length > 0); }
// function _valStr(v){ return (v ?? '').toString().trim(); }
// function _markInvalid(el, invalid=true){
//   if(!el) return;
//   if(invalid) el.classList.add('is-invalid');
//   else el.classList.remove('is-invalid');
// }
// function _rowParts(fila){
//   return {
//     chk: fila.querySelector('.chkTicket'),
//     inputXml: fila.querySelector('.inputXml'),
//     inputPdf: fila.querySelector('.inputPdf'),
//     txtDesc: fila.querySelector('textarea'),
//     inputTotal: fila.querySelector('input.total'),
//   };
// }

// function validarFila(fila, etiquetas={tabla:null, fila:null}) {
//   const { chk, inputXml, inputPdf, txtDesc, inputTotal } = _rowParts(fila);
//   const esTicket = !!(chk && chk.checked);

//   const tieneXml = _hasFile(inputXml);
//   const tienePdf = _hasFile(inputPdf);
//   const descTxt  = _valStr(txtDesc?.value);
//   const totTxt   = _valStr(inputTotal?.value);

//   // Fila completamente vacía → ignorar
//   const filaVacia = !esTicket && !tieneXml && !tienePdf && descTxt === '' && totTxt === '';
//   if (filaVacia) {
//     [inputXml,inputPdf,txtDesc,inputTotal].forEach(el => _markInvalid(el,false));
//     return true;
//   }

//   // Reset estado visual
//   [inputXml,inputPdf,txtDesc,inputTotal].forEach(el => _markInvalid(el,false));

//   // Reglas
//   let ok = true, msg = '';

//   if (!esTicket) {
//     // FACTURA: XML y PDF obligatorios
//     if (!tieneXml) { ok=false; _markInvalid(inputXml,true); msg = 'El XML es obligatorio.'; }
//     if (!tienePdf) { ok=false; _markInvalid(inputPdf,true); msg = msg || 'El PDF es obligatorio cuando no es Ticket.'; }
//   } else {
//     // TICKET: PDF, descripción y total obligatorios
//     if (!tienePdf)     { ok=false; _markInvalid(inputPdf,true);   msg = 'El PDF es obligatorio para Ticket.'; }
//     if (descTxt === ''){ ok=false; _markInvalid(txtDesc,true);    msg = msg || 'La descripción es obligatoria para Ticket.'; }
//     if (totTxt === '') { ok=false; _markInvalid(inputTotal,true); msg = msg || 'El total es obligatorio para Ticket.'; }
//   }

//   if (!ok) {
//     let pref = 'Validación';
//     if (etiquetas.tabla != null && etiquetas.fila != null) {
//       pref = `Tabla ${etiquetas.tabla}, fila ${etiquetas.fila}`;
//     } else if (etiquetas.fila != null) {
//       pref = `Fila ${etiquetas.fila}`;
//     }
//     swal({ type:'warning', title:'Validación', text:`${pref}: ${msg}` });
//   }
//   return ok;
// }

// ========================= Validación por día (si la usas) =========================
// function validarFilas(dia) {
//   const filas = document.querySelectorAll(`#tabla-dia-modal-${dia} tr`);
//   for (let i = 0; i < filas.length; i++) {
//     if (!validarFila(filas[i], {fila: i+1})) return false;
//   }
//   return true;
// }





