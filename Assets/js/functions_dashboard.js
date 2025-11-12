$('.date-picker').datepicker( {
    closeText: 'Cerrar',
	prevText: '<Ant',
	nextText: 'Sig>',
	currentText: 'Hoy',
	monthNames: ['1 -', '2 -', '3 -', '4 -', '5 -', '6 -', '7 -', '8 -', '9 -', '10 -', '11 -', '12 -'],
	monthNamesShort: ['Enero','Febrero','Marzo','Abril', 'Mayo','Junio','Julio','Agosto','Septiembre', 'Octubre','Noviembre','Diciembre'],
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    dateFormat: 'MM yy',
    showDays: false,
    onClose: function(dateText, inst) {
        $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
    }
});

function fntSearchGastosCcostoGenerales(){
    let fecha = document.querySelector(".pagoMes").value;
    if(fecha == ""){
        swal("", "Seleccione mes y año" , "error");
        return false;
    }else{
        let request = (window.XMLHttpRequest) ? 
            new XMLHttpRequest() : 
            new ActiveXObject('Microsoft.XMLHTTP');
        let ajaxUrl = base_url+'/Dashboard/gastoCentroMes'; // nueva ruta
        divLoading.style.display = "flex";
        let formData = new FormData();
        formData.append('fecha', fecha);
        request.open("POST", ajaxUrl, true);
        request.send(formData);
        request.onreadystatechange = function(){
            if(request.readyState != 4) return;
            if(request.status == 200){
                $("#pagosMesAnio").html(request.responseText);
                divLoading.style.display = "none";
            }
        }
    }
}

function fntSearchGastosCcostoVuelos(){
    let fecha = document.querySelector(".pagoMesVuelos").value;
    if(fecha == ""){
        swal("", "Seleccione mes y año" , "error");
        return false;
    }else{
        let request = (window.XMLHttpRequest) ? 
            new XMLHttpRequest() : 
            new ActiveXObject('Microsoft.XMLHTTP');
        let ajaxUrl = base_url+'/Dashboard/gastoCentroMesVuelos'; // nueva ruta
        divLoading.style.display = "flex";
        let formData = new FormData();
        formData.append('fecha', fecha);
        request.open("POST", ajaxUrl, true);
        request.send(formData);
        request.onreadystatechange = function(){
            if(request.readyState != 4) return;
            if(request.status == 200){
                $("#pagosMesAnioVuelos").html(request.responseText);
                divLoading.style.display = "none";
            }
        }
    }
}

function fntSearchGastosCcostoHotel(){

  
    let fecha = document.querySelector(".pagoMesHotel").value;
    if(fecha == ""){
        swal("", "Seleccione mes y año" , "error");
        return false;
    }else{
        let request = (window.XMLHttpRequest) ? 
            new XMLHttpRequest() : 
            new ActiveXObject('Microsoft.XMLHTTP');
        let ajaxUrl = base_url+'/Dashboard/gastoCentroMesHotel'; // nueva ruta
        divLoading.style.display = "flex";
        let formData = new FormData();
        formData.append('fecha', fecha);
        request.open("POST", ajaxUrl, true);
        request.send(formData);
        request.onreadystatechange = function(){
            if(request.readyState != 4) return;
            if(request.status == 200){
                $("#pagosMesAnioHotel").html(request.responseText);
                divLoading.style.display = "none";
            }
        }
    }
}




function fntSearchAnioGenerales(){
    let anio = document.querySelector(".gastoAnioGenerales").value;
    if(anio == ""){
        swal("", "Ingrese año " , "error");
        return false;
    }else{
        let request = (window.XMLHttpRequest) ? 
            new XMLHttpRequest() : 
            new ActiveXObject('Microsoft.XMLHTTP');
        let ajaxUrl = base_url+'/Dashboard/gastoAnioGenerales';
        divLoading.style.display = "flex";
        let formData = new FormData();
        formData.append('anio',anio);
        request.open("POST",ajaxUrl,true);
        request.send(formData);
        request.onreadystatechange = function(){
            if(request.readyState != 4) return;
            if(request.status == 200){
                $("#graficaAnioGenerales").html(request.responseText);
                divLoading.style.display = "none";
                return false;
            }
        }
    }
}

function fntSearchAnioVuelos(){
    let anio = document.querySelector(".gastoAnioVuelos").value;
    if(anio == ""){
        swal("", "Ingrese año " , "error");
        return false;
    }else{
        let request = (window.XMLHttpRequest) ? 
            new XMLHttpRequest() : 
            new ActiveXObject('Microsoft.XMLHTTP');
        let ajaxUrl = base_url+'/Dashboard/gastoAnioVuelos';
        divLoading.style.display = "flex";
        let formData = new FormData();
        formData.append('anio',anio);
        request.open("POST",ajaxUrl,true);
        request.send(formData);
        request.onreadystatechange = function(){
            if(request.readyState != 4) return;
            if(request.status == 200){
                $("#graficaAnioVuelos").html(request.responseText);
                divLoading.style.display = "none";
                return false;
            }
        }
    }
}

function fntSearchAnioHoteles(){
    let anio = document.querySelector(".gastoAnioHoteles").value;
    if(anio == ""){
        swal("", "Ingrese año " , "error");
        return false;
    }else{
        let request = (window.XMLHttpRequest) ? 
            new XMLHttpRequest() : 
            new ActiveXObject('Microsoft.XMLHTTP');
        let ajaxUrl = base_url+'/Dashboard/gastoAnioHoteles';
        divLoading.style.display = "flex";
        let formData = new FormData();
        formData.append('anio',anio);
        request.open("POST",ajaxUrl,true);
        request.send(formData);
        request.onreadystatechange = function(){
            if(request.readyState != 4) return;
            if(request.status == 200){
                $("#graficaAnioHoteles").html(request.responseText);
                divLoading.style.display = "none";
                return false;
            }
        }
    }
}






function fntSearchVMes() {
  let fecha = document.querySelector(".gastoMes").value;
  if (fecha == "") {
    swal("", "Seleccione mes y año", "error");
    return false;
  } else {
    let request = (window.XMLHttpRequest) ?
      new XMLHttpRequest() :
      new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/Dashboard/gastosMes';
    let formData = new FormData();
    formData.append('fecha', fecha);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
      if (request.readyState != 4) return;
      if (request.status == 200) {
        $("#graficaMes").html(request.responseText);
        divLoading.style.display = "none";
        return false;
      }
    }
  }
}




  function abrirModalYRedirigir() {
    localStorage.setItem('abrirModalViaticos', '1');
    window.location.href =  base_url+'/viaticosgenerales';
    consaole.log("dando click");
  }

    function abrirModalYRedirigirVH() {
    localStorage.setItem('abrirModalViaticosVH', '1');
    window.location.href =  base_url+'/vueloshoteles';
  }

  
    function abrirModalYRedirigirComprobacionesClara() {
    localStorage.setItem('abrirModalViaticosCC', '1');
    window.location.href =  base_url+'/comprobaciontarjetas';
  }

      function abrirModalYRedirigirReembolsos() {
    localStorage.setItem('abrirModalViaticosReembolsos', '1');
    window.location.href =  base_url+'/reembolsos';;
  }

        function abrirModalYRedirigirPosventa() {
    localStorage.setItem('abrirModalSolicitudPosventa', '1');
    window.location.href =  base_url+'/posventa';;
  }

  function abrirModal(){
      $('#modalFormCargaMasiva').modal('show');
  }












  

// === Estado global ===
let dataVuelos = [];
let dataHospedaje = [];

// Adjuntos (PDF los puedes seguir usando aquí si gustas)
const attachmentsVuelos = new Map();
const attachmentsHospedaje = new Map();
const registrosVuelos = new Map();

// Metadata extraída de XML por cada fila
// Estructura: { rowId, uuid, folio, fecha, rfc, proveedor, tiporelacion, cfdirelacionado, lugarexpedicion, descripcion, subtotal, iva, total, fileName }
const facturasXML = [];

// Control de duplicados por UUID
const uuidsCargadoss = new Set();

  const registrosHospedaje = new Map();




