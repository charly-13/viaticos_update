let tableViaticosvueloshotel;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
document.addEventListener('DOMContentLoaded', function () {





  if (localStorage.getItem('abrirModalViaticosVH') === '1') {
    localStorage.removeItem('abrirModalViaticosVH'); // Evita que se abra siempre
    openModal();

  }


  tableViaticosvueloshotel = $('#tableViaticosvueloshotel').dataTable({
    "aProcessing": true,
    "aServerSide": true,
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
    },
    "ajax": {
      "url": " " + base_url + "/Vueloshoteles/getVueloshoteles",
      "dataSrc": ""
    },
    "columns": [
      { "data": "codigo_solicitud" },
      { "data": "correo_solicitante" },
      { "data": "tipo_solicitud" },
      // { "data": "fecha_regreso" },
      // { "data": "nombre_centro" },
      { "data": "fecha_registro" },
      // {
      //     "data": "total"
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






}, false);



///////////////////////////////////////////////////////////////////////////////
///////////////////////////VUELOS HOTELES//////////////////////////////////////
///////////////////////////////////////////////////////////////////////////////

// Objeto para almacenar la solicitud
let solicitudViaticos = {
  tipo_solicitud: "",     // vuelo | hotel | ambos
  ambito: "",             // nacional | internacional
  tipo_vuelo: "",         // redondo | tramos
  tramos: [],             // Para vuelos
  hoteles: []             // Para "solo hotel"
};

// Elementos principales
const tipoInputs = document.querySelectorAll('.tipo-solicitud');
const seccionAmbito = document.getElementById('seccionAmbito');
const seccionVueloTipo = document.getElementById('seccionVueloTipo');
const tipoVuelo = document.getElementById('tipoVuelo');
const contenedorTramosVuelo = document.getElementById('contenedorTramosVuelo');
const tramosVuelo = document.getElementById('tramosVuelo');
const ambitoViaje = document.getElementById('ambitoViaje');

// Función para abrir modal y resetear datos
function openModal() {
  // Cambia encabezado del modal
  document.querySelector('.modal-header').classList.replace("headerUpdate", "headerRegister");
  document.querySelector('#btnActionForm').classList.replace("btn-info", "btn-primary");
  document.querySelector('#titleModal').innerHTML = '<i class="fa fa-plane mr-2"></i> Registrar Nueva Solicitud Viáticos Vuelos y Hoteles';

  // Reset de datos
  solicitudViaticos = { tipo_solicitud: "", ambito: "", tipo_vuelo: "", tramos: [] };

  // Limpiar campos visuales
  document.querySelectorAll('input[type=radio][name=tipo]').forEach(el => el.checked = false);
  ambitoViaje.value = '';
  tipoVuelo.value = '';
  seccionAmbito.classList.add('d-none');
  seccionVueloTipo.classList.add('d-none');
  contenedorTramosVuelo.classList.add('d-none');
  tramosVuelo.innerHTML = '';
  // tinyMCE.triggerSave();

    document.querySelector('#motivo').value = '0';
  if (tinymce.get('txtDescripcion')) {
    tinymce.get('txtDescripcion').setContent('');
  }
  // Mostrar modal
  $('#modalVuelohotel').modal('show');
  fntAreas();
  fntCentrosCosto(session_id_area);
  document.querySelector('#idjefedirecto').value = userData.id_colaborador_jefe;
  document.querySelector('#idjefedirectosuperior').value = userData.id_colaborador_jefe_superior;


  // if (userData.id_rol == '4') {
  //   // document.querySelector('#email_jefe_directo').value = 'raul.tellez@ldrsolutions.com.mx';
  //   document.querySelector('#email_jefe_directo').value = 'raul.tellez@ldrsolutions.com.mx';
  //   document.querySelector('#idjefedirecto').value = '758';      //Se coloca el id del asistente
  //   document.querySelector('#idjefedirectosuperior').value = '10000';//Se coloca el ID del Raul tellez
  // }
}
const internacionaldiv = document.getElementById('seccionDocumentosInternacional');
// Escuchar tipo de solicitud
tipoInputs.forEach(input => {
  input.addEventListener('change', () => {

    console.log('limpiar la sección');
        internacionaldiv.classList.add('d-none');


    // 1. Limpiar objeto completo
    solicitudViaticos = {
      tipo_solicitud: input.value,
      ambito: "",
      tipo_vuelo: "",
      tramos: [],
      hoteles: []
    };

    // 2. Limpiar secciones del DOM
    ambitoViaje.value = '';
    tipoVuelo.value = '';
    seccionAmbito.classList.add('d-none');
    seccionVueloTipo.classList.add('d-none');
    contenedorTramosVuelo.classList.add('d-none');
    tramosVuelo.innerHTML = '';

    // 3. Mostrar secciones según tipo
    if (input.value === 'vuelo' || input.value === 'ambos') {
      console.log('click');
      seccionAmbito.classList.remove('d-none');
      seccionVueloTipo.classList.remove('d-none');

      // Mostrar botón de vuelo y ocultar el de hotel
      document.getElementById('btnVuelo').classList.remove('d-none');
      document.getElementById('btnHotelSimple').classList.add('d-none');

      // Cambiar el título
      document.getElementById('tituloOpcion').innerText = 'Itinerario de Vuelo';
    } else if (input.value === 'hotel') {


      // Solo hotel → agregar hotel inmediatamente
      contenedorTramosVuelo.classList.remove('d-none');
      agregarHotelSimple();


      // Mostrar botón de hotel y ocultar el de vuelo
      document.getElementById('btnHotelSimple').classList.remove('d-none');
      document.getElementById('btnVuelo').classList.add('d-none');

      // Cambiar el título
      document.getElementById('tituloOpcion').innerText = 'Itinerario de Instancia';

      // console.log(userData);
    }

    actualizarObjeto();
  });
});


// Cambio de ámbito (nacional o internacional)
ambitoViaje.addEventListener('change', () => {
  solicitudViaticos.ambito = ambitoViaje.value;
  solicitudViaticos.tramos = [];
  tramosVuelo.innerHTML = '';
  contenedorTramosVuelo.classList.add('d-none');
  tipoVuelo.value = '';
});

// Validar fecha de salida
window.validarSalida = function(input) {
  const tramoBox = input.closest('.tramo-box');
  const fechaLlegadaInput = tramoBox.querySelector('.fecha-llegada');
  const alertMsg = tramoBox.querySelector('.alerta');

  const ahora = new Date();
  input.min = ahora.toISOString().slice(0,16);

  if(input.value) {
    fechaLlegadaInput.min = input.value;
    if(fechaLlegadaInput.value && fechaLlegadaInput.value <= input.value) {
      alertMsg.style.display = 'block';
      fechaLlegadaInput.value = '';
    } else {
      alertMsg.style.display = 'none';
    }
  }
}

// Validar fecha de llegada
window.validarLlegada = function(input) {
  const tramoBox = input.closest('.tramo-box');
  const fechaSalidaInput = tramoBox.querySelector('.fecha-salida');
  const alertMsg = tramoBox.querySelector('.alerta');

  if(input.value && fechaSalidaInput.value && input.value <= fechaSalidaInput.value) {
    alertMsg.style.display = 'block';
    input.value = '';
  } else {
    alertMsg.style.display = 'none';
  }
}





// Tipo de vuelo (redondo o tramos)
tipoVuelo.addEventListener('change', () => {
  solicitudViaticos.tipo_vuelo = tipoVuelo.value;
  tramosVuelo.innerHTML = '';
  contenedorTramosVuelo.classList.remove('d-none');

  if (tipoVuelo.value === 'redondo') {
    // agregarTramoVuelo();
    // agregarTramoVuelo();
    agregarTramoVuelo();
        btnVuelo.classList.add('oculto'); 
  } else if (tipoVuelo.value === 'sencillo') {
    agregarTramoVuelo();
    btnVuelo.classList.add('oculto'); // 🟢 mostrar botón
  } else if (tipoVuelo.value === 'tramos') {
    agregarTramoVuelo();
    btnVuelo.classList.remove('oculto'); // 🟢 mostrar botón
  }

  const inputsSalida = document.querySelectorAll('.fecha-salida');
  const ahora = new Date();
  const fechaMin = ahora.toISOString().slice(0,16); // formato yyyy-mm-ddThh:mm

  inputsSalida.forEach(input => {
    input.min = fechaMin;
  });
});









// Agrega dinámicamente un tramo de vuelo
function agregarTramoVuelo() {
  const ambito = ambitoViaje.value;
  const tramoId = `tramo_${Date.now()}`;
  const isInternacional = ambito === 'internacional';

  const hotelesField = `
  <div class="hotel-select-wrapper mb-2">
    <!-- Aquí se insertará el select de hoteles por AJAX -->
  </div>
  <div class="otro-hotel-wrapper d-none mb-2">
    <input type="text" class="form-control hotel-nombre-manual" data-tramo="${tramoId}" placeholder="Ingresa tres opciones de hotel, separadas por comas" />
  </div>
  <div class="row g-2">
    <div class="col-md-6">
      <label>Check-in</label>
      <input type="datetime-local" class="form-control hotel-checkin">
    </div>
    <div class="col-md-6">
      <label>Check-out</label>
      <input type="datetime-local" class="form-control hotel-checkout">
    </div>

        <div class="col-md-12">
      <label>Monto asignado por la empresa:</label>
      <input type="text" class="form-control monto-disponible-format" readonly>
        <input type="hidden" class="form-control monto-disponible">
    </div>
  </div>
`;

  const imagenesPropuestas = `
  <div class="hotel-select-wrapper mb-2">
    <!-- Aquí se insertará el select de hoteles por AJAX -->
  </div>
  <div class="otro-hotel-wrapper d-none mb-2">
    <input type="text" class="form-control hotel-nombre-manual" data-tramo="${tramoId}" placeholder="Ingresa tres opciones de hotel, separadas por comas" />
  </div>
  <div class="row g-2">
    <div class="col-md-3">
      <label>Adjunta Imagen Uno</label>
      <input type="file" class="form-control imagenuno">
      <div class="mostrarImguno"></div>
    </div>
    <div class="col-md-3">
      <label>Adjunta Imagen Dos</label>
      <input type="file" class="form-control imagendos">
        <div class="mostrarImgdos"></div>
    </div>

        <div class="col-md-3">
      <label>Adjunta Imagen Tres</label>
      <input type="file" class="form-control imagentres">
               <div class="mostrarImgtres"></div>
    </div>
  </div>
`;


  const selectOrigen = isInternacional
    ? `<select class="form-control pais-select" data-tramo="${tramoId}" data-rol="origen">
         <option value="">-- Selecciona país --</option>
       </select>`
    : `<select class="form-control selectpicker CARLOSC estado-select" data-tramo="${tramoId}" data-live-search="true" data-rol="origen" required></select>`;

  const selectDestino = isInternacional
    ? `<select class="form-control pais-select" data-tramo="${tramoId}" data-rol="destino">
         <option value="">-- Selecciona país --</option>
       </select>`
    : `<select class="form-control selectpicker CARLOSC estado-select" data-tramo="${tramoId}" data-live-search="true" data-rol="destino" required></select>`;





  // Aeropuerto origen
  const inputAeropuertoOrigen = isInternacional
    ? `<input type="text" class="form-control aeropuerto-input" data-rol="origen" placeholder="Nombre del aeropuerto">`
    : `<select class="form-control aeropuerto-select" data-tramo="${tramoId}" data-rol="origen" required>
         <option value="" selected>-- Selecciona --</option>
       </select>`;

  // Aeropuerto destino
  const inputAeropuertoDestino = isInternacional
    ? `<input type="text" class="form-control aeropuerto-input" data-rol="destino" placeholder="Nombre del aeropuerto">`
    : `<select class="form-control aeropuerto-select" data-tramo="${tramoId}" data-rol="destino" required>
         <option value="" selected>-- Selecciona --</option>
       </select>`;

  // HTML del tramo
  const html = `
    <div class="tramo-box border rounded p-3 mb-3" id="${tramoId}">
      <span class="remove-btn position-absolute top-0 end-0 m-2"
            onclick="this.closest('.tramo-box').remove(); actualizarObjeto()">
        <i class="bi bi-x-circle-fill"></i>
      </span>
      <div class="row g-2">
        <div class="col-md-3">
          <label>${isInternacional ? 'País Origen' : 'Estado Origen'}</label>
          ${selectOrigen}
        </div>
        <div class="col-md-3">
          <label>Aeropuerto Origen</label>
          ${inputAeropuertoOrigen}
        </div>
        <div class="col-md-3">
          <label>${isInternacional ? 'País Destino' : 'Estado Destino'}</label>
          ${selectDestino}
        </div>
        <div class="col-md-3">
          <label>Aeropuerto Destino</label>
          ${inputAeropuertoDestino}
        </div>
      </div>
      <div class="row g-2 mt-2">
        <div class="col-md-3">
          <label>Salida Estimada</label>
          <input type="datetime-local" class="form-control fecha-salida" onchange="validarSalida(this)">
        </div>
        <div class="col-md-3">
          <label>Llegada Estimada</label>
          <input type="datetime-local" class="form-control fecha-llegada" onchange="validarLlegada(this)">
        </div>
        <div class="col-md-3" id="div_hotel">
          <label>¿Deseas hotel?</label>
          <select class="form-select form-control desea-hotel" onchange="toggleHotelDisponibles(this, '${tramoId}')">
            <option value="no">No</option>
            <option value="si">Sí</option>
          </select>
        </div>
      </div>

       

      <div class="row mt-2 hoteles-section d-none">
        <div class="col-12">
          <label>Hotel</label>
          ${hotelesField}
        </div>
      </div>

      <div class="row mt-2 hoteles-section ">
        <div class="col-12">
          <label>Propuesta de vuelos (Imagenes)</label>
            ${imagenesPropuestas}
        </div>
      </div>



    </div>`;

  // Insertar el tramo en el DOM
  tramosVuelo.insertAdjacentHTML('beforeend', html);

  const tramoBox = document.getElementById(tramoId);

  inicializarPreviewImagenes(tramoBox);

  // Utilidad: formatea un Date al valor requerido por <input type="datetime-local">
function toLocalDatetimeValue(date) {
  const tzOffset = date.getTimezoneOffset();
  const local = new Date(date.getTime() - tzOffset * 60000); // pasa a "local ISO"
  return local.toISOString().slice(0, 16); // YYYY-MM-DDTHH:MM
}

(function initHotelDateLimits(scope) {
  const checkin  = scope.querySelector('.hotel-checkin');
  const checkout = scope.querySelector('.hotel-checkout');
  if (!checkin || !checkout) return;

  // 1) Bloquear fechas anteriores (hoy/ahora) para el check-in
  const nowStr = toLocalDatetimeValue(new Date());
  checkin.min  = nowStr;

  // 2) Inicialmente, el checkout también parte desde "ahora"
  checkout.min = nowStr;

  // 3) Al cambiar el check-in, mover la "min" del checkout
  checkin.addEventListener('change', () => {
    const start = checkin.value && checkin.value >= checkin.min ? checkin.value : nowStr;
    checkout.min = start;

    // Si el checkout quedó antes del nuevo mínimo, lo limpiamos
    if (checkout.value && checkout.value < checkout.min) {
      checkout.value = '';
    }



    // Opcional: si quieres forzar checkout > checkin (estrictamente mayor),
    // descomenta esto para sumar 1 minuto al mínimo:
    // let startDate = new Date(checkin.value);
    // startDate.setMinutes(startDate.getMinutes() + 1);
    // checkout.min = toLocalDatetimeValue(startDate);
  });

  // 4) Validación suave: si el usuario pone un checkout menor al checkin, marcamos inválido
  checkout.addEventListener('change', () => {
    if (checkin.value && checkout.value && checkout.value < checkout.min) {
      checkout.setCustomValidity('La salida debe ser posterior al check-in.');
    } else {
      checkout.setCustomValidity('');
    }
  });
})(tramoBox);


(function initVueloDateLimits(scope) {
  const salida  = scope.querySelector('.fecha-salida');
  const llegada = scope.querySelector('.fecha-llegada');
  if (!salida || !llegada) return;

  // Utilidad: convertir Date al formato aceptado por datetime-local
  function toLocalDatetimeValue(date) {
    const tzOffset = date.getTimezoneOffset();
    const local = new Date(date.getTime() - tzOffset * 60000);
    return local.toISOString().slice(0,16);
  }

  // 1) Bloquear fechas anteriores para la salida
  const nowStr = toLocalDatetimeValue(new Date());
  salida.min   = nowStr;
  llegada.min  = nowStr; // inicialmente igual al momento actual

  // 2) Cuando cambia la salida, mover la "min" de llegada
  salida.addEventListener('change', () => {
    const start = salida.value && salida.value >= salida.min ? salida.value : nowStr;
    llegada.min = start;

    // Si la llegada es anterior al nuevo mínimo, limpiarla
    if (llegada.value && llegada.value < llegada.min) {
      llegada.value = '';
    }
  });

  // 3) Validar que llegada no sea menor a salida
  llegada.addEventListener('change', () => {
    if (salida.value && llegada.value && llegada.value < llegada.min) {
      llegada.setCustomValidity('La llegada debe ser posterior a la salida.');
    } else {
      llegada.setCustomValidity('');
    }
  });
})(tramoBox);












  // Inicializar selects de estado si es nacional
  if (!isInternacional) {
    const selectsEstado = tramoBox.querySelectorAll('.estado-select');
    selectsEstado.forEach(select => fntEstados(select));
    $(tramoBox).find('.selectpicker').selectpicker('render');
  } else {
    const selectsPais = tramoBox.querySelectorAll('.pais-select');
    selectsPais.forEach(select => fntPaises(select));
  }



  // Asignar monto al nuevo input
  let inputFormateado = document.querySelector(`#${tramoId} .monto-disponible-format`);
  let inputReal = document.querySelector(`#${tramoId} .monto-disponible`);

  // Determina el monto según el rol
  let monto = 0;
  if (userData.rol_id === 1) {
    monto = 900;
  } else if (userData.rol_id === 3) {
    monto = 1400;
  } else if (userData.rol_id === 4) {
    monto = 3000;
  }

  // Asignar valores
  inputFormateado.value = formatter.format(monto); // "$1,000.00"
  inputReal.value = monto.toFixed(2);

  // 👉 Ocultar el div_hotel si la solicitud es solo vuelo
  const tipoSeleccionado = document.querySelector('input[name="tipo"]:checked');
  if (tipoSeleccionado && tipoSeleccionado.value === 'vuelo') {
    const divHotel = tramoBox.querySelector('#div_hotel');
    if (divHotel) {
      divHotel.classList.add('d-none');
    }
  }


  actualizarObjeto();
}

// ---------------------------------------------------------------------
// 1) Helpers
// ---------------------------------------------------------------------
let __syncingRoundTrip = false;

// function isRoundTripEnabled() {
//   const tipo = document.getElementById('tipoVuelo');
//   return tipo && tipo.value === 'redondo';
// }

function getTramos() {
  return Array.from(document.querySelectorAll('#tramosVuelo .tramo-box'));
}

function getField(tramoBox, selector) {
  return tramoBox ? tramoBox.querySelector(selector) : null;
}

// Set value helper (soporta select normal, selectpicker y input)
function setFieldValue(el, value) {
  if (!el) return;
  if (el.tagName === 'SELECT') {
    el.value = value ?? '';
    // si usa bootstrap-select:
    if (el.classList.contains('selectpicker')) {
      $(el).selectpicker('val', value ?? '');
    }
    el.dispatchEvent(new Event('change', { bubbles: true }));
  } else {
    // inputs (texto) para aeropuertos en internacional
    el.value = value ?? '';
    el.dispatchEvent(new Event('input', { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
  }
}

// Obtiene referencias de campos clave dentro de un tramo
function getTramoRefs(tramoBox) {
  // Estados/País
  const origenEstadoPais = getField(tramoBox, '.estado-select[data-rol="origen"], .pais-select[data-rol="origen"]');
  const destinoEstadoPais = getField(tramoBox, '.estado-select[data-rol="destino"], .pais-select[data-rol="destino"]');

  // Aeropuertos (pueden ser select o input)
  const origenAeropuerto = getField(tramoBox, '.aeropuerto-select[data-rol="origen"], .aeropuerto-input[data-rol="origen"]');
  const destinoAeropuerto = getField(tramoBox, '.aeropuerto-select[data-rol="destino"], .aeropuerto-input[data-rol="destino"]');

  return {
    origenEstadoPais,
    destinoEstadoPais,
    origenAeropuerto,
    destinoAeropuerto
  };
}

// ---------------------------------------------------------------------
// 2) Cableado para viaje redondo (Tramo 1 → Tramo 2 inverso)
// ---------------------------------------------------------------------
let __detachHandlers = null;

// function wireRoundTripMirroring() {
//   // Limpia cableado previo
//   if (__detachHandlers) {
//     __detachHandlers.forEach(off => { try { off(); } catch {} });
//     __detachHandlers = null;
//   }

//   // if (!isRoundTripEnabled()) return;

//   let tramos = getTramos();

//   // Si sólo hay 1 tramo, intenta crear el segundo automáticamente
//   // if (tramos.length === 1 && typeof agregarTramoVuelo === 'function') {
//   //   agregarTramoVuelo();
//   //   tramos = getTramos();
//   // }

//   if (tramos.length < 2) return; // nada que espejar

//   const tramo1 = tramos[0];
//   const tramo2 = tramos[1];

//   const t1 = getTramoRefs(tramo1);
//   const t2 = getTramoRefs(tramo2);

//   const detach = [];

//   function on(el, evt, fn) {
//     if (!el) return () => {};
//     el.addEventListener(evt, fn);
//     return () => el.removeEventListener(evt, fn);
//   }

//   // Guard para evitar bucles
//   function withGuard(handler) {
//     return (e) => {
//       if (__syncingRoundTrip) return;
//       __syncingRoundTrip = true;
//       try { handler(e); } finally { __syncingRoundTrip = false; }
//     };
//   }

//   // Tramo1 origen -> Tramo2 destino
//   if (t1.origenEstadoPais && t2.destinoEstadoPais) {
//     detach.push(on(t1.origenEstadoPais, 'change', withGuard(() => {
//       setFieldValue(t2.destinoEstadoPais, t1.origenEstadoPais.value);
//     })));
//   }
//   if (t1.origenAeropuerto && t2.destinoAeropuerto) {
//     detach.push(on(t1.origenAeropuerto, 'change', withGuard(() => {
//       setFieldValue(t2.destinoAeropuerto, t1.origenAeropuerto.value);
//     })));
//     detach.push(on(t1.origenAeropuerto, 'input',  withGuard(() => {
//       setFieldValue(t2.destinoAeropuerto, t1.origenAeropuerto.value);
//     })));
//   }

//   // Tramo1 destino -> Tramo2 origen
//   if (t1.destinoEstadoPais && t2.origenEstadoPais) {
//     detach.push(on(t1.destinoEstadoPais, 'change', withGuard(() => {
//       setFieldValue(t2.origenEstadoPais, t1.destinoEstadoPais.value);
//     })));
//   }
//   if (t1.destinoAeropuerto && t2.origenAeropuerto) {
//     detach.push(on(t1.destinoAeropuerto, 'change', withGuard(() => {
//       setFieldValue(t2.origenAeropuerto, t1.destinoAeropuerto.value);
//     })));
//     detach.push(on(t1.destinoAeropuerto, 'input',  withGuard(() => {
//       setFieldValue(t2.origenAeropuerto, t1.destinoAeropuerto.value);
//     })));
//   }

//   __detachHandlers = detach;

//   // Sincroniza una vez con lo ya capturado en Tramo 1 (si existe)
//   __syncingRoundTrip = true;
//   try {
//     if (t1.origenEstadoPais && t2.destinoEstadoPais) setFieldValue(t2.destinoEstadoPais, t1.origenEstadoPais.value);
//     if (t1.origenAeropuerto && t2.destinoAeropuerto) setFieldValue(t2.destinoAeropuerto, t1.origenAeropuerto.value);
//     if (t1.destinoEstadoPais && t2.origenEstadoPais) setFieldValue(t2.origenEstadoPais, t1.destinoEstadoPais.value);
//     if (t1.destinoAeropuerto && t2.origenAeropuerto) setFieldValue(t2.origenAeropuerto, t1.destinoAeropuerto.value);
//   } finally {
//     __syncingRoundTrip = false;
//   }
//     // aplicarClaseReadonlySegundoTramo(true, 'readonly-input'); // o 'reonly'
// }

// ---------------------------------------------------------------------
// 3) Hooks de integración
// ---------------------------------------------------------------------
// Llamar cada que:
// - se agregue un tramo
// - cambie el tipo de vuelo
// - (opcional) cambie el ámbito, si eso rehace inputs/selects
// ---------------------------------------------------------------------

// Si ya tienes esta función, SOLO agrega la última línea:
// const _agregarTramoVuelo_original = (typeof agregarTramoVuelo === 'function') ? agregarTramoVuelo : null;

// window.agregarTramoVuelo = function() {
//   if (_agregarTramoVuelo_original) {
//     _agregarTramoVuelo_original();
//   } else {
//     console.warn('agregarTramoVuelo original no encontrado');
//   }
//   // tras crear el tramo, intenta cablear el espejado
//   // wireRoundTripMirroring();
// };

// Reacciona al cambio del tipo de vuelo
// document.addEventListener('DOMContentLoaded', () => {
//   const tipoVuelo = document.getElementById('tipoVuelo');
//   if (tipoVuelo) {
//     tipoVuelo.addEventListener('change', () => {
//       // Si se desactiva redondo, desmonta listeners
//       if (__detachHandlers) { __detachHandlers.forEach(off => { try{off();}catch{} }); __detachHandlers = null; }
//       // wireRoundTripMirroring();
//     });
//   }

//   // Si ya está seleccionado redondo al cargar, cablear
//   // wireRoundTripMirroring();
// });


// function aplicarClaseReadonlySegundoTramo(enable = true, className = 'readonly-input') {
//   const tramos = getTramos();
//   if (tramos.length < 2) return;

//   const tramo2 = tramos[1];

//   // Añade/quita la clase a selects e inputs del 2º tramo
//   tramo2.querySelectorAll('select.estado-select, select.pais-select, select.aeropuerto-select, input.aeropuerto-input')
//     .forEach(el => {
//       if (enable) {
//         el.classList.add(className);
//       } else {
//         el.classList.remove(className);
//       }
//     });
// }










// Función para mostrar vista previa de imágenes
// function previewImage(input, targetDivClass) {
//   const file = input.files[0];
//   const targetDiv = input.closest('.col-md-3').querySelector(`.${targetDivClass}`);

//   // Limpia cualquier vista previa anterior
//   targetDiv.innerHTML = "";

//   if (file && file.type.startsWith("image/")) {
//     const reader = new FileReader();

//     reader.onload = function(e) {
//       // Crear contenedor de la vista previa
//       const previewWrapper = document.createElement("div");
//       previewWrapper.classList.add("preview-wrapper", "mt-2", "position-relative");

//       // Imagen miniatura con clic para abrir en nueva pestaña
//       const img = document.createElement("img");
//       img.src = e.target.result;
//       img.classList.add("img-thumbnail");
//       img.style.maxHeight = "120px";
//       img.style.cursor = "pointer";
//       img.onclick = () => window.open(img.src, "_blank");

//       // Botón de eliminar
//       const btnRemove = document.createElement("button");
//       btnRemove.innerHTML = "&times;";
//       btnRemove.classList.add("btn", "btn-sm", "btn-danger", "position-absolute", "top-0", "end-0", "m-1", "rounded-circle");
//       btnRemove.style.lineHeight = "1";
//       btnRemove.onclick = function() {
//         input.value = "";           // limpiar input
//         targetDiv.innerHTML = "";   // quitar vista previa
//       };

//       previewWrapper.appendChild(img);
//       previewWrapper.appendChild(btnRemove);
//       targetDiv.appendChild(previewWrapper);
//     };

//     reader.readAsDataURL(file);
//   }
// }

// Función para mostrar vista previa de imágenes
function previewImage(input, targetDivClass) {
  const file = input.files[0];
  const targetDiv = input.closest('.col-md-3').querySelector(`.${targetDivClass}`);

  targetDiv.innerHTML = ""; // limpiar vista previa anterior

  if (file && file.type.startsWith("image/")) {
    const reader = new FileReader();

    reader.onload = function(e) {
      const previewWrapper = document.createElement("div");
      previewWrapper.classList.add("preview-wrapper", "mt-2", "position-relative");

      // Imagen miniatura
      const img = document.createElement("img");
      img.src = e.target.result;
      img.classList.add("img-thumbnail");
      img.style.maxHeight = "120px";
      img.style.cursor = "pointer";

      // 🔥 Abrir imagen en otra pestaña al hacer clic
      img.onclick = () => {
        const newTab = window.open();
        newTab.document.write(`<img src="${img.src}" style="max-width:100%">`);
      };

      // Botón eliminar
      const btnRemove = document.createElement("button");
      btnRemove.innerHTML = "&times;";
      btnRemove.classList.add("btn", "btn-sm", "btn-danger", "position-absolute", "top-0", "end-0", "m-1", "rounded-circle");
      btnRemove.style.lineHeight = "1";
      btnRemove.onclick = function() {
        input.value = "";           // limpiar input
        targetDiv.innerHTML = "";   // quitar vista previa
        
      };

      previewWrapper.appendChild(img);
      previewWrapper.appendChild(btnRemove);
      targetDiv.appendChild(previewWrapper);
    };

    reader.readAsDataURL(file);
  }

}

function inicializarPreviewImagenes(tramoBox) {
  const inputUno = tramoBox.querySelector(".imagenuno");
  const inputDos = tramoBox.querySelector(".imagendos");
  const inputTres = tramoBox.querySelector(".imagentres");

  if (inputUno) inputUno.addEventListener("change", function() {
    previewImage(this, "mostrarImguno");
  });
  if (inputDos) inputDos.addEventListener("change", function() {
    previewImage(this, "mostrarImgdos");
  });
  if (inputTres) inputTres.addEventListener("change", function() {
    previewImage(this, "mostrarImgtres");
  });
}


// Delegación: inicializa listeners después de agregar tramo
function inicializarPreviewImagenes(tramoBox) {
  const inputUno = tramoBox.querySelector(".imagenuno");
  const inputDos = tramoBox.querySelector(".imagendos");
  const inputTres = tramoBox.querySelector(".imagentres");

  if (inputUno) inputUno.addEventListener("change", function() {
    previewImage(this, "mostrarImguno");
  });
  if (inputDos) inputDos.addEventListener("change", function() {
    previewImage(this, "mostrarImgdos");
  });
  if (inputTres) inputTres.addEventListener("change", function() {
    previewImage(this, "mostrarImgtres");
  });
}




let validacionesGenerales = true;


function validarCamposTramoVuelo() {
  const tramoBoxes = document.querySelectorAll('.tramo-box');
  let camposValidos = true;

  tramoBoxes.forEach(box => {
    // Origen y destino (estado o país)
    const estadoOrigenSelect = box.querySelector('.estado-select, .pais-select[data-rol="origen"]');
    const estadoDestinoSelect = box.querySelector('.estado-select, .pais-select[data-rol="destino"]');

    // Aeropuertos (pueden ser select o input)
    const aeropuertoOrigen = box.querySelector('.aeropuerto-select[data-rol="origen"], .aeropuerto-input[data-rol="origen"]');
    const aeropuertoDestino = box.querySelector('.aeropuerto-select[data-rol="destino"], .aeropuerto-input[data-rol="destino"]');

    // Fechas
    const fechaSalida = box.querySelector('.fecha-salida');
    const fechaLlegada = box.querySelector('.fecha-llegada');

  const imgUno = box.querySelector('.imagenuno');

    // Desea hotel?
    const deseaHotelSelect = box.querySelector('.desea-hotel');
    const hotelesSection = box.querySelector('.hoteles-section');

    // Hotel (solo validar si deseaHotel === 'si')
    let hotelValido = true;
    if (deseaHotelSelect.value === 'si') {
      const hotelSelect = box.querySelector('.hotel-select-wrapper select');
      const hotelSelectValue = hotelSelect?.value?.trim();
      const hotelManualInput = box.querySelector('.hotel-nombre-manual');
      const hotelManual = hotelManualInput?.value?.trim();

      if (hotelSelectValue === 'otro') {
        hotelValido = hotelManual !== '';
        if (!hotelValido) hotelManualInput.classList.add('is-invalid');
        else hotelManualInput.classList.remove('is-invalid');
        if (hotelSelect) hotelSelect.classList.remove('is-invalid');
      } else {
        hotelValido = hotelSelectValue !== '';
        if (!hotelValido && hotelSelect) hotelSelect.classList.add('is-invalid');
        else if (hotelSelect) hotelSelect.classList.remove('is-invalid');
        if (hotelManualInput) hotelManualInput.classList.remove('is-invalid');
      }
    } else {
      // Si no desea hotel, limpiamos posibles errores previos
      const hotelSelect = box.querySelector('.hotel-select-wrapper select');
      const hotelManualInput = box.querySelector('.hotel-nombre-manual');
      if (hotelSelect) hotelSelect.classList.remove('is-invalid');
      if (hotelManualInput) hotelManualInput.classList.remove('is-invalid');
    }

    const aeropuertoOrigenValido = aeropuertoOrigen && aeropuertoOrigen.value.trim() !== '';
    const aeropuertoDestinoValido = aeropuertoDestino && aeropuertoDestino.value.trim() !== '';
    const fechaSalidaValida = fechaSalida && fechaSalida.value.trim() !== '';
    const fechaLlegadaValida = fechaLlegada && fechaLlegada.value.trim() !== '';

       const imagenValida = imgUno && imgUno.files && imgUno.files.length > 0; // ✅ validar que haya imagen

    const tramoValido = aeropuertoOrigenValido &&
      aeropuertoDestinoValido && fechaSalidaValida && fechaLlegadaValida && hotelValido &&  imagenValida;;

    // Limpiar clases de error para aeropuertos y fechas
    [aeropuertoOrigen, aeropuertoDestino, fechaSalida, fechaLlegada].forEach(inp => {
      if (!inp) return;
      inp.classList.remove('is-invalid');
    });

    if (!tramoValido) {
      camposValidos = false;
      box.classList.add('border-danger');

      if (!aeropuertoOrigenValido) aeropuertoOrigen.classList.add('is-invalid');
      if (!aeropuertoDestinoValido) aeropuertoDestino.classList.add('is-invalid');
      if (!fechaSalidaValida) fechaSalida.classList.add('is-invalid');
      if (!fechaLlegadaValida) fechaLlegada.classList.add('is-invalid');
            if (!imagenValida) imgUno.classList.add('is-invalid'); // 🔴 marcar borde rojo si no hay imagen
    } else {
      box.classList.remove('border-danger');
    }
  });

  if (!camposValidos) {
    // alert('Por favor completa todos los campos obligatorios en los tramos de vuelo.');
    swal("Atención", "Por favor completa todos los campos obligatorios en los tramos de vuelo.", "error");
    validacionesGenerales = false;
  } else {
    agregarTramoVuelo();
  }

  // return camposValidos;
}


function validarCamposHotel() {
  const tipoHotel = document.querySelector('#tipoHotel');
  if (!tipoHotel.checked) return true; // Si no está seleccionado tipo hotel, no validar

  const hotelBoxes = document.querySelectorAll('.hotel-box');
  let camposValidos = true;

  hotelBoxes.forEach(box => {
    //const estado = box.querySelector('.estado-hotel-select').value.trim();
    const hotelSelect = box.querySelector('.hotel-select-wrapper select');
    const hotelSelectValue = hotelSelect?.value?.trim();
    const hotelManual = box.querySelector('.hotel-nombre-manual').value.trim();
    const checkIn = box.querySelector('.fecha-entrada').value.trim();
    const checkOut = box.querySelector('.fecha-salida').value.trim();

    let hotelValido = false;

    if (hotelSelectValue === 'otro') {
      // Si se eligió "Otro", validar campo manual
      hotelValido = hotelManual !== '';
    } else {
      // Si se eligió un hotel del select
      hotelValido = hotelSelectValue !== '';
    }

    // Validar todos los campos necesarios
    if (!hotelValido || !checkIn || !checkOut) {
      camposValidos = false;
      box.classList.add('border-danger'); // Marca error visual
    } else {
      box.classList.remove('border-danger');
    }
  });

  if (!camposValidos) {
    //alert('Por favor completa todos los campos de hotel requeridos.');
    swal("Atención", "Por favor completa todos los campos de hotel requeridos.", "error");
    validacionesGenerales = false;
  } else {
    agregarHotelSimple();
  }

  // return camposValidos;
}








function agregarHotelSimple() {


  const hotelId = `hotel_${Date.now()}`;

  const html = `
    <div class="border  hotel-box border rounded p-3 mb-3" id="${hotelId}">
      <span class="remove-btn position-absolute top-0 end-0 m-2"
            onclick="this.closest('.hotel-box').remove(); actualizarObjeto()">
        <i class="bi bi-x-circle-fill"></i>
      </span>

      <div class="row g-2">
        <div class="col-md-6">
          <label>Estado destino</label>
          <select class="form-control  estado-hotel-select" data-hotelid="${hotelId}" data-rol="origen_destino" required></select>
        </div>
        <div class="col-md-6">
          <label>Hotel</label>
          <div class="hotel-select-wrapper"></div>
          <div class="otro-hotel-wrapper d-none mt-2">
            <input type="text" class="form-control hotel-nombre-manual" placeholder="Ingresa tres opciones de hotel, separadas por comas" />
          </div>
        </div>
        <div class="col-md-6">
          <label>Check-in</label>
          <input type="datetime-local" class="form-control fecha-entrada" >
        </div>

               <div class="col-md-6">
          <label>Check-out</label>
          <input type="datetime-local" class="form-control fecha-salida" >
        </div>


          <div class="col-md-12">
          <label>Monto asignado por la empresa:</label>
          <input type="text" class="form-control monto-asignado-formateado" readonly>
           <input type="hidden" class="form-control monto-asignado">
        </div>


      </div>

    </div>
  `;


  tramosVuelo.insertAdjacentHTML('beforeend', html);

  setTimeout(() => {
    const box = document.getElementById(hotelId);









    // Utilidad: Date -> "YYYY-MM-DDTHH:MM" para <input type="datetime-local">
function toLocalDatetimeValue(date) {
  const tz = date.getTimezoneOffset();
  const local = new Date(date.getTime() - tz * 60000);
  return local.toISOString().slice(0, 16);
}

(function initHotelFechas(scope) {
  const entrada = scope.querySelector('.fecha-entrada');
  const salida  = scope.querySelector('.fecha-salida');
  if (!entrada || !salida) return;

  // 1) Bloquear fechas pasadas para ambos (desde ahora)
  const nowStr = toLocalDatetimeValue(new Date());
  entrada.min = nowStr;
  salida.min  = nowStr;

  // 2) Cuando cambia la entrada, ajustar el mínimo de salida
  entrada.addEventListener('change', () => {
    // Si la entrada es válida, usarla; si no, usar "ahora"
    const minSalida = entrada.value && entrada.value >= entrada.min ? entrada.value : nowStr;

    // Si quieres que salida sea estrictamente posterior, descomenta +1 min:
    // const d = new Date(minSalida);
    // d.setMinutes(d.getMinutes() + 1);
    // salida.min = toLocalDatetimeValue(d);
    // Si la quieres permitir igual (=), usa:
    salida.min = minSalida;

    // Si la salida quedó antes del nuevo mínimo, limpiarla
    if (salida.value && salida.value < salida.min) {
      salida.value = '';
    }

    // Borrar mensaje de validez previa
    salida.setCustomValidity('');
  });

  // 3) Validación de salida contra su mínimo
  salida.addEventListener('change', () => {
    if (entrada.value && salida.value && salida.value < salida.min) {
      salida.setCustomValidity('El check-out debe ser posterior al check-in.');
    } else {
      salida.setCustomValidity('');
    }
  });
})(box);


















    const estadoSelect = box.querySelector('.estado-hotel-select');
    fntEstados(estadoSelect);
    $(estadoSelect).selectpicker('render');

    estadoSelect.addEventListener('change', () => {
      const estado = estadoSelect.value;
      console.log(estado);
      if (estado) fntHotelesPorEstado(estado, hotelId);
    });
  }, 50);

  //$('.estado-hotel-select').selectpicker('render');


  // Asignar monto al nuevo input
  let inputFormateado = document.querySelector(`#${hotelId} .monto-asignado-formateado`);
  let inputReal = document.querySelector(`#${hotelId} .monto-asignado`);

  // Determina el monto según el rol
  let monto = 0;
  if (userData.rol_id === 1) {
    monto = 900;
  } else if (userData.rol_id === 3) {
    monto = 1400;
  } else if (userData.rol_id === 4) {
    monto = 3000;
  }

  // Asignar valores
  inputFormateado.value = formatter.format(monto); // "$1,000.00"
  inputReal.value = monto.toFixed(2);


  actualizarObjeto();













  
}

// Formatear como moneda (ej. $1,000.00)
const formatter = new Intl.NumberFormat('es-MX', {
  style: 'currency',
  currency: 'MXN',
  minimumFractionDigits: 2
});





// function toggleHotelDisponibles(select, tramoId) {
//   const card = document.getElementById(tramoId);
//   const section = card.querySelector('.hoteles-section');
//   section.classList.toggle('d-none', select.value !== 'si');

//   if (select.value === 'si') {
//     const destinoSelect = card.querySelector('.estado-select[data-rol="destino"]');
//     const destino = destinoSelect?.value;

//     if (destino) {
//       fntHotelesPorEstado(destino, tramoId);
//     }

//     // Si cambia el estado destino después, también vuelve a cargar hoteles
//     destinoSelect?.addEventListener('change', () => {
//       const nuevoEstado = destinoSelect.value;
//       fntHotelesPorEstado(nuevoEstado, tramoId);
//         actualizarObjeto();
//     });
//   }

//   actualizarObjeto();
// }








function toggleHotelDisponibles(select, tramoId) {
  const card = document.getElementById(tramoId);
  const section = card.querySelector('.hoteles-section');
  const ambito = document.getElementById('ambitoViaje')?.value || 'nacional';

  section.classList.toggle('d-none', select.value !== 'si');

  if (select.value === 'si') {
    const destinoSelect = card.querySelector('.estado-select[data-rol="destino"]');
    const destino = destinoSelect?.value;

    if (destino) {
      fntHotelesPorEstado(destino, tramoId);
    }

    // Si cambia el estado destino después, también vuelve a cargar hoteles
    destinoSelect?.addEventListener('change', () => {
      const nuevoEstado = destinoSelect.value;
      fntHotelesPorEstado(nuevoEstado, tramoId);
      actualizarObjeto();
    });

    // 👇 Mostrar input manual solo si es internacional
    const inputManual = card.querySelector('.otro-hotel-wrapper');
    if (ambito === 'internacional') {
      inputManual?.classList.remove('d-none');
    } else {
      inputManual?.classList.add('d-none');
    }
  } else {
    // 👇 Ocultar siempre si no desea hotel
    card.querySelector('.otro-hotel-wrapper')?.classList.add('d-none');
  }

  actualizarObjeto();
}











// Actualiza el objeto con los datos actuales del formulario
function actualizarObjeto() {

  solicitudViaticos.tramos = [];
  solicitudViaticos.hoteles = [];

  // === TRAMOS DE VUELO ===
  const tramos = document.querySelectorAll('.tramo-box');
  const ambito = document.getElementById('ambitoViaje')?.value || 'nacional';
  tramos.forEach(tramo => {
    const getValor = (sel1, sel2) => {
      const el = tramo.querySelector(sel1) || tramo.querySelector(sel2);
      return el ? el.value : '';
    };

    const select = tramo.querySelector('.hotel-nombre-select');
    const selectedValue = select?.value || '';

    solicitudViaticos.tramos.push({
      origen_estado: getValor('.estado-select[data-rol="origen"]', '.pais-select[data-rol="origen"]'),
      origen_aeropuerto: getValor('.aeropuerto-select[data-rol="origen"]', '.aeropuerto-input[data-rol="origen"]'),
      destino_estado: getValor('.estado-select[data-rol="destino"]', '.pais-select[data-rol="destino"]'),
      destino_aeropuerto: getValor('.aeropuerto-select[data-rol="destino"]', '.aeropuerto-input[data-rol="destino"]'),




      salida_estimada: tramo.querySelector('.fecha-salida')?.value || '',
      llegada_estimada: tramo.querySelector('.fecha-llegada')?.value || '',
      desea_hotel: tramo.querySelector('.desea-hotel')?.value === 'si',
      id_hotel: (() => {
        const select = tramo.querySelector('.hotel-nombre-select');
        return select?.value && select.value !== 'otro' ? select.value : null;
      })(),
      // hotel_otro: (() => {
      //   const select = tramo.querySelector('.hotel-nombre-select');
      //   return select?.value === 'otro' ? tramo.querySelector('.hotel-nombre-manual')?.value || '' : '';
      // })(),

      id_hotel: ambito !== 'internacional' && selectedValue !== 'otro' ? selectedValue : null,

      hotel_otro: ambito === 'internacional'
        ? tramo.querySelector('.hotel-nombre-manual')?.value?.trim() || ''
        : (() => {
          const select = tramo.querySelector('.hotel-nombre-select');
          return select?.value === 'otro' ? tramo.querySelector('.hotel-nombre-manual')?.value || '' : '';
        })(),



      hotel_checkin: tramo.querySelector('.hotel-checkin')?.value || '',
      hotel_checkout: tramo.querySelector('.hotel-checkout')?.value || '',
      monto_disponible: tramo.querySelector('.monto-disponible')?.value || '',

        imguno: tramo.querySelector('.imagenuno')?.files[0] || null,
  imgdos: tramo.querySelector('.imagendos')?.files[0] || null,
  imgtres: tramo.querySelector('.imagentres')?.files[0] || null


    });
  });

  console.log('objeto actualizado:', solicitudViaticos);

  // === HOTELES INDEPENDIENTES ===
  const hoteles = document.querySelectorAll('.hotel-box');

  if (hoteles.length === 0) {
    // Si no hay hoteles, no hacer nada
    return;
  }





  hoteles.forEach(hotel => {


    const getVal = selector => hotel.querySelector(selector)?.value.trim() || '';

    const estado_id = getVal('.estado-hotel-select[data-rol="origen_destino"]');
    // console.log();
    const hotelSelect = hotel.querySelector('.hotel-nombre-select');
    const hotelOtroInput = hotel.querySelector('.hotel-nombre-manual');

    solicitudViaticos.hoteles.push({
      estado: estado_id || null,
      id_hotel: hotelSelect?.value && hotelSelect.value !== 'otro' ? hotelSelect.value : null,
      hotel_otro: hotelSelect?.value === 'otro' ? (hotelOtroInput?.value.trim() || '') : '',
      fecha_entrada: hotel.querySelector('.fecha-entrada')?.value || '',
      fecha_salida: hotel.querySelector('.fecha-salida')?.value || '',
      monto_disponible: hotel.querySelector('.monto-asignado')?.value || '',
    });
  });

  console.log('Solicitud actualizada:', solicitudViaticos);
}




// Escuchar cambios en selects y inputs para mantener sincronizado el objeto
document.addEventListener('change', e => {
  if (e.target.classList.contains('estado-select')) {
    const estado = e.target.value;
    const tramoId = e.target.dataset.tramo;
    const rol = e.target.dataset.rol;
    const tramoBox = document.getElementById(tramoId);
    const aeropuertoSel = tramoBox.querySelector(`.aeropuerto-select[data-rol="${rol}"]`);
    fntAeropuertosPorEstado(estado, aeropuertoSel);
  }

  if (e.target.matches('select') || e.target.matches('input')) {
    actualizarObjeto();
  }
});

// Obtener estados desde el servidor
function fntEstados(selectElement) {
  const ajaxUrl = base_url + '/vueloshoteles/getSelectEstados';
  const request = new XMLHttpRequest();
  request.open("GET", ajaxUrl, true);
  request.send();

  request.onreadystatechange = function () {
    if (request.readyState === 4 && request.status === 200) {
      selectElement.innerHTML = request.responseText;
      $(selectElement).selectpicker('refresh');
    }
  };
}

function fntPaises(selectElement) {
  const ajaxUrl = base_url + '/vueloshoteles/getSelectPaises';
  const request = new XMLHttpRequest();
  request.open("GET", ajaxUrl, true);
  request.send();

  request.onreadystatechange = function () {
    if (request.readyState === 4 && request.status === 200) {
      selectElement.innerHTML = request.responseText;
    }
  };
}



function fntAeropuertosPorEstado(estado, selectElement) {
  const url = base_url + '/vueloshoteles/getAeropuertosByEstado/' + encodeURIComponent(estado);
  const xhr = new XMLHttpRequest();

  // ✅ LIMPIA TODAS LAS OPCIONES DEL SELECT — más seguro que innerHTML
  selectElement.options.length = 0;

  // ✅ Agrega opción por defecto
  const defaultOption = document.createElement('option');
  defaultOption.value = '';
  defaultOption.textContent = '-- Selecciona --';
  selectElement.appendChild(defaultOption);


  xhr.open("GET", url, true);
  xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
  xhr.send();

  xhr.onreadystatechange = () => {
    if (xhr.readyState === 4 && xhr.status === 200) {
      const response = xhr.responseText.trim();

      // Validar que la respuesta contenga <option>
      if (response.includes('<option')) {
        // ✅ Crear contenedor temporal para insertar el HTML como elementos reales
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = response;

        // ✅ Agrega cada <option> del backend al select
        Array.from(tempDiv.querySelectorAll('option')).forEach(opt => {
          selectElement.appendChild(opt);
        });
      } else {
        const errorOption = document.createElement('option');
        errorOption.value = '';
        errorOption.textContent = 'No se encontraron aeropuertos';
        selectElement.appendChild(errorOption);
      }

    }
  };
}

function fntHotelesPorEstado(estado, tramoId) {
  const url = base_url + '/vueloshoteles/getHotelesByEstado/' + encodeURIComponent(estado);
  const tramoBox = document.getElementById(tramoId);
  const wrapper = tramoBox.querySelector('.hotel-select-wrapper');
  const otroInput = tramoBox.querySelector('.otro-hotel-wrapper');

  const xhr = new XMLHttpRequest();
  xhr.open("GET", url, true);
  xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
  xhr.send();

  xhr.onreadystatechange = () => {
    if (xhr.readyState === 4 && xhr.status === 200) {
      const response = xhr.responseText.trim();

      let seleccionarOtro = false; // nueva variable para saber si hay que seleccionar "otro"

      let opcionesHoteles = '';
      if (response.includes('<option')) {
        opcionesHoteles = response;
      } else {
        opcionesHoteles = `<option value="">No existen hoteles en este lugar de destino</option>`;
        seleccionarOtro = true; // no hay hoteles, seleccionamos "otro"
      }

      // Agrega "Otro" siempre al final
      let selectHTML = `
        <select class="form-control hotel-nombre-select">
          <option value="">-- Selecciona hotel --</option>
          ${opcionesHoteles}
          <option value="otro" >Otro</option>
        </select>
      `;

      wrapper.innerHTML = selectHTML;
      otroInput.classList.add('d-none');

      const selectHotel = wrapper.querySelector('.hotel-nombre-select');

        // Si no hay hoteles, seleccionar automáticamente "otro"
  if (seleccionarOtro) {
    selectHotel.value = 'otro';
    otroInput.classList.remove('d-none');
  } else {
    otroInput.classList.add('d-none');
  }



      selectHotel.addEventListener('change', () => {
        if (selectHotel.value === 'otro') {
          otroInput.classList.remove('d-none');
        } else {
          otroInput.classList.add('d-none');
        }
        actualizarObjeto();
      });
    }
  };
}




function puedeAgregarTramo() {
  const tramos = document.querySelectorAll('.tramo-box');
  if (tramos.length === 0) return true; // Si no hay tramos aún, deja agregar

  const tramo = tramos[tramos.length - 1]; // Último tramo

  const getVal = sel => tramo.querySelector(sel)?.value.trim() || '';

  const origenLugar = getVal('.estado-select[data-rol="origen"], .pais-select[data-rol="origen"]');
  const origenAeropuerto = getVal('.aeropuerto-select[data-rol="origen"], .aeropuerto-input[data-rol="origen"]');
  const destinoLugar = getVal('.estado-select[data-rol="destino"], .pais-select[data-rol="destino"]');
  const destinoAeropuerto = getVal('.aeropuerto-select[data-rol="destino"], .aeropuerto-input[data-rol="destino"]');
  const salida = getVal('.fecha-salida');
  const llegada = getVal('.fecha-llegada');
  const deseaHotel = getVal('.desea-hotel');
  const hotelNombre = getVal('.hotel-nombre');

  if (!origenLugar || !origenAeropuerto || !destinoLugar || !destinoAeropuerto || !salida || !llegada) {
    swal("Atención", "Por favor, completa todos los campos del tramo actual antes de agregar uno nuevo.", "error");
    return false;
  }

  if (deseaHotel === 'si' && !hotelNombre) {
    swal("Atención", "Indicaste que deseas hospedaje, pero no especificaste el hotel.", "error");
    return false;
  }

  return true;
}



// function validarFormularioSolicitud() {
//   const tramos = document.querySelectorAll('.tramo-box');

//   for (let tramo of tramos) {
//     const getVal = sel => tramo.querySelector(sel)?.value.trim() || '';

//     const origenLugar = getVal('.estado-select[data-rol="origen"], .pais-select[data-rol="origen"]');
//     const origenAeropuerto = getVal('.aeropuerto-select[data-rol="origen"], .aeropuerto-input[data-rol="origen"]');
//     const destinoLugar = getVal('.estado-select[data-rol="destino"], .pais-select[data-rol="destino"]');
//     const destinoAeropuerto = getVal('.aeropuerto-select[data-rol="destino"], .aeropuerto-input[data-rol="destino"]');
//     const salida = getVal('.fecha-salida');
//     const llegada = getVal('.fecha-llegada');
//     const deseaHotel = getVal('.desea-hotel');
//     const hotelNombre = getVal('.hotel-nombre');

//     // Validar campos obligatorios
//     if (!origenLugar || !origenAeropuerto || !destinoLugar || !destinoAeropuerto || !salida || !llegada) {
//     swal("Atención", "Por favor, completa todos los campos del tramo." , "error");
//             return false;
//     }

//     // Si desea hotel, el campo hotel debe estar lleno
//     if (deseaHotel === 'si' && !hotelNombre) {
//     swal("Atención", "Indicaste que deseas hospedaje, pero no especificaste el hotel." , "error");
//             return false;
//     }
//   }

//   // Validar campos generales
//   const nombre = document.getElementById('nombreusuario')?.value.trim();
//   const descripcion = document.getElementById('txtDescripcion')?.value.trim();
//   if (!nombre || !descripcion) {
//     console.warn('Nombre o descripción vacíos');
//     return false;
//   }

//   return true;
// }





// function enviarSolicitudViaticos() {

//   console.log(solicitudViaticos);

//   console.log(validacionesGenerales);
//   tinymce.triggerSave();
//   // Verificar tipo de solicitud
//   const tipoSeleccionado = document.querySelector('input[name="tipo"]:checked');
//   if (!tipoSeleccionado) {
//     swal("Atención", "Por favor, selecciona el tipo de solicitud (vuelo, hotel o ambos).", "error");
//     return;
//   }

//   let intlistCentrosCosto = document.querySelector('#listCentrosCosto').value;
//   let strmotivo = document.querySelector('#motivo').value;
//   const strDescripcion = document.getElementById('txtDescripcion').value.trim();

//   // Validar centro de costo
//   if (intlistCentrosCosto == '0') {
//     swal("Atención", "Selecciona un centro de costo.", "error");
//     return false;
//   }

//   // Validar motivo
//   if (strmotivo == '0') {
//     swal("Atención", "Ingresa el motivo del viaje.", "error");
//     return false;
//   }

//   // Validar descripción
//   if (!strDescripcion) {
//     swal("Atención", "Ingresa la descripción de las actividades a realizar.", "error");
//     return false;
//   }

//   divLoading.style.display = "flex";

//   tinyMCE.triggerSave();

//   // Obtener campos generales
//   const intusuarioid = document.getElementById('usuarioid')?.value.trim();
//   const idjefedirecto = document.getElementById('idjefedirecto')?.value.trim();
//   const idjefedirectosuperior = document.getElementById('idjefedirectosuperior')?.value.trim();
//   const email_jefe_directo = document.getElementById('email_jefe_directo')?.value.trim();
//   const intCentroCosto = document.getElementById('listCentrosCosto')?.value.trim();
//   const strMotivo = document.getElementById('motivo')?.value.trim();
//   const descripcion = document.getElementById('txtDescripcion')?.value.trim();

//   // Armar objeto a enviar
//   const datos = {
//     usuarioid: intusuarioid,
//     idjefedirecto: idjefedirecto,
//     idjefedirectosuperior: idjefedirectosuperior,
//     email_jefe_directo: email_jefe_directo,
//     centrocostoid: intCentroCosto,
//     motivo: strMotivo,
//     descripcion: descripcion,
//     solicitud: solicitudViaticos // Este objeto ya lo tienes actualizado por los eventos del formulario
//   };

//   // Enviar a PHP con AJAX
//   const xhr = new XMLHttpRequest();
//   xhr.open('POST', base_url + '/vueloshoteles/setSolicitudVuelosHotel', true);
//   xhr.setRequestHeader('Content-Type', 'application/json;charset=UTF-8');

//   xhr.onreadystatechange = () => {
//     if (xhr.readyState === 4) {
//       if (xhr.status === 200) {
//         try {
//           const response = JSON.parse(xhr.responseText);
//           if (response.status) {
//             $('#modalVuelohotel').modal("hide");
//             // formViaticoGeneral.reset();
//             swal("Viáticos", response.message, "success");

//             setTimeout(function () {
//               location.reload();
//             }, 2000);

//           } else {
//             alert("⚠️ " + (response.message || "Ocurrió un error al procesar la solicitud."));
//           }
//         } catch (e) {
//           console.error("Error en la respuesta del servidor", e);
//           alert("⚠️ No se pudo interpretar la respuesta del servidor.");
//         }
//       } else {
//         alert("❌ Error en la solicitud al servidor. Código: " + xhr.status);
//       }
//     }
//     divLoading.style.display = "none";
//   };

//   xhr.send(JSON.stringify(datos));
// }


// function enviarSolicitudViaticos() {
//   tinymce.triggerSave();

//   const tipoSeleccionado = document.querySelector('input[name="tipo"]:checked');
//   if (!tipoSeleccionado) {
//     swal("Atención", "Por favor, selecciona el tipo de solicitud (vuelo, hotel o ambos).", "error");
//     return;
//   }

//     const tipo = tipoSeleccionado.value; // "solohotel", "solo vuelo", "ambos"



// // --- Requisitos por tipo/ámbito ---
// const actaInput      = document.getElementById('actaNacimiento');
// const pasaporteInput = document.getElementById('passaporte'); // respeta tu id actual
// const visaInput      = document.getElementById('visa');
// const ambito         = document.getElementById('ambitoViaje')?.value || '';

// /**
//  * Consideramos que “vuelo” aplica si el tipo es tipovuelos, tipoAmbos,
//  * “vuelo”, “ambos”, “solo vuelo”, etc. para ser tolerantes con valores previos.
//  */
// // const tipo = tipoSeleccionado.value;
// const esDeVuelo = ['tipovuelos','tipoAmbos','vuelo','ambos','solo vuelo','solo_vuelo','vuelos','vuelos_hoteles'].includes(
//   (tipo || '').toLowerCase().replace(/\s+/g, '_')
// );

// // Limpia required e invalid visual
// [actaInput, pasaporteInput, visaInput].forEach(el => {
//   if (el) {
//     el.required = false;
//     el.classList.remove('is-invalid');
//   }
// });

// // Validador de PDF por extensión o mime
// const esPDF = (file) => {
//   if (!file) return false;
//   const nameOk = /\.pdf$/i.test(file.name || '');
//   const typeOk = (file.type || '').toLowerCase() === 'application/pdf';
//   // Aceptamos por nombre O por mime (algunos navegadores no ponen type)
//   return nameOk || typeOk;
// };

// // Si la solicitud incluye vuelos, aplican documentos por ámbito
// if (esDeVuelo) {
//   if (ambito === 'internacional') {
//    if (visaInput) visaInput.required = true;
//     if (pasaporteInput) pasaporteInput.required = true;

//   const visaFile = visaInput?.files?.[0];
//     const pasaFile = pasaporteInput?.files?.[0];

//     if (!visaFile || !esPDF(visaFile)) {
//       if (visaInput) visaInput.classList.add('is-invalid');
//       swal("Atención", "Adjunta la Visa en formato PDF (obligatorio para viaje internacional con vuelos).", "error");
//       return;
//     }
//     if (!pasaFile || !esPDF(pasaFile)) {
//       if (pasaporteInput) pasaporteInput.classList.add('is-invalid');
//       swal("Atención", "Adjunta el Pasaporte en formato PDF (obligatorio para viaje internacional con vuelos).", "error");
//       return;
//     }
//   } 
//   // else if (ambito === 'internacional') {
//   //   if (visaInput) visaInput.required = true;

//   //   const visaFile = visaInput?.files?.[0];
//   //   if (!visaFile || !esPDF(visaFile)) {
//   //     if (visaInput) visaInput.classList.add('is-invalid');
//   //     swal("Atención", "Adjunta la Visa en formato PDF (obligatorio para viaje internacional con vuelos).", "error");
//   //     return;
//   //   }
//   // }
// }











//       // ✅ Validación según tipo
//   if (tipo === 'hotel') {
//     const hotelBoxes = document.querySelectorAll('.hotel-box');
//     let hotelValido = false;

//     hotelBoxes.forEach(box => {
//     const estadoHotel = box.querySelector('.hotel-nombre-manual');
//       const fechaEntrada = box.querySelector('.fecha-entrada');
//       const fechaSalida = box.querySelector('.fecha-salida');

//       if (fechaEntrada?.value && fechaSalida?.value &&  estadoHotel?.value) {
//         hotelValido = true;
//       }
//     });


//         let intlistCentrosCosto = document.querySelector('#listCentrosCosto').value;
//   let strmotivo = document.querySelector('#motivo').value;
//   const strDescripcion = document.getElementById('txtDescripcion').value.trim();

//   // Validar centro de costo
//   if (intlistCentrosCosto == '0') {
//     swal("Atención", "Selecciona un centro de costo.", "error");
//     return false;
//   }

//   // Validar motivo
//   if (strmotivo == '0') {
//     swal("Atención", "Ingresa el motivo del viaje.", "error");
//     return false;
//   }

//   // Validar descripción
//   if (!strDescripcion) {
//     swal("Atención", "Ingresa la descripción de las actividades a realizar.", "error");
//     return false;
//   }

//     if (!hotelValido) {
//       swal("Atención", "Debes completar todos los campos del hotel.", "error");
//       return;
//     }

//   } else {
//   const tramoBoxes = document.querySelectorAll('.tramo-box');
//   let todosTramosValidos = true;

//   // Helper: aplica/quita borde rojo también en bootstrap-select
//   function setInvalid(el, invalid) {
//     if (!el) return;
//     el.classList.toggle('is-invalid', invalid);
//     if (el.classList && el.classList.contains('selectpicker')) {
//       const bs = el.closest('.bootstrap-select');
//       const btn = bs?.querySelector('.dropdown-toggle');
//       if (btn) btn.classList.toggle('is-invalid', invalid);
//     }
//   }

//   // Helper: valida una colección de inputs/selects
//   function validarColeccion(nodeList) {
//     nodeList.forEach(input => {
//       const vacio = !input?.value;
//       setInvalid(input, vacio);
//       if (vacio) todosTramosValidos = false;
//     });
//   }

//   tramoBoxes.forEach(box => {
//     // Si tienes dos imágenes por tramo y basta con que una tenga archivo,
//     // dejamos esta lógica que acepta "al menos una".
//     const imagenes = box.querySelectorAll('.imagenuno');
//     if (imagenes.length) {
//       const hayAlguna = Array.from(imagenes).some(img => img?.files?.length);
//       if (!hayAlguna) {
//         imagenes.forEach(img => setInvalid(img, true));
//         todosTramosValidos = false;
//       } else {
//         imagenes.forEach(img => setInvalid(img, false));
//       }
//     }

//     // ✅ Ahora toma TODOS los estados y aeropuertos del tramo (origen y destino)
//     const estados = box.querySelectorAll('.estado-select');
//     // Si en internacional usas inputs de texto para aeropuertos, añade su clase:
//     const aeropuertos = box.querySelectorAll('.aeropuerto-select, .aeropuerto-input');

//     // Si también puedes tener múltipes fechas dentro del tramo, cúbrelas todas:
//     const fechasSalida  = box.querySelectorAll('.fecha-salida');
//     const fechasLlegada = box.querySelectorAll('.fecha-llegada');

//     validarColeccion(estados);
//     validarColeccion(aeropuertos);
//     validarColeccion(fechasSalida);
//     validarColeccion(fechasLlegada);
//   });

//   if (!todosTramosValidos) {
//     swal(
//       "Atención",
//       "Todos los tramos de vuelo deben estar completos (estado(s), aeropuerto(s), fechas e imagen).",
//       "error"
//     );
//     return;
//   }

//   // ...continúa tu flujo cuando todo es válido
// }


//     let intlistCentrosCosto = document.querySelector('#listCentrosCosto').value;
//   let strmotivo = document.querySelector('#motivo').value;
//   const strDescripcion = document.getElementById('txtDescripcion').value.trim();

//   // Validar centro de costo
//   if (intlistCentrosCosto == '0') {
//     swal("Atención", "Selecciona un centro de costo.", "error");
//     return false;
//   }

//   // Validar motivo
//   if (strmotivo == '0') {
//     swal("Atención", "Ingresa el motivo del viaje.", "error");
//     return false;
//   }

//   // Validar descripción
//   if (!strDescripcion) {
//     swal("Atención", "Ingresa la descripción de las actividades a realizar.", "error");
//     return false;
//   }


//   const intusuarioid = document.getElementById('usuarioid')?.value.trim();
//   const idjefedirecto = document.getElementById('idjefedirecto')?.value.trim();
//   const idjefedirectosuperior = document.getElementById('idjefedirectosuperior')?.value.trim();
//   const email_jefe_directo = document.getElementById('email_jefe_directo')?.value.trim();
//   const intCentroCosto = document.getElementById('listCentrosCosto')?.value.trim();
//   const strMotivo = document.getElementById('motivo')?.value.trim();
//   const descripcion = document.getElementById('txtDescripcion')?.value.trim();

//   // Lee el ámbito (nacional / internacional)
// // const ambito = document.getElementById('ambitoViaje')?.value;

// // // Lee inputs de archivos
// // const actaNacimientoInput = document.getElementById('actaNacimiento');
// // const pasaporteInput     = document.getElementById('passaporte'); // o 'pasaporte' si corriges
// // const visaInput          = document.getElementById('visa');

//   // Creamos el FormData
//   const formData = new FormData();

//   formData.append("usuarioid", intusuarioid);
//   formData.append("idjefedirecto", idjefedirecto);
//   formData.append("idjefedirectosuperior", idjefedirectosuperior);
//   formData.append("email_jefe_directo", email_jefe_directo);
//   formData.append("centrocostoid", intCentroCosto);
//   formData.append("motivo", strMotivo);
//   formData.append("descripcion", descripcion);

//   // Agrega archivos según el ámbito seleccionado
// if (ambito == 'internacional') {
//   // if (actaInput?.files?.[0]) {
//   //   formData.append('actaNacimiento', actaInput.files[0]);
//   // }
//     if (visaInput?.files?.[0]) {
//     formData.append('visa', visaInput.files[0]);
//   }
//   if (pasaporteInput?.files?.[0]) {
//     formData.append('pasaporte', pasaporteInput.files[0]); 
//   }
// } 



//   //  Mandamos el objeto de solicitud (SIN archivos) como JSON string
//   const solicitudSinArchivos = JSON.parse(JSON.stringify(solicitudViaticos, (key, value) => {
//     return (value instanceof File) ? undefined : value;
//   }));
//   formData.append("solicitud", JSON.stringify(solicitudSinArchivos));

//   //  Ahora agregamos los archivos manualmente
//   solicitudViaticos.tramos.forEach((t, index) => {
//     if (t.imguno) formData.append(`imguno[${index}]`, t.imguno);
//     if (t.imgdos) formData.append(`imgdos[${index}]`, t.imgdos);
//     if (t.imgtres) formData.append(`imgtres[${index}]`, t.imgtres);
//   });

//   divLoading.style.display = "flex";

//   //  Enviar con AJAX
//   const xhr = new XMLHttpRequest();
//   xhr.open('POST', base_url + '/vueloshoteles/setSolicitudVuelosHotel', true);

//   xhr.onreadystatechange = () => {
//     if (xhr.readyState === 4) {
//       if (xhr.status === 200) {
//         const response = JSON.parse(xhr.responseText);
//         if (response.status) {
//                   divLoading.style.display = "none";
//           $('#modalVuelohotel').modal("hide");
//           swal("Viáticos", response.message, "success");
//           setTimeout(() => location.reload(), 2000);
//         } else {
//                   divLoading.style.display = "none";
//           alert("" + (response.message || "Ocurrió un error al procesar la solicitud."));
//         }
//       } else {
//                 divLoading.style.display = "none";
//         alert(" Error en la solicitud al servidor. Código: " + xhr.status);
//       }
//     }
//   };

//   xhr.send(formData); // 👈 ya no usamos JSON.stringify
// }

function enviarSolicitudViaticos() {
  // Guarda contenido de TinyMCE si existe
  tinymce?.triggerSave?.();

  // ----------------- Helpers de validación -----------------
  const INVALID_VALUES = ['', '0']; // Si "0" es válido, quítalo de este arreglo

  const esVacio = (el) => {
    if (!el) return true;
    if (el.type === 'file') return !(el.files && el.files.length > 0);
    const v = (el.value ?? '').trim();
    return INVALID_VALUES.includes(v);
  };

  const setInvalid = (el, invalid) => {
    if (!el) return;
    el.classList.toggle('is-invalid', invalid);

    // bootstrap-select: pinta/quita el rojo en el botón visible
    const bs = el.closest?.('.bootstrap-select');
    const btn = bs?.querySelector('.dropdown-toggle');
    if (btn) btn.classList.toggle('is-invalid', invalid);

    // Soporte para wrappers de algunos pickers (opcional)
    const pickerWrap = el.closest?.('.picker, .picker__holder, .flatpickr-wrapper');
    if (pickerWrap) pickerWrap.classList.toggle('is-invalid', invalid);
  };

  const validarCampo = (el) => {
    const vacio = esVacio(el);
    setInvalid(el, vacio);
    return !vacio;
  };

  const validarColeccion = (nodeList) => {
    let ok = true;
    nodeList.forEach(el => { if (!validarCampo(el)) ok = false; });
    return ok;
  };

  const validarOrdenFechas = (fs, fl) => {
    if (!fs?.value || !fl?.value) return true;
    const d1 = new Date(fs.value);
    const d2 = new Date(fl.value);
    const bad = isNaN(d1) || isNaN(d2) || d2 < d1;
    setInvalid(fs, bad);
    setInvalid(fl, bad);
    return !bad;
  };

  const esPDF = (file) => {
    if (!file) return false;
    const nameOk = /\.pdf$/i.test(file.name || '');
    const typeOk = (file.type || '').toLowerCase() === 'application/pdf';
    return nameOk || typeOk;
  };

  // ----------------- Lectura de tipo -----------------
  const tipoSeleccionado = document.querySelector('input[name="tipo"]:checked');
  if (!tipoSeleccionado) {
    swal("Atención", "Por favor, selecciona el tipo de solicitud (vuelo, hotel o ambos).", "error");
    return false;
  }
  const tipo = (tipoSeleccionado.value || '').trim();

  // Tolerancia a valores previos: detecta si la solicitud incluye vuelos
  const esDeVuelo = [
    'tipovuelos','tipoAmbos','vuelo','ambos','solo vuelo','solo_vuelo','vuelos','vuelos_hoteles'
  ].includes(tipo.toLowerCase().replace(/\s+/g, '_'));

  // ----------------- Validación general (aplica a todos los tipos) -----------------
  const listCentrosCosto = document.querySelector('#listCentrosCosto');
  const motivo           = document.querySelector('#motivo');
  const txtDescripcion   = document.getElementById('txtDescripcion');

  // if (!validarCampo(listCentrosCosto)) {
  //   swal("Atención", "Selecciona un centro de costo.", "error");
  //   return false;
  // }
  if (!validarCampo(motivo)) {
    swal("Atención", "Ingresa el motivo del viaje.", "error");
    return false;
  }
  if (!txtDescripcion || !txtDescripcion.value.trim()) {
    setInvalid(txtDescripcion, true);
    swal("Atención", "Ingresa la descripción de las actividades a realizar.", "error");
    return false;
  } else {
    setInvalid(txtDescripcion, false);
  }

  // ----------------- Documentos por ámbito (cuando incluye vuelos) -----------------
  const actaInput      = document.getElementById('actaNacimiento'); // (lo dejas sin uso si no es necesario)
  const pasaporteInput = document.getElementById('passaporte');     // respeta tu id actual
  const visaInput      = document.getElementById('visa');
  const ambito         = document.getElementById('ambitoViaje')?.value || '';

  // Limpia "required" e invalid visual antes
  [actaInput, pasaporteInput, visaInput].forEach(el => {
    if (el) {
      el.required = false;
      setInvalid(el, false);
    }
  });

  if (esDeVuelo && ambito === 'internacional') {
    // Requisitos: Pasaporte y Visa en PDF
    if (pasaporteInput) pasaporteInput.required = true;
    if (visaInput)      visaInput.required = true;

    const visaFile = visaInput?.files?.[0];
    const pasaFile = pasaporteInput?.files?.[0];

    if (!visaFile || !esPDF(visaFile)) {
      setInvalid(visaInput, true);
      swal("Atención", "Adjunta la Visa en formato PDF (obligatorio para viaje internacional con vuelos).", "error");
      return false;
    } else {
      setInvalid(visaInput, false);
    }

    if (!pasaFile || !esPDF(pasaFile)) {
      setInvalid(pasaporteInput, true);
      swal("Atención", "Adjunta el Pasaporte en formato PDF (obligatorio para viaje internacional con vuelos).", "error");
      return false;
    } else {
      setInvalid(pasaporteInput, false);
    }
  }

  // ----------------- Validación específica por tipo -----------------
  if (tipo === 'hotel') {
    const hotelBoxes = document.querySelectorAll('.hotel-box');
    if (!hotelBoxes.length) {
      swal("Atención", "Agrega al menos un hotel.", "error");
      return false;
    }

    let todoHotelOK = true;

    hotelBoxes.forEach(box => {
      const estadoHotel  = box.querySelector('.hotel-nombre-manual'); // tu campo de hotel
      const fechaEntrada = box.querySelector('.fecha-entrada');
      const fechaSalida  = box.querySelector('.fecha-salida');

      const okCampos = validarColeccion([estadoHotel, fechaEntrada, fechaSalida]);
      const okOrden  = validarOrdenFechas(fechaEntrada, fechaSalida);

      if (!(okCampos && okOrden)) todoHotelOK = false;
    });

    if (!todoHotelOK) {
      swal("Atención", "Debes completar correctamente los campos del hotel (fechas en orden).", "error");
      return false;
    }

  } else {
    // tipo = "vuelo" o "ambos" (o equivalentes tolerados por esDeVuelo)
    const tramoBoxes = document.querySelectorAll('.tramo-box');
    if (!tramoBoxes.length) {
      swal("Atención", "Agrega al menos un tramo de vuelo.", "error");
      return false;
    }

    let vuelosOK = true;

    tramoBoxes.forEach(box => {
      // Imágenes: si TODAS son obligatorias, valida la colección completa
      const imagenes      = box.querySelectorAll('.imagenuno');

      // const estados       = box.querySelectorAll('.estado-select'); 
      const aeropuertos   = box.querySelectorAll('.aeropuerto-select, .aeropuerto-input'); // select o input texto
      const fechasSalida  = box.querySelectorAll('.fecha-salida');
      const fechasLlegada = box.querySelectorAll('.fecha-llegada');

      const okImgs  = validarColeccion(imagenes);
      // const okEst   = validarColeccion(estados);
      const okAer   = validarColeccion(aeropuertos);
      const okFS    = validarColeccion(fechasSalida);
      const okFL    = validarColeccion(fechasLlegada);

      // Valida orden de fechas por pares (si existen)
      let okOrdenFechas = true;
      const n = Math.max(fechasSalida.length, fechasLlegada.length);
      for (let i = 0; i < n; i++) {
        const fs = fechasSalida[i];
        const fl = fechasLlegada[i];
        if (!validarOrdenFechas(fs, fl)) okOrdenFechas = false;
      }

      if (!(okImgs && okAer && okFS && okFL && okOrdenFechas)) vuelosOK = false;
    });

    if (!vuelosOK) {
      swal("Atención", "Completa correctamente cada tramo (estados, aeropuertos, fechas en orden e imagen).", "error");
      return false;
    }
  }

  // ----------------- Si todo está OK, arma y envía la solicitud -----------------
  const intusuarioid           = document.getElementById('usuarioid')?.value.trim();
  const idjefedirecto          = document.getElementById('idjefedirecto')?.value.trim();
  const idjefedirectosuperior  = document.getElementById('idjefedirectosuperior')?.value.trim();
  const email_jefe_directo     = document.getElementById('email_jefe_directo')?.value.trim();
  // const intCentroCosto         = document.getElementById('listCentrosCosto')?.value.trim();
    const cc_area     = document.getElementById('id_ccarea')?.value.trim();
      const cc_direccion     = document.getElementById('id_ccdireccion')?.value.trim();
  const strMotivo              = document.getElementById('motivo')?.value.trim();
  const descripcion            = document.getElementById('txtDescripcion')?.value.trim();

  const formData = new FormData();
  formData.append("usuarioid", intusuarioid);
  formData.append("idjefedirecto", idjefedirecto);
  formData.append("idjefedirectosuperior", idjefedirectosuperior);
  formData.append("email_jefe_directo", email_jefe_directo);
  // formData.append("centrocostoid", intCentroCosto);
   formData.append("idcc_area_inicial", cc_area);
    // formData.append("cc_direccion", cc_direccion);
  formData.append("motivo", strMotivo);
  formData.append("descripcion", descripcion);

  // Archivos por ámbito
  if (ambito === 'internacional') {
    if (visaInput?.files?.[0])       formData.append('visa',       visaInput.files[0]);
    if (pasaporteInput?.files?.[0])  formData.append('pasaporte',  pasaporteInput.files[0]);
    // if (actaInput?.files?.[0])    formData.append('actaNacimiento', actaInput.files[0]); // si decides usarlo
  }

  // Serializa solicitud sin archivos
  const solicitudSinArchivos = JSON.parse(JSON.stringify(solicitudViaticos, (key, value) => {
    return (value instanceof File) ? undefined : value;
  }));
  formData.append("solicitud", JSON.stringify(solicitudSinArchivos));

  // Agrega archivos de tramos
  solicitudViaticos.tramos.forEach((t, index) => {
    if (t.imguno)  formData.append(`imguno[${index}]`,  t.imguno);
    if (t.imgdos)  formData.append(`imgdos[${index}]`,  t.imgdos);
    if (t.imgtres) formData.append(`imgtres[${index}]`, t.imgtres);
  });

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

    requestAnimationFrame(() => {

  // Envío AJAX
  divLoading.style.display = "flex";

  const xhr = new XMLHttpRequest();
  xhr.open('POST', base_url + '/vueloshoteles/setSolicitudVuelosHotel', true);

  xhr.onreadystatechange = () => {
    if (xhr.readyState === 4) {
      divLoading.style.display = "none";
      if (xhr.status === 200) {
        const response = JSON.parse(xhr.responseText);
        if (response.status) {
          $('#modalVuelohotel').modal("hide");
          swal("Viáticos", response.message, "success");
          setTimeout(() => location.reload(), 2000);
        } else {
          alert("" + (response.message || "Ocurrió un error al procesar la solicitud."));
        }
      } else {
        alert(" Error en la solicitud al servidor. Código: " + xhr.status);
      }
    }
  };

   

  xhr.send(formData);
  return true;

          });

          });

  return false;
}






////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////// SE APLICAN VALIDACIONES DE CAPTURA /////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////
////////////////////////////////////////////////////////////////////////////////////////////////////
function validarFormularioSolicitud() {

  // Validar tipo de solicitud (radio)
  const tipoSeleccionado = document.querySelector('input[name="tipo"]:checked');
  if (!tipoSeleccionado) {
    swal("Atención", "Por favor, selecciona el tipo de solicitud (vuelo, hotel o ambos).", "error");
    return false;
  }

  // Validar ámbito del viaje
  const ambito = ambitoViaje.value;
  if (!ambito) {
    swal("Atención", "Por favor, selecciona el ámbito del viaje (nacional o internacional).", "error");
    return false;
  }

  // Si aplica vuelo, validar tipo de vuelo
  if (solicitudViaticos.tipo_solicitud === "vuelo" || solicitudViaticos.tipo_solicitud === "ambos") {
    if (!tipoVuelo.value) {
      swal("Atención", "Por favor, selecciona el tipo de vuelo (redondo o tramos).", "error");
      return false;
    }
  }


  // Validar tramos si aplica vuelo
  if (solicitudViaticos.tipo_solicitud === "vuelo" || solicitudViaticos.tipo_solicitud === "ambos") {
    const tramos = document.querySelectorAll('.tramo-box');
    if (tramos.length === 0) {
      swal("Atención", "La solicitud debe incluir al menos un tramo de viaje.", "error");
      return false;
    }

    for (let tramo of tramos) {
      const getVal = sel => tramo.querySelector(sel)?.value.trim() || '';

      const origenLugar = getVal('.estado-select[data-rol="origen"], .pais-select[data-rol="origen"]');
      const origenAeropuerto = getVal('.aeropuerto-select[data-rol="origen"], .aeropuerto-input[data-rol="origen"]');
      const destinoLugar = getVal('.estado-select[data-rol="destino"], .pais-select[data-rol="destino"]');
      const destinoAeropuerto = getVal('.aeropuerto-select[data-rol="destino"], .aeropuerto-input[data-rol="destino"]');
      const salida = getVal('.fecha-salida');
      const llegada = getVal('.fecha-llegada');
      const deseaHotel = getVal('.desea-hotel');
      const hotelNombre = getVal('.hotel-nombre');

      if (!origenLugar || !origenAeropuerto || !destinoLugar || !destinoAeropuerto || !salida || !llegada) {
        swal("Atención", "Por favor, asegúrate de completar todos los campos obligatorios en cada tramo del itinerario.", "error");
        return false;
      }

      if (deseaHotel === 'si' && !hotelNombre) {

        swal("Atención", "Has seleccionado hospedaje, pero no proporcionaste el nombre del hotel.", "error");
        return false;
      }
    }
  }

  return true;
}

function validarSoloHotel() {
  const hoteles = document.querySelectorAll('.hotel-box');
  if (hoteles.length === 0) {
    swal("Atención", "Debes agregar al menos un hotel a la solicitud.", "error");
    return false;
  }

  for (let hotel of hoteles) {
    const estado = hotel.querySelector('.estado-hotel-select')?.value;
    const fechaEntrada = hotel.querySelector('.fecha-entrada')?.value || '';
    const fechaSalida = hotel.querySelector('.fecha-salida')?.value || '';
    const hotelSelect = hotel.querySelector('.hotel-nombre-select');
    const hotelOtro = hotel.querySelector('.hotel-nombre-manual');

    // Validación de hotel seleccionado
    const hotelValido =
      hotelSelect &&
      hotelSelect.value !== '' &&
      (hotelSelect.value !== 'otro' || (hotelOtro && hotelOtro.value.trim() !== ''));

    // Validar estado y fechas
    if (!estado || estado === "0" || !fechaEntrada || !fechaSalida) {
      swal("Atención", "Completa estado, fecha de entrada y fecha de salida para cada hotel.", "error");
      return false;
    }

    // Validar hotel
    if (!hotelValido) {
      swal("Atención", "Selecciona un hotel válido o escribe uno si seleccionaste 'Otro'.", "error");
      return false;
    }

    // Validar orden de fechas
    const entradaDate = new Date(fechaEntrada);
    const salidaDate = new Date(fechaSalida);

    if (salidaDate < entradaDate) {
      swal("Atención", "La fecha de salida no puede ser anterior a la de entrada.", "error");
      return false;
    }
  }

  return true;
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
        $('#listCentrosCosto').selectpicker('destroy'); // <-- destruye la instancia previa
        $('#listCentrosCosto').html(request.responseText); // actualiza las opciones
        $('#listCentrosCosto').selectpicker('render'); // vuelve a iniciar el plugin


      }
    }
  }
}

tinymce.init({
  selector: '#txtDescripcion',
  width: "100%",
  height: 518,
  statubar: true,
  plugins: [
    "advlist autolink link image lists charmap print preview hr anchor pagebreak",
    "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
    "save table contextmenu directionality emoticons template paste textcolor"
  ],
  toolbar: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons",
});


document.getElementById('ambitoViaje').addEventListener('change', function() {
    // const nacional = document.getElementById('seccionDocumentosNacional');
    const internacional = document.getElementById('seccionDocumentosInternacional');

    if (this.value === 'internacional') {
      // nacional.classList.remove('d-none');
      internacional.classList.remove('d-none');
    } else if (this.value === 'nacional') {
      internacional.classList.add('d-none');
      // nacional.classList.add('d-none');
    } else{
       internacional.classList.add('d-none');
    }
  });



//   function finalizarSolicitud(idviatico) { 
//     // Crear el objeto FormData
//     const formData = new FormData();
//     formData.append('idviatico', idviatico);
//     let ajaxUrl = base_url + '/vueloshoteles/finalizarSolicitud';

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









