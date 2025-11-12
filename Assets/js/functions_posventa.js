// -----------------------------
// Código que depende de DOMContentLoaded
// -----------------------------
let tableSolicitudesPosventa;
document.addEventListener('DOMContentLoaded', function () {

  // ====== DataTable de comprobaciones ======
  tableSolicitudesPosventa = $('#tableSolicitudesPosventa').dataTable({
    "aProcessing": true,
    "aServerSide": true,
    "language": { "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json" },
    "ajax": { "url": " " + base_url + "/posventa/getSolicitudes", "dataSrc": "" },
    "columns": [
      { "data": "codigo_solicitud" },
     { "data": "fecharegistro" },

                  {
                "data": "total",
                "render": function (data, type, row) {
                    return formatNumberCurrency(data);
                }
            },


      // { "data": "total" },
      { "data": "estado" },
      { "data": "options" }
    ],
    'dom': 'lBfrtip',
    'buttons': [
      { "extend": "copyHtml5", "text": "<i class='far fa-copy'></i> Copiar", "titleAttr": "Copiar", "className": "btn btn-secondary" },
      { "extend": "excelHtml5", "text": "<i class='fas fa-file-excel'></i> Excel", "titleAttr": "Exportar a Excel", "className": "btn btn-success" },
      { "extend": "pdfHtml5", "text": "<i class='fas fa-file-pdf'></i> PDF", "titleAttr": "Exportar a PDF", "className": "btn btn-danger" },
      { "extend": "csvHtml5", "text": "<i class='fas fa-file-csv'></i> CSV", "titleAttr": "Exportar a CSV", "className": "btn btn-info" }
    ],
    "resonsieve": "true",
    "bDestroy": true,
    "iDisplayLength": 10,
    "order": [[0, "desc"]]
  });

  // Si viene bandera para abrir modal
  if (localStorage.getItem('abrirModalSolicitudPosventa') === '1') {
    localStorage.removeItem('abrirModalSolicitudPosventa');
    openModal();
  }

  // === FORM PRINCIPAL ===
  const form2 = document.getElementById('formComprobacion');


  function getVal(sel) {
    const el = document.querySelector(sel);
    return el ? el.value : '';
  }

  // ====== Validación específica de MATERIALES ======
  function markInvalid(el, invalid = true) {
    if (!el) return;
    el.classList.toggle('is-invalid', invalid);
    el.classList.toggle('invalid', invalid); // por si prefieres esta clase
  }

  function validateMaterialesYMarcar() {
    const tablaMat = document.getElementById('tablaMteriales');
    const tbody = tablaMat ? tablaMat.tBodies[0] : null;
    if (!tbody) {
      swal("Atención", "Agrega al menos un material.", "warning");
      return { ok: false, total: 0 };
    }

    let ok = true;
    let totalG = 0;

    tbody.querySelectorAll('tr').forEach(tr => {
      const $desc   = tr.querySelector('.js-desc-mat');
      const $precio = tr.querySelector('.js-precio-mat');
      const $prov   = tr.querySelector('.js-prov-mat');

      // Limpia invalid
      [$desc, $precio, $prov].forEach(el => markInvalid(el, false));

      const descVal = ($desc?.value || '').trim();
      const provVal = ($prov?.value || '').trim();
      // Precio: admitir ".99"
      const precioVal = parseMoneyLikeInput($precio?.value);

      if (!descVal) { markInvalid($desc, true); ok = false; }
      if (!provVal) { markInvalid($prov, true); ok = false; }
      // Si quieres permitir 0, cambia la condición a isNaN
      if (isNaN(precioVal) || String($precio?.value || '').trim() === '') { markInvalid($precio, true); ok = false; }

      // Suma total de la fila (usamos cantidad * precio)
      const cantVal = parseMoneyLikeInput(tr.querySelector('.js-cant-mat')?.value);
      const totalFila = cantVal * precioVal;
      totalG += (Number.isFinite(totalFila) ? totalFila : 0);
    });

    return { ok, total: totalG };
  }

  // ====== Submit del formulario ======
  if (form2) {
    form2.addEventListener('submit', function (e) {
      e.preventDefault(); 

      // Requisitos mínimos
      const lugar_compra = document.getElementById('lugar_compra');
      const txtDescripcion = document.getElementById('txtDescripcion');
       const motivo = document.querySelector('#motivo').value;

      markInvalid(lugar_compra, false);
      markInvalid(txtDescripcion, false);

      if (!lugar_compra.value.trim()) {
        markInvalid(lugar_compra, true);
        lugar_compra.focus();
        return swal("Atención", "El lugar de compra es obligatorio.", "warning");
      }
      // Si usas TinyMCE, asegura sincronización
      if (window.tinymce && tinymce.get('txtDescripcion')) tinymce.get('txtDescripcion').save();
      if (!txtDescripcion.value.trim()) {
        markInvalid(txtDescripcion, true);
        txtDescripcion.focus();
        return swal("Atención", "descripción de la solicitud es obligatorio.", "warning");
      }

      if(motivo=='0'){
      return swal("Atención", "El motivo de la solicitud es obligatorio.", "warning")
      }

      // Validar tabla de materiales
      const valMat = validateMaterialesYMarcar();
      if (!valMat.ok) {
        return swal("Atención", "Revisa la tabla de conceptos: Descripción, Precio estimado y Proveedor sugerido son obligatorios.", "warning");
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
          if (typeof divLoading !== 'undefined' && divLoading) divLoading.style.display = "flex";



// === Construir ARREGLO solicitado (un solo elemento) ===
const payloadMat = getMaterialesPayload(); // { total_general_materiales, materiales }

// Mapeo de materiales al formato que pediste
// Agregamos row_index para identificar la fila y ligar el archivo
const materialesPlano = payloadMat.materiales.map((m, idx) => ({
  row_index: idx, // índice de la fila
  cantidad: m.cantidad,
  unidad: m.unidad,
  descripcion: m.descripcion,
  precio_estimado: m.precio_estimado,
  proveedor_sugerido: m.proveedor_sugerido,
  total: m.total_linea
}));



const arregloSolicitud = [{
  usuarioid:                 getVal('#usuarioid'),
  idcc_area_inicial:         getVal('#idcc_area_inicial'),
  idjefedirecto:             getVal('#idjefedirecto'),
  idjefedirectosuperior:     getVal('#idjefedirectosuperior'),
  email_jefe_directo:        getVal('#email_jefe_directo'),
  email_jefe_directo_superior: (document.getElementById('email_jefe_directo_superior')?.value || '').trim(),
  descripcion:               (document.getElementById('txtDescripcion')?.value || '').trim(),
  lugar_compra:              (document.getElementById('lugar_compra')?.value || '').trim(),
  motivo:                    (document.getElementById('motivo')?.value || '').trim(),
  materiales:                materialesPlano,
  totalMateriales:           Number(payloadMat.total_general_materiales.toFixed(2)) 
}];


// === Envío ===
// const formData = new FormData();
// formData.append('solicitud_materiales', JSON.stringify(arregloSolicitud)); 

const formData = new FormData();

// JSON de la solicitud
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



fetch(base_url + '/posventa/setSolicitudPosventa', {
  method: 'POST',
  body: formData
}) 
.then(r => r.json())
.then(resp => {
  if (typeof divLoading !== 'undefined' && divLoading) divLoading.style.display = "none";
  if (resp.status) {
    // tableSolicitudesPosventa.api().ajax.reload();
    
    // swal("¡Bien!", resp.msg || "Solicitud enviada.", "success");
$('#modalFormSolicitudPosventa').modal('hide');

let ajaxUrlSolicitud = base_url + '/posventa/solicitud/' + resp.id_solicitud;

swal({
  type: 'success',
  title: '¡Bien!',
  text: resp.msg
}, function() {
  // 🔹 Redirigir a la URL de la solicitud al cerrar el alert
  window.location.href = ajaxUrlSolicitud;
});


  } else {
    swal("Error", resp.msg || "No se pudo enviar la solicitud.", "error");
  }
})
.catch(err => {
  if (typeof divLoading !== 'undefined' && divLoading) divLoading.style.display = "none";
  console.error(err);
  swal("Error", "Ocurrió un error al enviar la solicitud.", "error");
});





        });
      });
    });
  }

  // TinyMCE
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

}); 


