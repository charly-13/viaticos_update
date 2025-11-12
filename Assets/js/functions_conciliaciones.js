let tableCategorias;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
document.addEventListener('DOMContentLoaded', function () {


  fntUsuarios();



  //filtro 
  let formConciliacion = document.querySelector("#formConciliacion");
  formConciliacion.onsubmit = function (e) {
    e.preventDefault();
    let strUsuario = document.querySelector('#listUsuarios').value;
    let strDesde = document.querySelector('#desde').value;
    let strHasta = document.querySelector('#hasta').value;
    let intEstado = document.querySelector('#estado').value;
    // if(strNombre == '' || strDescripcion == '' || intStatus == '')
    // {
    //     swal("Atención", "Todos los campos son obligatorios." , "error");
    //     return false;
    // }
    divLoading.style.display = "flex";
    let request = (window.XMLHttpRequest) ? new XMLHttpRequest() : new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/conciliaciones/getConciliaciones';
    let formData = new FormData(formConciliacion);
    request.open("POST", ajaxUrl, true);
    request.send(formData);
    request.onreadystatechange = function () {
      if (request.readyState == 4 && request.status == 200) {

        let objData = JSON.parse(request.responseText);
        

        // Limpiar tabla
        // document.getElementById("tablaConciliaciones").innerHTML = "";

        const tabla = document.getElementById("tablaConciliaciones");
        tabla.innerHTML = ''; // Limpiar antes

//         if (objData.viaticos_generales.length === 0) {
//   tabla.innerHTML = `
//     <tr>
//       <td colspan="9" class="text-center text-muted py-4">
//         <i class="fa fa-info-circle me-2"></i> No se han registrado registros sobre esta búsqueda.
//       </td>
//     </tr>
//   `;
//   return; // Salir si no hay datos
// }

        // Mostrar viáticos generales
        objData.viaticos_generales.forEach(item => {
          const total = parseFloat(item.total) || 0;
          const comprobado = parseFloat(item.total_comprobado) || 0;
          const diferenciaTotal = (total - comprobado);

          let estatus = '';
          let color = '';
          let tipoConciliacion = '';

          if (comprobado < total) {
            estatus = 'A FAVOR';
            color = 'text-success'; // Verde 
            tipoConciliacion = 'Devolución - ';
          } else if (comprobado > total) {
            estatus = 'EN CONTRA';
            color = 'text-danger'; // Rojo
            tipoConciliacion = 'Reembolso - ';
          } else {
            estatus = 'IGUALADOS';
            color = 'text-secondary'; // Gris
            tipoConciliacion = 'Conciliado - ';
          }

          let botonVerComprobante = ''; // Inicializar vacío
          let comprobante = false;

if (item.docruta_conciliacion && item.docruta_conciliacion.trim() !== '') {
  if (item.tipo_conciliacion == '2') {
    // Ruta para tipo 2: reembolsos
    botonVerComprobante = `
      <a href="https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_reembolsos/${item.docruta_conciliacion}" 
         target="_blank" class="btn btn-sm btn-danger" title="Ver Comprobante">
        <i class="fa fa-file-pdf"></i> Ver Comprobante
      </a>`;
      comprobante=true;
  } else if (item.tipo_conciliacion == '3') {
    // Ruta para tipo 3: devoluciones
    botonVerComprobante = `
      <a href="https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_devoluciones/${item.docruta_conciliacion}" 
         target="_blank" class="btn btn-sm btn-danger" title="Ver Comprobante">
        <i class="fa fa-file-pdf"></i> Ver Comprobante
      </a>`;
      comprobante=true;
  }
}

          let tituloConciliacion = '';

          if (item.total_conciliacion != '0.00') {
            tituloConciliacion = tipoConciliacion;
          }

          let estatusConciliacion = '';

          if (item.conciliacion == 'Conciliado') {
            estatusConciliacion = `<span class="badge bg-success">Conciliado</span>`;
          } else {
            estatusConciliacion = `<span class="badge bg-warning">Pendiente</span>`;
          }


          let botonGestion = '';
        

          if (item.conciliacion === 'Conciliado') {
            botonGestion = `
    <button class="btn btn-sm btn-secondary" title="Ya conciliado" disabled>
      <i class="fa fa-check-circle"></i>
    </button>`;
          } else {
            botonGestion = `
    <button class="btn btn-sm btn-primary" title="Gestionar" onclick="gestionarConciliacion('${item.idviatico}','${estatus}','${diferenciaTotal}','${item.email_corporativo}',${comprobante})">
      <i class="fa fa-tasks"></i>
    </button>`;
          }




          tabla.innerHTML += `
        <tr>
          <td><a href="https://viaticos.ldrhumanresources.com/viaticos/viaticosgenerales/solicitud/${item.idviatico}" style="color: #007bff; text-decoration: underline;" target="_blank">
      ${item.codigo_solicitud}
    </a></td>
          <td>${item.email_corporativo}</td>
          
           <td>${formatNumberCurrency(item.total)}</td>
          <td>${formatNumberCurrency(item.total_comprobado)}</td>
          <td>${formatNumberCurrency(diferenciaTotal)}</td>
          <td><span class="${color} fw-bold">${estatus}</span></td>
          <td>${tituloConciliacion} ${formatNumberCurrency(item.total_conciliacion)}</td>
            <td>${estatusConciliacion}</td>
          
           <td>
${botonGestion} ${botonVerComprobante}
    </td>
        </tr>`;
        })


        const tablaVuelos = document.getElementById("tablaConciliacionesVuelos");
        tablaVuelos.innerHTML = ''; // Limpiar antes

        let totalGeneral = 0.00;
  
        objData.viaticos_vuelos.forEach(itemVH => {

            const totalHoteles = parseFloat(itemVH.total_comprobado_hoteles) || 0;
            const totalVuelos = parseFloat(itemVH.total_comprobado_vuelos) || 0;
          

            let estatusConciliacionvvh = '';

          if (itemVH.conciliacion == 'Conciliado') {
            estatusConciliacionvvh = `<span class="badge bg-success">Conciliado</span>`;
          } else {
            estatusConciliacionvvh = `<span class="badge bg-warning">Pendiente</span>`;
          }


          
          let botonGestionVuelos = '';
        

          if (itemVH.conciliacion === 'Conciliado') {
            botonGestionVuelos = `
    <button class="btn btn-sm btn-secondary" title="Ya conciliado" disabled>
      <i class="fa fa-check-circle"></i>
    </button>`;
          } else {
            botonGestionVuelos = `
  <button class="btn btn-sm btn-primary" title="Gestionar" onclick="gestionarConciliacionVuelos('${itemVH.idviatico}')">
      <i class="fa fa-tasks"></i>
    </button>`;
          }



          tablaVuelos.innerHTML += `
        <tr>
          <td><a href="https://viaticos.ldrhumanresources.com/viaticos/vueloshoteles/solicitud/${itemVH.idviatico}" style="color: #007bff; text-decoration: underline;" target="_blank">
      ${itemVH.codigo_solicitud}
    </a></td>
          <td>${itemVH.correo}</td>
          <td>${itemVH.tipo_solicitud}</td>
          <td>${formatNumberCurrency(itemVH.total_comprobado_hoteles)}</td>
          <td>${formatNumberCurrency(itemVH.total_comprobado_vuelos)}</td>
          <td>${formatNumberCurrency(totalHoteles + totalVuelos)}</td>
          <td>${estatusConciliacionvvh}</td>
          <td>
              ${botonGestionVuelos}
          </td>
        </tr>`;
        });

      }
      divLoading.style.display = "none";
      return false;
    }
  }

}, false);

