let tablesolicitudesvg;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
document.addEventListener('DOMContentLoaded', function () {

tablesolicitudesvg = $('#tablesolicitudesvg').dataTable({
        "aProcessing": true, 
        "aServerSide": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        },
        "ajax": { 
            "url": " " + base_url + "/solicitudesvg/getsolicitudesgenerales",
            "dataSrc": ""
        },
        "columns": [
            { "data": "codigo_solicitud" },
            { "data": "correo" },
            { "data": "fechacreacion" },
            // { "data": "nombre_centro" },
                              { 
          "data": "total",
          "render": function(data, type, row) {
              return formatNumberCurrency(data);
          }
        },
     { 
        "data": "options", 
        "width": "260px" // Aumentado para que quepan los botones
    }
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


// 👉 Función para dar formato bonito en MXN
function formatNumberCurrency(value) {
    let cleaned = (typeof value === 'string') ? value.replace(/[^0-9.]/g, '') : value;
    let number = parseFloat(cleaned);
    if (isNaN(number)) return '';
    return number.toLocaleString('es-MX', { style: 'currency', currency: 'MXN' });
}