(function() {
  // ===== Encabezados fijos =====
  const HEADERS_VUELOS = [
    'NumEmpleado','Nombre','Fecha de Solicitud','Fecha Compra','Aerolínea','Clave Reservación','Ruta',
    'Fecha de Viaje','Horario de Salida','Fecha de Regreso','Horario de Regreso','Motivo',
    'Deducible Factura','Factura','Motivo no Deducible','Monto no Deducible','Observaciones','Aprobación','CC','Departamento'
  ];

  // Hospedaje:
  const HEADERS_HOSPEDAJE = [
    'NumEmpleado','Nombre','Fecha de Solicitud',
    // 'Marca',
    // 'Area/Departamento',
    'Motivo',
    'Deducible Factura',
    'Factura','Motivo no Deducible','Monto no Deducible','Observaciones','Aprobación','CC','Departamento'
  ];

  // === Estado global ===
  let dataVuelos = [];
  let dataHospedaje = [];

  // Registros por tabla (cada fila con facturas/pdfs/metadata)
  const registrosVuelos = new Map();


  // Duplicados de UUID compartido (para evitar mismos CFDI en cualquier tabla)
  const uuidsCargadoss = new Set();

  // Loading overlay
  const divLoading = window.divLoading || document.getElementById('divLoading');

  // File pickers reutilizables
  const filePickerXml = document.createElement('input');
  filePickerXml.type = 'file';
  filePickerXml.accept = '.xml';
  filePickerXml.style.display = 'none';

  const filePickerPdf = document.createElement('input');
  filePickerPdf.type = 'file';
  filePickerPdf.accept = '.pdf';
  filePickerPdf.style.display = 'none';

  document.body.appendChild(filePickerXml);
  document.body.appendChild(filePickerPdf);

  let pendingAttach = { tablaId: null, rowId: null, tipo: null };

  filePickerXml.addEventListener('change', () => {
    if (!pendingAttach.rowId || !pendingAttach.tablaId) return;
    const f = filePickerXml.files[0];
    if (f) setAttachment(pendingAttach, f);
    filePickerXml.value = '';
  });
  filePickerPdf.addEventListener('change', () => {
    if (!pendingAttach.rowId || !pendingAttach.tablaId) return;
    const f = filePickerPdf.files[0];
    if (f) setAttachment(pendingAttach, f);
    filePickerPdf.value = '';
  });

  // ===== Utils de registro por tabla =====
  function getRegistryMapByTabla(tablaId) {
    return (tablaId === 'tablaVuelos') ? registrosVuelos : registrosHospedaje;
  }

  function ensureReg(tablaId, rowId) {
    const map = getRegistryMapByTabla(tablaId);
    if (!map.has(rowId)) {
      map.set(rowId, { rowId, facturas: [], pdfs: [] });
    }
    return map.get(rowId);
  }

  function setAttachment({ tablaId, rowId, tipo }, file) {
    if (!file || !rowId) return;
if (tipo === 'xml') {
  processXmlAttachment(tablaId, rowId, file).catch(err => {
    console.error('Error procesando XML:', err);
    swal("Atención!", "Ocurrió un error al extraer el XML.", "error");
  });
} else {
  attachPdf(tablaId, rowId, file);
}

  }

  function clearXmlOnly(tablaId, rowId) {
  const map = getRegistryMapByTabla(tablaId);
  const reg = map.get(rowId);
  if (reg) reg.facturas = [];
  const ids = previewIds(tablaId, rowId);
  const host = document.getElementById(ids.xml);
  if (host) host.innerHTML = '';
}

function clearPdfOnly(tablaId, rowId) {
  const map = getRegistryMapByTabla(tablaId);
  const reg = map.get(rowId);
  if (reg) reg.pdfs = [];
  const ids = previewIds(tablaId, rowId);
  const host = document.getElementById(ids.pdf);
  if (host) host.innerHTML = '';
}


  // ===== Extracción y adjuntos =====
 async function processXmlAttachment(tablaId, rowId, file) {
  const response = await fetch(
    (window.base_url ? `${base_url}/viaticos/comprobaciontarjetas/extraerXML`
                     : '/viaticos/comprobaciontarjetas/extraerXML'),
    {
      method: 'POST',
      body: (()=>{ const fd=new FormData(); fd.append('xmlFile', file); return fd; })()
    }
  );
  const data = await response.json();

  // ⛔ Falla al extraer
  if (!(data && data.success)) {
    swal("Atención!", data?.message || "Error al extraer XML", "error");
    // No debe mostrarse "Ver XML"
    clearXmlOnly(tablaId, rowId);
    // Si había PDF cargado, hay que limpiarlo también
    clearPdfOnly(tablaId, rowId);
    return;
  }

  // 🔁 Duplicado por UUID
  const uuid = data.uuid || '';
  if (uuid && uuidsCargadoss.has(uuid)) {
    swal({ type:'warning', title:'Factura duplicada', text:'Esta factura ya se encuentra adjuntada.', confirmButtonText:'Entendido' });
    // No debe mostrarse "Ver XML"
    clearXmlOnly(tablaId, rowId);
    // Si había PDF cargado, también se limpia
    clearPdfOnly(tablaId, rowId);
    return;
  }
  if (uuid) uuidsCargadoss.add(uuid);

  const toMoney = v => {
    const s = String(v ?? '').replace(/[, ]/g, '').trim();
    const n = parseFloat(s);
    return Number.isFinite(n) ? n.toFixed(2) : '';
  };

  const meta = {
    rowId,
    uuid: data.uuid || '',
    folio: data.folio_factura || '',
    fecha: data.fecha_comprobante || '',
    rfc: data.rfc_proveedor || '',
    proveedor: data.proveedor || '',
    tiporelacion: data.tiporelacion || '',
    cfdirelacionado: data.cfdirelacionado || '',
    lugarexpedicion: data.lugarexpedicion || '',
    descripcion: data.descripcion || '',
    subtotal: toMoney(data.subtotal),
    iva: toMoney(data.iva),
    total: toMoney(data.total),
    fileName: file.name || ''
  };

  const reg = ensureReg(tablaId, rowId);
  const j = reg.facturas.findIndex(f => f.uuid && meta.uuid && f.uuid === meta.uuid);
  if (j >= 0) reg.facturas[j] = { ...meta, __file: file };
  else reg.facturas.push({ ...meta, __file: file });

  // ✅ SOLO aquí pintamos el enlace porque ya sabemos que fue éxito
  showPreview(tablaId, rowId, 'xml', file);
}


  function attachPdf(tablaId, rowId, file) {
    const reg = ensureReg(tablaId, rowId);
    if (!reg.pdfs.some(p => p.fileName === file.name)) {
      reg.pdfs.push({ fileName: file.name, __file: file });
    }

    showPreview(tablaId, rowId, 'pdf', file);
  }

  // ====== Referencias existentes en tu DOM ======
  const btnCargaMasiva = document.getElementById('btnCargaMasiva');
  const seccionConceptos = document.getElementById('seccionConceptos');
    const seccionPrincipalManual = document.getElementById('seccionPrincipalManual');
  const seccionCargaMasiva = document.getElementById('seccionCargaMasiva');
  const btnVolverManual = document.getElementById('btnVolverManual');

  const radioVuelos = document.getElementById('radioVuelos');
  const radioHospedaje = document.getElementById('radioHospedaje');
  const bloqueVuelos = document.getElementById('bloqueVuelos');
  const bloqueHospedaje = document.getElementById('bloqueHospedaje');

  const fileVuelos = document.getElementById('fileVuelos');
  const fileHospedaje = document.getElementById('fileHospedaje');

  const btnLayoutVuelos = document.getElementById('btnLayoutVuelos');
  const btnLayoutHospedaje = document.getElementById('btnLayoutHospedaje');

  addGuardarButtons();

//   btnCargaMasiva.addEventListener('click', () => {
//       seccionPrincipalManual.style.display = 'none';
//     seccionConceptos.style.display = 'none';
//     seccionCargaMasiva.style.display = '';
//     document.querySelectorAll('input[name="tipoCarga"]').forEach(r => r.checked = false);
//     bloqueVuelos.style.display = 'none';
//     bloqueHospedaje.style.display = 'none';




//       // === Reset de radios, file y tablas ===
//   const radioVuelos = document.getElementById('radioVuelos');
//   const radioHospedaje = document.getElementById('radioHospedaje');
//   [radioVuelos, radioHospedaje].forEach(r => {
//     if (r) {
//       r.checked = false;                    // Ninguno seleccionado
//       r.dispatchEvent(new Event('change')); // Dispara lógica dependiente (si la tienes)
//     }
//   });

//   const fileVuelos = document.getElementById('fileVuelos');
//   if (fileVuelos) {
//     fileVuelos.value = '';                  // Limpia el input file
//     fileVuelos.dispatchEvent(new Event('change')); // Para que se limpien vistas/estados
//   }

//     const tablaVuelos = document.getElementById('tablaVuelos');
//   const tablaHospedaje = document.getElementById('tablaHospedaje');
//   [tablaVuelos, tablaHospedaje].forEach(t => {
//     if (t) {
//       // Ocultar tabla (usa d-none si traes Bootstrap)
//       t.classList?.add('d-none');
//       // Opcional: limpiar cuerpo de tabla
//       const tb = t.tBodies && t.tBodies[0];
//       if (tb) tb.innerHTML = '';
//     }
//   });



//   });

//   btnVolverManual.addEventListener('click', () => {
//     seccionCargaMasiva.style.display = 'none';
//     seccionPrincipalManual.style.display = '';
//     seccionConceptos.style.display = '';
//   });

  radioVuelos.addEventListener('change', () => {
    if (radioVuelos.checked) {


        uuidsCargadoss.clear();
    // resetAllState();



      bloqueVuelos.style.display = '';
      bloqueHospedaje.style.display = 'none';
      limpiarTabla('tablaHospedaje');

          const fileVuelos = document.getElementById('fileVuelos');
    if (fileVuelos) fileVuelos.value = '';
    }
  });

  radioHospedaje.addEventListener('change', () => {
    if (radioHospedaje.checked) {

         uuidsCargadoss.clear();
    // resetAllState();


      bloqueHospedaje.style.display = '';
      bloqueVuelos.style.display = 'none';
      limpiarTabla('tablaVuelos');

          const fileHospedaje = document.getElementById('fileHospedaje');
    if (fileHospedaje) fileHospedaje.value = '';
    }
  });

  fileVuelos.addEventListener('change', async () => {

    await handleXlsx(fileVuelos.files[0], 'tablaVuelos', { fixedHeaders: HEADERS_VUELOS });
     const tablaVuelos = document.getElementById('tablaVuelos');
  if (tablaVuelos) {
    tablaVuelos.classList.remove('d-none');
  }
  });
  fileHospedaje.addEventListener('change', async () => {
    await handleXlsx(fileHospedaje.files[0], 'tablaHospedaje', { fixedHeaders: HEADERS_HOSPEDAJE });
         const tablaVuelos = document.getElementById('tablaHospedaje');
  if (tablaVuelos) {
    tablaVuelos.classList.remove('d-none');
  }
  });

  btnLayoutVuelos.addEventListener('click', () => descargarLayout('vuelos'));
  btnLayoutHospedaje.addEventListener('click', () => descargarLayout('hospedaje'));


function headersFromRows(rows) {
  const set = new Set();
  rows.forEach(r => Object.keys(r).forEach(k => set.add(k)));
  // sheet_to_json suele poner los encabezados exactos de la fila 1
  return Array.from(set).filter(k => k !== '__rowId');
}

// Revisa que estén TODOS los requeridos; además, reporta extras.
function validateLayout(rows, requiredHeaders) {
  const got = headersFromRows(rows).map(h => String(h || '').trim());
  const required = requiredHeaders.map(h => String(h || '').trim());
  const missing = required.filter(h => !got.includes(h));
  const extras = got.filter(h => !required.includes(h));
  return { ok: missing.length === 0, missing, extras, got };
}





  // ========= XLSX =========
  async function handleXlsx(file, tablaId, opts = {}) {









    if (!file) return;
    divLoading && (divLoading.style.display = 'flex');
    try {
      const rows = await readXlsxToJson(file);

          // 1) Validar layout si hay fixedHeaders
if (opts.fixedHeaders && Array.isArray(opts.fixedHeaders)) {
  const chk = validateLayout(rows, opts.fixedHeaders);
  if (!chk.ok) {
    const msg = 
      "El layout no corresponde al formato permitido.\n" +
      (chk.missing.length ? ("Faltan columnas: " + chk.missing.join(', ') + ".\n") : "") +
      (chk.extras.length  ? ("Columnas no esperadas: " + chk.extras.join(', ') + ".") : "");
    swal("Atención", msg, "error");
    return;
  }
}

      // 1) Alinear a encabezados fijos si corresponde
      let aligned = rows;
      if (opts.fixedHeaders) {
        aligned = alignRowsToHeaders(rows, opts.fixedHeaders);
      }

      // 2) Validación NumEmpleado para ambas tablas
      const missing = [];
      aligned.forEach((r, idx) => {
        let v = (r['NumEmpleado'] !== undefined) ? r['NumEmpleado'] : undefined;
        if (v === undefined) {
          const keys = Object.keys(r);
          const firstKey = keys.find(k => k !== '__rowId');
          v = firstKey ? r[firstKey] : undefined;
        }
        if (v === null || v === undefined || String(v).trim() === '') {
          missing.push(idx + 2);
        }
      });
      if (missing.length) {
        swal("Atención",
             "Verifica el Excel: todas las filas deben tener su número de empleado (columna 'NumEmpleado'). Revisa filas: " + missing.join(', '),
             "error");
        return;
      }

      // 3) Asignar rowId
      aligned = aligned.map((row, i) => ({ __rowId: Date.now() + '-' + i, ...row }));

      // 4) Normalizar y enriquecer por tipo
      if (tablaId === 'tablaVuelos') {
        aligned = aligned.map(normalizeVuelosRow);
        aligned = await enrichNombreIfEmpty(aligned);
        registrosVuelos.clear();
        for (const r of aligned) {
          const base = buildBaseRegistroVuelos(r);
          registrosVuelos.set(r.__rowId, base);
        }
        dataVuelos = aligned;
      } else {
        aligned = aligned.map(normalizeHospedajeRow);
        aligned = await enrichNombreIfEmpty(aligned);
        registrosHospedaje.clear();
        for (const r of aligned) {
          const base = buildBaseRegistroHospedaje(r);
          registrosHospedaje.set(r.__rowId, base);
        }
        dataHospedaje = aligned;
      }

      // 5) Render
      renderTable(aligned, tablaId, { fixedHeaders: opts.fixedHeaders || null });
    } catch (err) {
      console.error(err);
      alert('No se pudo procesar el archivo.');
    } finally {
      divLoading && (divLoading.style.display = 'none');
    }
  }

  function readXlsxToJson(file) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = function(e) {
        try {
          const data = new Uint8Array(e.target.result);
          const wb = XLSX.read(data, { type: 'array', cellDates: true });
          const firstSheet = wb.SheetNames[0];
          const ws = wb.Sheets[firstSheet];
          const json = XLSX.utils.sheet_to_json(ws, { defval: '' });
          resolve(json);
        } catch (err) { reject(err); }
      };
      reader.onerror = reject;
      reader.readAsArrayBuffer(file);
    });
  }

  // ===== Alinear filas a encabezados fijos =====
