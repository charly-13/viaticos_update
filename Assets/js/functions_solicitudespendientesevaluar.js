let tablesolicitudespendientes;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
document.addEventListener('DOMContentLoaded', function () {

tablesolicitudespendientes = $('#tablesolicitudespendientes').dataTable({
        "aProcessing": true, 
        "aServerSide": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        },
        "ajax": { 
            "url": " " + base_url + "/solicitudespendientesevaluar/getSolicitudesPendientesEvaluar",
            "dataSrc": ""
        },
        "columns": [
            { "data": "codigo_solicitud" },
            { "data": "nombreusuario" },
            { "data": "fecha_salida" },
            { "data": "fecha_regreso" },
            // { "data": "nombre_centro" },
                              { 
          "data": "total",
          "render": function(data, type, row) {
              return formatNumberCurrency(data);
          }
        },
            { "data": "fecha_regreso" },
            { "data": "fecha_regreso" },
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
                "titleAttr": "Esportar a Excel",
                "className": "btn btn-success"
            }, {
                "extend": "pdfHtml5",
                "text": "<i class='fas fa-file-pdf'></i> PDF",
                "titleAttr": "Esportar a PDF",
                "className": "btn btn-danger"
            }, {
                "extend": "csvHtml5",
                "text": "<i class='fas fa-file-csv'></i> CSV",
                "titleAttr": "Esportar a CSV",
                "className": "btn btn-info"
            }
        ],
        "resonsieve": "true",
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[0, "desc"]]
    });


}, false);


// 👉 Función para dar formato bonito en MXN
function formatNumberCurrency(value) {
    let cleaned = (typeof value === 'string') ? value.replace(/[^0-9.]/g, '') : value;
    let number = parseFloat(cleaned);
    if (isNaN(number)) return '';
    return number.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
}


// function enviarCorreoComprobantes(idviatico, correosolicitante){
//         $('#modalsolicitarComprobantes').modal('show');

//             // Asignar valores a los inputs
//     document.getElementById('idviatico').value = idviatico;
//     document.getElementById('emailSolicitante').value = correosolicitante;
// }


// document.getElementById("form-comprobantes").addEventListener("submit", function (e) {
//   e.preventDefault();

//     const texto = document.getElementById("txtTexto").value.trim();

//   if (texto === "") {
//     swal({
//       title: "Campo requerido",
//       text: "Ingresa un comentario sobre la solicitud.",
//       type: "warning"
//     });
//     return; // Evita que continúe el envío
//   }

//   const formData = new FormData(this);
// //   formData.append("accion", "devolucion");

//   let ajaxUrl = base_url + '/solicitudespendientesevaluar/solicitudComprobantes';

//   // Mostrar loading falso con swal clásico
//   divLoading.style.display = "flex";

//   fetch(ajaxUrl, {
//     method: "POST",
//     body: formData
//   })
//     .then(res => res.json())
//     .then(data => {
//       $('#modalsolicitarComprobantes').modal("hide");
//       divLoading.style.display = "none";

//       swal({
//         title: "Conciliación",
//         text: data.msg,
//         type: "success"
//       }, function () {
//         location.reload();
//       });

//     })
//     .catch(err => {
//       divLoading.style.display = "none";
//       console.error(err);
//     });
// });