// ==== Helpers de formato (FACTURAS legacy, si los usas todavía) ====
function toNumber(value) {
  if (value == null) return 0;
  const n = parseFloat(String(value).replace(/,/g, '').trim());
  return isNaN(n) ? 0 : n;
}
function formatMoney(n) {
  return Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

const tabla = document.getElementById('tabla-facturas'); // si existe
let divLoading = document.querySelector("#divLoading");
const uuidsCargados = [];

function actualizarTotales() {
  if (!tabla) return;
  let sumSubtotal = 0, sumIva = 0, sumTotal = 0;
  tabla.querySelectorAll('tr').forEach(row => {
    const subtotalStr = (row.querySelector('.subtotal')?.value || '0').replace(/,/g, '');
    const ivaStr      = (row.querySelector('.iva')?.value || '0').replace(/,/g, '');
    const totalStr    = (row.querySelector('.total')?.value || '0').replace(/,/g, '');
    const subtotal = parseFloat(subtotalStr) || 0;
    const iva      = parseFloat(ivaStr) || 0;
    const total    = parseFloat(totalStr) || 0;
    sumSubtotal += subtotal; sumIva += iva; sumTotal += total;
  });
  const $sumSubtotal = document.getElementById('sumSubtotal');
  const $sumIva = document.getElementById('sumIva');
  const $sumTotal = document.getElementById('sumTotal');
  if ($sumSubtotal) $sumSubtotal.value = sumSubtotal.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  if ($sumIva)      $sumIva.value      = sumIva.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  if ($sumTotal)    $sumTotal.value    = sumTotal.toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function formatNumberCurrency(value) {
  let cleaned = (typeof value === 'string') ? value.replace(/[^0-9.]/g, '') : value;
  let number = parseFloat(cleaned);
  if (isNaN(number)) return '';
  return number.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
}


// -----------------------------
// openModal: limpia y deja 1 fila de MATERIALES
// -----------------------------
function openModal() {
  // Cabeceras y campos base
  document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
  document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
  document.querySelector('#btnText').innerHTML = "Solicitar";
  document.querySelector('#titleModal').innerHTML = '<i class="fa fa-file-alt mr-2"></i> Registro de Solicitud de Gastos – POSVENTA';

  const lugar_compra = document.querySelector('#lugar_compra');
  if (lugar_compra) lugar_compra.value = '';
  if (window.tinymce && tinymce.get('txtDescripcion')) tinymce.get('txtDescripcion').setContent('');

   document.querySelector('#motivo').value='0';

  $('#modalFormSolicitudPosventa').modal('show');
 fntAreas();
  // (Mantienes tu lógica de áreas/CC/usuarios si aplica)

  // ====== MATERIALES: reset + 1 fila por defecto ======
  const tablaMat = document.getElementById('tablaMteriales');
  if (tablaMat) {
    let tbody = (tablaMat.tBodies && tablaMat.tBodies[0]) ? tablaMat.tBodies[0] : null;
    if (!tbody) { tbody = document.createElement('tbody'); tablaMat.appendChild(tbody); }
    tbody.innerHTML = '';

    // reinicia total del footer
    const $ft = document.getElementById('ftTotal');          // Tu HTML usa #ftTotal
    if ($ft) $ft.textContent = moneyMXN(0);

    crearFilaMaterial(); // crea 1 fila por default
    const firstDesc = tbody.querySelector('.js-desc-mat');
    if (firstDesc) firstDesc.focus();
    recalcTotalesMateriales();
  }
}


// -----------------------------
// Catálogo y helpers de MATERIALES
// -----------------------------
const UNIDADES = [
  { code: "H87", nombre: "Pieza" },
  { code: "E48", nombre: "Unidad" },
  { code: "KGM", nombre: "Kilogramo" },
  { code: "LTR", nombre: "Litro" },
  { code: "MTR", nombre: "Metro" },
  { code: "KT",  nombre: "Kit/Juego" },
  { code: "BX",  nombre: "Caja" },
  { code: "PK",  nombre: "Paquete" }
];

function parseMoneyLikeInput(v){
  if (v == null) return 0;
  let s = String(v).trim();
  if (s.startsWith('.')) s = '0' + s;           // admite ".99"
  s = s.replace(/\$/g,'').replace(/,/g,'');
  const n = parseFloat(s);
  return Number.isFinite(n) ? n : 0;
}
function moneyMXN(n){ return Number(n||0).toLocaleString('es-MX',{style:'currency',currency:'MXN'}); }
function formatInputAsCurrency($input){
  const raw = $input.value;
  if (!raw || !raw.trim()) { $input.value = ''; return; }
  let s = raw.trim();
  if (s.startsWith('.')) s = '0' + s;
  const n = parseMoneyLikeInput(s);
  $input.value = moneyMXN(n);
}

// -----------------------------
// Tabla dinámica de MATERIALES
// -----------------------------
function crearFilaMaterial(data = {}) {
  const tablaMat = document.getElementById('tablaMteriales');
  if (!tablaMat) return;
  let tbody = (tablaMat.tBodies && tablaMat.tBodies[0]) ? tablaMat.tBodies[0] : null;
  if (!tbody) { tbody = document.createElement('tbody'); tablaMat.appendChild(tbody); }

  const tr = document.createElement('tr'); 
  tr.innerHTML = `
    <td><input type="number" min="0" step="any" class="form-control form-control-sm js-cant-mat" value="${(data.cantidad ?? 1)}"></td>
    <td>
      <select class="form-select form-control-sm form-select-sm js-unidad-mat">
        ${UNIDADES.map(u => `<option value="${u.nombre}" data-code="${u.code}">${u.nombre}</option>`).join('')}
      </select>
    </td>
    <td><input type="text" class="form-control form-control-sm js-desc-mat" placeholder="Ej. martillos, pinzas, tornillos..." value="${data.descripcion || ''}"></td>
    <td><input type="text" class="form-control form-control-sm js-precio-mat" placeholder="$0.00" value="${(data.precio_estimado ?? '')}"></td>
    <td><input type="text" class="form-control form-control-sm js-prov-mat" placeholder="Proveedor sugerido" value="${data.proveedor || ''}"></td>
    <td>
    <!--<input type="file" class="form-control form-control-sm input-cotizacion-file" placeholder="Cotización" accept=".pdf,.jpg,.jpeg,.png">-->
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
    <td class="js-total-mat text-end fw-semibold">$0.00</td>
    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger js-del-mat" title="Eliminar">&times;</button></td>
  `;
  tbody.appendChild(tr);

  if (data.unidad) {
    const sel = tr.querySelector('.js-unidad-mat');
    if (sel) sel.value = data.unidad;
  }

  bindMaterialRowEvents(tr);

  const $precio = tr.querySelector('.js-precio-mat');
  if ($precio && $precio.value) formatInputAsCurrency($precio);

  recalcRowMaterial(tr);
  recalcTotalesMateriales();
}
window.crearFilaMaterial = crearFilaMaterial;


function bindMaterialRowEvents(tr){
  const $cant   = tr.querySelector('.js-cant-mat');
  const $precio = tr.querySelector('.js-precio-mat');
  const $btnDel = tr.querySelector('.js-del-mat');

  if ($cant) {
    $cant.addEventListener('input', () => { recalcRowMaterial(tr); recalcTotalesMateriales(); });
  }
  if ($precio) {
    $precio.addEventListener('blur', () => {
      formatInputAsCurrency($precio);
      recalcRowMaterial(tr);
      recalcTotalesMateriales();
    });
    // Si quieres recalcular mientras escribe:
    // $precio.addEventListener('input', () => { recalcRowMaterial(tr); recalcTotalesMateriales(); });
  }
  if ($btnDel) {
    $btnDel.addEventListener('click', () => { tr.remove(); recalcTotalesMateriales(); });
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


function recalcRowMaterial(tr){
  const cant   = parseMoneyLikeInput(tr.querySelector('.js-cant-mat')?.value);
  const precio = parseMoneyLikeInput(tr.querySelector('.js-precio-mat')?.value);
  const total = cant * precio;
  const $totalCell = tr.querySelector('.js-total-mat');
  if ($totalCell) $totalCell.textContent = moneyMXN(total);
}

function recalcTotalesMateriales(){
  const tablaMat = document.getElementById('tablaMteriales');
  if (!tablaMat) return;
  const tbody = (tablaMat.tBodies && tablaMat.tBodies[0]) ? tablaMat.tBodies[0] : null;
  if (!tbody) return;

  let totalG = 0;
  tbody.querySelectorAll('tr').forEach(tr => {
    const cell = tr.querySelector('.js-total-mat');
    if (!cell) return;
    const val = parseMoneyLikeInput(cell.textContent);
    totalG += val;
  });

  // Tu HTML tiene <td id="ftTotal">
  const $ftMat = document.getElementById('ftTotal');
  if ($ftMat) $ftMat.textContent = moneyMXN(totalG);
}

// Serializador para mandar al backend
function getMaterialesPayload(){
  const tablaMat = document.getElementById('tablaMteriales');
  if (!tablaMat) return { total_general_materiales: 0, materiales: [] };
  const tbody = (tablaMat.tBodies && tablaMat.tBodies[0]) ? tablaMat.tBodies[0] : null;
  if (!tbody) return { total_general_materiales: 0, materiales: [] };

  const materiales = [];
  let totalG = 0;

  tbody.querySelectorAll('tr').forEach(tr => {
    const sel   = tr.querySelector('.js-unidad-mat');
    const unidad= sel ? sel.value : '';
    const clave = sel ? (sel.selectedOptions[0]?.dataset.code || '') : '';

    const cantidad = parseMoneyLikeInput(tr.querySelector('.js-cant-mat')?.value);
    const desc     = (tr.querySelector('.js-desc-mat')?.value || '').trim();
    const prov     = (tr.querySelector('.js-prov-mat')?.value || '').trim();
    const precio   = parseMoneyLikeInput(tr.querySelector('.js-precio-mat')?.value);
    const total    = cantidad * precio;

    // descarta filas totalmente vacías
    if (!cantidad && !precio && !desc && !prov) return;

    materiales.push({
      cantidad, unidad, clave_unidad_sat: clave,
      descripcion: desc, precio_estimado: precio, proveedor_sugerido: prov,
      total_linea: Number((total).toFixed(2))
    });
    totalG += total;
  });

  return {
    total_general_materiales: Number(totalG.toFixed(2)),
    materiales
  };
}
window.getMaterialesPayload = getMaterialesPayload;


// ============================
// BIND del botón Agregar (delegación) dentro del modal
// ============================
document.addEventListener('click', function (e) {
  const btn = e.target.closest('#btnAgregarMaterial');
  if (!btn) return;
  e.preventDefault();
  try {
    crearFilaMaterial();
  } catch (err) {
    console.error('Error al crear fila de materiales:', err);
    swal("Error", "No se pudo agregar la fila de materiales.", "error");
  }
});


// ============================
// Asegura 1 fila por defecto al mostrar el modal
// ============================
$('#modalFormSolicitudPosventa').on('shown.bs.modal', function () {
  const tablaMat = document.getElementById('tablaMteriales');
  if (!tablaMat) return;
  let tbody = (tablaMat.tBodies && tablaMat.tBodies[0]) ? tablaMat.tBodies[0] : null;
  if (!tbody) { tbody = document.createElement('tbody'); tablaMat.appendChild(tbody); }

  if (!tbody.querySelector('tr')) {
    crearFilaMaterial();
    recalcTotalesMateriales();
  }
});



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