function alignRowsToHeaders(rows, headers) {
  return rows.map(r => {
    const aligned = {};
    headers.forEach(h => {
      if (h === 'Nombre') {
        // Ignora lo que venga en el Excel y deja vacío
        aligned[h] = '';
      } else {
        aligned[h] = r[h] ?? '';
      }
    });
    return aligned;
  });
}


  // ====== Normalizadores ======
  const DATE_COLS_V = ['Fecha de Solicitud','Fecha Compra','Fecha de Viaje','Fecha de Regreso'];
  const TIME_COLS_V = ['Horario de Salida','Horario de Regreso'];
  const MONEY_COLS_V = ['Deducible Factura','Monto no Deducible'];

  function normalizeVuelosRow(r) {
    const out = { ...r };
    DATE_COLS_V.forEach(col => { out[col] = normalizeDate(out[col]); });
    TIME_COLS_V.forEach(col => { out[col] = normalizeTime(out[col]); });
    MONEY_COLS_V.forEach(col => { out[col] = normalizeMoney(out[col]); });
    if (out['NumEmpleado'] != null) out['NumEmpleado'] = String(out['NumEmpleado']).trim();
    return out;
  }

  const DATE_COLS_H = ['Fecha de Solicitud'];
  const MONEY_COLS_H = ['TarifaNoche','Subtotal','IVA','Total'];

  function normalizeHospedajeRow(r) {
    const out = { ...r };
    DATE_COLS_H.forEach(col => { out[col] = normalizeDate(out[col]); });
    MONEY_COLS_H.forEach(col => { out[col] = normalizeMoney(out[col]); });
    if (out['Noches'] != null && out['Noches'] !== '') {
      const n = parseInt(String(out['Noches']).replace(/[^\d]/g,''), 10);
      out['Noches'] = Number.isFinite(n) ? n : '';
    }
    if (out['NumEmpleado'] != null) out['NumEmpleado'] = String(out['NumEmpleado']).trim();
    return out;
  }

  function normalizeDate(v) {
    if (typeof v === 'string' && /^\d{2}\/\d{2}\/\d{4}$/.test(v.trim())) return v.trim();
    if (v instanceof Date && !isNaN(v)) {
      return pad2(v.getDate()) + '/' + pad2(v.getMonth()+1) + '/' + v.getFullYear();
    }
    if (typeof v === 'number') {
      const d = excelDateToJSDate(v);
      return pad2(d.getDate()) + '/' + pad2(d.getMonth()+1) + '/' + d.getFullYear();
    }
    if (typeof v === 'string') {
      const s = v.trim();
      const m1 = s.match(/^(\d{4})-(\d{2})-(\d{2})$/);
      if (m1) return `${m1[3]}/${m1[2]}/${m1[1]}`;
      const m2 = s.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{2,4})$/);
      if (m2) return pad2(m2[1]) + '/' + pad2(m2[2]) + '/' + (m2[3].length === 2 ? ('20'+m2[3]) : m2[3]);
    }
    return String(v ?? '').trim();
  }

  function normalizeTime(v) {
    if (typeof v === 'string' && /\d{1,2}:\d{2}:\d{2}\s*[ap]\.\s*m\./i.test(v.trim())) {
      return v.replace(/\s+/g, ' ').toLowerCase();
    }
    if (typeof v === 'string' && /\d{1,2}:\d{2}(:\d{2})?\s*(AM|PM)/i.test(v.trim())) {
      const d = tryBuildTodayTime(v);
      return d.toLocaleTimeString('es-MX', { hour: 'numeric', minute:'2-digit', second:'2-digit' }).toLowerCase();
    }
    if (v instanceof Date && !isNaN(v)) {
      return v.toLocaleTimeString('es-MX', { hour: 'numeric', minute:'2-digit', second:'2-digit' }).toLowerCase();
    }
    if (typeof v === 'number') {
      const ms = Math.round(v * 24 * 60 * 60 * 1000);
      const d = new Date(1970,0,1,0,0,0,0);
      d.setMilliseconds(ms);
      return d.toLocaleTimeString('es-MX', { hour: 'numeric', minute:'2-digit', second:'2-digit' }).toLowerCase();
    }
    if (typeof v === 'string' && /^\d{1,2}:\d{2}(:\d{2})?$/.test(v.trim())) {
      const d = tryBuildTodayTime(v);
      return d.toLocaleTimeString('es-MX', { hour: 'numeric', minute:'2-digit', second:'2-digit' }).toLowerCase();
    }
    return String(v ?? '').trim();
  }

  function normalizeMoney(value) {
    if (value === null || value === undefined || value === '') return '';
    let clean = value.toString().trim().replace(/\$/g, '').replace(/,/g, '');
    let num = parseFloat(clean);
    if (isNaN(num)) return '';
    return num.toFixed(2);
  }

  function excelDateToJSDate(serial) {
    const utc_days = Math.floor(serial - 25569);
    const utc_value = utc_days * 86400;
    const date_info = new Date(utc_value * 1000);
    const fractional_day = serial - Math.floor(serial) + 1e-8;
    const totalSeconds = Math.floor(86400 * fractional_day);
    date_info.setSeconds(date_info.getSeconds() + totalSeconds);
    return date_info;
  }

  function tryBuildTodayTime(s) {
    const now = new Date();
    const m = s.trim().match(/(\d{1,2}):(\d{2})(?::(\d{2}))?/);
    let hh = m ? parseInt(m[1],10) : 0;
    const mm = m && m[2] ? parseInt(m[2],10) : 0;
    const ss = m && m[3] ? parseInt(m[3],10) : 0;
    const pm = /PM/i.test(s);
    const am = /AM/i.test(s);
    if (pm && hh < 12) hh += 12;
    if (am && hh === 12) hh = 0;
    return new Date(now.getFullYear(), now.getMonth(), now.getDate(), hh, mm, ss, 0);
  }

  function pad2(x){ return String(x).padStart(2,'0'); }

  // ===== Enriquecer Nombre/CC/Depto si viene vacío =====
  async function enrichNombreIfEmpty(rows) {
    const faltan = rows.filter(r => !String(r['Nombre'] || '').trim());
    if (!faltan.length) return rows;

    const numeros = Array.from(new Set(
      faltan.map(r => String(r['NumEmpleado'] || '').trim()).filter(Boolean)
    ));
    if (!numeros.length) return rows;

    // { num: { nombre, id_usuario, correo, id_area_centro_costos, numero_area_centro_costos, nombre_direccion_centro_costo } }
    const nombreMap = await getNombresByNumero(numeros);

    return rows.map(r => {
      if (!String(r['Nombre'] || '').trim()) {
        const n = String(r['NumEmpleado'] || '').trim();
        const info = n && nombreMap[n] ? nombreMap[n] : null;
        if (info) {
          r['Nombre'] = info.nombre || r['Nombre'] || '';
          r['Correo'] = info.correo || r['Correo'] || '';
          r['IdUsuario'] = info.id_usuario ?? r['IdUsuario'];
          r['id_area_centro_costos'] = info.id_area_centro_costos ?? r['id_area_centro_costos'];
          r['CC'] = info.numero_area_centro_costos || r['CC'] || '';
          r['Departamento'] = info.nombre_direccion_centro_costo || r['Departamento'] || '';
        }
      }
      return r;
    });
  }




  async function getNombresByNumero(numeros) {
    const endpoint = (window.base_url ? `${base_url}/viaticos/comprobaciontarjetas/nombresPorNumero` : '/viaticos/comprobaciontarjetas/nombresPorNumero');
    const CHUNK = 400;
    const map = {};
    for (let i = 0; i < numeros.length; i += CHUNK) {
      const slice = numeros.slice(i, i + CHUNK);
      const resp = await fetch(endpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ numeros: slice })
      });
      const json = await resp.json();
      if (json?.success && json?.data) Object.assign(map, json.data);
    }
    return map;
  }


  // ===== Construcción de base por fila =====
  function buildBaseRegistroVuelos(r) {
    return {
      rowId: r.__rowId,
      'NumEmpleado': r['NumEmpleado'] || '',
      'Nombre': r['Nombre'] || '',
      'Fecha de Solicitud': r['Fecha de Solicitud'] || '',
      'Fecha Compra': r['Fecha Compra'] || '',
      'Aerolínea': r['Aerolínea'] || '',
      'Clave Reservación': r['Clave Reservación'] || '',
      'Ruta': r['Ruta'] || '',
      'Fecha de Viaje': r['Fecha de Viaje'] || '',
      'Horario de Salida': r['Horario de Salida'] || '',
      'Fecha de Regreso': r['Fecha de Regreso'] || '',
      'Horario de Regreso': r['Horario de Regreso'] || '',
      'Motivo': r['Motivo'] || '',
      'Deducible Factura': r['Deducible Factura'] || '',
      'Factura': r['Factura'] || '',
      'Motivo no Deducible': r['Motivo no Deducible'] || '',
      'Monto no Deducible': r['Monto no Deducible'] || '',
      'Observaciones': r['Observaciones'] || '',
      'Aprobación': r['Aprobación'] || '',
      'CC': r['CC'] || '',
      'Departamento': r['Departamento'] || '',
      'Correo': r['Correo'] || '',
      'IdUsuario': (r['IdUsuario'] ?? null),
      'id_area_centro_costos': (r['id_area_centro_costos'] ?? null),
      facturas: [],
      pdfs: []
    };
  }

  function buildBaseRegistroHospedaje(r) {
    return {
      rowId: r.__rowId,
      'NumEmpleado': r['NumEmpleado'] || '',
      'Nombre': r['Nombre'] || '',
      'Fecha de Solicitud': r['Fecha de Solicitud'] || '',
      // 'Marca': r['Marca'] || '',
      // 'Area/Departamento': r['Area/Departamento'] || '',
      'Motivo': r['Motivo'] || '',
      'Deducible Factura': r['Deducible Factura'] || '',
      'Factura': r['Factura'] || '',
      'Motivo no Deducible': r['Motivo no Deducible'] || '',
      'Monto no Deducible': r['Monto no Deducible'] || '',
      'Observaciones': r['Observaciones'] || '',
      'Aprobación': r['Aprobación'] || '',
      'CC': r['CC'] || '',
      'Departamento': r['Departamento'] || '',
      'Correo': r['Correo'] || '',
      'IdUsuario': (r['IdUsuario'] ?? null),
      'id_area_centro_costos': (r['id_area_centro_costos'] ?? null),
      facturas: [],
      pdfs: []
    };
  }


  // ===== Render de tabla (genérico) =====
  function renderTable(rows, tablaId, opts = {}) {
    const table = document.getElementById(tablaId);
    const thead = table.querySelector('thead');
    const tbody = table.querySelector('tbody');

    if (!rows || !rows.length) {
      table.style.display = 'none';
      thead.innerHTML = '';
      tbody.innerHTML = '';
      alert('No hay filas que mostrar.');
      return;
    }

    let headers;
    if (opts.fixedHeaders && Array.isArray(opts.fixedHeaders)) {
      headers = opts.fixedHeaders.slice();
    } else {
      headers = Object.keys(rows[0]).filter(k => k !== '__rowId');
    }

    thead.innerHTML =
      '<tr>' +
      headers.map(h => `<th class="sticky">${escapeHtml(h)}</th>`).join('') +
      `<th class="sticky">Adjuntar XML</th>
       <th class="sticky">Adjuntar PDF</th>` +
      '</tr>';

    // tbody.innerHTML = rows.map(r => {
    //   const tds = headers.map(h => `<td>${formatCell(tablaId, h, r[h])}</td>`).join('');
    //   const btnXml = `<button type="button" class="btn btn-sm btn-outline-secondary" 
    //                     data-action="attach-xml" data-tabla="${tablaId}" data-rowid="${r.__rowId}">XML</button>`;
    //   const btnPdf = `<button type="button" class="btn btn-sm btn-outline-secondary" 
    //                     data-action="attach-pdf" data-tabla="${tablaId}" data-rowid="${r.__rowId}">PDF</button>`;
    //   return `<tr>${tds}<td>${btnXml}</td><td>${btnPdf}</td></tr>`;
    // }).join('');

    tbody.innerHTML = rows.map(r => {
  const tds = headers.map(h => `<td>${formatCell(tablaId, h, r[h])}</td>`).join('');
  const btnXml = `<button type="button" class="btn btn-sm btn-outline-secondary" 
                    data-action="attach-xml" data-tabla="${tablaId}" data-rowid="${r.__rowId}">XML</button>`;
  const btnPdf = `<button type="button" class="btn btn-sm btn-outline-secondary" 
                    data-action="attach-pdf" data-tabla="${tablaId}" data-rowid="${r.__rowId}">PDF</button>`;
  return `<tr data-tabla="${tablaId}" data-rowid="${r.__rowId}">${tds}<td>${btnXml}</td><td>${btnPdf}</td></tr>`;
}).join('');

    table.style.display = '';

    tbody.querySelectorAll('tr[data-rowid]').forEach(tr => {
  const tabla = tr.getAttribute('data-tabla');
  const rowId = tr.getAttribute('data-rowid');
  ensurePreviewAnchorsEnFila(tr, tabla, rowId);
});

    // Delegación de eventos para Adjuntar
    tbody.querySelectorAll('button[data-action]').forEach(btn => {
      btn.addEventListener('click', () => {
        const action = btn.getAttribute('data-action');
        const tablaId = btn.getAttribute('data-tabla');
        const rowId = btn.getAttribute('data-rowid');
        pendingAttach = { tablaId, rowId, tipo: action === 'attach-xml' ? 'xml' : 'pdf' };
        if (pendingAttach.tipo === 'xml') filePickerXml.click();
        else filePickerPdf.click();
      });
    });
  }

  function formatCell(tablaId, header, value) {
    if (tablaId === 'tablaVuelos') {
      if (DATE_COLS_V.includes(header)) return escapeHtml(String(value ?? ''));
      if (TIME_COLS_V.includes(header)) return escapeHtml(String(value ?? ''));
      if (MONEY_COLS_V.includes(header)) {
        const s = normalizeMoney(value);
        return s ? s : '';
      }
      return escapeHtml(String(value ?? ''));
    } else {
      if (DATE_COLS_H.includes(header)) return escapeHtml(String(value ?? ''));
      if (MONEY_COLS_H.includes(header)) {
        const s = normalizeMoney(value);
        return s ? s : '';
      }
      return escapeHtml(String(value ?? ''));
    }
  }

  function limpiarTabla(tablaId) {
    const table = document.getElementById(tablaId);
    table.style.display = 'none';
    table.querySelector('thead').innerHTML = '';
    table.querySelector('tbody').innerHTML = '';
  }

  function escapeHtml(str) {
    return str.replace(/[&<>"']/g, s => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[s]));
  }

  // ===== Layouts =====
function descargarLayout(tipo) {
  const wb = XLSX.utils.book_new();
  let ws, headers, ejemplo, nombreArchivo, sheetName;

  if (tipo === 'vuelos') {
    headers = HEADERS_VUELOS;
    ejemplo = [[
      '250761','Carlos Cruz Castañeda', '10/06/2025','10/06/2025','VIVA AEROBUS ','ABC123','MEX-GDL',
      '10/06/2025','12:10:00 p. m.','12/06/2025','06:35:00 a. m.','Revisión técnica',
      '4163.63','9B714516-F626-59D9-A03E-93C2CFEC9B85','Motivo del Dedicible','4163.63','FACTURADO A LDR','JAVIER RODRIGUEZ MURRIETA','110-01','Operaciones'
    ]];
    nombreArchivo = 'layout_vuelos.xlsx';
    sheetName = 'Vuelos';
  } else {
    headers = HEADERS_HOSPEDAJE;
    ejemplo = [[
      '250761','Carlos Cruz Castañeda', '10/06/2025','MOTIVO DE LAS ENTREGAS DE LOS PRIMEROS 30 DE 107 AUTOBUSES D9','900.00','9B714516-F626-59D9-A03E-93C2CFEC9B85',
      'Motivo del Dedicible','1800.00','FACTURADO A LDR','JAVIER RODRIGUEZ MURRIETA','110-01','Operaciones'
    ]];
    nombreArchivo = 'layout_hospedaje.xlsx';
    sheetName = 'Hospedaje';
  }

  // Hoja base
  ws = XLSX.utils.aoa_to_sheet([headers, ...ejemplo]);

  // === Estilo encabezado (fila 0) ===
  const range = XLSX.utils.decode_range(ws['!ref']);
  for (let c = range.s.c; c <= range.e.c; c++) {
    const addr = XLSX.utils.encode_cell({ r: 0, c });
    if (!ws[addr]) continue;
    ws[addr].s = {
      font: { bold: true, color: { rgb: 'FFFFFF' } },
      alignment: { horizontal: 'center', vertical: 'center', wrapText: true },
      fill: { patternType: 'solid', fgColor: { rgb: 'e97e2e' } }, 
      border: {
        top:    { style: 'thin', color: { rgb: 'D9D9D9' } },
        bottom: { style: 'thin', color: { rgb: 'D9D9D9' } },
        left:   { style: 'thin', color: { rgb: 'D9D9D9' } },
        right:  { style: 'thin', color: { rgb: 'D9D9D9' } },
      }
    };
  }

  // Altura de encabezado (opcional)
  ws['!rows'] = ws['!rows'] || [];
  ws['!rows'][0] = { hpt: 24 }; // ~24pt

  // Ancho de columnas (todas iguales; ajusta por índice si quieres distintos)
  ws['!cols'] = headers.map(() => ({ wch: 22 })); // ancho ~22 caracteres

  // Opcional: centrar también los datos de ejemplo
  for (let c = range.s.c; c <= range.e.c; c++) {
    const addr = XLSX.utils.encode_cell({ r: 1, c }); // fila 1 (datos)
    if (ws[addr]) {
      ws[addr].s = {
        alignment: { horizontal: 'center', vertical: 'center' }
      };
    }
  }

  XLSX.utils.book_append_sheet(wb, ws, sheetName);
  XLSX.writeFile(wb, nombreArchivo); // xlsx-js-style escribe estilos
}

  

  // ===== Guardado masivo =====
  function addGuardarButtons() {
    const btnV = document.createElement('button');
    btnV.type = 'button';
    btnV.id = 'btnGuardarVuelos';
    btnV.className = 'btn btn-primary mt-2';
    btnV.textContent = 'Guardar Vuelos (masivo)';
    document.getElementById('bloqueVuelos').appendChild(btnV);

    const btnH = document.createElement('button');
    btnH.type = 'button';
    btnH.id = 'btnGuardarHospedaje';
    btnH.className = 'btn btn-primary mt-2';
    btnH.textContent = 'Guardar Hospedaje (masivo)';
    document.getElementById('bloqueHospedaje').appendChild(btnH);

    btnV.addEventListener('click', () => guardarMasivo('tablaVuelos'));
    btnH.addEventListener('click', () => guardarMasivo('tablaHospedaje'));
  }

  function guardarMasivo(tablaId) {
    const isVuelos = (tablaId === 'tablaVuelos');
    const rows = isVuelos ? dataVuelos : dataHospedaje;
if (!rows.length) { swal("Atención","No hay datos para guardar.","warning"); return; }


    
// === Validación: cada fila debe tener al menos 1 XML y 1 PDF ===
const map = isVuelos ? registrosVuelos : registrosHospedaje;
let filasIncompletas = [];
rows.forEach(r => {
  const reg = map.get(r.__rowId) || {};
  const okXml = Array.isArray(reg.facturas) && reg.facturas.length > 0;
  const okPdf = Array.isArray(reg.pdfs) && reg.pdfs.length > 0;

  // marcar visualmente
  const tr = document.querySelector(`#${tablaId} tbody tr[data-rowid="${r.__rowId}"]`);
  if (tr) tr.style.backgroundColor = (okXml && okPdf) ? '' : 'rgba(255,0,0,0.12)';

  if (!okXml || !okPdf) filasIncompletas.push(r.__rowId);
});

if (filasIncompletas.length) {
  swal("Atención", "Hay filas sin XML o sin PDF. Revisa las resaltadas en rojo.", "error");
  return;
}





    const formData = new FormData();

    // Construir payload y recolectar FILES en el MISMO orden
    const payload = [];
    const xmlFiles = [];
    const pdfFiles = [];
    // const map = isVuelos ? registrosVuelos : registrosHospedaje;

    for (const r of rows) {
      const regBase = map.get(r.__rowId) || (isVuelos ? buildBaseRegistroVuelos(r) : buildBaseRegistroHospedaje(r));

      // refrescar campos desde r
      Object.keys(regBase).forEach(k => {
        if (k === 'facturas' || k === 'pdfs' || k === 'rowId') return;
        if (r[k] !== undefined) regBase[k] = r[k];
      });

      // Extraer metadatos y recolectar FILES en orden
      const facturasMeta = (regBase.facturas || []).map(fx => {
        if (fx.__file) xmlFiles.push(fx.__file);
        const { __file, ...onlyMeta } = fx;
        return onlyMeta;
      });
      const pdfsMeta = (regBase.pdfs || []).map(p => {
        if (p.__file) pdfFiles.push(p.__file);
        const { __file, ...onlyMeta } = p;
        return onlyMeta;
      });

      payload.push({ ...regBase, facturas: facturasMeta, pdfs: pdfsMeta });
    }

    // FormData: JSON + archivos reales indexados
    formData.append('tipo', isVuelos ? 'vuelos' : 'hospedaje');
    formData.append('payload', JSON.stringify(payload));

    // Mismos índices/llaves para que tu PHP itere uniformemente
    xmlFiles.forEach((file, i) => formData.append(`xmlFile_${i}`, file, file.name));
    pdfFiles.forEach((file, i) => formData.append(`pdfFile_${i}`, file, file.name));

    const ajaxUrl = isVuelos
      ? (window.base_url ? `${base_url}/viaticos/comprobaciontarjetas/guardarVuelos` : '/viaticos/comprobaciontarjetas/guardarVuelos')
      : (window.base_url ? `${base_url}/viaticos/comprobaciontarjetas/guardarHospedaje` : '/viaticos/comprobaciontarjetas/guardarHospedaje');

    divLoading && (divLoading.style.display = 'flex');
    fetch(ajaxUrl, { method: 'POST', body: formData })
      .then(r => r.json()) 


      .then(resp => { if (resp?.success) 
        
        

swal({
    title: "Listo",
    text: "Guardado correctamente.",
    type: "success"
}, function () {
    // Refrescar la página actual desde la URL guardada
  location.reload();
});






  else swal("Atención", resp?.message || "Ocurrió un problema al guardar.", "error"); })
      .catch(err => { console.error(err); alert('Error de red al guardar.'); })
      .finally(() => { divLoading && (divLoading.style.display = 'none'); });
  }

})();






