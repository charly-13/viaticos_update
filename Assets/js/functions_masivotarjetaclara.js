  /* global XLSX, Dropzone, BASE_URL */

  // Estado para poder armar subtables después
  let currentHeaders = [];
  let currentRows = [];
  let headerClaveReservacion = null; // nombre real del header en la tabla
  let rowAttachments = {};

  // === Config ===
  const ENDPOINT_EXTRAER_XML = 'https://viaticos.ldrhumanresources.com/viaticos/comprobaciontarjetas/extraerXML';
  // CAMBIO: endpoint para hospedajes
  const ENDPOINT_EXTRAER_XML_HOSPEDAJES = 'https://viaticos.ldrhumanresources.com/viaticos/comprobaciontarjetas/extraerXML_Hospedaje';

  const ENDPOINT_GUARDAR_VUELOS = (window.base_url ? `${base_url}/viaticos/comprobaciontarjetas/guardarVuelos` : '/viaticos/comprobaciontarjetas/guardarVuelos');
    const ENDPOINT_GUARDAR_HOSPEDAJE = (window.base_url ? `${base_url}/viaticos/comprobaciontarjetas/guardarHoteles` : '/viaticos/comprobaciontarjetas/guardarHoteles');

  function escapeHtml(s) {
    if (s == null) return '';
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }


  // Loader
  function getDivLoading() {
    return document.getElementById('divLoading'); // Asegúrate de tener <div id="divLoading"> en tu DOM
  }
  function showLoading() {
    const d = getDivLoading();
    if (d) d.style.display = 'flex';
  }
  function hideLoading() {
    const d = getDivLoading();
    if (d) d.style.display = 'none';
  }

  // Loader con contador (evita parpadeos si hay múltiples fetch en paralelo)
  let __loadingCount = 0;
  function pushLoading() {
    __loadingCount++;
    if (__loadingCount === 1) showLoading();
  }
  function popLoading() {
    if (__loadingCount > 0) __loadingCount--;
    if (__loadingCount === 0) hideLoading();
  }


  // Mostrar/ocultar el picker de carpeta
  function showFolderPicker() {
    const wrap = document.getElementById("folderPickerWrap");
    if (wrap) wrap.style.display = "block";
  }
  function hideFolderPicker() {
    const wrap = document.getElementById("folderPickerWrap");
    if (wrap) wrap.style.display = "none";
  }

  // Limpia subtables previas
  function clearSubtables() {
    document.querySelectorAll(".subtable-row").forEach(tr => tr.remove());
      revokeAllTempUrls(); // 🔴 liberar URLs temporales
  }

  // Tool para formatear KB/MB
  function fmtBytes(bytes) {
    if (!bytes || isNaN(bytes)) return "";
    const kb = bytes / 1024;
    if (kb < 1024) return `${kb.toFixed(1)} KB`;
    return `${(kb/1024).toFixed(2)} MB`;
  }

  // ====== Configuración columnas requeridas ======
  const COLS_VUELOS = [
    "NUMEMPLEADO","FECHA DE SOLICITUD","USUARIO","FECHA COMPRA","AEROLINEA",
    "CLAVE RESERVACION","RUTA","FECHA DE VIAJE","HORARIO DE SALIDA","FECHA DE REGRESO",
    "HORARIO REGRESO","MOTIVO","DEDUCIBLE","FACTURA","MOTIVO NO DEDUCIBLE",
    "MONTO NO DEDUCIBLE","OBSERVACIONES","APROBACION"
  ];

  const COLS_HOSPEDAJE = [
    "NUMEMPLEADO","FECHA DE SOLICITUD","USUARIO","FECHA COMPRA","CLAVE RESERVACION", "MOTIVO","DEDUCIBLE","FACTURA","MOTIVO NO DEDUCIBLE",
    "MONTO NO DEDUCIBLE","OBSERVACIONES","APROBACION"
  ];

  // ====== Estado ======
  let currentTipo = null; // "vuelos" | "hospedaje"
  let dzVuelos = null;
  let dzHospedaje = null;

  // ====== Helpers ======
  const normalize = (s) => (s ?? "")
    .toString()
    .trim()
    .replace(/\s+/g, " ")
    .toUpperCase();

  function missingColumns(required, found) {
    const setFound = new Set(found.map(normalize));
    return required.filter(req => !setFound.has(normalize(req)));
  }


  function showPreviewCard(show) {
    const card = document.getElementById('previewCard');
    if (card) card.style.display = show ? '' : 'none';
  }

function updateLayoutLink(tipo) {
  // Escenario A: tienes un "layoutLinkWrap" con link único
  const wrap = document.getElementById('layoutLinkWrap');
  const a = document.getElementById('layoutLink');
  const hint = document.getElementById('layoutHint');

  // Escenario B: tienes tarjetas de layout por tipo
  const cardsWrap = document.getElementById('layoutCardsWrap');
  const cardV = document.getElementById('layoutVuelosCard');
  const cardH = document.getElementById('layoutHospedajeCard');

  // Si no hay tipo, ocultar todo
  if (!tipo) {
    if (wrap) wrap.style.display = 'none';
    if (cardsWrap) cardsWrap.style.display = 'none';
    return;
  }

  // Prefiere las tarjetas si existen
  if (cardsWrap && (cardV || cardH)) {
    cardsWrap.style.display = 'block';
    if (tipo === 'vuelos') {
      if (cardV) cardV.style.display = 'block';
      if (cardH) cardH.style.display = 'none';
    } else {
      if (cardV) cardV.style.display = 'none';
      if (cardH) cardH.style.display = 'block';
    }
    // Si hay tarjetas, no necesitamos el link simple
    if (wrap) wrap.style.display = 'none';
    return;
  }

  // Si NO hay tarjetas, usa el link simple
  if (wrap && a && hint) {
    const urlVuelos    = (window.base_url ? `${base_url}/viaticos/Assets/uploads/help/layout_vuelos.xlsx`    : '/viaticos/Assets/uploads/help/layout_vuelos.xlsx');
    const urlHospedaje = (window.base_url ? `${base_url}/viaticos/Assets/uploads/help/layout_hospedaje.xlsx` : '/viaticos/Assets/uploads/help/layout_hospedaje.xlsx');

    if (tipo === 'vuelos') {
      a.href = urlVuelos;
      hint.textContent = 'Layout aceptado para Vuelos (.xlsx)';
    } else {
      a.href = urlHospedaje;
      hint.textContent = 'Layout aceptado para Hospedaje (.xlsx)';
    }
    wrap.style.display = 'inline-block';
  }
}



  // ===== Helpers de UI por pasos =====
function showStep2() { const el = document.getElementById('step2Row'); if (el) el.style.display = 'block'; }
function hideStep2() { const el = document.getElementById('step2Row'); if (el) el.style.display = 'none'; }

function showStep3() { 
  const r = document.getElementById('step3Row'); 
  if (r) r.style.display = 'block'; 
  const empty = document.getElementById('previewEmpty'); 
  if (empty) empty.style.display = 'none'; 
}
function hideStep3() { const el = document.getElementById('step3Row'); if (el) el.style.display = 'none'; }

function showStep4() { const el = document.getElementById('step4Row'); if (el) el.style.display = 'block'; }
function hideStep4() { const el = document.getElementById('step4Row'); if (el) el.style.display = 'none'; }

function showStep5() { const el = document.getElementById('step5Row'); if (el) el.style.display = 'block'; }
function hideStep5() { const el = document.getElementById('step5Row'); if (el) el.style.display = 'none'; }

// Card de preview (si aún usas #previewCard)
function showPreviewCard(show) {
  const card = document.getElementById('previewCard');
  if (card) card.style.display = show ? '' : 'none';
}