function gestionarConciliacion(idviatico, estatus, diferencia, email, comprobante) {
  document.querySelector('#titleModal').innerHTML = "GESTIÓN DE CONCIILIACIÓN";

  // Asignar valores a inputs
  document.getElementById('idviatico').value = idviatico;
  document.getElementById('idviaticorembolso').value = idviatico;
    document.getElementById('idviaticoDevolucion').value = idviatico;
  document.getElementById('montoReembolso').value = formatNumberCurrency(diferencia);
  document.getElementById('montoDevolucion').value = formatNumberCurrency(diferencia);
  document.getElementById('emailSolicitante').value = email;
  document.getElementById('emailReembolso').value = email;
  document.getElementById('montoDevolucionCrudo').value = obtenerValorCrudoLimpio(diferencia);
  document.getElementById('montoDevolucionCrudoReembolso').value = obtenerValorCrudoLimpio(diferencia);
  $('#modalGestionConciliacion').modal('show');

    // Si hay comprobante, forzar mostrar formulario de conciliación
  if (comprobante === true) {
    toggleForms('conciliar');
    return; // Salir aquí para no ejecutar el switch
  }

    // Determinar qué formulario mostrar según el estatus
  switch (estatus) {
    case 'A FAVOR':
      toggleForms('devolucion');
      break;
    case 'EN CONTRA':
      toggleForms('reembolso');
      break;
    case 'IGUALADOS':
      toggleForms('conciliar');
      break;
    default:
      toggleForms('conciliar'); // Fallback por si acaso
      break;
  }
}