// === Helpers de UI para previews por fila ===
// === Helpers de UI para previews por fila ===
function previewIds(tablaId, rowId) {
  return {
    xml: `pv-${tablaId}-${rowId}-xml`,
    pdf: `pv-${tablaId}-${rowId}-pdf`
  };
}

// Ahora SOLO crea contenedores vacíos (sin anchors). Así, nada se ve hasta que haya archivo.
function ensurePreviewAnchorsEnFila(trEl, tablaId, rowId) {
  const cells = trEl.querySelectorAll('td');
  const tdXml = cells[cells.length - 2];
  const tdPdf = cells[cells.length - 1];
  const { xml: idXml, pdf: idPdf } = previewIds(tablaId, rowId);

  if (!tdXml.querySelector(`#${idXml}`)) {
    const host = document.createElement('div');
    host.id = idXml;
    host.className = 'pv-slot';
    tdXml.appendChild(host);
  }
  if (!tdPdf.querySelector(`#${idPdf}`)) {
    const host = document.createElement('div');
    host.id = idPdf;
    host.className = 'pv-slot';
    tdPdf.appendChild(host);
  }
}

// Crea el <a> en caliente y lo muestra SOLO cuando hay file
function showPreview(tablaId, rowId, tipo, file) {
  const { xml: idXml, pdf: idPdf } = previewIds(tablaId, rowId);
  const host = document.getElementById(tipo === 'xml' ? idXml : idPdf);
  if (!host || !file) return;

  host.innerHTML = ''; // limpia previos
  const a = document.createElement('a');
  a.href = URL.createObjectURL(file);
  a.target = '_blank';
  a.rel = 'noopener';
  a.textContent = tipo === 'xml' ? 'Ver XML' : 'Ver PDF';
  a.className = 'd-block mt-1';
  host.appendChild(a);
}

