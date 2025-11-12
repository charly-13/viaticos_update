


<?php 

/* =========================================================== */
/* =========================================================== */
/* ======== INICIO GRAFICAS DE POR CENTRO DE COSTO =========== */
/* =========================================================== */
/* =========================================================== */
	
?>
<?php if ($data['grafica'] === "gastoCentroMes") {
	
?>
<script>
Highcharts.chart('pagosMesAnio', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribución de Viáticos por Centro de Costo, <?= $data['gastocentroscosto']['mes'] . ' ' . $data['gastocentroscosto']['anio'] ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>${point.y:.2f} MXN</b>'
    },
    accessibility: {
        point: {
            valueSuffix: 'MXN'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: ${point.y:.2f}'
            }
        }
    },
    series: [{
        name: 'Gasto',
        colorByPoint: true,
        data: [
            <?php foreach ($data['gastocentroscosto']['centros'] as $costo) {
                echo "{name:'" . $costo['centro_costo'] . "', y:" . floatval($costo['total_gasto']) . "},";
            } ?>
        ]
    }]
});
</script>
<?php } ?>



<?php if ($data['grafica'] === "gastoCentroMesVuelos") {
	
?>
<script>
Highcharts.chart('pagosMesAnioVuelos', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribución de Gastos Aéreos por Centro de Costo, <?= $data['gastocentroscostovuelos']['mes'] . ' ' . $data['gastocentroscostovuelos']['anio'] ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>${point.y:.2f} MXN</b>'
    },
    accessibility: {
        point: {
            valueSuffix: 'MXN'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: ${point.y:.2f}'
            }
        }
    },
    series: [{
        name: 'Gasto',
        colorByPoint: true,
        data: [
            <?php foreach ($data['gastocentroscostovuelos']['centros'] as $costo) {
                echo "{name:'" . $costo['centro_costo'] . "', y:" . floatval($costo['total_gasto']) . "},";
            } ?>
        ]
    }]
});
</script>
<?php } ?>

<?php if ($data['grafica'] === "gastoCentroMesHotel") {
	
?>
<script>
Highcharts.chart('pagosMesAnioHotel', {
    chart: {
        type: 'pie'
    },
    title: {
        text: 'Distribución de Gastos en Hoteles por Centro de Costo, <?= $data['gastocentroscostohotel']['mes'] . ' ' . $data['gastocentroscostohotel']['anio'] ?>'
    },
    tooltip: {
        pointFormat: '{series.name}: <b>${point.y:.2f} MXN</b>'
    },
    accessibility: {
        point: {
            valueSuffix: 'MXN'
        }
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: {
                enabled: true,
                format: '<b>{point.name}</b>: ${point.y:.2f}'
            }
        }
    },
    series: [{
        name: 'Gasto',
        colorByPoint: true,
        data: [
            <?php foreach ($data['gastocentroscostohotel']['centros'] as $costo) {
                echo "{name:'" . $costo['centro_costo'] . "', y:" . floatval($costo['total_gasto']) . "},";
            } ?>
        ]
    }]
});
</script>
<?php } ?>


<?php 

/* =========================================================== */
/* =========================================================== */
/* ======== FIN GRAFICAS DE POR CENTRO DE COSTO =========== */
/* =========================================================== */
/* =========================================================== */
	
?>

<?php 

/* =========================================================== */
/* =========================================================== */
/* ======== INICIO GRAFICAS POR AÑO TOTALES ================= */
/* =========================================================== */
/* =========================================================== */
	
?>