// Muestra solo el formulario seleccionado
function toggleForms(opcion) {
  // Mostrar/ocultar formularios
  document.getElementById("form-reembolso").style.display = (opcion === 'reembolso') ? 'block' : 'none';
  document.getElementById("form-devolucion").style.display = (opcion === 'devolucion') ? 'block' : 'none';
  document.getElementById("form-conciliar").style.display = (opcion === 'conciliar') ? 'block' : 'none';

  // Quitar clase activa de todos los cards
  document.getElementById("card-reembolso").classList.remove("active-option");
  document.getElementById("card-devolucion").classList.remove("active-option");
  document.getElementById("card-conciliar").classList.remove("active-option");

  // Activar visualmente el card correspondiente
  if (opcion === 'reembolso') {
    document.getElementById("card-reembolso").classList.add("active-option");
    document.getElementById("devolver").checked = true;
  } else if (opcion === 'devolucion') {
    document.getElementById("card-devolucion").classList.add("active-option");
    document.getElementById("solicitar").checked = true;
  } else if (opcion === 'conciliar') {
    document.getElementById("card-conciliar").classList.add("active-option");
    document.getElementById("conciliar").checked = true;
  }
}



document.getElementById("form-reembolso").addEventListener("submit", function (e) {
  e.preventDefault();

  const formData = new FormData(this);
  formData.append("accion", "reembolso");

    // ✅ Validar que se haya adjuntado un comprobante
  const fileInput = this.querySelector('input[name="comprobante"]');
  const file = fileInput?.files[0];

  if (!file) {
    swal("Advertencia", "Por favor adjunta un comprobante (PDF o imagen).", "warning");
    return;
  }

  let ajaxUrl = base_url + '/conciliaciones/gestionReembolso';

  // Mostrar loading falso con swal clásico
  divLoading.style.display = "flex";

  fetch(ajaxUrl, {
    method: "POST",
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      $('#modalGestionConciliacion').modal("hide");
      divLoading.style.display = "none";

      swal({
        title: "Conciliación",
        text: data.msg,
        type: "success"
      }, function () {
        // location.reload();
        gestionarConciliacion(data.idviatico, 'IGUALADOS', data.diferencia, data.email, false);
      });

    })
    .catch(err => {
      divLoading.style.display = "none";
      console.error(err);
    });
});


document.getElementById("form-devolucion").addEventListener("submit", function (e) {
  e.preventDefault();

    const texto = document.getElementById("txtTexto").value.trim();

  if (texto === "") {
    swal({
      title: "Campo requerido",
      text: "Ingresa un comentario para solicitar la devolución (se enviará por correo).",
      type: "warning"
    });
    return; // Evita que continúe el envío
  }

  const formData = new FormData(this);
  formData.append("accion", "devolucion");

  let ajaxUrl = base_url + '/conciliaciones/gestionDevolucion';

  // Mostrar loading falso con swal clásico
  divLoading.style.display = "flex";

  fetch(ajaxUrl, {
    method: "POST",
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      $('#modalGestionConciliacion').modal("hide");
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


// FORM CONCILIAR
document.getElementById("form-conciliar").addEventListener("submit", function (e) {
  e.preventDefault();
  const formData = new FormData(this);
  formData.append("accion", "conciliar");
  
  let ajaxUrl = base_url + '/conciliaciones/gestionConciliar';
  divLoading.style.display = "flex";
  fetch(ajaxUrl, {
    method: "POST",
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      $('#modalGestionConciliacion').modal("hide");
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



function fntUsuarios() {
  if (document.querySelector('#listUsuarios')) {
    let ajaxUrl = base_url + '/conciliaciones/getSelectUsuarios';
    let request = (window.XMLHttpRequest) ?
      new XMLHttpRequest() :
      new ActiveXObject('Microsoft.XMLHTTP');
    request.open("GET", ajaxUrl, true);
    request.send();
    request.onreadystatechange = function () {
      if (request.readyState == 4 && request.status == 200) {
        document.querySelector('#listUsuarios').innerHTML = request.responseText;
        $('#listUsuarios').selectpicker('refresh'); // Mejor que 'render'
      }
    }
  }
}


function formatNumberCurrency(value) {
  let cleaned = (typeof value === 'string') ? value.replace(/[^0-9.]/g, '') : value;
  let number = parseFloat(cleaned);
  if (isNaN(number)) return '';
  return number.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
}

function obtenerValorCrudoLimpio(valor) {
  let numero = Math.abs(parseFloat(valor)); // Elimina el signo negativo
  if (isNaN(numero)) return "0.00";

  return numero.toFixed(2); // Deja solo dos decimales
}



function gestionarConciliacionVuelos(idviatico) {
  document.querySelector('#titleModal').innerHTML = "GESTIÓN DE CONCIILIACIÓN";
  // Asignar valores a inputs
  document.getElementById('idviaticovuelo').value = idviatico;
  $('#modalGestionConciliacionVuelos').modal('show');
}



// FORM CONCILIAR VUELOS
document.getElementById("form-conciliar-vuelos").addEventListener("submit", function (e) {
  e.preventDefault();
  const formData = new FormData(this);
  let ajaxUrl = base_url + '/conciliaciones/gestionConciliarVuelos';
  divLoading.style.display = "flex";
  fetch(ajaxUrl, {
    method: "POST",
    body: formData
  })
    .then(res => res.json())
    .then(data => {
      $('#modalGestionConciliacionVuelos').modal("hide");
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