// Elimina el <a> (quedan los contenedores vacíos = nada visible)
function hidePreviews(tablaId, rowId) {
  const { xml: idXml, pdf: idPdf } = previewIds(tablaId, rowId);
  [idXml, idPdf].forEach(id => {
    const host = document.getElementById(id);
    if (host) host.innerHTML = '';
  });
}

// Limpia ambos adjuntos (xml y pdf) y previews de una fila
function clearRowAttachments(tablaId, rowId) {
  const map = getRegistryMapByTabla(tablaId);
  const reg = map.get(rowId);
  if (reg) { reg.facturas = []; reg.pdfs = []; }
  hidePreviews(tablaId, rowId);
}



function resetAllState() {
  // Reset arrays/maps
  dataVuelos = []; dataHospedaje = [];
  registrosVuelos.clear(); registrosHospedaje.clear();
  uuidsCargadoss.clear();

  // Limpiar tablas visuales
  limpiarTabla('tablaVuelos');
  limpiarTabla('tablaHospedaje');

  // Ocultar bloques (se muestra el que aplique en cada handler)
  if (bloqueVuelos) bloqueVuelos.style.display = 'none';
  if (bloqueHospedaje) bloqueHospedaje.style.display = 'none';
}

////////////////////////////////////////////////////////////////////////////////////////////
/////////////// FUNCIONES PARA MOSTRAR LAS SOLICITUDES APROBADAS Y FINALIZADAS ////////////
////////////////////////////////////////////////////////////////////////////////////////////