function reorderHeadersForVista(hs){
  // hs: array de encabezados tal como viene del XLSX (con nombres reales)
  const idxClave = hs.findIndex(h => normalize(h) === normalize("CLAVE RESERVACION"));
  if (idxClave === -1) return hs; // si no existe, no tocamos nada

  // quitamos "CLAVE RESERVACION"
  const clave = hs.splice(idxClave, 1)[0];

  // buscamos NUMEMPLEADO para insertarla justo antes
  const idxNum = hs.findIndex(h => normalize(h) === normalize("NUMEMPLEADO"));

  // si existe NUMEMPLEADO, insertamos en su posición; si no, la dejamos en 0
  const insertAt = idxNum > -1 ? idxNum : 0;
  hs.splice(insertAt, 0, clave);

  return hs;
}




  function buildTable(headers, rows, dupInfo = null) {

      headers = reorderHeadersForVista(headers.slice());
    const thead = document.querySelector("#tablaPreview thead");
    const tbody = document.querySelector("#tablaPreview tbody");
    const empty = document.getElementById("previewEmpty");



    thead.innerHTML = "";
    tbody.innerHTML = "";
    clearSubtables(); // 🔄 limpia subtables anteriores

    // Guarda estado global del preview
    currentHeaders = headers.slice();
    currentRows = rows.slice();

    // const trh = document.createElement("tr");
    // headers.forEach(h => {
    //   const th = document.createElement("th");
    //   th.textContent = h;
    //   th.className = "text-center align-middle";
    //   trh.appendChild(th);
    // });
    // thead.appendChild(trh);

    const trh = document.createElement("tr");

  // 👉 Primera columna: título del check
  const thChk = document.createElement("th");
  thChk.textContent = "EDITAR";
  thChk.className = "col-edit text-center align-middle"; // 👈 añade col-edit








  trh.appendChild(thChk);

  // 👉 Resto de columnas como antes
  headers.forEach(h => {
    const th = document.createElement("th");
    th.textContent = h;
    th.className = "text-center align-middle";
    trh.appendChild(th);
  });

  thead.appendChild(trh);


  rows.forEach((row, rIdx) => {
    const tr = document.createElement("tr");
    tr.setAttribute("data-rowid", rIdx);

    // Clonamos headers para añadir una primera columna de control
    const headersWithToggle = ["__EDIT_CC__", ...headers];

    headersWithToggle.forEach(h => {
      const td = document.createElement("td");

      // 1) Columna del check
      if (h === "__EDIT_CC__") {
  td.className = "col-edit text-center align-middle";
  td.innerHTML = `
    <div class="chk-wrap">
      <input type="checkbox" class="form-check-input rowEditToggle"
            id="rowEdit_${rIdx}" data-rowid="${rIdx}" />
    </div>
  `;

        tr.appendChild(td);
        return;
      }

      const valRaw = row[h] ?? row[normalize(h)] ?? "";
      const val = (valRaw === undefined || valRaw === null) ? "" : valRaw;

      // 2) DIRECCION CC (texto por defecto + holders para edición)

  if (normalize(h) === normalize("DIRECCION CC")) {
    td.setAttribute("data-col", "direccion-cc");
    const idDirFromAPI = row["__ID_DIR_CC"] || ""; // 🔴 NUEVO
    td.innerHTML = `
      <span class="cc-text" id="ccText_${rIdx}">${val}</span>
      <!-- contenedor donde inyectaremos el <select> si se marca el check -->
      <div class="cc-edit d-none" id="ccEdit_${rIdx}">
        <select class="form-control selectpicker listCentrosCosto"
                data-live-search="true"
                data-rowid="${rIdx}"
                id="listCentrosCosto_${rIdx}"
                name="listCentrosCosto[${rIdx}]"></select>
      </div>
      <!-- valores ocultos por fila -->
      <input type="hidden" id="ccSeleccionado_${rIdx}" name="ccSeleccionado[${rIdx}]" value="">
      <input type="hidden" id="centroCostoSeleccionado_${rIdx}" value="${val || ''}">
      <input type="hidden" id="idDireccionFromAPI_${rIdx}" value="${idDirFromAPI}"> 
      
    `;
    tr.appendChild(td);
    return;
  }

  // 3) AREA CC (texto por defecto + holders para edición)
  if (normalize(h) === normalize("AREA CC")) {
    td.setAttribute("data-col", "area-cc");
  const idAreaFromAPI = row["__ID_AREA_CC"] || "";
  const idUsuarioFromAPI = row["__ID_USUARIO"] || ""; // 🔴 NUEVO
  td.innerHTML = `
    <span class="area-text" id="areaText_${rIdx}">${val}</span>
    <div class="area-edit d-none" id="areaEdit_${rIdx}">
      <select class="form-control selectpicker listDirecciones"
              data-live-search="true"
              data-rowid="${rIdx}"
              id="listDirecciones_${rIdx}"
              name="listDirecciones[${rIdx}]"></select>
    </div>
    <input type="hidden" id="direccionescentroCostoSeleccionado_${rIdx}"
          name="direccionescentroCostoSeleccionado[${rIdx}]"
          value="${val || ''}">
    <input type="hidden" id="idAreaFromAPI_${rIdx}" value="${idAreaFromAPI}">
    <input type="hidden" id="idUsuarioFromAPI_${rIdx}" value="${idUsuarioFromAPI}"> <!-- 🔴 NUEVO -->

    <input type="hidden" id="idCCinicial_${rIdx}" value="${idAreaFromAPI}"> 
  `;

    tr.appendChild(td);
    return;
  }


      // 4) Celdas normales
      td.textContent = val;
      tr.appendChild(td);
    });

    tbody.appendChild(tr);
  });


    empty.style.display = rows.length ? "none" : "block";
  }

  function parseExcelFile(file, tipo) {
    const reader = new FileReader();
    reader.onload = async function (e) {
      const data = new Uint8Array(e.target.result);
      const workbook = XLSX.read(data, { type: "array" });

      const sheetName = workbook.SheetNames[0];
      const sheet = workbook.Sheets[sheetName];
      const json = XLSX.utils.sheet_to_json(sheet, { defval: "", raw: false });

      if (!json.length) {
        alert("El archivo no contiene filas.");
        hideFolderPicker();
        return;
      }

      const firstRow = json[0];
      const headers = Object.keys(firstRow);

      const required = (tipo === "vuelos") ? COLS_VUELOS : COLS_HOSPEDAJE;
      const missing = missingColumns(required, headers);
      if (missing.length) {
        //alert("Faltan columnas obligatorias: \n- " + missing.join("\n- "));
          swal({
    title: "Faltan columnas obligatorias",
    text: "Debes incluir las siguientes columnas:\n\n- " + missing.join("\n- "),
    type: "warning",
    button: "Entendido"
  });

        hideFolderPicker();
        return;
        
      }

      // Mapa de nombres reales (tal como vienen en el XLSX)
      const normalizedHeadersMap = new Map(headers.map(h => [normalize(h), h]));
      const orderedHeadersBase = required.map(req => normalizedHeadersMap.get(normalize(req)) || req);

      // Headers clave
      const H_NUM = normalizedHeadersMap.get(normalize("NUMEMPLEADO")) || "NUMEMPLEADO";
      const H_USER = normalizedHeadersMap.get(normalize("USUARIO"))     || "USUARIO";


      // === VALIDACIÓN: todas las filas deben tener NUMEMPLEADO (numérico) ===
const filasSinNum = [];
json.forEach((r, i) => {
  const raw = (getRowValue(r, H_NUM) || "").toString().trim();
  // acepta sólo dígitos (puedes relajar esto si tu sistema maneja otros formatos)
  if (!raw || !/^\d+$/.test(raw)) filasSinNum.push(i + 2); 
  // +2 porque i=0 es la primera fila de datos; sumamos 1 para base 1, y otro 1 por header
});
if (filasSinNum.length) {
swal({
  title: "Número de colaborador faltante",
  text: "Tu archivo contiene una o más filas sin número de colaborador. Verifica el Excel antes de continuar con la carga.",
  type: "warning",
  button: "Entendido"
});

  hideFolderPicker();
  return; 
}


      // === Duplicados y header de CLAVE RESERVACION (aplica a vuelos y hospedaje) ===
      // CAMBIO: unificamos el comportamiento para ambos tipos
      const headerRealName = normalizedHeadersMap.get(normalize("CLAVE RESERVACION")) || "CLAVE RESERVACION";
      const duplicatesSet = findDuplicatesByKey(json, headerRealName);
      if (duplicatesSet.size > 0) {
        showDuplicates(duplicatesSet);
        hideFolderPicker();
        return;
      }
      hideDuplicates();
      headerClaveReservacion = headerRealName; // para subtables en ambos tipos

      // === Obtener lista de números de empleado (únicos y sanos) ===
      const numeros = Array.from(new Set(json.map(r => (getRowValue(r, H_NUM) || "").toString().trim()).filter(v => v)));
      // Loader ON mientras resolvemos nombres
      showLoading();
      let mapaNombres = {};
      try {
        mapaNombres = await getNombresByNumero(numeros); // { "12345": {nombre, ...} }
      } catch (err) {
        console.warn("No se pudieron obtener nombres por número:", err);
        mapaNombres = {};
      } finally {
        hideLoading();
      }

      // === Insertar nuevas columnas DESPUÉS de USUARIO ===
      const idxUsuario = orderedHeadersBase.findIndex(h => normalize(h) === normalize(H_USER));
      const extraCols = ["NOMBRE", "DIRECCION CC", "AREA CC"];
      const orderedHeaders = (idxUsuario >= 0)
        ? insertAfterIndex(orderedHeadersBase, idxUsuario, ...extraCols)
        : orderedHeadersBase.concat(extraCols); // por seguridad, si no se encontrara

      // === Enriquecer cada fila ===
  // Helper para concatenar con guion medio sin dejar " - "
  const joinWithHyphen = (...parts) =>
    parts
      .map(p => (p ?? '').toString().trim())
      .filter(Boolean)
      .join(' - ');

  // === Enriquecer cada fila ===
  json.forEach(r => {
    const num = (getRowValue(r, H_NUM) || "").toString().trim();
    const info = mapaNombres[num] || {};

    r["NOMBRE"]       = info.nombre ?? "";
    r["AREA CC"]      = joinWithHyphen(info.numero_area_centro_costos, info.nombre_area_centro_costos); // "123 - Ventas"
    r["DIRECCION CC"] = info.nombre_direccion_centro_costo ?? "";

    // IDs para selects
    r["__ID_DIR_CC"]  = info.id_direccion_centro_costo ?? "";
    r["__ID_AREA_CC"] = info.id_area_centro_costos ?? "";
    r["__ID_USUARIO"]  = info.id_usuario ?? ""; 
  });


      // === Pintar tabla principal ===
      buildTable(orderedHeaders, json);

      // === Mostrar picker carpeta para ambos tipos (como en vuelos) ===
      // CAMBIO: antes se ocultaba en hospedaje; ahora se muestra
      //showFolderPicker();


showPreviewCard(true);  // si tu tabla va dentro de #previewCard
showStep3();
showStep4();
    };
    reader.readAsArrayBuffer(file);
  }

  // Extrae clave desde el nombre de carpeta: toma lo anterior al primer guion "-"
  // Ej: "FD9YFW-02-09-2025 JORGE ..." => "FD9YFW"
  function extractClaveFromFolder(folderName) {
    if (!folderName) return "";
    const beforeDash = folderName.split("-")[0]; // todo antes del primer "-"
    return normKey(beforeDash.trim());
  }

  // Quita extensión y normaliza para comparar basenames
  function basenameNoExt(fileName) {
    if (!fileName) return "";
    const lastDot = fileName.lastIndexOf(".");
    const base = (lastDot > -1) ? fileName.slice(0, lastDot) : fileName;
    return normKey(base);
  }

  // ====== Inicialización Dropzones ======
  function initDropzones() {
    Dropzone.autoDiscover = false;

    // Vuelos
    dzVuelos = new Dropzone("#dzVuelos", {
      url: "#", // no sube al servidor; solo preview en cliente
      autoProcessQueue: false,
      uploadMultiple: false,
      maxFiles: 1,
      addRemoveLinks: true,
      acceptedFiles: ".xlsx,.xls",
      dictDefaultMessage: "Suelta tu XLSX aquí o haz clic",
      init: function () {
        this.on("addedfile", (file) => {
          parseExcelFile(file, "vuelos");
        });
        this.on("maxfilesexceeded", function(file) {
          this.removeAllFiles();
          this.addFile(file);
        });
      }
    });

    // Hospedaje
    dzHospedaje = new Dropzone("#dzHospedaje", {
      url: "#",
      autoProcessQueue: false,
      uploadMultiple: false,
      maxFiles: 1,
      addRemoveLinks: true,
      acceptedFiles: ".xlsx,.xls",
      dictDefaultMessage: "Suelta tu XLSX aquí o haz clic",
      init: function () {
        this.on("addedfile", (file) => {
          parseExcelFile(file, "hospedaje");
        });
        this.on("maxfilesexceeded", function(file) {
          this.removeAllFiles();
          this.addFile(file);
        });
      }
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

  const insertAfterIndex = (arr, idx, ...items) => {
    const a = arr.slice();
    a.splice(idx + 1, 0, ...items);
    return a;
  };

  // Obtiene un campo del row tolerando variantes de mayúsculas
  function getRowValue(row, header) {
    return row[header] ?? row[normalize(header)] ?? "";
  }

  // ====== UI: selección de card ======
  function setupSelector() {
    const cards = document.querySelectorAll(".selectable-card");
    const dzV = document.getElementById("dzVuelos");
    const dzH = document.getElementById("dzHospedaje");
    const helper = document.getElementById("helperMsg");

    const clearActive = () => cards.forEach(c => c.classList.remove("active"));

    cards.forEach(card => {
      card.addEventListener("click", () => {
        const tipo = card.getAttribute("data-tipo");
        currentTipo = tipo;
        clearActive();
        card.classList.add("active");

        currentTipo = tipo;

// Mostrar Paso 2 (para poder cargar .xlsx) y ocultar 3-4-5
showStep2();
hideStep3();
hideStep4();
hideStep5();

// Mostrar el dropzone correspondiente
if (tipo === "vuelos") {
  dzV.style.display = "block";
  dzH.style.display = "none";
  dzHospedaje.removeAllFiles(true);
} else {
  dzV.style.display = "none";
  dzH.style.display = "block";
  dzVuelos.removeAllFiles(true);
}
helper.style.display = "block";

// Mostrar layout del tipo (link simple o tarjetas, según tengas)
updateLayoutLink(tipo);

// Reset del preview
document.querySelector("#tablaPreview thead").innerHTML = "";
document.querySelector("#tablaPreview tbody").innerHTML = "";
document.getElementById("previewEmpty").style.display = "block";

// Oculta picker y botón guardar hasta que toque
hideFolderPicker();
const btn = document.getElementById('btnGuardarMasivo');
if (btn) btn.style.display = 'none';


      });
    });

    cards.forEach(card => {
      card.addEventListener("click", () => {
        hideDuplicates(); // 🔔 oculta leyenda al cambiar tipo
      });
    });
  }



  // Activa edición de CC/Área SOLO cuando marcas el check (carga perezosa)
  document.addEventListener('change', async (ev) => {
    const chk = ev.target.closest('.rowEditToggle');
    if (!chk) return;

    const rowId = chk.getAttribute('data-rowid');
    if (!rowId) return;

    const ccText = document.getElementById(`ccText_${rowId}`);
    const ccEdit = document.getElementById(`ccEdit_${rowId}`);
    const areaText = document.getElementById(`areaText_${rowId}`);
    const areaEdit = document.getElementById(`areaEdit_${rowId}`);

    if (chk.checked) {
      // Mostrar inputs y ocultar texto
      if (ccText) ccText.classList.add('d-none');
      if (ccEdit) ccEdit.classList.remove('d-none');
      if (areaText) areaText.classList.add('d-none');
      if (areaEdit) areaEdit.classList.remove('d-none');

      // 🔴 Leer los IDs devueltos por la API para preseleccionar
      const preselectCC  = document.getElementById(`idDireccionFromAPI_${rowId}`)?.value || 
                          document.getElementById(`centroCostoSeleccionado_${rowId}`)?.value || null; // fallback al texto
      const preselectDir = document.getElementById(`idAreaFromAPI_${rowId}`)?.value ||
                          document.getElementById(`direccionescentroCostoSeleccionado_${rowId}`)?.value || null;

      await allfntCentrosCostoRow(rowId, preselectCC, preselectDir);
    } else {
      // Volver a mostrar texto y ocultar selects (NO cambiar el texto original del Excel)
      if (ccText) ccText.classList.remove('d-none');
      if (ccEdit) ccEdit.classList.add('d-none');
      if (areaText) areaText.classList.remove('d-none');
      if (areaEdit) areaEdit.classList.add('d-none');

      // ❌ Ya no sobreescribimos el texto con lo seleccionado.
      // Se conserva exactamente lo que venía en el XLSX.
    }
  });


  // ====== Boot ======
  document.addEventListener("DOMContentLoaded", () => {
    initDropzones();
    setupSelector();
    setupFolderPickerListener();

    // Oculta preview y link de layout al inicio
    showPreviewCard(false);
    updateLayoutLink(null);

    const btn = document.getElementById('btnGuardarMasivo');
    if (btn) {
      btn.style.display = 'none'; // no mostrar hasta que haya datos OK
      btn.addEventListener('click', async () => {
        await enviarMasivo();
      });
    }
  });


  // Normaliza claves para comparación
  const normKey = v => (v ?? "").toString().trim().toUpperCase();

  // Retorna un Set con las claves repetidas (> 1)
  function findDuplicatesByKey(rows, keyName) {
    const counts = new Map();
    rows.forEach(r => {
      const val = normKey(r[keyName] ?? r[normalize(keyName)] ?? "");
      if (!val) return; // ignora vacíos
      counts.set(val, (counts.get(val) || 0) + 1);
    });
    const dups = new Set();
    counts.forEach((cnt, k) => { if (cnt > 1) dups.add(k); });
    return dups;
  }

  function showDuplicates(duplicatesSet) {
    // Leyenda visible
    const legend = document.getElementById("dupLegend");
    const list = document.getElementById("dupList");
    legend.style.display = "block";
    list.innerHTML = "";

    // Llena la lista con las claves duplicadas
    const arr = Array.from(duplicatesSet).sort();
    arr.forEach(k => {
      const li = document.createElement("li");
      li.textContent = k;
      list.appendChild(li);
    });

    // Limpia/oculta la tabla para BLOQUEAR la carga visual
    document.querySelector("#tablaPreview thead").innerHTML = "";
    document.querySelector("#tablaPreview tbody").innerHTML = "";
    document.getElementById("previewEmpty").style.display = "block";
  }

  function hideDuplicates() {
    const legend = document.getElementById("dupLegend");
    const list = document.getElementById("dupList");
    legend.style.display = "none";
    list.innerHTML = "";
  }

  // Construye mapa { CLAVE: [File, File, ...] } usando la carpeta inmediata (parts[1]),
  // pero la clave real será lo anterior al primer "-" en el nombre de la carpeta.
  function mapFilesByReservation(files) {
    const map = new Map(); // clave => [files]
    for (const file of files) {
      const name = file.name || '';
      const ext = name.split('.').pop().toLowerCase();
      if (!['xml', 'pdf'].includes(ext)) continue;

      const rel = file.webkitRelativePath || name; // p.ej. RAIZ/FD9YFW-02-09-2025.../algo.xml
      const parts = rel.split('/');
      const folder = parts.length >= 3 ? parts[1] : '';
      const clave = extractClaveFromFolder(folder); // toma antes del primer "-"

      if (!clave) continue;
      if (!map.has(clave)) map.set(clave, []);
      map.get(clave).push(file);
    }
    return map;
  }



  const __tempObjectURLs = [];

  function makeTempUrl(file) {
    if (!file) return '';
    const url = URL.createObjectURL(file);
    __tempObjectURLs.push(url);
    return url;
  }

  function revokeAllTempUrls() {
    try {
      while (__tempObjectURLs.length) URL.revokeObjectURL(__tempObjectURLs.pop());
    } catch(e) { /* noop */ }
  }




async function renderSubtables(filesMap) {
  if (!currentRows.length || !currentHeaders.length || !headerClaveReservacion) return;
  clearSubtables();

  const tbody = document.querySelector("#tablaPreview tbody");
  if (!tbody) return;

  // Limpia marcas previas
  Array.from(tbody.querySelectorAll("tr")).forEach(r => {
    r.classList.remove("row-error", "grouped-main");
    // quitar clases grp-*
    for (let i=0; i<8; i++) r.classList.remove(`grp-${i}`);
  });

  let matchedRows = 0;
  let anyError = false;

  // Para swal-resumen
  const clavesSinCarpeta = [];
  const faltanXmlEn = [];
  const faltanPdfEn = [];

  showLoading();
  try {
    const domRows = Array.from(tbody.querySelectorAll("tr"));

    for (let idx = 0; idx < domRows.length; idx++) {
      const tr = domRows[idx];
      const row = currentRows[idx];
      const val = row[headerClaveReservacion] ?? row[normalize(headerClaveReservacion)] ?? "";
      const normClave = normKey(val);
      if (!normClave) continue;

      // Clase de grupo para vincular visualmente fila + subtabla
      const grpClass = getGroupClassByIndex(idx);
      tr.classList.add("grouped-main", grpClass);
      tr.setAttribute("data-rowid", idx);

      const files = filesMap.get(normClave) || [];

      // === Caso: NO existe carpeta (no hay archivos asociados a la clave)
      if (!files.length) {
        anyError = true;
        tr.classList.add("row-error");

        // guarda para el swal
        clavesSinCarpeta.push(val || normClave);

        // Render subfila con banner de "no se encontró carpeta"
        const sub = document.createElement("tr");
        sub.className = `subtable-row grouped-sub ${grpClass}`;
        const td = document.createElement("td");
        td.colSpan = currentHeaders.length + 1; // por "EDITAR"

        td.innerHTML = `
          <div class="mt-2 mb-2">
            <div class="d-flex align-items-center mb-2">
              <span class="row-group-tag"></span>
              <strong> Archivos para clave: ${escapeHtml(val)} </strong>
            </div>
            <div class="alert alert-danger py-1 px-2 mb-0">
              <i class="fa fa-times-circle me-1"></i>
              No se encontró carpeta para esta clave de reservación.
            </div>
          </div>
        `;
        sub.appendChild(td);
        tr.insertAdjacentElement("afterend", sub);
        continue; // pasa a la siguiente fila
      }

      // Agrupamos xml/pdf por base
      const xmlByBase = new Map();
      const pdfByBase = new Map();
      for (const f of files) {
        const ext = (f.name.split(".").pop() || "").toLowerCase();
        const base = basenameNoExt(f.name);
        if (!base) continue;
        if (ext === "xml") xmlByBase.set(base, f);
        else if (ext === "pdf") pdfByBase.set(base, f);
      }

      // === Validación por CLAVE (mínimo uno y uno)
      const hayXML = xmlByBase.size > 0;
      const hayPDF = pdfByBase.size > 0;

      if (!hayXML || !hayPDF) {
        anyError = true;
        tr.classList.add('row-error');
        if (!hayXML) faltanXmlEn.push({ idx, clave: val || normClave });
        if (!hayPDF) faltanPdfEn.push({ idx, clave: val || normClave });
      }

      // La subtabla se arma a partir de los XML encontrados
      const pairBases = Array.from(xmlByBase.keys());
      if (!pairBases.length) {
        // No hay XML (aunque quizá sí PDFs sueltos): ya marcado arriba.
        // Igual muestra un banner informativo.
        const sub = document.createElement("tr");
        sub.className = `subtable-row grouped-sub ${grpClass}`;
        const td = document.createElement("td");
        td.colSpan = currentHeaders.length + 1;
        td.innerHTML = `
          <div class="mt-2 mb-2">
            <div class="d-flex align-items-center mb-2">
              <span class="row-group-tag"></span>
              <strong> Archivos para clave: ${escapeHtml(val)} </strong>
            </div>
            <div class="alert alert-warning py-1 px-2 mb-0">
              <i class="fa fa-exclamation-triangle me-1"></i>
              No se encontró ningún XML para esta clave.
            </div>
          </div>
        `;
        sub.appendChild(td);
        tr.insertAdjacentElement("afterend", sub);
        continue;
      }

      matchedRows++;

      // 1) Obtén metadatos por cada XML
      const pairs = [];
      for (let i = 0; i < pairBases.length; i++) {
        const base = pairBases[i];
        const xmlFile = xmlByBase.get(base);
        const pdfFile = pdfByBase.get(base) || null;

        const metaResp = await fetchXmlMetadata(xmlFile); // {ok, error, data}
        pairs.push({ base, xmlFile, pdfFile, metaResp });
      }

      // 2) Totales y preparación de adjuntos + errores
      let sumSubtotal = 0, sumIva = 0, sumTotal = 0;
      const facturasForRow = [];
      const filesForRow = [];
      let rowHasError = false;

      pairs.forEach(p => {
        filesForRow.push({ xmlFile: p.xmlFile, pdfFile: p.pdfFile, base: p.base });

        // Faltante de PDF por factura
        if (!p.pdfFile) {
          anyError = true; rowHasError = true;
        }

        if (p.metaResp.ok && p.metaResp.data) {
          const m = p.metaResp.data;
          sumSubtotal += toNumber(m.subtotal);
          sumIva      += toNumber(m.iva);
          sumTotal    += toNumber(m.total);
          facturasForRow.push({
            rowId: `${Date.now()}-${idx}`,
            uuid:  m.uuid || '',
            folio: m.folio || '',
            fecha: m.fecha || '',
            rfc:   m.rfc_proveedor || '',
            proveedor: m.proveedor || '',
            tiporelacion: m.tipo_relacion || '',
            cfdirelacionado: m.cfdi_relacionado || '',
            lugarexpedicion: m.lugar_expedicion || '',
            descripcion: m.descripcion || '',
            subtotal: m.subtotal || '0',
            iva: m.iva || '0',
            total: m.total || '0',
            fileName: p.xmlFile?.name || '',
            fileName_pdf: p.pdfFile?.name || ''
          });
        } else {
          anyError = true; rowHasError = true;
        }
      });

      rowAttachments[idx] = {
        facturas: facturasForRow,
        files: filesForRow,
        sums: { subtotal: sumSubtotal, iva: sumIva, total: sumTotal }
      };

      if (rowHasError) tr.classList.add('row-error');

      // 3) Render subtabla (marca factura sin PDF y muestra leyenda)
      const rowsHtml = pairs.map((item, i) => {
        const xmlUrl = item.xmlFile ? makeTempUrl(item.xmlFile) : '';
        const pdfUrl = item.pdfFile ? makeTempUrl(item.pdfFile) : '';

        let meta = {
          uuid: '—', folio: '—', fecha: '—', descripcion: '—',
          rfc_proveedor: '—', proveedor: '—', tipo_relacion: '—',
          cfdi_relacionado: '—', lugar_expedicion: '—', subtotal: '—', iva: '—', total: '—'
        };

        let errorBlock = '';
        if (item.metaResp.ok && item.metaResp.data) {
          meta = item.metaResp.data;
        } else {
          const msg = item.metaResp.error || 'Error al procesar XML';
          errorBlock = `<div class="small-error">${escapeHtml(msg)}</div>`;
        }

        const xmlIcon = xmlUrl
          ? `<a href="${xmlUrl}" target="_blank" rel="noopener" title="${item.xmlFile?.name || 'XML'}">
               <i class="fa fa-file-code-o" aria-hidden="true"></i>
             </a>`
          : `<span class="text-muted">—</span>`;

        const pdfIcon = pdfUrl
          ? `<a href="${pdfUrl}" target="_blank" rel="noopener" title="${item.pdfFile?.name || 'PDF'}">
               <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
             </a>`
          : `<span class="text-muted">—</span>
             <div class="small-error">Falta el PDF de esta factura</div>`;

        const rowClass = (!item.pdfFile) ? 'pair-error' : '';

        return `
          <tr class="${rowClass}">
            <td class="text-center">${i + 1}</td>
            <td>
              ${escapeHtml(item.base)}
              ${errorBlock}
            </td>
            <td>${xmlIcon}</td>
            <td class="text-center">${pdfIcon}</td>
            <td>${meta.uuid}</td>
            <td>${meta.folio}</td>
            <td>${meta.fecha}</td>
            <td>${meta.descripcion}</td>
            <td>${meta.rfc_proveedor}</td>
            <td>${meta.proveedor}</td>
            <td>${meta.tipo_relacion}</td>
            <td>${meta.cfdi_relacionado}</td>
            <td>${meta.lugar_expedicion}</td>
            <td class="text-end">${meta.subtotal !== '—' ? formatCurrency(meta.subtotal) : '—'}</td>
            <td class="text-end">${meta.iva      !== '—' ? formatCurrency(meta.iva)      : '—'}</td>
            <td class="text-end">${meta.total    !== '—' ? formatCurrency(meta.total)    : '—'}</td>
          </tr>`;
      }).join("");

      const totalsHtml = `
        <tfoot>
          <tr>
            <td colspan="13" class="text-end">Totales</td>
            <td class="text-end">${formatCurrency(sumSubtotal)}</td>
            <td class="text-end">${formatCurrency(sumIva)}</td>
            <td class="text-end">${formatCurrency(sumTotal)}</td>
          </tr>
        </tfoot>`;

      const sub = document.createElement("tr");
      sub.className = `subtable-row grouped-sub ${grpClass}`;
      sub.setAttribute("data-parent-rowid", idx);

      const td = document.createElement("td");
      td.colSpan = currentHeaders.length + 1;

      // Banner por clave si falta algo
      const bannerFaltantesClave = (!hayXML || !hayPDF)
        ? `<div class="alert alert-warning py-1 px-2 mb-2">
             <i class="fa fa-exclamation-triangle me-1"></i>
             ${!hayXML ? 'Falta al menos un XML para esta clave. ' : ''}
             ${!hayPDF ? 'Falta al menos un PDF para esta clave.' : ''}
           </div>`
        : '';

      td.innerHTML = `
        <div class="mt-2 mb-2">
          <div class="d-flex align-items-center mb-2">
            <span class="row-group-tag"></span>
            <strong> Archivos para clave: ${escapeHtml(val)} </strong>
            <span class="badge bg-primary ms-2">${pairs.length}</span>
          </div>
          ${bannerFaltantesClave}
          <div style="overflow-x:auto;">
            <table class="subtable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Nombre (base)</th>
                  <th>XML</th>
                  <th>PDF</th>
                  <th>UUID</th>
                  <th>Folio</th>
                  <th>Fecha</th>
                  <th>Descripción</th>
                  <th>RFC Proveedor</th>
                  <th>Proveedor</th>
                  <th>Tipo relación</th>
                  <th>CFDI relacionado</th>
                  <th>Lugar expedición</th>
                  <th>Subtotal</th>
                  <th>IVA</th>
                  <th>Total</th>
                </tr>
              </thead>
              <tbody>${rowsHtml}</tbody>
              ${totalsHtml}
            </table>
          </div>
        </div>
      `;
      sub.appendChild(td);
      tr.insertAdjacentElement("afterend", sub);
    }

    // Resumen badges
    const folderSummary = document.getElementById("folderSummary");
    if (folderSummary) {
      folderSummary.style.display = "block";
      document.getElementById("badgeFolders").textContent = `${filesMap.size} carpetas`;
      const totalFiles = Array.from(filesMap.values()).reduce((a, arr) => a + arr.length, 0);
      document.getElementById("badgeFiles").textContent = `${totalFiles} archivos`;
      document.getElementById("badgeMatched").textContent = `${matchedRows} filas con archivos`;
    }

    // Botón guardar: oculto si hubo cualquier error
    const btn = document.getElementById('btnGuardarMasivo');
    if (btn) btn.style.display = anyError ? 'none' : '';

    // swal resumen global
    const lines = [];
    if (clavesSinCarpeta.length) lines.push('• Sin carpeta: ' + clavesSinCarpeta.join(', '));
    if (faltanXmlEn.length)      lines.push('• Faltan XML en claves: ' + faltanXmlEn.map(x => x.clave).join(', '));
    if (faltanPdfEn.length)      lines.push('• Faltan PDF en claves: ' + faltanPdfEn.map(x => x.clave).join(', '));
    if (lines.length) {
      swal({
        title: "Validaciones de adjuntos",
        text: lines.join('\n'),
        type: "warning",
        button: "Entendido"
      });
    }
  } finally {
    hideLoading();
  }

  return { anyError, matchedRows };
}




// Devuelve una clase de grupo consistente para el índice de fila (0..n)
function getGroupClassByIndex(idx) {
  const paletteSize = 8; // Debe coincidir con .grp-0 ... .grp-7
  const g = idx % paletteSize;
  return `grp-${g}`;
}





  // Listener del picker
function setupFolderPickerListener() {
  const picker = document.getElementById("folderPicker");
  if (!picker) return;

  picker.addEventListener("change", async (e) => {
    const files = Array.from(e.target.files || []);
    if (!files.length) {
      clearSubtables();
      const fs = document.getElementById("folderSummary");
      if (fs) fs.style.display = "none";
      hideStep5();  // 👈 oculta el 5 si no hay carpeta
      return;
    }
    const map = mapFilesByReservation(files);

    // Render (incluye fetch de XMLs y loader) y RECIBE si hubo errores
    const result = await renderSubtables(map);

    // Muestra u oculta Paso 5 según haya errores en XMLs
    if (result && !result.anyError) {
      showStep5();
      const btn = document.getElementById('btnGuardarMasivo');
      if (btn) btn.style.display = ''; // visible si no hay error
    } else {
      hideStep5();
      const btn = document.getElementById('btnGuardarMasivo');
      if (btn) btn.style.display = 'none';
    }
  });
}


  // CAMBIO: ahora el endpoint de extracción depende del tipo actual (vuelos/hospedaje)
  async function fetchXmlMetadata(xmlFile) {
    const formData = new FormData();
    formData.append('xmlFile', xmlFile); // clave esperada por tu controlador

    // Elegimos endpoint según currentTipo, default a vuelos por seguridad
    const endpoint = (currentTipo === 'hospedaje')
      ? ENDPOINT_EXTRAER_XML_HOSPEDAJES
      : ENDPOINT_EXTRAER_XML;

    try {
      const response = await fetch(endpoint, {
        method: 'POST',
        body: formData
      });
      // Puede venir 200 con success=false
      const data = await response.json().catch(() => ({}));
      if (!response.ok || !data || data.success === false) {
        const msg = (data && data.message) ? data.message : 'Error al extraer XML';
        return { ok: false, error: msg, data: null };
      }
      // Normalizamos nombres que quieres en la tabla
      const meta = {
        uuid: data.uuid ?? '',
        folio: data.folio_factura ?? '',
        fecha: data.fecha_comprobante ?? '',
        descripcion: data.descripcion ?? '',
        rfc_proveedor: data.rfc_proveedor ?? '',
        proveedor: data.proveedor ?? '',
        tipo_relacion: data.tiporelacion ?? '',
        cfdi_relacionado: data.cfdirelacionado ?? '',
        lugar_expedicion: data.lugarexpedicion ?? '',
        subtotal: (data.subtotal ?? '') + '',
        iva: (data.iva ?? '') + '',
        total: (data.total ?? '') + ''
      };
      return { ok: true, error: null, data: meta };
    } catch (err) {
      return { ok: false, error: 'No se pudo conectar al servidor', data: null };
    }
  }

  // Convierte a número seguro (acepta "6,040.00" o 6040)
  function toNumber(v) {
    if (typeof v === 'number') return isFinite(v) ? v : 0;
    const s = (v ?? '').toString().trim().replace(/,/g, '');
    const n = parseFloat(s);
    return isFinite(n) ? n : 0;
  }

  // Formato moneda MXN: $6,040.00
  function formatCurrency(v) {
    const n = toNumber(v);
    return n.toLocaleString('es-MX', {
      style: 'currency',
      currency: 'MXN',
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }




function armarPayloadParaEnvio() {


  function leerTextoFila(idx, row, cfg) {
  const {
    inputIds = [],           // ids de <input>/<select> como 'aprobacion_{idx}'
    cellSelectors = [],      // selectores de celdas renderizadas
    hiddenIds = [],          // ids de inputs hidden
    headers = [],            // headers esperados (variantes)
    fallbackNormContains = ''// patrón normalizado: 'aprobacion'
  } = cfg;

  // 1) Inputs / selects
  for (const t of inputIds) {
    const el = document.getElementById(t.replace('{idx}', idx));
    if (el && el.value != null && String(el.value).trim() !== '') {
      return String(el.value).replace(/\r?\n/g, ' ').trim();
    }
  }

  // 2) Celdas DOM
  for (const t of cellSelectors) {
    const sel = t.replace('{idx}', idx);
    const el = document.querySelector(sel);
    const txt = (el?.textContent ?? el?.innerText ?? '').replace(/\r?\n/g, ' ').trim();
    if (txt) return txt;
  }

  // 3) Hidden
  for (const t of hiddenIds) {
    const el = document.getElementById(t.replace('{idx}', idx));
    const val = el?.value;
    if (val != null && String(val).trim() !== '') {
      return String(val).replace(/\r?\n/g, ' ').trim();
    }
  }

  // 4) XLSX: headers exactos/variantes
  for (const h of headers) {
    const v = row[h] ?? row[h?.toUpperCase?.()] ?? row[h?.toLowerCase?.()];
    if (v != null && String(v).trim() !== '') {
      return String(v).replace(/\r?\n/g, ' ').trim();
    }
  }

  // 5) XLSX: match por clave normalizada
  if (fallbackNormContains) {
    const needle = normKey(fallbackNormContains);
    for (const k of Object.keys(row)) {
      if (normKey(k).includes(needle)) {
        const v = row[k];
        if (v != null && String(v).trim() !== '') {
          return String(v).replace(/\r?\n/g, ' ').trim();
        }
      }
    }
  }

  // 6) Sin dato
  return '';
}



  // === Utils robustos ===
  function normKey(s) {
    if (s == null) return '';
    return String(s)
      .replace(/\r?\n/g, ' ')                // saltos de línea
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // acentos
      .replace(/[^a-zA-Z0-9]/g, '')         // todo lo no alfanumérico
      .toLowerCase();
  }




  function parseMoney(v) {
    if (v === null || v === undefined) return 0;
    if (typeof v === 'number' && isFinite(v)) return Number(v.toFixed(2));
    let s = String(v).trim();
    if (!s) return 0;
    s = s.replace(/\r?\n/g, '') // por si vienen como "\r\n$1,234.56"
         .replace(/[^\d.,()\-]/g, '') // quita letras/monedas
         .replace(/,/g, ''); // miles en formato en-US
    // contable negativo con paréntesis
    let neg = false;
    if (s.startsWith('(') && s.endsWith(')')) { neg = true; s = s.slice(1, -1); }
    // si solo hay comas (formato EU), trata coma como decimal
    if (!s.includes('.') && s.includes(',')) s = s.replace(',', '.');
    const n = parseFloat(s);
    if (!isFinite(n)) return 0;
    const out = Number(n.toFixed(2));
    return neg ? -out : out;
  }

  // Busca un valor monetario de una fila por múltiples fuentes
  function leerMonedaFila(idx, row, cfg) {
    const {
      // intenta estos ids de inputs (usa {idx})
      inputIds = [],
      // intenta estas celdas (usa {idx})
      cellSelectors = [],
      // intenta estos ids hidden (usa {idx})
      hiddenIds = [],
      // encabezados esperados exactos
      headers = [],
      // patrón normalizado para buscar en cualquier key del XLSX
      fallbackNormContains = '' // ej: 'deducible' o 'montonodeducible'
    } = cfg;

    // 1) Input
    for (const t of inputIds) {
      const el = document.getElementById(t.replace('{idx}', idx));
      if (el && el.value != null && String(el.value).trim() !== '') {
        const n = parseMoney(el.value);
        return Number(n.toFixed(2));
      }
    }

    // 2) Celda DOM
    for (const t of cellSelectors) {
      const sel = t.replace('{idx}', idx);
      const el = document.querySelector(sel);
      const txt = (el?.textContent ?? el?.innerText ?? '').trim();
      if (txt) {
        const n = parseMoney(txt);
        return Number(n.toFixed(2));
      }
    }

    // 3) Hidden
    for (const t of hiddenIds) {
      const el = document.getElementById(t.replace('{idx}', idx));
      if (el && el.value != null && String(el.value).trim() !== '') {
        const n = parseMoney(el.value);
        return Number(n.toFixed(2));
      }
    }

    // 4) XLSX por headers conocidos (tolerante a acentos/casos/espacios)
    for (const h of headers) {
      const v = row[h] ?? row[h.toUpperCase?.()] ?? row[h.toLowerCase?.()];
      if (v != null && String(v).trim() !== '') {
        const n = parseMoney(v);
        return Number(n.toFixed(2));
      }
    }

    // 5) XLSX por coincidencia de clave normalizada
    if (fallbackNormContains) {
      const needle = normKey(fallbackNormContains);
      for (const k of Object.keys(row)) {
        if (normKey(k).includes(needle)) {
          const v = row[k];
          if (v != null && String(v).trim() !== '') {
            const n = parseMoney(v);
            return Number(n.toFixed(2));
          }
        }
      }
    }

    // 6) Sin dato
    return 0;
  }

  const payload = [];

  currentRows.forEach((row, idx) => {
    const rowId = `${Date.now()}-${idx}`;
    const get = (k) => {
      const v = row[k] ?? row[normalize(k)] ?? '';
      return typeof v === 'string' ? v.replace(/\r?\n/g, ' ').trim() : v;
    };

    // ¿modo edición?
    const isEditing = !!document.getElementById(`rowEdit_${idx}`)?.checked;

    // CC / Área
    const selAreaDom = document.getElementById(`direccionescentroCostoSeleccionado_${idx}`)?.value || '';
    const idAreaAPIHidden = document.getElementById(`idAreaFromAPI_${idx}`)?.value || '';
    const idAreaAPI = row['__ID_AREA_CC'] || '';
    const idArea = isEditing ? (selAreaDom || idAreaAPIHidden || idAreaAPI || null)
                             : (idAreaAPIHidden || idAreaAPI || selAreaDom || null);

    const idccInicial = document.getElementById(`idCCinicial_${idx}`)?.value || '';

    // idUsuario
    const idUsuarioAPIHidden = document.getElementById(`idUsuarioFromAPI_${idx}`)?.value || '';
    const idUsuarioExcel = get('IDUSUARIO') || get('ID USUARIO') || '';
    const idUsuario = idUsuarioAPIHidden || idUsuarioExcel || '';

    // Adjuntos
    const attach = rowAttachments[idx] || { facturas: [], sums: { subtotal: 0, iva: 0, total: 0 } };

    // === MONTO DEDUCIBLE ===
    const deducibleNum = leerMonedaFila(idx, row, {
      inputIds: [
        'deducible_{idx}',             // si usas <input id="deducible_0">
        'deducibleFactura_{idx}',      // alternativa común
      ],
      cellSelectors: [
        'td[data-field="deducible"][data-idx="{idx}"]',
        '#deducibleTxt_{idx}',
        `[data-idx="{idx}"][data-field*="deduc"]`,
      ],
      hiddenIds: [
        'deducibleHidden_{idx}'
      ],
      headers: [
        'DEDUCIBLE', 'DEDUCIBLE FACTURA', 'Deducible', 'Deducible Factura'
      ],
      fallbackNormContains: 'deducible'
    });

    // === MONTO NO DEDUCIBLE ===
    const noDeducibleNum = leerMonedaFila(idx, row, {
      inputIds: [
        'noDeducible_{idx}',
        'montoNoDeducible_{idx}',
      ],
      cellSelectors: [
        'td[data-field="montoNoDeducible"][data-idx="{idx}"]',
        '#noDeducibleTxt_{idx}',
        `[data-idx="{idx}"][data-field*="nodedu"]`,
        `[data-idx="{idx}"][data-field*="montonodedu"]`,
      ],
      hiddenIds: [
        'noDeducibleHidden_{idx}'
      ],
      headers: [
        'MONTO NO DEDUCIBLE', 'No Deducible', 'Monto no Deducible'
      ],
      fallbackNormContains: 'montonodeducible'
    });



    const aprobacionVal = leerTextoFila(idx, row, {
  inputIds: ['aprobacion_{idx}', 'aprobacionSelect_{idx}'], // ajusta a tus IDs reales
  cellSelectors: [
    'td[data-field="aprobacion"][data-idx="{idx}"]',
    '#aprobacionTxt_{idx}'
  ],
  hiddenIds: ['aprobacionHidden_{idx}'],
  headers: ['APROBACION', 'APROBACIÓN', 'Aprobacion', 'Aprobación'],
  fallbackNormContains: 'aprobacion'
});

// Opcional: normaliza valores típicos (SI/NO, APROBADO/RECHAZADO)
const aprobacionNorm = (aprobacionVal || '').trim();



    const filaObj = {
      rowId,
      "NumEmpleado": get("NUMEMPLEADO"),
      "Nombre": get("NOMBRE"),
      "Fecha de Solicitud": get("FECHA DE SOLICITUD"),
      "Fecha Compra": get("FECHA COMPRA"),
      "Aerolínea": get("AEROLINEA") || get("AEROLÍNEA") || "",
      "Clave Reservación": (get("CLAVE RESERVACION") || '').trim(),
      "Ruta": get("RUTA"),
      "Fecha de Viaje": get("FECHA DE VIAJE"),
      "Horario de Salida": get("HORARIO DE SALIDA"),
      "Fecha de Regreso": get("FECHA DE REGRESO"),
      "Horario de Regreso": get("HORARIO REGRESO"),
      "Motivo": get("MOTIVO"),

      // -> listos para DECIMAL(10,2)
      "Deducible Factura": Number(deducibleNum.toFixed(2)),
      "Monto no Deducible": Number(noDeducibleNum.toFixed(2)),
      

      "Factura": get("FACTURA"),
      "Motivo no Deducible": get("MOTIVO NO DEDUCIBLE"),
      "Observaciones": get("OBSERVACIONES"),
      "Aprobación": aprobacionNorm,
      "CC": get("CC") || "",
      "Departamento": get("DEPARTAMENTO") || get("DIRECCION CC") || "",
      "Correo": get("CORREO") || "",

      "IdUsuario": Number(idUsuario) || 0,
      "idCCfinail_": idArea ? Number(idArea) : null,
      "idCCinicial_": idccInicial ? Number(idccInicial) : null,

      "facturas": attach.facturas,

      "_subtotal_sum": Number((attach.sums.subtotal || 0).toFixed(2)),
      "_iva_sum": Number((attach.sums.iva || 0).toFixed(2)),
      "_total_sum": Number((attach.sums.total || 0).toFixed(2)),
    };

    payload.push(filaObj);
  });

  // DEBUG opcional del primer renglón
  // console.log('DEBUG fila[0]:', payload[0]);

  return payload;
}








  async function allfntCentrosCostoRow(rowId, preselectCC = null, preselectDir = null) {
    const $cc = $(`#listCentrosCosto_${rowId}`);
    if (!$cc.length) return;

    const ajaxUrl = `${base_url}/Ccostos/getSelectCentrosCostoDirecciones/`;

    pushLoading(); // 👈 ON
    try {
      const resp = await fetch(ajaxUrl, { method: 'GET' });
      if (!resp.ok) throw new Error('Error cargando CC');
      const html = await resp.text();

      $cc.html(html);
      $cc.selectpicker('destroy').selectpicker();

      // Selección inicial (de hidden o preselect)
      let selectedValue =
        preselectCC ||
        $(`#centroCostoSeleccionado_${rowId}`).val() ||
        $cc.find('option:first').val() || '';

      if (selectedValue) {
        $cc.selectpicker('val', selectedValue);
        $(`#ccSeleccionado_${rowId}`).val(selectedValue);
      }

      // 👇 ESTA LLAMADA TAMBIÉN maneja su propio loader
      await cargarAreasPorCCRow(rowId, selectedValue, { forzarPrimera: !preselectDir });

      // Preselección de área si te pasaron una
      if (preselectDir) {
        const $dir = $(`#listDirecciones_${rowId}`);
        if ($dir.find(`option[value="${preselectDir}"]`).length) {
          $dir.selectpicker('val', preselectDir).trigger('changed.bs.select');
          $(`#direccionescentroCostoSeleccionado_${rowId}`).val(preselectDir);
        }
      }

      // Eventos por fila
      $cc.off(`changed.bs.select.cc${rowId}`).on(`changed.bs.select.cc${rowId}`, async function () {
        const nuevoCC = $(this).val();
        $(`#ccSeleccionado_${rowId}`).val(nuevoCC);
        await cargarAreasPorCCRow(rowId, nuevoCC, { forzarPrimera: true });
      });
      $cc.off(`change.cc${rowId}`).on(`change.cc${rowId}`, async function () {
        const nuevoCC = $(this).val();
        $(`#ccSeleccionado_${rowId}`).val(nuevoCC);
        await cargarAreasPorCCRow(rowId, nuevoCC, { forzarPrimera: true });
      });

    } catch (e) {
      $cc.html('<option value="">Sin centros de costo</option>');
      $cc.selectpicker('destroy').selectpicker();
    } finally {
      popLoading(); // 👈 OFF
    }
  }


  // ===== Cargar Áreas por CC por fila =====
  async function cargarAreasPorCCRow(rowId, id_cc, opts = {}) {
    const forzarPrimera = !!opts.forzarPrimera;
    const $dir = $(`#listDirecciones_${rowId}`);
    if (!$dir.length) return;
  pushLoading();
    try {
      $dir.html('<option value="">Cargando...</option>');
      $dir.selectpicker('destroy').selectpicker();

      const ajaxUrl = `${base_url}/Ccostos/getSelectAreasByCCDirecciones`;
      const formData = new FormData();
      formData.append('id_cc', id_cc || '');

      const resp = await fetch(ajaxUrl, { method: 'POST', body: formData });
      if (!resp.ok) throw new Error('Error cargando áreas');
      const htmlOptions = await resp.text();

      $dir.html(htmlOptions);
      $dir.selectpicker('destroy').selectpicker();

      const guardada = $(`#direccionescentroCostoSeleccionado_${rowId}`).val();
      if (!forzarPrimera && guardada && $dir.find(`option[value="${guardada}"]`).length) {
        $dir.selectpicker('val', guardada).trigger('changed.bs.select');
      } else {
        const firstVal =
          $dir.find('option[value!=""]:first').val() ||
          $dir.find('option:first').val() || '';
        $dir.selectpicker('val', firstVal).trigger('changed.bs.select');
        $(`#direccionescentroCostoSeleccionado_${rowId}`).val(firstVal || '');
      }

      // Eventos por fila (namespaced)
      $dir.off(`changed.bs.select.dir${rowId}`).on(`changed.bs.select.dir${rowId}`, function () {
        const nuevaDir = $(this).val();
        $(`#direccionescentroCostoSeleccionado_${rowId}`).val(nuevaDir);
      });
      $dir.off(`change.dir${rowId}`).on(`change.dir${rowId}`, function () {
        const nuevaDir = $(this).val();
        $(`#direccionescentroCostoSeleccionado_${rowId}`).val(nuevaDir);
      });

    } catch (e) {
      $dir.html('<option value="">Sin resultados</option>');
      $dir.selectpicker('destroy').selectpicker();
    }  finally {
      popLoading();
    }
  }




  async function enviarMasivo() {
    const payload = armarPayloadParaEnvio();
    const fd = new FormData();
    fd.append('payload', JSON.stringify(payload));

    let fileSeq = 0;
    payload.forEach((fila, idx) => {
      const attach = rowAttachments[idx];
      if (!attach || !attach.files) return;
      attach.files.forEach(pair => {
        if (pair.xmlFile) fd.append(`xmlFile_${fileSeq}`, pair.xmlFile, pair.xmlFile.name);
        if (pair.pdfFile) fd.append(`pdfFile_${fileSeq}`, pair.pdfFile, pair.pdfFile.name);
        fileSeq++;
      });
    });

    // Loader ON
    showLoading();
    try {
      // 🔴 NUEVO: endpoint por tipo
      const endpoint = (currentTipo === 'hospedaje')
        ? ENDPOINT_GUARDAR_HOSPEDAJE
        : ENDPOINT_GUARDAR_VUELOS;

      const resp = await fetch(endpoint, { method: 'POST', body: fd });
      const json = await resp.json().catch(() => ({}));
      if (!resp.ok || !json || json.success === false) {
        swal("Error", json?.message || "Error al guardar", "error");
        return;
      }
   swal({
    title: "¡Operación exitosa!",
    text: "Los datos se han guardado correctamente.",
    type: "success",
    confirmButtonText: "Aceptar"
  }, function () {
    // 🔁 Recargar la página actual al cerrar el alert
    location.reload();
  });
    } catch (e) {
      swal("Error", "No se pudo conectar al servidor", "error");
    } finally {
      hideLoading();
    }
  }











  