<?php if ($data['grafica'] === "gastoAnioGenerales") {
	
?>
<script>
  Highcharts.chart('graficaAnioGenerales', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Gasto del año <?= $data['gastoaniogeneral']['anio'] ?> '
      },
      subtitle: {
          text: 'Esdística de Gasto por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Gasto en <?= $data['gastoaniogeneral']['anio'] ?>: <b>{point.y:.1f} MXN</b>'
      },
      series: [{
          name: 'Gasto',
            color: '#e97e2e', // Aquí defines el color de todas las columnas
          data: [
            <?php 
              foreach ($data['gastoaniogeneral']['meses'] as $mes) {
                echo "['".$mes['mes']."',".$mes['gasto']."],";
              }
             ?>                 
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              align: 'right',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });
</script>
<?php } ?>




<?php if ($data['grafica'] === "gastoAnioVuelos") {
	
?>
<script>
  Highcharts.chart('graficaAnioVuelos', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Gasto del año <?= $data['gastoaniovuelo']['anio'] ?> '
      },
      subtitle: {
          text: 'Esdística de Gasto por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Gasto en <?= $data['gastoaniovuelo']['anio'] ?>: <b>{point.y:.1f} MXN</b>'
      },
      series: [{
          name: 'Gasto',
            color: '#e97e2e', // Aquí defines el color de todas las columnas
          data: [
            <?php 
              foreach ($data['gastoaniovuelo']['meses'] as $mes) {
                echo "['".$mes['mes']."',".$mes['gasto']."],";
              }
             ?>                 
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              align: 'right',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });
</script>
<?php } ?>



<?php if ($data['grafica'] === "gastoAnioHoteles") {
	
?>
<script>
 
  Highcharts.chart('graficaAnioHoteles', {
      chart: {
          type: 'column'
      },
      title: {
          text: 'Gasto del año <?= $data['gastoaniohotel']['anio'] ?> '
      },
      subtitle: {
          text: 'Esdística de Gasto por mes'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: ''
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Gasto en <?= $data['gastoaniohotel']['anio'] ?>: <b>{point.y:.1f} MXN</b>'
      },
      series: [{
          name: 'Gasto',
            color: '#CA504C', // Aquí defines el color de todas las columnas
          data: [
            <?php 
              foreach ($data['gastoaniohotel']['meses'] as $mes) {
                echo "['".$mes['mes']."',".$mes['gasto']."],";
              }
             ?>                 
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              align: 'right',
              format: '{point.y:.1f}', // one decimal
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });
</script>
<?php } ?>



<?php 

/* =========================================================== */
/* =========================================================== */
/* ============ FIN GRAFICAS POR AÑO TOTALES ================= */
/* =========================================================== */
/* =========================================================== */
	
?>


















<?php 
	if($grafica = "ventasMes"){
		$ventasMes = $data;
 ?>
<script>
	  Highcharts.chart('graficaMes', {
	      chart: {
	          type: 'line'
	      },
	      title: {
	          text: 'Gastos de <?= $ventasMes['mes'].' del '.$ventasMes['anio'] ?>'
	      },
	      subtitle: {
	          text: 'Total de Gastos <?= SMONEY.'. '.formatMoney($ventasMes['total']) ?> '
	      },
	      xAxis: {
	          categories: [
	            <?php 
	                foreach ($ventasMes['ventas'] as $dia) {
	                  echo $dia['dia'].",";
	                }
	            ?>
	          ]
	      },
	      yAxis: {
	          title: {
	              text: ''
	          }
	      },
	      plotOptions: {
	          line: {
	              dataLabels: {
	                  enabled: true
	              },
	              enableMouseTracking: false
	          }
	      },
	      series: [{
	          name: '',
	          data: [
	            <?php 
	                foreach ($ventasMes['ventas'] as $dia) {
	                  echo $dia['total'].",";
	                }
	            ?>
	          ]
	      }]
	  });
</script>
 <?php } ?>

 <?php 
	if($grafica = "ventasAnio"){
		$ventasAnio = $data;
 ?>
 <script>
  
Highcharts.chart('graficaAnio', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Corn vs wheat estimated production for 2023'
    },
    subtitle: {
        text:
            'Source: <a target="_blank" ' +
            'href="https://www.indexmundi.com/agriculture/?commodity=corn">indexmundi</a>'
    },
    xAxis: {
        categories: ['USA', 'China', 'Brazil', 'EU', 'Argentina', 'India'],
        crosshair: true,
        accessibility: {
            description: 'Countries'
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: '1000 metric tons (MT)'
        }
    },
    tooltip: {
        valueSuffix: ' (1000 MT)'
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
        {
            name: 'Corn',
            data: [387749, 280000, 129000, 64300, 54000, 34300]
        },
        {
            name: 'Wheat',
            data: [45321, 140000, 10000, 140500, 19500, 113500]
        }
    ]
});

 </script>

 <?php } ?>