(function () {
  // Pestaña -> tabla -> endpoint
  const CONFIG = {
    generales:  { tableId: 'tablaAprobadasGenerales',  tipo: 'getGenerales' },
    vh:         { tableId: 'tablaAprobadasVH',         tipo: 'getVuelosHoteles' },
    reembolsos: { tableId: 'tablaAprobadasReembolsos', tipo: 'getReembolsos' },
    clara:      { tableId: 'tablaAprobadasClara',      tipo: 'getClara' },
    posventa:   { tableId: 'tablaAprobadasPosventa',   tipo: 'getPosventa' }
  };

  const dt = {}; // instancias DataTables por tabla

  function getEndpoint(tipo) {
    return `${base_url}/dashboard/${encodeURIComponent(tipo)}`;
  }

  // Opciones comunes DataTables
  const DT_OPTIONS_BASE = {
    processing: true,
    serverSide: false,
    responsive: true,
    destroy: true,
    pageLength: 10,
    lengthChange: false,
    order: [[0, 'desc']],
    language: {
      url: "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
    },
    dom: 'lBfrtip',
    buttons: [
      // { extend: "copyHtml5",  text: "<i class='far fa-copy'></i> Copiar",  className: "btn btn-secondary" },
      // { extend: "excelHtml5", text: "<i class='fas fa-file-excel'></i> Excel", className: "btn btn-success" },
      // { extend: "pdfHtml5",   text: "<i class='fas fa-file-pdf'></i> PDF",   className: "btn btn-danger" },
      // { extend: "csvHtml5",   text: "<i class='fas fa-file-csv'></i> CSV",   className: "btn btn-info" }
    ]
  };

  // 🔹 Helper para obtener datos del endpoint
  async function fetchData(tipo) {
    const url = getEndpoint(tipo);
    const resp = await fetch(url, { cache: 'no-store' });
    const json = await resp.json();
    // Soportar tanto [] como {data:[...]}
    return Array.isArray(json) ? json : (json.data || []);
  }

  // 🔸 Crea (o recarga) la DT para una pestaña
  async function ensureDataTable(tabKey) {
    const cfg = CONFIG[tabKey];
    if (!cfg) return;

    const { tableId, tipo } = cfg;
    const $table = $('#' + tableId);

    // 1) Traemos los datos primero
    let data = [];
    try {
      data = await fetchData(tipo);
    } catch (e) {
      console.error('Error al obtener datos para', tableId, e);
      data = [];
    }

    // 2) Definimos columnas base
    let columns = [
      {
        data: "codigo_solicitud",
        render: d => `<span class="badge badge-secondary" style="font-size:95%">${d ?? '—'}</span>`
      },
      { data: "correo",         defaultContent: "—" },
      { data: "fecha_registro", defaultContent: "—" },
      {
        data: "options",
        className: "text-center",
        orderable: false,
        searchable: false,
        defaultContent: "<button class='btn btn-sm btn-primary' disabled><i class='fa fa-eye'></i> Ver</button>"
      }
    ];

    // 3) Solo para la tabla de Vuelos/Hoteles, insertamos tipo_solicitud
    if (tableId === 'tablaAprobadasVH') {
      // Aquí la meto después de "correo" (posición 2)
      columns.splice(2, 0, {
        data: "tipo_solicitud",
        defaultContent: "—",
        render: d => `<span class="badge bg-info text-white">${d ?? '—'}</span>`
      });
    }

    // 4) Si la DataTable ya existe -> recargamos data
    if ($.fn.DataTable.isDataTable($table)) {
      dt[tableId].clear();
      dt[tableId].rows.add(data);
      dt[tableId].draw();
      return;
    }

    // 5) Crear la DataTable con los datos ya cargados
    dt[tableId] = $table.DataTable({
      ...DT_OPTIONS_BASE,
      data: data,
      columns: columns
    });
  }

  // Carga/recarga al mostrarse la pestaña (no hace falta usar 'click', con 'shown.bs.tab' basta)
  $('#tab-generales').on('shown.bs.tab',   () => ensureDataTable('generales'));
  $('#tab-vh').on('shown.bs.tab',          () => ensureDataTable('vh'));
  $('#tab-reembolsos').on('shown.bs.tab',  () => ensureDataTable('reembolsos'));
  $('#tab-clara').on('shown.bs.tab',       () => ensureDataTable('clara'));
  $('#tab-posventa').on('shown.bs.tab',    () => ensureDataTable('posventa'));

  // Carga inicial (Generales activo)
  ensureDataTable('generales');
})();







