let tableInventario;
let rowTable = "";
let divLoading = document.querySelector("#divLoading");
document.addEventListener('DOMContentLoaded', function () {

    tableInventario = $('#tableInventario').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.20/i18n/Spanish.json"
        },
        "ajax": {
            "url": " " + base_url + "/inventarioposventa/getInventario",
            "dataSrc": ""
        },
        "columns": [
            { "data": "unidad" },
            { "data": "descripcion" },
                  { "data": "proveedor" },
            { "data": "nombre_completo" },
                { 
        "data": "fecha_asignacion",
        "render": function(data, type, row) {
            return formatFechaCDMX(data);
        }
    },
    { "data": "tipo" },
    { "data": "cliente_proyecto" },
        ],
        'dom': 'lBfrtip',
        'buttons': [
            {
                "extend": "copyHtml5",
                "text": "<i class='far fa-copy'></i> Copiar",
                "titleAttr": "Copiar",
                "className": "btn btn-secondary"
            },
             {
                "extend": "excelHtml5",
                "text": "<i class='fas fa-file-excel'></i> Excel",
                "titleAttr": "Exportar a Excel",
                "className": "btn btn-success"
            }
            //{
            //     "extend": "pdfHtml5",
            //     "text": "<i class='fas fa-file-pdf'></i> PDF",
            //     "titleAttr": "Exportar a PDF",
            //     "className": "btn btn-danger"
            // }, 
            // {
            //     "extend": "csvHtml5",
            //     "text": "<i class='fas fa-file-csv'></i> CSV",
            //     "titleAttr": "Exportar a CSV",
            //     "className": "btn btn-info"
            // }
        ],
        "resonsieve": "true",
        "bDestroy": true,
        "iDisplayLength": 20,
        "order": [[0, "desc"]]
    });
 

}, false);


function formatFechaCDMX(fechaStr) {
    if (!fechaStr) return "";
    // Crear objeto fecha UTC
    const fecha = new Date(fechaStr + " UTC");
    // Convertir a zona horaria de Ciudad de México
    const opciones = {
        timeZone: 'America/Mexico_City',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true
    };
    return fecha.toLocaleString('es-MX', opciones);
}
