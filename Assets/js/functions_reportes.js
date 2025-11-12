

let divLoading = document.querySelector("#divLoading");
$('.date-picker').datepicker({
  closeText: 'Cerrar',
  prevText: '<Ant',
  nextText: 'Sig>',
  currentText: 'Hoy',
  monthNames: ['1 -', '2 -', '3 -', '4 -', '5 -', '6 -', '7 -', '8 -', '9 -', '10 -', '11 -', '12 -'],
  monthNamesShort: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
  changeMonth: true,
  changeYear: true,
  showButtonPanel: true,
  dateFormat: 'MM yy',
  showDays: false,
  onClose: function (dateText, inst) {
    $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
  }
});

function fntSearchVMes() {
  let fecha = document.querySelector(".gastoMes").value;
  if (fecha == "") {
    swal("", "Seleccione mes y año", "error");
    return false;
  } else {
    let request = (window.XMLHttpRequest) ?
      new XMLHttpRequest() :
      new ActiveXObject('Microsoft.XMLHTTP');
    let ajaxUrl = base_url + '/reportes/gastosMes';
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


document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formReportes');
  const tipoReporteUsuario = document.getElementById('tipoReporteUsuario');
  const tipoReporteCosto = document.getElementById('tipoReporteCosto');
  const listUsuarios = document.getElementById('listUsuarios');
  const listCentros = document.getElementById('listCentros');
  const usuarioGroup = document.getElementById('usuarioGroup');
  const centroCostoGroup = document.getElementById('centroCostoGroup');



  // Mostrar/Ocultar campos según selección
  tipoReporteUsuario.addEventListener('change', () => {
    usuarioGroup.classList.toggle('d-none', tipoReporteUsuario.value !== 'usuario');
  });

  tipoReporteCosto.addEventListener('change', () => {
    centroCostoGroup.classList.toggle('d-none', tipoReporteCosto.value !== 'centro');
  });

  // Manejar envío del formulario por AJAX
  form.addEventListener('submit', function (e) {
    e.preventDefault();

    // Recopilar datos
    const data = {
      tipo_usuario: tipoReporteUsuario.value,
      tipo_costo: tipoReporteCosto.value,
      usuario: tipoReporteUsuario.value === 'usuario' ? listUsuarios.value : '',
      centro_costo: tipoReporteCosto.value === 'centro' ? listCentros.value : '',
      desde: document.getElementById('desde').value,
      hasta: document.getElementById('hasta').value
      // concepto: document.getElementById('estado').value
    };
    divLoading.style.display = "flex";
    let ajaxUrl = base_url + '/reportes/generarReporte';
 
      // Enviar por AJAX con fetch
      fetch(ajaxUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
      })
        .then(response => response.json())
        .then(res => {

          // divLoading.style.display = "none";


      
    const sinDatos = (!res.generales || res.generales.length === 0) &&
                     (!res.vuelos || res.vuelos.length === 0) &&
                     (!res.hoteles || res.hoteles.length === 0) &&
                      (!res.reembolsos || res.reembolsos.length === 0) &&
                      (!res.tarjetas || res.tarjetas.length === 0)  &&
                      (!res.posventa || res.posventa.length === 0)
                      ;

    if (sinDatos) {
        swal({
            type: 'warning',
            title: 'Sin datos',
            text: 'No se encontraron datos para generar el reporte.',
            confirmButtonText: 'Aceptar'
        });
        return; // Salir para no seguir procesando
    }
          // Paso 1: Preparar datos para Excel
          const datosExcel = [];


          const datosGenerales = [];
          const datosVuelos = [];
          const datosHoteles = [];
          const datosReembolsos = [];
           const datosTarjetas = [];
           const datosPosventa = [];

           console.log(res);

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
            document.getElementById('divViaticosGenerales').style.display = 'none';
          } else {
            document.getElementById('divViaticosGenerales').style.display = 'none';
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
            document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            document.getElementById('divViaticosVuelo').style.display = 'none';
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
            document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            document.getElementById('divViaticosVuelo').style.display = 'none';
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
                estado: item.estado || '', 
                nombre_banco: item.nombre_banco || '',
                biaticos_numero_cuenta: item.cuenta_bancaria || '',
                biaticos_clabe_interbancaria: item.clabe_interbancaria || '',

               facturas_reembolsos: Array.isArray(item.facturas_reembolsos) ? item.facturas_reembolsos : []
              });
            });
            document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            document.getElementById('divViaticosVuelo').style.display = 'none';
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
            document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            document.getElementById('divViaticosVuelo').style.display = 'none';
          }



                              if (res.posventa && res.posventa.length > 0) {
            res.posventa.forEach(item => {
              datosPosventa.push({
                folio: item.codigo_solicitud || '',
                solicitante: `${item.nombre_1 || ''} ${item.apellido_paterno || ''}`.trim(),
                centro_costo: item.centro_costo || '',
                centro_costo_final: item.centro_costo_final || '',
                motivo: item.motivo || '',
                fechacreacion: item.fecharegistro || '',
                total: item.total || '',
               facturas_posventa: Array.isArray(item.facturas_posventa) ? item.facturas_posventa : []
              });
            });
            document.getElementById('divViaticosVuelo').style.display = 'none';
          } else {
            document.getElementById('divViaticosVuelo').style.display = 'none';
          }


          // Paso 2: Llamar a generarExcel antes de renderizar las tablas
          $.ajax({
            url: base_url + "/reportes/generarExcel",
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

                const fechaHora = `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}_` +
                  `${pad(now.getHours())}-${pad(now.getMinutes())}-${pad(now.getSeconds())}${now.getMilliseconds()}`;

                const nombreArchivo = `reporte_viaticos_${fechaHora}.xlsx`;

                const blob = new Blob([response], { type: contentType });
                const link = document.createElement('a');
                link.href = window.URL.createObjectURL(blob);
                link.download = nombreArchivo;
                link.click();



                divLoading.style.display = "none";

                renderizarTablas(res);
              } else {
                document.getElementById("tablaReportesGenerales").innerHTML = '';
                document.getElementById("tablaReportesVuelos").innerHTML = '';
                // alert("No hay datos para generar el reporte.");
              }

              // Paso 3: Mostrar las tablas solo después de descargar el Excel
              // renderizarTablas(res);
            },
            error: function (err) {
              console.error("Error al generar Excel", err);
              alert("Ocurrió un error al generar el Excel.");
            }
          });

          // FUNCION PARA PINTAR LAS TABLAS
          function renderizarTablas(res) {
            const tablaGenerales = document.getElementById("tablaReportesGenerales");
            tablaGenerales.innerHTML = '';

            if (res.generales && res.generales.length > 0) {
              res.generales.forEach(item => {
                const total = parseFloat(item.total) || 0;
                const comprobado = parseFloat(item.total_comprobado) || 0;
                const diferenciaTotal = total - comprobado;

                let estatus = '', color = '', tipoConciliacion = '';

                if (comprobado < total) {
                  estatus = 'A FAVOR';
                  color = 'text-success';
                  tipoConciliacion = 'Devolución - ';
                } else if (comprobado > total) {
                  estatus = 'EN CONTRA';
                  color = 'text-danger';
                  tipoConciliacion = 'Reembolso - ';
                } else {
                  estatus = 'IGUALADOS';
                  color = 'text-secondary';
                  tipoConciliacion = 'Conciliado - ';
                }

                const tituloConciliacion = item.total_conciliacion != '0.00' ? tipoConciliacion : '';
                const estatusConciliacion = item.conciliacion == 'Conciliado'
                  ? `<span class="badge bg-success">Conciliado</span>`
                  : `<span class="badge bg-warning">Pendiente</span>`;

                tablaGenerales.innerHTML += `
        <tr>
          <td><a href="https://viaticos.ldrhumanresources.com/viaticos/viaticosgenerales/solicitud/${item.idviatico}" target="_blank" style="color: #007bff; text-decoration: underline;">
            ${item.codigo_solicitud}
          </a></td>
          <td>${item.email_corporativo}</td>
          <td>${formatNumberCurrency(total)}</td>
          <td>${formatNumberCurrency(comprobado)}</td>
          <td>${formatNumberCurrency(diferenciaTotal)}</td>
          <td><span class="${color} fw-bold">${estatus}</span></td>
          <td>${tituloConciliacion} ${formatNumberCurrency(item.total_conciliacion)}</td>
          <td>${estatusConciliacion}</td>
        </tr>`;
              });
            } else {
              tablaGenerales.innerHTML = `
      <tr>
        <td colspan="8" class="text-center text-muted py-3">No se encontraron datos en este apartado.</td>
      </tr>`;
            }

            const tablaVuelos = document.getElementById("tablaReportesVuelos");
            tablaVuelos.innerHTML = '';

            if (res.vuelos && res.vuelos.length > 0) {
              res.vuelos.forEach(itemvuelos => {
                const totalHoteles = parseFloat(itemvuelos.total_comprobado_hoteles) || 0;
                const totalVuelos = parseFloat(itemvuelos.total_comprobado_vuelos) || 0;
                const estatusConciliacionvvh = itemvuelos.conciliacion == 'Conciliado'
                  ? `<span class="badge bg-success">Conciliado</span>`
                  : `<span class="badge bg-warning">Pendiente</span>`;

                tablaVuelos.innerHTML += `
        <tr>
          <td><a href="https://viaticos.ldrhumanresources.com/viaticos/viaticosgenerales/solicitud/${itemvuelos.idviatico}" target="_blank" style="color: #007bff; text-decoration: underline;">
            ${itemvuelos.codigo_solicitud}
          </a></td>
          <td>${itemvuelos.correo}</td>
          <td>${itemvuelos.tipo_solicitud}</td>
          <td>${formatNumberCurrency(totalHoteles)}</td>
          <td>${formatNumberCurrency(totalVuelos)}</td>
          <td>${formatNumberCurrency(totalHoteles + totalVuelos)}</td>
          <td>${estatusConciliacionvvh}</td>
        </tr>`;
              });
            } else {
              tablaVuelos.innerHTML = `
      <tr>
        <td colspan="8" class="text-center text-muted py-3">No se encontraron datos en este apartado.</td>
      </tr>`;
            }

            // Logs opcionales
            if (res.vuelos && res.vuelos.length > 0) {
              res.vuelos.forEach(item => {
                console.log("Vuelo:", item.codigo_solicitud, item.nombreusuario, item.fecha_salida);
              });
            } else {
              console.log("No hay registros de vuelos.");
            }
          }




          //     const tablaGenerales = document.getElementById("tablaReportesGenerales");
          //     tablaGenerales.innerHTML = ''; // Limpiar antes

          //     if (res.generales && res.generales.length > 0) {
          //       res.generales.forEach(item => {

          //         const total = parseFloat(item.total) || 0;
          //         const comprobado = parseFloat(item.total_comprobado) || 0;
          //         const diferenciaTotal = (total - comprobado);

          //         let estatus = '';
          //         let color = '';
          //         let tipoConciliacion = '';

          //         if (comprobado < total) {
          //           estatus = 'A FAVOR';
          //           color = 'text-success'; // Verde 
          //           tipoConciliacion = 'Devolución - ';
          //         } else if (comprobado > total) {
          //           estatus = 'EN CONTRA';
          //           color = 'text-danger'; // Rojo
          //           tipoConciliacion = 'Reembolso - ';
          //         } else {
          //           estatus = 'IGUALADOS';
          //           color = 'text-secondary'; // Gris
          //           tipoConciliacion = 'Conciliado - ';
          //         }

          //         let tituloConciliacion = '';

          //         if (item.total_conciliacion != '0.00') {
          //           tituloConciliacion = tipoConciliacion;
          //         }

          //         let estatusConciliacion = '';

          //         if (item.conciliacion == 'Conciliado') {
          //           estatusConciliacion = `<span class="badge bg-success">Conciliado</span>`;
          //         } else {
          //           estatusConciliacion = `<span class="badge bg-warning">Pendiente</span>`;
          //         }


          //         tablaGenerales.innerHTML += `
          //     <tr>
          //       <td><a href="https://viaticos.ldrhumanresources.com/viaticos/viaticosgenerales/solicitud/${item.idviatico}" style="color: #007bff; text-decoration: underline;" target="_blank">
          //    ${item.codigo_solicitud}
          //     </a></td>
          //       <td>${item.email_corporativo}</td>
          //        <td>${formatNumberCurrency(item.total)}</td>
          //        <td>${formatNumberCurrency(item.total_comprobado)}</td>
          //       <td>${formatNumberCurrency(diferenciaTotal)}</td>
          //       <td><span class="${color} fw-bold">${estatus}</span></td>
          //         <td>${tituloConciliacion} ${formatNumberCurrency(item.total_conciliacion)}</td>
          //       <td>${estatusConciliacion}</td>


          //     </tr>`;

          //       });
          //     } else {
          //         tablaGenerales.innerHTML = `
          // <tr>
          //   <td colspan="8" class="text-center text-muted py-3">No se encontraron datos en este apartado.</td>
          // </tr>`;
          //     }


          //     const tablaVuelos = document.getElementById("tablaReportesVuelos");
          //     tablaVuelos.innerHTML = ''; // Limpiar antes




          //     if (res.vuelos && res.vuelos.length > 0) {
          //       res.vuelos.forEach(itemvuelos => {

          //                 const totalHoteles = parseFloat(itemvuelos.total_comprobado_hoteles) || 0;
          //         const totalVuelos = parseFloat(itemvuelos.total_comprobado_vuelos) || 0;

          //                     let estatusConciliacionvvh = '';

          //       if (itemvuelos.conciliacion == 'Conciliado') {
          //         estatusConciliacionvvh = `<span class="badge bg-success">Conciliado</span>`;
          //       } else {
          //         estatusConciliacionvvh = `<span class="badge bg-warning">Pendiente</span>`;
          //       }




          //         tablaVuelos.innerHTML += `
          //     <tr>
          //       <td><a href="https://viaticos.ldrhumanresources.com/viaticos/viaticosgenerales/solicitud/${itemvuelos.idviatico}" style="color: #007bff; text-decoration: underline;" target="_blank">
          //    ${itemvuelos.codigo_solicitud}
          //     </a></td>
          //       <td>${itemvuelos.correo}</td>
          //        <td>${itemvuelos.tipo_solicitud}</td>
          //       <td>${formatNumberCurrency(itemvuelos.total_comprobado_hoteles)}</td>
          //       <td>${formatNumberCurrency(itemvuelos.total_comprobado_vuelos)}</td>
          //       <td>${formatNumberCurrency(totalHoteles + totalVuelos)}</td>
          //         <td>${estatusConciliacionvvh}</td>



          //     </tr>`;

          //       });
          //     } else {
          //         tablaVuelos.innerHTML = `
          // <tr>
          //   <td colspan="8" class="text-center text-muted py-3">No se encontraron datos en este apartado.</td>
          // </tr>`;
          //     }

          //     // Iterar VUELOS
          //     if (res.vuelos && res.vuelos.length > 0) {
          //       res.vuelos.forEach(item => {
          //         console.log("Vuelo:", item.codigo_solicitud, item.nombreusuario, item.fecha_salida);
          //         // Aquí puedes hacer algo con cada item de vuelos
          //       });
          //     } else {
          //       console.log("No hay registros de vuelos.");
          //     }

        })
        .catch(err => {
          console.error(err);
          alert('Ocurrió un error al generar el reporte');
          divLoading.style.display = "none";
        });

   
  });
  fntUsuarios();
  fntCcosto();
});


function fntUsuarios() {
  if (document.querySelector('#listUsuarios')) {
    let ajaxUrl = base_url + '/reportes/getSelectUsuarios';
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

function fntCcosto() {
  if (document.querySelector('#listCentros')) {
   // let ajaxUrl = base_url + '/reportes/getSelectCcosto';//Se va a remplazar por direcciones de centro de costo
    let ajaxUrl = base_url + '/reportes/getSelectDireccionesCcosto';
    let request = (window.XMLHttpRequest) ?
      new XMLHttpRequest() :
      new ActiveXObject('Microsoft.XMLHTTP');
    request.open("GET", ajaxUrl, true);
    request.send();
    request.onreadystatechange = function () {
      if (request.readyState == 4 && request.status == 200) {
        document.querySelector('#listCentros').innerHTML = request.responseText;
        $('#listCentros').selectpicker('refresh'); // Mejor que 'render'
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

function pad(n) {
  return n.toString().padStart(2, '0');
}