//////////////////////////////////////////////////////////////////////////////
////////////////////// REPORTE //////////////////////////////////////////////(



  function mdlReporteGeneral(idColaborador){
      const modal = document.getElementById('modalReporteGeneral');
               const colaboradorID = modal.querySelector('#idColaborador');
if (colaboradorID) colaboradorID.value = idColaborador || '';
      $('#modalReporteGeneral').modal('show');
  }


  document.addEventListener('DOMContentLoaded', function () {
  const formReporte   = document.getElementById('formReporteGeneral');
  const grupoFechas   = document.getElementById('grupoRangoFechas');
  const radiosTipo    = document.querySelectorAll('input[name="tipo_reporte"]');
  const fechaInicioEl = document.getElementById('fecha_inicio');
  const fechaFinEl    = document.getElementById('fecha_fin');
  // const colaboradorId    = document.getElementById('idColaborador');

  // Mostrar / ocultar el rango de fechas según el tipo de reporte
  radiosTipo.forEach(function (radio) {
    radio.addEventListener('change', function () {
      if (this.value === 'rango') {
        grupoFechas.style.display = 'block';
      } else {
        grupoFechas.style.display = 'none';
        // Limpiamos fechas cuando es general
        if (fechaInicioEl) fechaInicioEl.value = '';
        if (fechaFinEl) fechaFinEl.value = '';
      }
    });
  });

  // Validar al enviar el formulario
  formReporte.addEventListener('submit', function (e) {
    e.preventDefault(); // Evita que se envíe hasta validar

    const tipoReporte = document.querySelector('input[name="tipo_reporte"]:checked').value;

    if (tipoReporte === 'rango') {
      const fechaInicio = fechaInicioEl.value;
      const fechaFin    = fechaFinEl.value;
      // const idColaborador    = colaboradorId.value;

      // Validar que ambas fechas estén llenas
      if (!fechaInicio || !fechaFin) {
        // Si usas SweetAlert:
        if (typeof swal === 'function') {
          swal("Atención", "Debes seleccionar la fecha de inicio y la fecha fin.", "warning");
        } else {
          alert("Debes seleccionar la fecha de inicio y la fecha fin.");
        }
        return;
      }

      // Validar que fecha fin no sea menor a fecha inicio
      // (con formato YYYY-MM-DD se pueden comparar cadenas)
      if (fechaFin < fechaInicio) {
        if (typeof swal === 'function') {
          swal("Atención", "La fecha fin no puede ser menor a la fecha de inicio.", "warning");
        } else {
          alert("La fecha fin no puede ser menor a la fecha de inicio.");
        }
        return;
      }
    }

    // Si todo está bien, aquí llamas a tu lógica para generar/imprimir el reporte
    // Puedes mandar estos datos por AJAX o hacer submit normal
    // Ejemplo:
    // generarReporte(tipoReporte, fechaInicioEl.value, fechaFinEl.value);

    console.log('Formulario válido. Tipo:', tipoReporte,
      'Inicio:', fechaInicioEl.value,
      'Fin:', fechaFinEl.value
    );

    // Si quieres que se envíe al servidor de forma tradicional:
    // formReporte.submit();
  });

  // (Opcional) reset cuando se cierra el modal
  $('#modalReporteGeneral').on('hidden.bs.modal', function () {
    formReporte.reset();
    grupoFechas.style.display = 'none';
  });
});






document.addEventListener('DOMContentLoaded', function () {
  const formReporte   = document.getElementById('formReporteGeneral');
  if (!formReporte) return; // Por si este JS se carga en otras vistas

  const grupoFechas   = document.getElementById('grupoRangoFechas');
  const fechaInicioEl = document.getElementById('fecha_inicio');
  const fechaFinEl    = document.getElementById('fecha_fin');

  const radiosTipo    = document.querySelectorAll('input[name="tipo_reporte"]');

  // ===== Mostrar / ocultar rango de fechas según selección =====
  radiosTipo.forEach(function (radio) {
    radio.addEventListener('change', function () {
      if (this.value === 'rango') {
        grupoFechas.style.display = 'block';
      } else {
        grupoFechas.style.display = 'none';
        if (fechaInicioEl) fechaInicioEl.value = '';
        if (fechaFinEl) fechaFinEl.value = '';
      }
    });
  });

  // ===== Envío del formulario por AJAX =====
  formReporte.addEventListener('submit', function (e) {
    e.preventDefault();

    const tipoReporte = document.querySelector('input[name="tipo_reporte"]:checked').value;
        const colaborador = document.querySelector('#idColaborador').value;

    // Objeto base a enviar
    const data = {
      tipo_reporte: tipoReporte, 
      idcolaborador: colaborador,
      desde: '',
      hasta: ''
    };

    // Si es por rango de fechas, validamos y agregamos fechas
    if (tipoReporte === 'rango') {
      const fechaInicio = fechaInicioEl.value;
      const fechaFin    = fechaFinEl.value;

      if (!fechaInicio || !fechaFin) {
        if (typeof swal === 'function') {
          swal("Atención", "Debes seleccionar la fecha de inicio y la fecha fin.", "warning");
        } else {
          alert("Debes seleccionar la fecha de inicio y la fecha fin.");
        }
        return;
      }

      if (fechaFin < fechaInicio) {
        if (typeof swal === 'function') {
          swal("Atención", "La fecha fin no puede ser menor a la fecha de inicio.", "warning");
        } else {
          alert("La fecha fin no puede ser menor a la fecha de inicio.");
        }
        return;
      }

      // Si todo OK, agregamos al objeto
      data.desde = fechaInicio;
      data.hasta = fechaFin;
    }

    // Mostrar loading
    if (typeof divLoading !== 'undefined') {
      divLoading.style.display = "flex";
    }

    const ajaxUrl = base_url + '/Dashboard/generarReporteGeneral'; 

    fetch(ajaxUrl, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    })
      .then(response => response.json())
      .then(res => {

        const sinDatos = (!res.generales || res.generales.length === 0) &&
                     (!res.vuelos || res.vuelos.length === 0) &&
                     (!res.hoteles || res.hoteles.length === 0) &&
                      (!res.reembolsos || res.reembolsos.length === 0) &&
                      (!res.tarjetas || res.tarjetas.length === 0)  &&
                      (!res.posventa || res.posventa.length === 0)
                      ;

    if (sinDatos) {

      console.log(res);
        swal({
            type: 'warning',
            title: 'Sin datos',
            text: 'No se encontraron datos para generar el reporte.',
            confirmButtonText: 'Aceptar'
        });

                         divLoading.style.display = "none";
                $('#modalReporteGeneral').modal('hide');
        return; // Salir para no seguir procesando
    }

     const datosGenerales = [];
          const datosVuelos = [];
          const datosHoteles = [];
          const datosReembolsos = [];
           const datosTarjetas = [];
           const datosPosventa = [];


                     if (res.generales && res.generales.length > 0) {
            res.generales.forEach(item => {

              let tipo = '';
              if (item.tipo_conciliacion == '1') {
                tipo = 'Pendiente';
              } else if (item.tipo_conciliacion == '2') {
                tipo = 'Reembolso';
              } else {
                tipo = 'Devolución';
              }

              const total = parseFloat(item.total) || 0;
              const comprobado = parseFloat(item.total_comprobado) || 0;
              const diferenciaTotal = (total - comprobado);

              if (comprobado < total) {
                estatus = 'A FAVOR';
              } else if (comprobado > total) {
                estatus = 'EN CONTRA';
              } else {
                estatus = 'IGUALADOS';
              }

              datosGenerales.push({
                folio: item.codigo_solicitud || '',
                // solicitante: item.email_corporativo || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                destino: item.lugar_destino || '',
                motivo: item.motivo || '',
                descripcion: item.descripcion || '',
                fechahora_solicitud: item.fechacreacion || '',
                salida: item.fecha_salida || '',
                regreso: item.fecha_regreso || '',
                totalsolicitado: parseFloat(item.total) || 0,
                total_comprobado: parseFloat(item.total_comprobado) || 0,
                diferenciaTotal: Math.abs(parseFloat(diferenciaTotal)) || '',
                total_conciliacion: Math.abs(parseFloat(item.total_conciliacion)) || 0,
                centro_costo: item.centro_costo || '',
                 centro_costo_final: item.centro_costo_final || '',
                nombre_banco: item.nombre_banco || '',
                biaticos_numero_cuenta: item.biaticos_numero_cuenta || '',
                biaticos_clabe_interbancaria: item.biaticos_clabe_interbancaria || '',
                biaticos_nombre_titular: item.biaticos_nombre_titular || '',
                tipo: tipo || '',
                concepto_alimentacin: item.concepto_alimentacin || '',
                concepto_casetas: item.concepto_casetas || '',
                concepto_otros_especificar: item.concepto_otros_especificar || '',
                estatus: estatus || '',
                conciliacion: item.conciliacion || '',
                facturas_cargadas: Array.isArray(item.facturas_cargadas) ? item.facturas_cargadas : []
              });
            });
            // document.getElementById('divViaticosGenerales').style.display = 'none';
          } else {
            // document.getElementById('divViaticosGenerales').style.display = 'none';
          }

                    if (res.vuelos && res.vuelos.length > 0) {
            res.vuelos.forEach(item => {
              datosVuelos.push({
                folio: item.codigo_solicitud || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                centro_costo: item.centro_costo || '',
                centro_costo_final: item.centro_costo_final || '',
                tipo_solicitud: item.tipo_solicitud || '',
                ambito: item.ambito || '',
                tipo_vuelo: item.tipo_vuelo || '',
                fecha_registro: item.fecha_registro || '',
                motivo: item.motivo || '',
                total: item.total || '',
                total_comprobado_hoteles: item.total_comprobado_hoteles || '',
                total_comprobado_vuelos: item.total_comprobado_vuelos || '',
                total_conciliado: item.total_conciliado || '',
                comentariosjefaturasup: item.comentariosjefaturasup || '',
                comentarioscompras: item.comentarioscompras || '',
                total_comprobado_hoteles: item.total_comprobado_hoteles || '',
                total_comprobado_vuelos: item.total_comprobado_vuelos || '',
                conciliacion: item.conciliacion || '',
               tramos_vuelo: Array.isArray(item.tramos_vuelo) ? item.tramos_vuelo : []
              });
            });
            // document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            // document.getElementById('divViaticosVuelo').style.display = 'none';
          }

                              if (res.hoteles && res.hoteles.length > 0) {
            res.hoteles.forEach(item => {
              datosHoteles.push({
                folio: item.codigo_solicitud || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                centro_costo: item.centro_costo || '',
                centro_costo_final: item.centro_costo_final || '',
                ambito: item.ambito || '',
                tipo_vuelo: item.tipo_vuelo || '',
                fecha_registro: item.fecha_registro || '',
                motivo: item.motivo || '',
                total: item.total || '',
                total_comprobado_hoteles: item.total_comprobado_hoteles || '',
                total_comprobado_vuelos: item.total_comprobado_vuelos || '',
                total_conciliado: item.total_conciliado || '',
                comentariosjefaturasup: item.comentariosjefaturasup || '',
                comentarioscompras: item.comentarioscompras || '',
                total_comprobado_hoteles: item.total_comprobado_hoteles || '',
                total_comprobado_vuelos: item.total_comprobado_vuelos || '',
                conciliacion: item.conciliacion || '',
               hoteles_relacionados: Array.isArray(item.hoteles_relacionados) ? item.hoteles_relacionados : []
              });
            });
            // // document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            // // document.getElementById('divViaticosVuelo').style.display = 'none';
          }



          
                    if (res.reembolsos && res.reembolsos.length > 0) {
            res.reembolsos.forEach(item => {
              datosReembolsos.push({
                folio: item.codigo_solicitud || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                centro_costo: item.centro_costo || '',
                centro_costo_final: item.centro_costo_final || '',
                fechacreacion: item.fechacreacion || '',
                motivo: item.motivo || '',
                subtotal: item.subtotal || '',
                iva: item.iva || '',
                total: item.total || '',
                comentariosjefaturasup: item.comentariosjefaturasup || '',
                comentarioscompras: item.comentarioscompras || '',
                total_comprobado_hoteles: item.total_comprobado_hoteles || '',
                total_comprobado_vuelos: item.total_comprobado_vuelos || '',
                conciliacion: item.conciliacion || '',
               facturas_reembolsos: Array.isArray(item.facturas_reembolsos) ? item.facturas_reembolsos : []
              });
            });
            // // document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            // // document.getElementById('divViaticosVuelo').style.display = 'none';
          }


                              if (res.tarjetas && res.tarjetas.length > 0) {
            res.tarjetas.forEach(item => {
              datosTarjetas.push({
                folio: item.codigo_solicitud || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                centro_costo: item.centro_costo || '',
                centro_costo_final: item.centro_costo_final || '',
                fechacreacion: item.fechacreacion || '',
                motivo: item.motivo || '',
                subtotal: item.subtotal || '',
                iva: item.iva || '',
                total: item.total || '',

    masivo: item.masivo || '',
    fecha_compra: item.fecha_compra || '',
    aerolinea: item.aerolinea || '',
    lugar_destino: item.lugar_destino || '',
    fecha_salida: item.fecha_salida || '',
    horario_salida: item.horario_salida || '',
    fecha_regreso: item.fecha_regreso || '',
    horario_regreso: item.horario_regreso || '',
    deducible: item.deducible || '',
    observaciones: item.observaciones || '',
    aprobado_por: item.aprobado_por || '',


                comentariosjefaturasup: item.comentariosjefaturasup || '',
                comentarioscompras: item.comentarioscompras || '',
                total_comprobado_hoteles: item.total_comprobado_hoteles || '',
                total_comprobado_vuelos: item.total_comprobado_vuelos || '',
                conciliacion: item.conciliacion || '',
               facturas_comprobaciones_clara: Array.isArray(item.facturas_comprobaciones_clara) ? item.facturas_comprobaciones_clara : []
              });
            });
            // document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            // document.getElementById('divViaticosVuelo').style.display = 'none';
          }



                              if (res.posventa && res.posventa.length > 0) {
            res.posventa.forEach(item => {
              datosPosventa.push({
                folio: item.codigo_solicitud || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                centro_costo: item.centro_costo || '',
                centro_costo_final: item.centro_costo_final || '',
                fechacreacion: item.fecharegistro || '',
                total: item.total || '',
               facturas_posventa: Array.isArray(item.facturas_posventa) ? item.facturas_posventa : []
              });
            });
            // document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            // document.getElementById('divViaticosVuelo').style.display = 'none';
          }


            $.ajax({
            url: base_url + "/dashboard/generarExcel",
            method: "POST",
            data: {
              generales: JSON.stringify(datosGenerales),
              vuelos: JSON.stringify(datosVuelos),
              hoteles: JSON.stringify(datosHoteles),
              reembolsos: JSON.stringify(datosReembolsos),
              tarjetas: JSON.stringify(datosTarjetas),
              posventa: JSON.stringify(datosPosventa)
            },
            xhrFields: { responseType: 'blob' },
            success: function (response, status, xhr) {
              const contentType = xhr.getResponseHeader('Content-Type');
              if (contentType && contentType.includes('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')) {
                // Obtener fecha y hora actual
              

     const now = new Date();

const pad = (n) => n.toString().padStart(2, '0');


const fechaHora = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}_` +
                  `${pad(now.getHours())}-${pad(now.getMinutes())}-${pad(now.getSeconds())}-${now.getMilliseconds()}`;


const nombreArchivo = `reporte_general_${fechaHora}.xlsx`;

                const blob = new Blob([response], { type: contentType });
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = nombreArchivo;
                link.click();



                divLoading.style.display = "none";
                $('#modalReporteGeneral').modal('hide');

                // renderizarTablas(res);
              }
              // Paso 3: Mostrar las tablas solo después de descargar el Excel
              // renderizarTablas(res);
            },
            error: function (err) {
              console.error("Error al generar Excel", err);
              alert("Ocurrió un error al generar el Excel.");
            }
          });







      })
      .catch(err => {
        console.error('Error en el fetch del reporte:', err);
        if (typeof divLoading !== 'undefined') {
          divLoading.style.display = "none";
        }
        if (typeof swal === 'function') {
          swal("Error", "Ocurrió un error al generar el reporte.", "error");
        } else {
          alert("Ocurrió un error al generar el reporte.");
        }
      });
  });

  // (Opcional) reset cuando se cierre el modal
  $('#modalReporteGeneral').on('hidden.bs.modal', function () {
    formReporte.reset();
    if (grupoFechas) grupoFechas.style.display = 'none';
  });
});


