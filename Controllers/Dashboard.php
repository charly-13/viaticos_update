<?php
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class Dashboard extends Controllers
{
	public function __construct()
	{
		parent::__construct();
		session_start();
	}

	public function dashboard()
	{
		if (empty($_SESSION['login'])) {
			header("Location: " . base_url() . "/logout");
			exit();
		}

		$data['page_id'] = 2;
		$data['page_tag'] = "Dashboard - Viáticos ";
		$data['page_title'] = "Dashboard - viáticos ";
		$data['page_name'] = "dashboard";
		$data['page_functions_js'] = "functions_dashboard.js";


		if ($_SESSION['userData']['id_rol'] == '3') {
			$data['solicitudesPendientes'] = $this->model->solicitudesPendientesGerentesGenerales();
			$data['solicitudesPendientesVuelosHoteles'] = $this->model->solicitudesPendientesVHGerentesGenerales();
			$data['solicitudesPendientesReembolso'] = $this->model->solicitudesPendientesVRGerentesGenerales();
			$data['solicitudesPendientesClara'] = $this->model->solicitudesPendientesClaraGerentesGenerales();

			$data['solicitudesPendientesPosventa'] = $this->model->solicitudesPendientesPosventaGerentes();
			// dep($data);
		} else if ($_SESSION['userData']['id_rol'] == '4' || $_SESSION['userData']['email_usuario'] == 'carlos.cruz@ldrsolutions.com.mx') {
			$data['solicitudesPendientes'] = $this->model->solicitudesPendientesDirectores();
			$data['solicitudesPendientesVuelosHoteles'] = $this->model->solicitudesPendientesVHDirectores();
			$data['solicitudesPendientesReembolso'] = $this->model->solicitudesPendientesVRDirectores();
			$data['solicitudesPendientesClara'] = $this->model->solicitudesPendientesClaraDirectores();


			$data['solicitudesPendientesPosventa'] = $this->model->solicitudesPendientesPosventa();
		} else if ($_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx' || $_SESSION['userData']['email_usuario'] == 'carlos.cruz@ldrsolutions.com.mx') {
			$data['solicitudesPendientes'] = $this->model->solicitudesPendientesCobranza();
			$data['solicitudesPendientesVuelosHoteles'] = $this->model->solicitudesPendientesVHCobranza();
			$data['solicitudesPendientesReembolso'] = $this->model->solicitudesPendientesVRDCobranza();
			$data['allSolicitudesAprobadas'] = $this->model->mostrarTodasSolicitudes();
			$data['solicitudesPendientesClara'] = $this->model->solicitudesPendientesClaraCobranza();
			$data['solicitudesPendientesPosventa'] = $this->model->solicitudesPendientesPosventaCompras();
		} else if ($_SESSION['userData']['email_usuario'] == 'raul.tellez@ldrsolutions.com.mx') {
			$data['solicitudesPendientes'] = $this->model->solicitudesPendientesDierccionGral();
			$data['solicitudesPendientesVuelosHoteles'] = $this->model->solicitudesPendientesVHAsistenteRaul();
			$data['allSolicitudesAprobadas'] = $this->model->mostrarTodasSolicitudes();

			$data['solicitudesPendientesReembolso'] = $this->model->solicitudesPendientesSRraultelles();

			$data['solicitudesPendientesClara'] = $this->model->solicitudesPendientesClaraRaul();
		}
		//$data['solicitudesPendientes'] = $this->model->solicitudesPendientesGerentes();

		$data['solicitudesPorArea'] = $this->model->solicitudesPorArea();

		$anio = date('Y');
		$mes = date('m');
		$data['generales'] = $this->model->cantGenerales();
		$data['vueloshoteles'] = $this->model->cantVuelosHoteles();
		$data['solretraso'] = $this->model->cantSolRetraso();
		$data['pendientes_evaluar'] = $this->model->cantSolPendientesEvaluar();



		$data['gastoMDiavGenerales'] = $this->model->selectGastoMesvGenerales($anio, $mes);
		$data['gastocentroscosto'] = $this->model->selectGastosPorCentroCosto($anio, $mes);
		$data['gastocentroscostovuelos'] = $this->model->selectGastosPorCentroCostoVuelos($anio, $mes);
		$data['gastocentroscostohotel'] = $this->model->selectGastosPorCentroCostoHotel($anio, $mes);
		$data['gastoaniogeneral'] = $this->model->selectGastoGenerales($anio);
		$data['gastoaniovuelo'] = $this->model->selectGastoVuelos($anio);
		$data['gastoaniohotel'] = $this->model->selectGastoHoteles($anio);





		// dep($data);



		if (
			$_SESSION['userData']['id_rol'] == '3'
			|| $_SESSION['userData']['id_rol'] == '4'
			|| $_SESSION['userData']['id_rol'] == '5'
			|| $_SESSION['userData']['email_usuario'] == 'astrid.sebastian@ldrsolutions.com.mx'
			|| $_SESSION['userData']['email_usuario'] == 'carlos.cruz@ldrsolutions.com.mx'
			|| $_SESSION['userData']['email_usuario'] == 'raul.tellez@ldrsolutions.com.mx'
		) {

			$this->views->getView($this, "dashboardDirectores", $data);
		} else {
			$this->views->getView($this, "dashboard", $data);
		}
		//$this->views->getView($this,"dashboard",$data);

	}

	public function gastosMes()
	{
		if ($_POST) {
			$grafica = "ventasMes";
			$nFecha = str_replace(" ", "", $_POST['fecha']);
			$arrFecha = explode('-', $nFecha);
			$mes = $arrFecha[0];
			$anio = $arrFecha[1];
			$pagos = $this->model->selectGastoMesvGenerales($anio, $mes);
			$script = getFile("Template/Modals/graficas", $pagos);
			echo $script;
			die();
		}
	}




	public function gastoCentroMes()
	{
		if ($_POST) {
			$grafica = "gastoCentroMes";

			// Procesar fecha
			$nFecha = str_replace(" ", "", $_POST['fecha']);
			$arrFecha = explode('-', $nFecha);
			$mes = $arrFecha[0];
			$anio = $arrFecha[1];

			// Retornar directamente el mismo formato que usas en otros lados
			$data = [
				'grafica' => $grafica,
				'gastocentroscosto' => $this->model->selectGastosPorCentroCosto($anio, $mes)
			];
			// Cargar vista parcial
			$script = getFile("Template/Modals/graficas", $data);
			echo $script;
			die();
		}
	}

	public function gastoCentroMesVuelos()
	{
		if ($_POST) {
			$grafica = "gastoCentroMesVuelos";

			// Procesar fecha
			$nFecha = str_replace(" ", "", $_POST['fecha']);
			$arrFecha = explode('-', $nFecha);
			$mes = $arrFecha[0];
			$anio = $arrFecha[1];

			// Retornar directamente el mismo formato que usas en otros lados
			$data = [
				'grafica' => $grafica,
				'gastocentroscostovuelos' => $this->model->selectGastosPorCentroCostoVuelos($anio, $mes)
			];
			// Cargar vista parcial
			$script = getFile("Template/Modals/graficas", $data);
			echo $script;
			die();
		}
	}

	public function gastoCentroMesHotel()
	{
		if ($_POST) {
			$grafica = "gastoCentroMesHotel";

			// Procesar fecha
			$nFecha = str_replace(" ", "", $_POST['fecha']);
			$arrFecha = explode('-', $nFecha);
			$mes = $arrFecha[0];
			$anio = $arrFecha[1];

			// Retornar directamente el mismo formato que usas en otros lados
			$data = [
				'grafica' => $grafica,
				'gastocentroscostohotel' => $this->model->selectGastosPorCentroCostoHotel($anio, $mes)
			];
			// Cargar vista parcial
			$script = getFile("Template/Modals/graficas", $data);
			echo $script;
			die();
		}
	}



	public function gastoAnioGenerales()
	{
		if ($_POST) {
			$grafica = "gastoAnioGenerales";
			$anio = intval($_POST['anio']);
			$data = [
				'grafica' => $grafica,
				'gastoaniogeneral' => $this->model->selectGastoGenerales($anio)
			];
			$script = getFile("Template/Modals/graficas", $data);
			echo $script;
			die();
		}
	}

	public function gastoAnioVuelos()
	{
		if ($_POST) {
			$grafica = "gastoAnioVuelos";
			$anio = intval($_POST['anio']);
			$data = [
				'grafica' => $grafica,
				'gastoaniovuelo' => $this->model->selectGastoVuelos($anio)
			];
			$script = getFile("Template/Modals/graficas", $data);
			echo $script;
			die();
		}
	}

	public function gastoAnioHoteles()
	{
		if ($_POST) {
			$grafica = "gastoAnioHoteles";
			$anio = intval($_POST['anio']);
			$data = [
				'grafica' => $grafica,
				'gastoaniohotel' => $this->model->selectGastoHoteles($anio)
			];
			$script = getFile("Template/Modals/graficas", $data);
			echo $script;
			die();
		}
	}


	public function getGenerales()
	{
		$arrData = $this->model->selectGenerales();
		for ($i = 0; $i < count($arrData); $i++) {

			$btnViwSolicitud = '<a class="btn btn-sm btn-primary" href="' . base_url() . '/viaticosgenerales/solicitud/' . $arrData[$i]['idviatico'] . '" title="Ver">
            <i class="fa fa-eye"></i> Ver
          </a>';

			$arrData[$i]['options'] = $btnViwSolicitud;
		}
		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function getVuelosHoteles()
	{
		$arrData = $this->model->selectVuelosHoteles();
		for ($i = 0; $i < count($arrData); $i++) {

			$btnViwSolicitud = '<a class="btn btn-sm btn-primary" href="' . base_url() . '/vueloshoteles/solicitud/' . $arrData[$i]['idviatico'] . '" title="Ver">
            <i class="fa fa-eye"></i> Ver
          </a>';

			$arrData[$i]['options'] = $btnViwSolicitud;
		}
		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function getReembolsos()
	{
		$arrData = $this->model->selectReembolsos();
		for ($i = 0; $i < count($arrData); $i++) {

			$btnViwSolicitud = '<a class="btn btn-sm btn-primary" href="' . base_url() . '/reembolsos/solicitud/' . $arrData[$i]['idviatico'] . '" title="Ver">
            <i class="fa fa-eye"></i> Ver
          </a>';

			$arrData[$i]['options'] = $btnViwSolicitud;
		}
		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function getClara()
	{
		$arrData = $this->model->selectClara();
		for ($i = 0; $i < count($arrData); $i++) {

			$btnViwSolicitud = '<a class="btn btn-sm btn-primary" href="' . base_url() . '/comprobaciontarjetas/solicitud/' . $arrData[$i]['idviatico'] . '" title="Ver">
            <i class="fa fa-eye"></i> Ver
          </a>';

			$arrData[$i]['options'] = $btnViwSolicitud;
		}
		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}

	public function getPosventa()
	{
		$arrData = $this->model->selectPosventa();
		for ($i = 0; $i < count($arrData); $i++) {

			$btnViwSolicitud = '<a class="btn btn-sm btn-primary" href="' . base_url() . '/posventa/solicitud/' . $arrData[$i]['idsolicitud'] . '" title="Ver">
            <i class="fa fa-eye"></i> Ver
          </a>';

			$arrData[$i]['options'] = $btnViwSolicitud;
		}
		echo json_encode($arrData, JSON_UNESCAPED_UNICODE);
		die();
	}


    public function generarReporteGeneral()
    {

        $data = json_decode(file_get_contents('php://input'), true);
        
        $tipo_reporte = $data['tipo_reporte'] ?? '';
		$colaborador = $data['idcolaborador'] ?? '';
        $desde = $data['desde'] ?? '';
        $hasta = $data['hasta'] ?? '';


        $request_reporte = $this->model->mdlGenerarReporte($tipo_reporte, $colaborador, $desde, $hasta);
        //  dep($request_reporte);
        echo json_encode($request_reporte, JSON_UNESCAPED_UNICODE);
    }

    public function generarExcel()
    {


        $lineasTxt = [];           // aquí juntamos cada renglón del TXT
        $sepDot  = '.';            // equivalente a $AN$5
        $sepPipe = ' | ';          // equivalente a $AM$5 (con espacios)


        $generales = json_decode($_POST['generales'] ?? '[]', true);
        $vuelos = json_decode($_POST['vuelos'] ?? '[]', true);
        $hoteles = json_decode($_POST['hoteles'] ?? '[]', true);
        $reembolsos = json_decode($_POST['reembolsos'] ?? '[]', true);
        $tarjetas = json_decode($_POST['tarjetas'] ?? '[]', true);
        $posventa = json_decode($_POST['posventa'] ?? '[]', true);

        $rutaBaseXmlGenerales = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_viaticos_generales/xml/';
        $rutaBasePdfGenerales = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_viaticos_generales/pdf/';

        $rutaBaseComprobantes = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_vuelos/';
        $rutaBaseFacturasVuelos = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/facturas_vuelos/';

        $rutaComprobantesHoteles = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_hoteles/';
        $rutaComprobantesHotelesXmlPdf = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/facturas_vuelos_hotel/';

        $rutaReembolsosXml = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/solicitudes_reembolsos/xml/';
        $rutaReembolsosPdf = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/solicitudes_reembolsos/pdf/';


        $rutaTarjetasClara = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/comprobantes_clara/';


        $rutaPosventaDocs = 'https://viaticos.ldrhumanresources.com/viaticos/Assets/uploads/posventa/';


        // Estilo para hipervínculo azul subrayado
        $estiloEnlace = [
            'font' => [
                'color' => ['rgb' => '0000FF'], // Azul
                'underline' => \PhpOffice\PhpSpreadsheet\Style\Font::UNDERLINE_SINGLE // Subrayado
            ]
        ];

        $bloques = [];      // cada elemento: ['start'=>int, 'end'=>int, 'dia'=>string, 'monto'=>float]
        $bloqueActual = null;




        //   dep($generales);
        //     exit;

        if (!is_array($generales) || !is_array($vuelos) || !is_array($hoteles)) {
            echo "Datos inválidos";
            exit;
        }

        $spreadsheet = new Spreadsheet();
        $hasGenerales = !empty($generales);
        $hasVuelosHotel = !empty($vuelos);
        $hasHotel = !empty($hoteles);
        $hasReembolsos = !empty($reembolsos);
        $hasTarjetas = !empty($tarjetas);
        $hasPosventa = !empty($posventa);

        if (!$hasGenerales && !$hasVuelosHotel) {
            header('Content-Type: text/plain');
            http_response_code(204); // Sin contenido
            echo "NO_DATA";
            exit;
        }

        // ====================================
        // Hoja 1: Viáticos Generales
        // ====================================
        if ($hasGenerales) {
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle("Viáticos Generales");


            // Logo
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo Empresa');
            $drawing->setDescription('Logo');
            $drawing->setPath(__DIR__ . '/../Assets/images/ldr.png');
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);




            // Título
            $sheet->mergeCells('D2:F2');
            $sheet->setCellValue('D2', 'Reporte de Viáticos');
            $sheet->getStyle('D2')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('0F243E');
            $sheet->getStyle('D2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);



            // Encabezados
            $headers = [
                'FOLIO',
                'SOLICITANTE',
                'DESTINO',
                'MOTIVO',
                'FECHA HORA REGISTRO',
                'SALIDA',
                'REGRESO',
                'CENTRO DE COSTO INICIAL',
                'CENTRO DE COSTO FINAL',
                'BANCO',
                'CUENTA',
                'CLABE',
                'TITULAR',
                'TOTAL SOLICITADO',
                'TOTAL COMPROBADO',
                'DIFERENCIA',
                'TOTAL CONCILIADO',
                'TIPO DE SALDO',
                'FUERA DE POLÍTICA',
                'SALDO',
                'REEMBOLSO / DEVOLUCIÓN',
                'CONCILIACION',
                'DIA',
                'CONCEPTO',
                'TIPO COMPROBANTE',
                'XML',
                'PDF',
                'SUBTOTAL',
                'IVA',
                'TOTAL',
                'MONTO ASIGNADO',
                'MONTO FACTURADO',
                'POLÍTICA',
                'FOLIO FISCAL',
                'FOLIO FACTURA',
                'FECHA',
                'DESCRIPCIÓN COMPROBANTE',
                'RFC PROVEEDOR',
                'PROVEEDOR',
                'TIPO DE RELACION',
                'CFDI RELACIONADO',
                'LUGAR DE EXPEDICIÓN',
                '|',
                '.'
            ];
            //$headers = ['Folio', 'Solicitante', 'Destino', 'Motivo', 'Fecha hora registro', 'Salida', 'Regreso',  'Centro de costo', 'Banco', 'Cuenta', 'Clave', 'Titular', 'Alimentación', 'Casestas', 'Otros', 'Total Solicitado', 'Total Comprobado', 'Diferencia', 'Total Conciliado', 'Tipo de Saldo', 'Reembolso / Devolución', 'Conciliacion'];
            $headers = array_map('strtoupper', $headers);
            $sheet->fromArray($headers, null, 'A5');
            $sheet->getStyle('A5:AP5')->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheet->getStyle('A5:AP5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('0F243E');
            $sheet->getStyle('A5:AP5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Autoajustar el ancho de las columnas según el contenido
            $columnCount = count($headers); // Total de columnas
            for ($col = 0; $col < $columnCount; $col++) {
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
                $sheet->getColumnDimension($columnLetter)->setAutoSize(true);
            }


            // Datos
            $fila = 6;
            $totalGlobal = ['M' => 0, 'N' => 0, 'O' => 0, 'P' => 0, 'Q' => 0, 'X' => 0, 'Y' => 0, 'Z' => 0, 'AB'=>0, 'AC'=>0, 'AD'=>0];

            foreach ($generales as $item) {
                $facturas = $item['facturas_cargadas'] ?? [];
                // Acumuladores del folio
                $subtotalFolio = ['M' => 0, 'N' => 0, 'O' => 0, 'P' => 0, 'Q' => 0, 'X' => 0, 'Y' => 0, 'Z' => 0, 'AB'=>0, 'AC'=>0, 'AD'=>0];

                if (count($facturas) > 0) {
                    foreach ($facturas as $index => $factura) {
                        // Solo en la primera factura llenamos las columnas A–S
                        if ($index === 0) {
                            $sheet->setCellValue("A$fila", $item['folio'] ?? '');
                            $sheet->setCellValue("B$fila", $item['solicitante'] ?? '');
                            $sheet->setCellValue("C$fila", $item['destino'] ?? '');
                            $sheet->setCellValue("D$fila", $item['motivo'] ?? '');
                            $sheet->setCellValue("E$fila", $item['fechahora_solicitud'] ?? '');
                            $sheet->setCellValue("F$fila", $item['salida'] ?? '');
                            $sheet->setCellValue("G$fila", $item['regreso'] ?? '');
                            $sheet->setCellValue("H$fila", $item['centro_costo'] ?? '');
                            $sheet->setCellValue("I$fila", $item['centro_costo_final'] ?? '');
                            $sheet->setCellValue("J$fila", $item['nombre_banco'] ?? '');




                            // === Agregar línea al TXT por FOLIO (solo una vez por folio) ===
                            // $linea = self::cleanTxt($item['folio'] ?? '') . $sepDot . $sepPipe
                            //     . self::cleanTxt($item['solicitante'] ?? '') . $sepPipe
                            //     . self::cleanTxt(strip_tags($item['descripcion'] ?? '')) . $sepPipe
                            //     . self::cleanTxt($item['tipo'] ?? '') . $sepPipe
                            //     . self::formatMoney($item['totalsolicitado'] ?? 0) . $sepPipe
                            //     . self::cleanTxt($item['nombre_banco'] ?? '') . $sepPipe
                            //     . self::formatClabe($item['biaticos_clabe_interbancaria'] ?? '');

                            // $lineasTxt[] = $linea;

                            // $sheet->setCellValue("K$fila", $item['biaticos_numero_cuenta'] ?? '');
                            // $sheet->setCellValue("L$fila", $item['biaticos_clabe_interbancaria'] ?? '');


                            // Forzar que se guarde como texto (para cuentas largas)
                            $sheet->setCellValueExplicit(
                                "K$fila",
                                $item['biaticos_numero_cuenta'] ?? '',
                                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                            );
                            $sheet->getStyle("K$fila")
                                ->getNumberFormat()
                                ->setFormatCode(NumberFormat::FORMAT_TEXT);

                            $sheet->setCellValueExplicit(
                                "L$fila",
                                $item['biaticos_clabe_interbancaria'] ?? '',
                                \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                            );
                            $sheet->getStyle("L$fila")
                                ->getNumberFormat()
                                ->setFormatCode(NumberFormat::FORMAT_TEXT);

                            $sheet->setCellValue("M$fila", $item['biaticos_nombre_titular'] ?? '');
                            $sheet->setCellValue("N$fila", $item['totalsolicitado'] ?? 0);
                            $sheet->setCellValue("O$fila", $item['total_comprobado'] ?? 0);
                            $sheet->setCellValue("P$fila", $item['diferenciaTotal'] ?? 0);
                            $sheet->setCellValue("Q$fila", $item['total_conciliacion'] ?? 0);
                            $sheet->setCellValue("R$fila", $item['estatus'] ?? '');


                            // Si el estatus es "EN CONTRA" ponemos "FUERA DE POLÍTICA" en S
                            if (!empty($item['estatus']) && $item['estatus'] == 'EN CONTRA') {
                                $sheet->setCellValue("S{$fila}", 'FUERA DE POLÍTICA');

                                // Y en T colocamos el valor de diferenciaTotal
                                $sheet->setCellValue("T{$fila}", $item['diferenciaTotal'] ?? 0);
                            } else {
                                // En cualquier otro caso, dejamos S y T vacíos (o solo S vacío si quieres)
                                $sheet->setCellValue("S{$fila}", '');
                                // Si quieres que T quede en blanco también:
                                $sheet->setCellValue("T{$fila}", '');
                            }


                            $sheet->setCellValue("U$fila", $item['tipo'] ?? '');
                            $sheet->setCellValue("V$fila", $item['conciliacion'] ?? '');


                            //$formula = '=+A' . $fila . '&$AR$5&$AQ$5&B' . $fila . '&$AQ$5&D' . $fila . '&$AQ$5&U' . $fila . '&$AQ$5&N' . $fila . '&$AQ$5&J' . $fila . '&$AQ$5&L' . $fila;

                            // Asegúrate que AM no esté en formato Texto:
                            // $sheet->getStyle("AQ{$fila}")->getNumberFormat()
                            //     ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_GENERAL);

                            // $sheet->setCellValue("AQ{$fila}", $formula);


                            // Sumar columnas del folio y totales globales
                            $subtotalFolio['N'] += $item['totalsolicitado'] ?? 0;
                            $subtotalFolio['O'] += $item['total_comprobado'] ?? 0;
                            $subtotalFolio['P'] += $item['diferenciaTotal'] ?? 0;
                            $subtotalFolio['Q'] += $item['total_conciliacion'] ?? 0;

                            $totalGlobal['N'] += $item['totalsolicitado'] ?? 0;
                            $totalGlobal['O'] += $item['total_comprobado'] ?? 0;
                            $totalGlobal['P'] += $item['diferenciaTotal'] ?? 0;
                            $totalGlobal['Q'] += $item['total_conciliacion'] ?? 0;
                        }

                        // Datos de factura
                        $sheet->setCellValue("W$fila", $factura['dia'] ?? '');
                        $sheet->setCellValue("X$fila", $factura['conceptotexto'] ?? '');
                        $sheet->setCellValue("Y$fila", $factura['tipo_comprobante'] ?? '');

                        // $sheet->setCellValue("V$fila", $factura['rutaxml'] ?? '');

                        $rutaXML = trim($factura['rutaxml'] ?? '');
                        if ($rutaXML !== '') {
                            // Construye la URL completa si necesitas una ruta base, o úsala directamente si ya es URL
                            // Ejemplo: $urlXML = $rutaBase . $rutaXML;
                            $urlXML = $rutaBaseXmlGenerales . $rutaXML;

                            $sheet->setCellValue("Z$fila", 'VER XML');
                            $sheet->getCell("Z$fila")->getHyperlink()->setUrl($urlXML);
                            $sheet->getStyle("Z$fila")->applyFromArray($estiloEnlace);
                        }



                        $rutaPDF = trim($factura['rutapdf'] ?? '');
                        if ($rutaPDF !== '') {
                            // Construye la URL completa si necesitas una ruta base, o úsala directamente si ya es URL
                            // Ejemplo: $urlXML = $rutaBase . $rutaPDF;
                            $urlPDF = $rutaBasePdfGenerales . $rutaPDF;

                            $sheet->setCellValue("AA$fila", 'VER PDF / TICKET');
                            $sheet->getCell("AA$fila")->getHyperlink()->setUrl($urlPDF);
                            $sheet->getStyle("AA$fila")->applyFromArray($estiloEnlace);
                        }



                        $sheet->setCellValue("AB$fila", $factura['subtotal'] ?? 0);
                        $sheet->setCellValue("AC$fila", $factura['iva'] ?? 0);
                        $sheet->setCellValue("AD$fila", $factura['total'] ?? 0);




                        // if($factura['concepto']=='Alimentación'){
                        // $sheet->setCellValue("AE$fila", $factura['monto_asignado'] ?? '');

                        // }else{
                        //     $sheet->setCellValue("AE$fila",  '');
                        // }

                        if ($factura['concepto'] === 'Alimentación') {
                            // AE se llenará al final (merge)
                            $sheet->setCellValue("AE$fila", '');

                            $diaActual = $factura['dia'] ?? '';
                            $monto     = (float)($factura['monto_asignado'] ?? 0);
                            $valorAD   = (float)($factura['total'] ?? 0);

                            if (
                                $bloqueActual !== null
                                && $bloqueActual['dia'] === $diaActual
                                && $bloqueActual['end'] === $fila - 1
                            ) {

                                // extendemos y acumulamos AD
                                $bloqueActual['end']   = $fila;
                                $bloqueActual['sumAD'] += $valorAD;
                            } else {
                                // cerramos bloque anterior si existía
                                if ($bloqueActual !== null) {
                                    $bloques[] = $bloqueActual;
                                }
                                // nuevo bloque
                                $bloqueActual = [
                                    'start' => $fila,
                                    'end'   => $fila,
                                    'dia'   => $diaActual,
                                    'monto' => $monto,
                                    'sumAD' => $valorAD,
                                ];
                            }
                        } else {
                            // fuera de Alimentación
                            $sheet->setCellValue("AE$fila", '');
                            if ($bloqueActual !== null) {
                                $bloques[] = $bloqueActual;
                                $bloqueActual = null;
                            }
                        }

                        // Al terminar el loop:
                        if ($bloqueActual !== null) {
                            $bloques[] = $bloqueActual;
                        }

                        // Ahora merge + escribir datos para AE (monto_asignado) y AF (suma de AD)
                        foreach ($bloques as $b) {
                            $start = $b['start'];
                            $end   = $b['end'];

                            // AE: monto asignado (como ya lo tenías)
                            if ($start < $end) {
                                $sheet->mergeCells("AE{$start}:AE{$end}");
                            }
                            $sheet->setCellValue("AE{$start}", $b['monto']);
                            $sheet->getStyle("AE{$start}:AE{$end}")
                                ->getAlignment()
                                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                                ->setVertical(Alignment::VERTICAL_CENTER);

                            // AF: suma de AD por bloque/día
                            if ($start < $end) {
                                $sheet->mergeCells("AF{$start}:AF{$end}");
                            }
                            $sheet->setCellValue("AF{$start}", $b['sumAD']);
                            $sheet->getStyle("AF{$start}:AF{$end}")
                                ->getAlignment()
                                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                                ->setVertical(Alignment::VERTICAL_CENTER);


                            // --- AG: validación política (AF vs AE) ---
                            $estado = ($b['sumAD'] <= $b['monto']) ? 'Dentro de política' : 'Fuera de política';

                            if ($start < $end) {
                                $sheet->mergeCells("AG{$start}:AG{$end}");
                            }
                            $sheet->setCellValue("AG{$start}", $estado);
                            $sheet->getStyle("AG{$start}:AG{$end}")
                                ->getAlignment()
                                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                                ->setVertical(Alignment::VERTICAL_CENTER);
                        }




                        $sheet->setCellValue("AH$fila", $factura['uuid'] ?? '');
                        $sheet->setCellValue("AI$fila", $factura['folio_factura'] ?? '');
                        $sheet->setCellValue("AJ$fila", $factura['fechafactura'] ?? '');
                        $sheet->setCellValue("AK$fila", $factura['descripcion'] ?? '');
                        $sheet->setCellValue("AL$fila", $factura['rfcproveedor'] ?? '');
                        $sheet->setCellValue("AM$fila", $factura['proveedor'] ?? '');



                        // Catálogo de tipo relación
                        $catalogoRelacion = [
                            '01' => 'Nota de crédito de los documentos relacionados',
                            '02' => 'Nota de débito de los documentos relacionados',
                            '03' => 'Devolución de mercancía sobre facturas o traslados previos',
                            '04' => 'Sustitución de los CFDI previos',
                            '05' => 'Traslados de mercancías facturados previamente',
                            '06' => 'Factura generada por los traslados previos',
                            '07' => 'CFDI por aplicación de anticipo',
                        ];

                        // Valor del tiporelacion (puede venir vacío o no definido)
                        $codigoRelacion = $factura['tiporelacion'] ?? '';

                        // Buscar la descripción, si no existe usar el mismo código o vacío
                        $descripcionRelacion = $catalogoRelacion[$codigoRelacion] ?? '';

                        // Mandar la descripción a Excel
                        $sheet->setCellValue("AN$fila", $descripcionRelacion);

                        $sheet->setCellValue("AO$fila", $factura['cfdirelacionado'] ?? '');
                        $sheet->setCellValue("AP$fila", $factura['lugarexpedicion'] ?? '');


                        // Sumar columnas de facturas
                        $subtotalFolio['AB'] += $factura['subtotal'] ?? 0;
                        $subtotalFolio['AC'] += $factura['iva'] ?? 0;
                        $subtotalFolio['AD'] += $factura['total'] ?? 0;

                        $totalGlobal['AB'] += $factura['subtotal'] ?? 0;
                        $totalGlobal['AC'] += $factura['iva'] ?? 0;
                        $totalGlobal['AD'] += $factura['total'] ?? 0;

                        $fila++;
                    }
                } else {
                    // Sin facturas
                    $sheet->setCellValue("A$fila", $item['folio'] ?? '');
                    $sheet->setCellValue("B$fila", $item['solicitante'] ?? '');
                    $sheet->setCellValue("C$fila", $item['destino'] ?? '');
                    $sheet->setCellValue("D$fila", $item['motivo'] ?? '');
                    $sheet->setCellValue("E$fila", $item['fechahora_solicitud'] ?? '');
                    $sheet->setCellValue("F$fila", $item['salida'] ?? '');
                    $sheet->setCellValue("G$fila", $item['regreso'] ?? '');
                    $sheet->setCellValue("H$fila", $item['centro_costo'] ?? '');
                    $sheet->setCellValue("I$fila", $item['centro_costo_final'] ?? '');
                    $sheet->setCellValue("J$fila", $item['nombre_banco'] ?? '');



                    // === Agregar línea al TXT por FOLIO (solo una vez por folio) ===
                    // $linea = self::cleanTxt($item['folio'] ?? '') . $sepDot . $sepPipe
                    //     . self::cleanTxt($item['solicitante'] ?? '') . $sepPipe
                    //     . self::cleanTxt(strip_tags($item['descripcion'] ?? '')) . $sepPipe
                    //     . self::cleanTxt($item['tipo'] ?? '') . $sepPipe
                    //     . self::formatMoney($item['totalsolicitado'] ?? 0) . $sepPipe
                    //     . self::cleanTxt($item['nombre_banco'] ?? '') . $sepPipe
                    //     . self::formatClabe($item['biaticos_clabe_interbancaria'] ?? '');

                    // $lineasTxt[] = $linea;






                    // $sheet->setCellValue("K$fila", $item['biaticos_numero_cuenta'] ?? '');
                    // $sheet->setCellValue("L$fila", $item['biaticos_clabe_interbancaria'] ?? '');



                    // Forzar que se guarde como texto (para cuentas largas)
                    $sheet->setCellValueExplicit(
                        "K$fila",
                        $item['biaticos_numero_cuenta'] ?? '',
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                    $sheet->getStyle("K$fila")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_TEXT);

                    $sheet->setCellValueExplicit(
                        "L$fila",
                        $item['biaticos_clabe_interbancaria'] ?? '',
                        \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING
                    );
                    $sheet->getStyle("L$fila")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_TEXT);




                    $sheet->setCellValue("M$fila", $item['biaticos_nombre_titular'] ?? '');
                    $sheet->setCellValue("N$fila", $item['totalsolicitado'] ?? 0);
                    $sheet->setCellValue("O$fila", $item['total_comprobado'] ?? 0);
                    $sheet->setCellValue("P$fila", $item['diferenciaTotal'] ?? 0);
                    $sheet->setCellValue("Q$fila", $item['total_conciliacion'] ?? 0);
                    $sheet->setCellValue("R$fila", $item['estatus'] ?? '');

                    // Si el estatus es "EN CONTRA" ponemos "FUERA DE POLÍTICA" en S
                    if (!empty($item['estatus']) && $item['estatus'] == 'EN CONTRA') {
                        $sheet->setCellValue("S{$fila}", 'FUERA DE POLÍTICA');

                        // Y en T colocamos el valor de diferenciaTotal
                        $sheet->setCellValue("T{$fila}", $item['diferenciaTotal'] ?? 0);
                    } else {
                        // En cualquier otro caso, dejamos S y T vacíos (o solo S vacío si quieres)
                        $sheet->setCellValue("S{$fila}", '');
                        // Si quieres que T quede en blanco también:
                        $sheet->setCellValue("T{$fila}", '');
                    }



                    $sheet->setCellValue("U$fila", $item['tipo'] ?? '');
                    $sheet->setCellValue("V$fila", $item['conciliacion'] ?? '');


                    $sheet->setCellValue("U$fila", $item['tipo'] ?? '');
                    $sheet->setCellValue("V$fila", $item['conciliacion'] ?? '');


                    // $formula = '=+A' . $fila . '&$AR$5&$AQ$5&B' . $fila . '&$AQ$5&D' . $fila . '&$AQ$5&U' . $fila . '&$AQ$5&N' . $fila . '&$AQ$5&J' . $fila . '&$AQ$5&L' . $fila;

                    // // Asegúrate que AM no esté en formato Texto:
                    // $sheet->getStyle("AQ{$fila}")->getNumberFormat()
                    //     ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_GENERAL);

                    // $sheet->setCellValue("AQ{$fila}", $formula);






                    $subtotalFolio['N'] += $item['totalsolicitado'] ?? 0;
                    $subtotalFolio['O'] += $item['total_comprobado'] ?? 0;
                    $subtotalFolio['P'] += $item['diferenciaTotal'] ?? 0.;
                    $subtotalFolio['Q'] += $item['total_conciliacion'] ?? 0;

                    $totalGlobal['N'] += $item['totalsolicitado'] ?? 0;
                    $totalGlobal['O'] += $item['total_comprobado'] ?? 0;
                    $totalGlobal['P'] += $item['diferenciaTotal'] ?? 0;
                    $totalGlobal['Q'] += $item['total_conciliacion'] ?? 0;

                    $fila++;
                }

                // Fila de SUBTOTAL
                $sheet->setCellValue("L$fila", 'SUBTOTAL');
                $sheet->setCellValue("N$fila", $subtotalFolio['N']);
                $sheet->setCellValue("O$fila", $subtotalFolio['O']);
                $sheet->setCellValue("P$fila", $subtotalFolio['P']);
                $sheet->setCellValue("Q$fila", $subtotalFolio['Q']);
                $sheet->setCellValue("AB$fila", $subtotalFolio['AB']);
                $sheet->setCellValue("AC$fila", $subtotalFolio['AC']);
                $sheet->setCellValue("AD$fila", $subtotalFolio['AD']);
                // $sheet->setCellValue("AC$fila", $subtotalFolio['AC']);
                // $sheet->getStyle("L$fila:Z$fila")->getFont()->setBold(true);
                // $fila++;


                // Aplica estilo color y negrita desde la columna A hasta la AA
                $sheet->getStyle("A$fila:AD$fila")->applyFromArray([
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['argb' => 'FFEFEFEF'], // Gris claro
                    ],
                    'font' => [
                        'bold' => true,
                    ],
                ]);
                $fila++;
            }





            // Fila TOTAL

            $sheet->setCellValue("L$fila", 'TOTAL');
            $sheet->setCellValue("N$fila", $totalGlobal['N']);
            $sheet->setCellValue("O$fila", $totalGlobal['O']);
            $sheet->setCellValue("P$fila", $totalGlobal['P']);
            $sheet->setCellValue("Q$fila", $totalGlobal['Q']);
            $sheet->setCellValue("AB$fila", $totalGlobal['AB']);
            $sheet->setCellValue("AC$fila", $totalGlobal['AC']);
            $sheet->setCellValue("AD$fila", $totalGlobal['AD']);
            // $sheet->setCellValue("AC$fila", $totalGlobal['AC']);
            $sheet->getStyle("L$fila:AD$fila")->getFont()->setBold(true);
            $sheet->getStyle("L$fila:AD$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('92D050');

            // 📌 Formato moneda (MXN) para columnas de valores
            $highestRow = $sheet->getHighestRow();
            $monedaColumnas = ['N', 'O', 'P', 'Q',  'T', 'AB', 'AC', 'AD', 'AE', 'AF'];

            foreach ($monedaColumnas as $col) {
                $sheet->getStyle("$col" . "6:$col" . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('"$"#,##0.00'); // Puedes cambiar a '_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)' si quieres formato contable
            };

            // Ancho columnas
            foreach (range('A', 'S') as $col) {
                $sheet->getColumnDimension($col)->setAutoSize(true);
            }



            // Contenido TXT (1 registro por línea, terminando con \r\n para Windows)
            // $txtContent = implode("\r\n", $lineasTxt) . "\r\n";


            // $dir = __DIR__ . '/../Assets/uploads/txt_reportes/';

            // $txtName = 'viaticos_generales_' . date('Ymd_His') . '.txt';
            // file_put_contents($dir . $txtName, $txtContent);

            // $downloadUrl = base_url() . '/reportes/descargarTxt?f=' . urlencode($txtName);

            // En el Excel:
            // $sheet->setCellValue('C3', 'Descargar TXT');
            // $sheet->getCell('C3')->getHyperlink()->setUrl($downloadUrl);
            // $sheet->getStyle('C3')->applyFromArray($estiloEnlace);

        }



        // ====================================
        // Hoja 2: Vuelos
        // ====================================



        if ($hasVuelosHotel) {
            $sheetVuelos = $spreadsheet->createSheet();
            $sheetVuelos->setTitle("Vuelos");

            // Logo
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo Empresa');
            $drawing->setDescription('Logo');
            $drawing->setPath(__DIR__ . '/../Assets/images/ldr.png');
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheetVuelos);

            // Título
            $sheetVuelos->mergeCells('D2:F2');
            $sheetVuelos->setCellValue('D2', 'Reporte de Vuelos');
            $sheetVuelos->getStyle('D2')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('0F243E');
            $sheetVuelos->getStyle('D2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Encabezados
            $headersVuelos = [
                'Folio',
                'Solicitante',
                'Centro de Costo inicial',
                'Centro de Costo final',
                'Solicitud',
                'Ambito',
                'tipo de vuelo',
                'Motivo',
                'Fecha Solicitud',
                'Clave Reservacion',
                'Salida estimada',
                'Llegada Estimada',
                'Estado/Pais Origen',
                'Aeropuerto origen',
                'Estado/Pais Destino',
                'Aeropuerto destino',
                'Comprobante',
                'Descripcion factura',
                'Subtotal',
                'Iva',
                'Total',
                'XML',
                'PDF',
                'FOLIO FISCAL',
                'FOLIO FACTURA',
                'FECHA FACTURA',
                'DESCRIPCIÓN COMPROBANTE',
                'RFC PROVEEDOR',
                'PROVEEDOR',
                'TIPO DE RELACION',
                'CFDI RELACIONADO'

            ];


            $headersVuelos = array_map('strtoupper', $headersVuelos);

            $sheetVuelos->fromArray($headersVuelos, null, 'A5');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headersVuelos));
            $sheetVuelos->getStyle("A5:{$lastCol}5")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheetVuelos->getStyle("A5:{$lastCol}5")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('0F243E');
            $sheetVuelos->getStyle("A5:{$lastCol}5")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Ajustar ancho columnas
            for ($col = 1; $col <= count($headersVuelos); $col++) {
                $sheetVuelos->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
            }

            $fila = 6;
            $totalSubtotal = 0;
            $totalIva = 0;
            $totalTotal = 0;

            foreach ($vuelos as $vuelo) {
                $filaInicioVuelo = $fila;
                $subtotalVuelo = 0;
                $ivaVuelo = 0;
                $totalVuelo = 0;

                // Datos generales (A-E)
                $sheetVuelos->setCellValue("A$fila", $vuelo['folio'] ?? '');
                $sheetVuelos->setCellValue("B$fila", $vuelo['solicitante'] ?? '');
                $sheetVuelos->setCellValue("C$fila", $vuelo['centro_costo'] ?? '');
                $sheetVuelos->setCellValue("D$fila", $vuelo['centro_costo_final'] ?? '');
                // $sheetVuelos->setCellValue("E$fila", $vuelo['tipo_solicitud'] ?? '');


                $tipo = $vuelo['tipo_solicitud'] ?? ''; // por si viene null

                if (strtolower($tipo) === 'ambos') {
                    $texto = 'Vuelo + Hotel';
                } else {
                    $texto = $tipo;
                }

                $sheetVuelos->setCellValue("E{$fila}", $texto);


                $sheetVuelos->setCellValue("F$fila", $vuelo['ambito'] ?? '');
                $sheetVuelos->setCellValue("G$fila", $vuelo['tipo_vuelo'] ?? '');
                $sheetVuelos->setCellValue("H$fila", $vuelo['motivo'] ?? '');
                $sheetVuelos->setCellValue("I$fila", $vuelo['fecha_registro'] ?? '');

                if (!empty($vuelo['tramos_vuelo']) && is_array($vuelo['tramos_vuelo'])) {
                    foreach ($vuelo['tramos_vuelo'] as $tramo) {
                        $filaInicioTramo = $fila;
                        $urlComprobantes = $rutaBaseComprobantes . ($tramo['comprobante'] ?? '');

                        // Datos del tramo
                        $sheetVuelos->setCellValue("J$fila", $tramo['folio'] ?? '');
                        $sheetVuelos->setCellValue("K$fila", $tramo['salida_estimada'] ?? '');
                        $sheetVuelos->setCellValue("L$fila", $tramo['llegada_estimada'] ?? '');




                        //  $sheetVuelos->setCellValue("M$fila", $tramo['estado_origen'] ?? '');
                        //  $sheetVuelos->setCellValue("N$fila", $tramo['aeropuerto_origen'] ?? '');
                        //   $sheetVuelos->setCellValue("O$fila", $tramo['estado_destino'] ?? '');
                        //    $sheetVuelos->setCellValue("P$fila", $tramo['aeropuerto_destino'] ?? '');

                        //          $sheetVuelos->setCellValue("M$fila", $tramo['pais_origen'] ?? '');
                        //  $sheetVuelos->setCellValue("N$fila", $tramo['origen_paisaeropuerto'] ?? '');
                        //   $sheetVuelos->setCellValue("O$fila", $tramo['pais_destino'] ?? '');
                        //    $sheetVuelos->setCellValue("P$fila", $tramo['destino_paisaeropuerto'] ?? '');


                        // ...tus columnas F–L ya llenas arriba...

                        // 👉 Escribe columnas M–P según el ámbito
                        $ambito = strtolower(trim($vuelo['ambito'] ?? ''));

                        if ($ambito === 'nacional') {
                            // Estado/Aeropuerto (origen y destino)
                            $sheetVuelos->setCellValue("M$fila", $tramo['estado_origen']       ?? '');
                            $sheetVuelos->setCellValue("N$fila", $tramo['aeropuerto_origen']   ?? '');
                            $sheetVuelos->setCellValue("O$fila", $tramo['estado_destino']      ?? '');
                            $sheetVuelos->setCellValue("P$fila", $tramo['aeropuerto_destino']  ?? '');
                        } elseif ($ambito === 'internacional') {
                            // País + Aeropuerto (origen y destino)
                            $sheetVuelos->setCellValue("M$fila", $tramo['pais_origen']             ?? '');
                            $sheetVuelos->setCellValue("N$fila", $tramo['origen_paisaeropuerto']   ?? '');
                            $sheetVuelos->setCellValue("O$fila", $tramo['pais_destino']            ?? '');
                            $sheetVuelos->setCellValue("P$fila", $tramo['destino_paisaeropuerto']  ?? '');
                        } else {
                            // (Opcional) Si el ámbito viene vacío o distinto, deja celdas vacías
                            $sheetVuelos->setCellValue("M$fila", '');
                            $sheetVuelos->setCellValue("N$fila", '');
                            $sheetVuelos->setCellValue("O$fila", '');
                            $sheetVuelos->setCellValue("P$fila", '');
                        }









                        $sheetVuelos->setCellValue('Q' . $fila, 'Ver Comprobante');
                        $sheetVuelos->getCell('Q' . $fila)->getHyperlink()->setUrl($urlComprobantes);
                        $sheetVuelos->getStyle('Q' . $fila)->applyFromArray($estiloEnlace);

                        // Facturas
                        if (!empty($tramo['facturas_cargadas']) && is_array($tramo['facturas_cargadas'])) {
                            $primeraFactura = true;
                            foreach ($tramo['facturas_cargadas'] as $factura) {
                                if (!$primeraFactura) {
                                    $fila++;
                                }

                                $urlFacturasVuelosXml = $rutaBaseFacturasVuelos . ($factura['rutaxml'] ?? '');
                                $urlFacturasVuelosPdf = $rutaBaseFacturasVuelos . ($factura['rutapdf'] ?? '');

                                $sheetVuelos->setCellValue("R$fila", $factura['descripcion'] ?? '');
                                $sheetVuelos->setCellValue("S$fila", $factura['subtotal'] ?? '');
                                $sheetVuelos->setCellValue("T$fila", $factura['iva'] ?? '');
                                $sheetVuelos->setCellValue("U$fila", $factura['total'] ?? '');

                                $sheetVuelos->setCellValue('V' . $fila, 'Ver XML');
                                $sheetVuelos->getCell('V' . $fila)->getHyperlink()->setUrl($urlFacturasVuelosXml);
                                $sheetVuelos->getStyle('V' . $fila)->applyFromArray($estiloEnlace);

                                $sheetVuelos->setCellValue('W' . $fila, 'Ver PDF');
                                $sheetVuelos->getCell('W' . $fila)->getHyperlink()->setUrl($urlFacturasVuelosPdf);
                                $sheetVuelos->getStyle('W' . $fila)->applyFromArray($estiloEnlace);

                                $sheetVuelos->setCellValue("X$fila", $factura['uuid'] ?? '');
                                $sheetVuelos->setCellValue("Y$fila", $factura['folio_factura'] ?? '');
                                $sheetVuelos->setCellValue("Z$fila", $factura['fechafactura'] ?? '');
                                $sheetVuelos->setCellValue("AA$fila", $factura['descripcion'] ?? '');
                                $sheetVuelos->setCellValue("AB$fila", $factura['rfcproveedor'] ?? '');
                                $sheetVuelos->setCellValue("AC$fila", $factura['proveedor'] ?? '');


                                // Catálogo de tipo relación
                                $catalogoRelacionvuelos = [
                                    '01' => 'Nota de crédito de los documentos relacionados',
                                    '02' => 'Nota de débito de los documentos relacionados',
                                    '03' => 'Devolución de mercancía sobre facturas o traslados previos',
                                    '04' => 'Sustitución de los CFDI previos',
                                    '05' => 'Traslados de mercancías facturados previamente',
                                    '06' => 'Factura generada por los traslados previos',
                                    '07' => 'CFDI por aplicación de anticipo',
                                ];

                                // Valor del tiporelacion (puede venir vacío o no definido)
                                $codigoRelacionVuelos = $factura['tiporelacion'] ?? '';

                                // Buscar la descripción, si no existe usar el mismo código o vacío
                                $descripcionRelacionVuelos = $catalogoRelacionvuelos[$codigoRelacionVuelos] ?? '';

                                // Mandar la descripción a Excel
                                $sheetVuelos->setCellValue("AD$fila", $descripcionRelacionVuelos);

                                $sheetVuelos->setCellValue("AE$fila", $factura['cfdirelacionado'] ?? '');


                                //    $sheetVuelos->setCellValue("U$fila", $factura['proveedor'] ?? '');






                                // Acumulamos totales globales y por vuelo
                                $totalSubtotal += floatval($factura['subtotal'] ?? 0);
                                $totalIva += floatval($factura['iva'] ?? 0);
                                $totalTotal += floatval($factura['total'] ?? 0);

                                $subtotalVuelo += floatval($factura['subtotal'] ?? 0);
                                $ivaVuelo += floatval($factura['iva'] ?? 0);
                                $totalVuelo += floatval($factura['total'] ?? 0);

                                $primeraFactura = false;
                            }

                            if (count($tramo['facturas_cargadas']) > 1) {
                                foreach (['F', 'G', 'H', 'I'] as $col) {
                                    $sheetVuelos->mergeCells("{$col}{$filaInicioTramo}:{$col}{$fila}");
                                }
                            }
                        }
                        $fila++;
                    }
                }

                // Combinar columnas A-E para todo el vuelo
                if ($fila - 1 > $filaInicioVuelo) {
                    foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
                        $sheetVuelos->mergeCells("{$col}{$filaInicioVuelo}:{$col}" . ($fila - 1));
                    }
                }

                // ---- SUBTOTALES por vuelo ----
                $sheetVuelos->mergeCells("A{$fila}:J{$fila}");
                $sheetVuelos->setCellValue("A{$fila}", 'SUBTOTALES');
                $sheetVuelos->setCellValue("S{$fila}", $subtotalVuelo);
                $sheetVuelos->setCellValue("T{$fila}", $ivaVuelo);
                $sheetVuelos->setCellValue("U{$fila}", $totalVuelo);
                $sheetVuelos->getStyle("A{$fila}:U{$fila}")->getFont()->setBold(true);
                $sheetVuelos->getStyle("A{$fila}:U{$fila}")->getAlignment()
                    ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                    ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                $sheetVuelos->getStyle("A{$fila}:AE{$fila}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('FDE9D9');

                $fila++;
            }

            // ---- TOTAL general ----
            $sheetVuelos->mergeCells("A{$fila}:J{$fila}");
            $sheetVuelos->setCellValue("A{$fila}", 'TOTAL');
            $sheetVuelos->setCellValue("S{$fila}", $totalSubtotal);
            $sheetVuelos->setCellValue("T{$fila}", $totalIva);
            $sheetVuelos->setCellValue("U{$fila}", $totalTotal);
            $sheetVuelos->getStyle("A{$fila}:U{$fila}")->getFont()->setBold(true);
            $sheetVuelos->getStyle("A{$fila}:U{$fila}")->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheetVuelos->getStyle("A{$fila}:U{$fila}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D46227');

            // Centrar de A a I en todas las filas de datos
            $sheetVuelos->getStyle("A6:I" . ($fila - 1))->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);


            $highestRow = $sheetVuelos->getHighestRow();
            $monedaColumnas = ['S', 'T', 'U'];

            foreach ($monedaColumnas as $col) {
                $sheetVuelos->getStyle("$col" . "6:$col" . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('"$"#,##0.00'); // Puedes cambiar a '_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)' si quieres formato contable
            };
        }




        // ====================================
        // Hoja 3: HOTEL
        // ====================================


        if ($hasHotel) {
            $sheetHotel = $spreadsheet->createSheet();
            $sheetHotel->setTitle("Hoteles");

            // Logo
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo Empresa');
            $drawing->setDescription('Logo');
            $drawing->setPath(__DIR__ . '/../Assets/images/ldr.png');
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheetHotel);

            // Título
            $sheetHotel->mergeCells('D2:F2');
            $sheetHotel->setCellValue('D2', 'Reporte de Hoteles');
            $sheetHotel->getStyle('D2')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('0F243E');
            $sheetHotel->getStyle('D2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Encabezados
            $headersHotel = [
                'Folio',
                'Solicitante',
                'Centro de Costo inicial',
                'Centro de Costo final',
                'Motivo',
                'Fecha Solicitud',
                'Clave Reservacion',
                'Checkin estimado',
                'Checkout estimado',
                'Comprobante',
                'xml',
                'pdf',
                'subtotal',
                'iva',
                'total',
                'FOLIO FISCAL',
                'FOLIO FACTURA',
                'FECHA FACTURA',
                'DESCRIPCIÓN COMPROBANTE',
                'RFC PROVEEDOR',
                'PROVEEDOR',
                'TIPO DE RELACION',
                'CFDI RELACIONADO'

            ];
            $headersHotel = array_map('strtoupper', $headersHotel);

            $sheetHotel->fromArray($headersHotel, null, 'A5');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headersHotel));
            $sheetHotel->getStyle("A5:{$lastCol}5")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheetHotel->getStyle("A5:{$lastCol}5")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('0F243E');
            $sheetHotel->getStyle("A5:{$lastCol}5")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Ajustar ancho columnas
            for ($col = 1; $col <= count($headersHotel); $col++) {
                $sheetHotel->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
            }




            $fila = 6;
            $totalGeneralSubtotal = 0;
            $totalGeneralIva = 0;
            $totalGeneralTotal = 0;

            foreach ($hoteles as $hotel) {
                $filaInicioHotel = $fila; // Guardamos el inicio para luego combinar A–E
                $subtotalSolicitud = 0;
                $ivaSolicitud = 0;
                $totalSolicitud = 0;

                if (!empty($hotel['hoteles_relacionados']) && is_array($hotel['hoteles_relacionados'])) {
                    foreach ($hotel['hoteles_relacionados'] as $rowhotel) {
                        // Solo ponemos los datos generales en la primera iteración
                        if ($fila === $filaInicioHotel) {
                            $sheetHotel->setCellValue("A$fila", $hotel['folio'] ?? '');
                            $sheetHotel->setCellValue("B$fila", $hotel['solicitante'] ?? '');
                            $sheetHotel->setCellValue("C$fila", $hotel['centro_costo'] ?? '');
                            $sheetHotel->setCellValue("D$fila", $hotel['centro_costo_final'] ?? '');
                            $sheetHotel->setCellValue("E$fila", $hotel['motivo'] ?? '');
                            $sheetHotel->setCellValue("F$fila", $hotel['fecha_registro'] ?? '');
                        }

                        // Datos del hotel
                        $sheetHotel->setCellValue("G$fila", $rowhotel['folio'] ?? '');
                        $sheetHotel->setCellValue("H$fila", $rowhotel['fecha_entrada'] ?? '');
                        $sheetHotel->setCellValue("I$fila", $rowhotel['fecha_salida'] ?? '');

                        // Comprobante
                        $comprobante = trim($rowhotel['comprobante'] ?? '');
                        if ($comprobante !== '') {
                            $urlComprobantes = $rutaComprobantesHoteles . $comprobante;
                            $sheetHotel->setCellValue('J' . $fila, 'Ver Comprobante');
                            $sheetHotel->getCell('J' . $fila)->getHyperlink()->setUrl($urlComprobantes);
                            $sheetHotel->getStyle('J' . $fila)->applyFromArray($estiloEnlace);
                        }

                        // XML
                        $comprobantexml = trim($rowhotel['nombrexml'] ?? '');
                        if ($comprobantexml !== '') {
                            $urlComprobantesXML = $rutaComprobantesHotelesXmlPdf . $comprobantexml;
                            $sheetHotel->setCellValue('K' . $fila, 'Ver XML');
                            $sheetHotel->getCell('K' . $fila)->getHyperlink()->setUrl($urlComprobantesXML);
                            $sheetHotel->getStyle('K' . $fila)->applyFromArray($estiloEnlace);
                        }

                        // PDF
                        $comprobantepdf = trim($rowhotel['nombrepdf'] ?? '');
                        if ($comprobantepdf !== '') {
                            $urlComprobantesPDF = $rutaComprobantesHotelesXmlPdf . $comprobantepdf;
                            $sheetHotel->setCellValue('L' . $fila, 'Ver PDF');
                            $sheetHotel->getCell('L' . $fila)->getHyperlink()->setUrl($urlComprobantesPDF);
                            $sheetHotel->getStyle('L' . $fila)->applyFromArray($estiloEnlace);
                        }



                        // Subtotal y Total
                        $subtotal = (float) ($rowhotel['subtotal'] ?? 0);
                        $iva = (float) ($rowhotel['iva'] ?? 0);
                        $total    = (float) ($rowhotel['total'] ?? 0);

                        $sheetHotel->setCellValue("M$fila", $subtotal);
                        $sheetHotel->setCellValue("N$fila", $iva);
                        $sheetHotel->setCellValue("O$fila", $total);

                        $sheetHotel->setCellValue("P$fila", $rowhotel['uuid'] ?? '');
                        $sheetHotel->setCellValue("Q$fila", $rowhotel['folio_factura'] ?? '');
                        $sheetHotel->setCellValue("R$fila", $rowhotel['fecha'] ?? '');
                        $sheetHotel->setCellValue("S$fila", $rowhotel['descripcion'] ?? '');
                        $sheetHotel->setCellValue("T$fila", $rowhotel['rfc'] ?? '');
                        $sheetHotel->setCellValue("U$fila", $rowhotel['proveedor'] ?? '');






                        // Catálogo de tipo relación
                        $catalogoRelaconHoteles = [
                            '01' => 'Nota de crédito de los documentos relacionados',
                            '02' => 'Nota de débito de los documentos relacionados',
                            '03' => 'Devolución de mercancía sobre facturas o traslados previos',
                            '04' => 'Sustitución de los CFDI previos',
                            '05' => 'Traslados de mercancías facturados previamente',
                            '06' => 'Factura generada por los traslados previos',
                            '07' => 'CFDI por aplicación de anticipo',
                        ];

                        // Valor del tiporelacion (puede venir vacío o no definido)
                        $codigoRelacionh = $rowhotel['tiporelacion'] ?? '';

                        // Buscar la descripción, si no existe usar el mismo código o vacío
                        $descripcionRelacionh = $catalogoRelaconHoteles[$codigoRelacionh] ?? '';

                        // Mandar la descripción a Excel
                        $sheetHotel->setCellValue("V$fila", $descripcionRelacionh);

                        $sheetHotel->setCellValue("W$fila", $rowhotel['cfdirelacionado'] ?? '');


                        // $sheetHotel->setCellValue("T$fila", $rowhotel['proveedor'] ?? '');


                        // Acumular
                        $subtotalSolicitud += $subtotal;
                        $ivaSolicitud += $iva;
                        $totalSolicitud += $total;

                        $fila++;
                    }

                    // Combinar A–E
                    if ($fila - 1 > $filaInicioHotel) {
                        foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
                            $sheetHotel->mergeCells("{$col}{$filaInicioHotel}:{$col}" . ($fila - 1));
                            $sheetHotel->getStyle("{$col}{$filaInicioHotel}:{$col}" . ($fila - 1))
                                ->getAlignment()
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                        }
                    }

                    // Fila de subtotales
                    $sheetHotel->mergeCells("A{$fila}:K{$fila}");
                    $sheetHotel->setCellValue("A{$fila}", 'SUBTOTALES');
                    $sheetHotel->setCellValue("M{$fila}", $subtotalSolicitud);
                    $sheetHotel->setCellValue("N{$fila}", $ivaSolicitud);
                    $sheetHotel->setCellValue("O{$fila}", $totalSolicitud);
                    $sheetHotel->getStyle("A{$fila}:W{$fila}")->getFont()->setBold(true);
                    $sheetHotel->getStyle("A{$fila}:W{$fila}")->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                        ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
                    $sheetHotel->getStyle("A{$fila}:W{$fila}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FDE9D9');

                    // Acumular al total general
                    $totalGeneralSubtotal += $subtotalSolicitud;
                    $totalGeneralIva += $ivaSolicitud;
                    $totalGeneralTotal += $totalSolicitud;

                    $fila++;
                }
            }

            // Fila de totales generales
            $sheetHotel->mergeCells("A{$fila}:K{$fila}");
            $sheetHotel->setCellValue("A{$fila}", 'TOTAL GENERAL');
            $sheetHotel->setCellValue("M{$fila}", $totalGeneralSubtotal);
            $sheetHotel->setCellValue("N{$fila}", $totalGeneralIva);
            $sheetHotel->setCellValue("O{$fila}", $totalGeneralTotal);
            $sheetHotel->getStyle("A{$fila}:W{$fila}")->getFont()->setBold(true);
            $sheetHotel->getStyle("A{$fila}:W{$fila}")->getAlignment()
                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)
                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $sheetHotel->getStyle("A{$fila}:W{$fila}")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D46227');
        


        $highestRow = $sheetHotel->getHighestRow();

        $monedaColumnas = ['M', 'N', 'O'];

        foreach ($monedaColumnas as $col) {
            $sheetHotel->getStyle("$col" . "6:$col" . $highestRow)
                ->getNumberFormat()
                ->setFormatCode('"$"#,##0.00'); // Puedes cambiar a '_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)' si quieres formato contable
        };

         }







        // ====================================
        // Hoja 4: REEMBOLSOS
        // ====================================



        if ($hasReembolsos) {
            $sheetReembolsos = $spreadsheet->createSheet();
            $sheetReembolsos->setTitle("Reembolsos");



            // Logo
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo Empresa');
            $drawing->setDescription('Logo');
            $drawing->setPath(__DIR__ . '/../Assets/images/ldr.png');
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheetReembolsos);

            // Título
            $sheetReembolsos->mergeCells('D2:F2');
            $sheetReembolsos->setCellValue('D2', 'Reporte de Reembolsos');
            $sheetReembolsos->getStyle('D2')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('0F243E');
            $sheetReembolsos->getStyle('D2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Encabezados
            $headersReembolsos = [
                'Folio',
                'Solicitante',
                'Centro de Costo inicial',
                'Centro de Costo final',
                'Motivo',
                'Fecha Solicitud',
                'Subtotal',
                'Iva',
                'Total',
                'Conceptos',
                'Tipo comprobante',
                'XML',
                'PDF',
                'FOLIO FISCAL',
                'FOLIO FACTURA',
                'FECHA FACTURA',
                'DESCRIPCIÓN COMPROBANTE',
                'RFC PROVEEDOR',
                'PROVEEDOR',
                'TIPO DE RELACION',
                'CFDI RELACIONADO',
                'LUGAR DE EXPEDICIÓN'

            ];


            $headersReembolsos = array_map('strtoupper', $headersReembolsos);

            $sheetReembolsos->fromArray($headersReembolsos, null, 'A5');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headersReembolsos));
            $sheetReembolsos->getStyle("A5:{$lastCol}5")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheetReembolsos->getStyle("A5:{$lastCol}5")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('0F243E');
            $sheetReembolsos->getStyle("A5:{$lastCol}5")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Ajustar ancho columnas
            for ($col = 1; $col <= count($headersReembolsos); $col++) {
                $sheetReembolsos->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
            }

            $fila = 6; // Fila inicial
            $totalGeneralF = 0;
            $totalGeneralG = 0;
            $totalGeneralH = 0;

            foreach ($reembolsos as $reembolso) {
                $facturas = $reembolso['facturas_reembolsos'] ?? [];
                $inicioBloque = $fila; // Guardamos dónde empieza el bloque para luego fusionar
                $subtotalF = 0;
                $subtotalG = 0;
                $subtotalH = 0;

                if (!empty($facturas) && is_array($facturas)) {
                    foreach ($facturas as $index => $factura) {
                        // Si es la primera fila, guardamos valores en A-E
                        if ($index === 0) {
                            $sheetReembolsos->setCellValue("A$fila", $reembolso['folio'] ?? '');
                            $sheetReembolsos->setCellValue("B$fila", $reembolso['solicitante'] ?? '');
                            $sheetReembolsos->setCellValue("C$fila", $reembolso['centro_costo'] ?? '');
                            $sheetReembolsos->setCellValue("D$fila", $reembolso['centro_costo_final'] ?? '');
                            $sheetReembolsos->setCellValue("E$fila", $reembolso['motivo'] ?? '');
                            $sheetReembolsos->setCellValue("F$fila", $reembolso['fechacreacion'] ?? '');
                        }

                        // Facturas
                        $sheetReembolsos->setCellValue("G$fila", $factura['subtotal'] ?? 0);
                        $sheetReembolsos->setCellValue("H$fila", $factura['iva'] ?? 0);
                        $sheetReembolsos->setCellValue("I$fila", $factura['total'] ?? 0);
                        $sheetReembolsos->setCellValue("J$fila", $factura['concepto'] ?? '');
                        $sheetReembolsos->setCellValue("K$fila", $factura['tipo'] ?? '');


                        // $sheetReembolsos->setCellValue("I$fila", $factura['rutaxml'] ?? '');


                        $rutaXMLR = trim($factura['rutaxml'] ?? '');
                        if ($rutaXMLR !== '') {
                            $urlXMLR = $rutaReembolsosXml . $rutaXMLR; // ruta completa al archivo XML
                            $sheetReembolsos->setCellValue("L$fila", 'VER XML'); // Texto de la celda
                            $sheetReembolsos->getCell("L$fila")->getHyperlink()->setUrl($urlXMLR); // Agrega el link
                            $sheetReembolsos->getStyle("L$fila")->applyFromArray($estiloEnlace); // Aplica estilo
                        } else {
                            $sheetReembolsos->setCellValue("L$fila", ''); // Celda vacía si no hay XML
                        }

                        // $sheetReembolsos->setCellValue("J$fila", $factura['rutapdf'] ?? '');

                        $rutaPDFR = trim($factura['rutapdf'] ?? '');
                        if ($rutaPDFR !== '') {
                            $urlXMLR = $rutaReembolsosPdf . $rutaPDFR; // ruta completa al archivo XML
                            $sheetReembolsos->setCellValue("M$fila", 'VER PDF / TICKET'); // Texto de la celda
                            $sheetReembolsos->getCell("M$fila")->getHyperlink()->setUrl($urlXMLR); // Agrega el link
                            $sheetReembolsos->getStyle("M$fila")->applyFromArray($estiloEnlace); // Aplica estilo
                        } else {
                            $sheetReembolsos->setCellValue("M$fila", ''); // Celda vacía si no hay XML
                        }




                        $sheetReembolsos->setCellValue("N$fila", $factura['uuid'] ?? '');
                        $sheetReembolsos->setCellValue("O$fila", $factura['folio_factura'] ?? '');
                        $sheetReembolsos->setCellValue("P$fila", $factura['fechafactura'] ?? '');
                        $sheetReembolsos->setCellValue("Q$fila", $factura['descripcion'] ?? '');
                        $sheetReembolsos->setCellValue("R$fila", $factura['rfcproveedor'] ?? '');
                        $sheetReembolsos->setCellValue("S$fila", $factura['proveedor'] ?? '');


                        // Catálogo de tipo relación
                        $catalogoRelacionRem = [
                            '01' => 'Nota de crédito de los documentos relacionados',
                            '02' => 'Nota de débito de los documentos relacionados',
                            '03' => 'Devolución de mercancía sobre facturas o traslados previos',
                            '04' => 'Sustitución de los CFDI previos',
                            '05' => 'Traslados de mercancías facturados previamente',
                            '06' => 'Factura generada por los traslados previos',
                            '07' => 'CFDI por aplicación de anticipo',
                        ];

                        // Valor del tiporelacion (puede venir vacío o no definido)
                        $codigoRelacionrem = $factura['tiporelacion'] ?? '';

                        // Buscar la descripción, si no existe usar el mismo código o vacío
                        $descripcionRelacionrem = $catalogoRelacionRem[$codigoRelacionrem] ?? '';

                        // Mandar la descripción a Excel
                        $sheetReembolsos->setCellValue("T$fila", $descripcionRelacionrem);

                        $sheetReembolsos->setCellValue("U$fila", $factura['cfdirelacionado'] ?? '');
                        $sheetReembolsos->setCellValue("V$fila", $factura['lugarexpedicion'] ?? '');

                        // Acumulamos subtotales
                        $subtotalF += (float)($factura['subtotal'] ?? 0);
                        $subtotalG += (float)($factura['iva'] ?? 0);
                        $subtotalH += (float)($factura['total'] ?? 0);

                        $fila++;
                    }

                    // Fusionar A–E para este bloque
                    if ($fila - $inicioBloque > 1) {
                        foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
                            $sheetReembolsos->mergeCells("$col$inicioBloque:$col" . ($fila - 1));
                            $sheetReembolsos->getStyle("$col$inicioBloque:$col" . ($fila - 1))
                                ->getAlignment()
                                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                        }
                    }

                    // Agregar fila de SUBTOTAL
                    $sheetReembolsos->setCellValue("E$fila", 'SUBTOTAL');
                    $sheetReembolsos->setCellValue("G$fila", $subtotalF);
                    $sheetReembolsos->setCellValue("H$fila", $subtotalG);
                    $sheetReembolsos->setCellValue("I$fila", $subtotalH);

                    // Estilo a la fila subtotal
                    $sheetReembolsos->getStyle("A$fila:V$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FDE9D9'); // gris claro
                    $sheetReembolsos->getStyle("A$fila:V$fila")->getFont()->setBold(true);

                    $fila++;

                    // Sumar al total general
                    $totalGeneralF += $subtotalF;
                    $totalGeneralG += $subtotalG;
                    $totalGeneralH += $subtotalH;
                } else {
                    // Caso sin facturas
                    $sheetReembolsos->setCellValue("A$fila", $reembolso['folio'] ?? '');
                    $sheetReembolsos->setCellValue("B$fila", $reembolso['solicitante'] ?? '');
                    $sheetReembolsos->setCellValue("C$fila", $reembolso['centro_costo'] ?? '');
                    $sheetReembolsos->setCellValue("D$fila", $reembolso['centro_costo_final'] ?? '');
                    $sheetReembolsos->setCellValue("E$fila", $reembolso['motivo'] ?? '');
                    $sheetReembolsos->setCellValue("F$fila", $reembolso['fechacreacion'] ?? '');
                    $fila++;
                }
            }


            // Fila final de TOTAL general
            $sheetReembolsos->setCellValue("E$fila", 'TOTAL');
            $sheetReembolsos->setCellValue("G$fila", $totalGeneralF);
            $sheetReembolsos->setCellValue("H$fila", $totalGeneralG);
            $sheetReembolsos->setCellValue("I$fila", $totalGeneralH);

            // Estilo a la fila total
            $sheetReembolsos->getStyle("A$fila:V$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D46227'); // gris más fuerte
            $sheetReembolsos->getStyle("A$fila:V$fila")->getFont()->setBold(true);

            // Formato de miles con comas para F, G, H
            $sheetReembolsos->getStyle("F6:H$fila")->getNumberFormat()->setFormatCode('#,##0.00');

            $highestRow = $sheetReembolsos->getHighestRow();
            $monedaColumnas = ['G', 'H', 'I'];

            foreach ($monedaColumnas as $col) {
                $sheetReembolsos->getStyle("$col" . "6:$col" . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('"$"#,##0.00'); // Puedes cambiar a '_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)' si quieres formato contable
            };
        }











        // ====================================
        // Hoja 5: TARJETAS
        // ====================================



        if ($hasTarjetas) {
            $sheetTarjetas = $spreadsheet->createSheet();
            $sheetTarjetas->setTitle("Comprobaciones Clara");

            // Logo
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo Empresa');
            $drawing->setDescription('Logo');
            $drawing->setPath(__DIR__ . '/../Assets/images/ldr.png');
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheetTarjetas);

            // Título
            $sheetTarjetas->mergeCells('D2:F2');
            $sheetTarjetas->setCellValue('D2', 'Reporte de Comprobaciones Clara');
            $sheetTarjetas->getStyle('D2')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('0F243E');
            $sheetTarjetas->getStyle('D2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Encabezados
            $headersTarjetas = [
                'Folio',
                'Solicitante',
                'Centro de Costo inicial',
                'Centro de Costo final',
                'Motivo',
                'Fecha Solicitud',

                'Registro por',
                'Fecha Compra',
                'Aerolinea',
                'Clave de Reservación',
                'Ruta/destino',
                'Fecha de Viaje',
                'Horario de Salida',
                'Fecha de regreso',
                'Horario de regreso',
                'Deducible',
                'Observaciones',
                'Aprobacion',

                'Subtotal',
                'Iva',
                'Total',
                'Concepto',
                'XML',
                'PDF',
                'Estado',
                'FOLIO FISCAL',
                'FOLIO FACTURA',
                'FECHA FACTURA',
                'DESCRIPCIÓN COMPROBANTE',
                'RFC PROVEEDOR',
                'PROVEEDOR',
                'TIPO DE RELACION',
                ' CFDI RELACIONADO',
                'LUGAR DE EXPEDICIÓN'

            ];


            $headersTarjetas = array_map('strtoupper', $headersTarjetas);

            $sheetTarjetas->fromArray($headersTarjetas, null, 'A5');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headersTarjetas));
            $sheetTarjetas->getStyle("A5:{$lastCol}5")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheetTarjetas->getStyle("A5:{$lastCol}5")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('0F243E');
            $sheetTarjetas->getStyle("A5:{$lastCol}5")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Ajustar ancho columnas
            for ($col = 1; $col <= count($headersTarjetas); $col++) {
                $sheetTarjetas->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
            }

            $fila = 6; // Fila inicial
            $totalGeneralF = 0;
            $totalGeneralG = 0;
            $totalGeneralH = 0;

            foreach ($tarjetas as $tarjeta) {
                $facturas = $tarjeta['facturas_comprobaciones_clara'] ?? [];
                $inicioBloque = $fila; // Guardamos dónde empieza el bloque para luego fusionar
                $subtotalF = 0;
                $subtotalG = 0;
                $subtotalH = 0;

                if (!empty($facturas) && is_array($facturas)) {
                    foreach ($facturas as $index => $factura) {
                        // Si es la primera fila, guardamos valores en A-E
                        if ($index === 0) {
                            $sheetTarjetas->setCellValue("A$fila", $tarjeta['folio'] ?? '');
                            $sheetTarjetas->setCellValue("B$fila", $tarjeta['solicitante'] ?? '');
                            $sheetTarjetas->setCellValue("C$fila", $tarjeta['centro_costo'] ?? '');
                            $sheetTarjetas->setCellValue("D$fila", $tarjeta['centro_costo_final'] ?? '');
                            $sheetTarjetas->setCellValue("E$fila", $tarjeta['motivo'] ?? '');
                            $sheetTarjetas->setCellValue("F$fila", $tarjeta['fechacreacion'] ?? '');

                            // $sheetTarjetas->setCellValue("G$fila", $tarjeta['masivo'] ?? '');



                            // 🟢 Condición para la columna G
                            $valorMasivo = isset($tarjeta['masivo']) && strtoupper(trim($tarjeta['masivo'])) === 'SI'
                                ? 'POR CARGA MASIVA'
                                : 'CARGA INDIVIDUAL';

                            $sheetTarjetas->setCellValue("G$fila", $valorMasivo);






                            $sheetTarjetas->setCellValue("H$fila", $tarjeta['fecha_compra'] ?? '');
                            $sheetTarjetas->setCellValue("I$fila", $tarjeta['aerolinea'] ?? '');
                            $sheetTarjetas->setCellValue("J$fila", $tarjeta['clave_reservacion'] ?? '');
                            $sheetTarjetas->setCellValue("K$fila", $tarjeta['lugar_destino'] ?? '');
                            $sheetTarjetas->setCellValue("L$fila", $tarjeta['fecha_salida'] ?? '');
                            $sheetTarjetas->setCellValue("M$fila", $tarjeta['horario_salida'] ?? '');
                            $sheetTarjetas->setCellValue("N$fila", $tarjeta['fecha_regreso'] ?? '');
                            $sheetTarjetas->setCellValue("O$fila", $tarjeta['horario_regreso'] ?? '');
                            $sheetTarjetas->setCellValue("P$fila", $tarjeta['deducible'] ?? '');
                            $sheetTarjetas->setCellValue("Q$fila", $tarjeta['observaciones'] ?? '');
                            $sheetTarjetas->setCellValue("R$fila", $tarjeta['aprobado_por'] ?? '');
                        }

                        // Facturas
                        $sheetTarjetas->setCellValue("S$fila", $factura['subtotal'] ?? 0);
                        $sheetTarjetas->setCellValue("T$fila", $factura['iva'] ?? 0);
                        $sheetTarjetas->setCellValue("U$fila", $factura['total'] ?? 0);


                        // $sheetTarjetas->setCellValue("I$fila", $factura['rutaxml'] ?? '');

                        $sheetTarjetas->setCellValue("V$fila", $factura['concepto'] ?? '');


                        $rutaXMLR = trim($factura['rutaxml'] ?? '');
                        if ($rutaXMLR !== '') {
                            $urlXMLR = $rutaTarjetasClara . $rutaXMLR; // ruta completa al archivo XML
                            $sheetTarjetas->setCellValue("W$fila", 'Ver XML'); // Texto de la celda
                            $sheetTarjetas->getCell("W$fila")->getHyperlink()->setUrl($urlXMLR); // Agrega el link
                            $sheetTarjetas->getStyle("W$fila")->applyFromArray($estiloEnlace); // Aplica estilo
                        } else {
                            $sheetTarjetas->setCellValue("W$fila", ''); // Celda vacía si no hay XML
                        }

                        // $sheetTarjetas->setCellValue("J$fila", $factura['rutapdf'] ?? '');

                        $rutaPDFR = trim($factura['rutapdf'] ?? '');
                        if ($rutaPDFR !== '') {
                            $urlXMLR = $rutaTarjetasClara . $rutaPDFR; // ruta completa al archivo XML
                            $sheetTarjetas->setCellValue("X$fila", 'Ver PDF'); // Texto de la celda
                            $sheetTarjetas->getCell("X$fila")->getHyperlink()->setUrl($urlXMLR); // Agrega el link
                            $sheetTarjetas->getStyle("X$fila")->applyFromArray($estiloEnlace); // Aplica estilo
                        } else {
                            $sheetTarjetas->setCellValue("X$fila", ''); // Celda vacía si no hay XML
                        }


                      
                        $estatus = match ($factura['estado_documento'] ?? null) {
                            1 => 'PENDIENTE',
                            2 => 'RECHAZADO',
                            3 => 'APROBADO',
                            default => '', // vacío si no tiene valor o no coincide
                        };

                        $sheetTarjetas->setCellValue("Y$fila", $estatus);






                        $sheetTarjetas->setCellValue("Z$fila", $factura['uuid'] ?? '');
                        $sheetTarjetas->setCellValue("AA$fila", $factura['folio_factura'] ?? '');
                        $sheetTarjetas->setCellValue("AB$fila", $factura['fecha_factura'] ?? '');
                        $sheetTarjetas->setCellValue("AC$fila", $factura['descripcion'] ?? '');
                        $sheetTarjetas->setCellValue("AD$fila", $factura['rfcproveedor'] ?? '');
                        $sheetTarjetas->setCellValue("AE$fila", $factura['proveedor'] ?? '');


                        // Catálogo de tipo relación
                        $catalogoRelacionClara = [
                            '01' => 'Nota de crédito de los documentos relacionados',
                            '02' => 'Nota de débito de los documentos relacionados',
                            '03' => 'Devolución de mercancía sobre facturas o traslados previos',
                            '04' => 'Sustitución de los CFDI previos',
                            '05' => 'Traslados de mercancías facturados previamente',
                            '06' => 'Factura generada por los traslados previos',
                            '07' => 'CFDI por aplicación de anticipo',
                        ];

                        // Valor del tiporelacion (puede venir vacío o no definido)
                        $codigoRelacionClara = $factura['tiporelacion'] ?? '';

                        // Buscar la descripción, si no existe usar el mismo código o vacío
                        $descripcionRelacionclara = $catalogoRelacionClara[$codigoRelacionClara] ?? '';

                        // Mandar la descripción a Excel
                        $sheetTarjetas->setCellValue("AF$fila", $descripcionRelacionclara);

                        $sheetTarjetas->setCellValue("AG$fila", $factura['cfdirelacionado'] ?? '');
                        $sheetTarjetas->setCellValue("AH$fila", $factura['lugarexpedicion'] ?? '');






                        // Acumulamos subtotales
                        $subtotalF += (float)($factura['subtotal'] ?? 0);
                        $subtotalG += (float)($factura['iva'] ?? 0);
                        $subtotalH += (float)($factura['total'] ?? 0);

                        $fila++;
                    }

                    // Fusionar A–E para este bloque
                    if ($fila - $inicioBloque > 1) {
                        foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
                            $sheetTarjetas->mergeCells("$col$inicioBloque:$col" . ($fila - 1));
                            $sheetTarjetas->getStyle("$col$inicioBloque:$col" . ($fila - 1))
                                ->getAlignment()
                                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                        }
                    }

                    // Agregar fila de SUBTOTAL
                    $sheetTarjetas->setCellValue("R$fila", 'SUBTOTALES');
                    $sheetTarjetas->setCellValue("S$fila", $subtotalF);
                    $sheetTarjetas->setCellValue("T$fila", $subtotalG);
                    $sheetTarjetas->setCellValue("U$fila", $subtotalH);

                    // Estilo a la fila subtotal
                    $sheetTarjetas->getStyle("A$fila:U$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FDE9D9'); // gris claro
                    $sheetTarjetas->getStyle("A$fila:U$fila")->getFont()->setBold(true);

                    $fila++;

                    // Sumar al total general
                    $totalGeneralF += $subtotalF;
                    $totalGeneralG += $subtotalG;
                    $totalGeneralH += $subtotalH;
                } else {
                    // Caso sin facturas
                    $sheetTarjetas->setCellValue("A$fila", $tarjeta['folio'] ?? '');
                    $sheetTarjetas->setCellValue("B$fila", $tarjeta['solicitante'] ?? '');
                    $sheetTarjetas->setCellValue("C$fila", $tarjeta['centro_costo'] ?? '');
                    $sheetTarjetas->setCellValue("D$fila", $tarjeta['motivo'] ?? '');
                    $sheetTarjetas->setCellValue("E$fila", $tarjeta['fechacreacion'] ?? '');
                    $fila++;
                }
            }


            // Fila final de TOTAL general
            $sheetTarjetas->setCellValue("R$fila", 'TOTALES');
            $sheetTarjetas->setCellValue("S$fila", $totalGeneralF);
            $sheetTarjetas->setCellValue("T$fila", $totalGeneralG);
            $sheetTarjetas->setCellValue("U$fila", $totalGeneralH);

            // Estilo a la fila total
            $sheetTarjetas->getStyle("A$fila:U$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D46227'); // gris más fuerte
            $sheetTarjetas->getStyle("A$fila:U$fila")->getFont()->setBold(true);

            // Formato de miles con comas para F, G, H
            $sheetTarjetas->getStyle("F6:H$fila")->getNumberFormat()->setFormatCode('#,##0.00');



            $highestRow = $sheetTarjetas->getHighestRow();
            $monedaColumnas = ['P', 'S', 'T', 'U'];

            foreach ($monedaColumnas as $col) {
                $sheetTarjetas->getStyle("$col" . "6:$col" . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('"$"#,##0.00'); // Puedes cambiar a '_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)' si quieres formato contable
            };
        }




















        // ====================================
        // Hoja 5: POVENTA
        // ====================================



        if ($hasPosventa) {
            $sheetPosventa = $spreadsheet->createSheet();
            $sheetPosventa->setTitle("Posventa");

            // Logo
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setName('Logo Empresa');
            $drawing->setDescription('Logo');
            $drawing->setPath(__DIR__ . '/../Assets/images/ldr.png');
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheetPosventa);

            // Título
            $sheetPosventa->mergeCells('D2:F2');
            $sheetPosventa->setCellValue('D2', 'Reporte de Posventa');
            $sheetPosventa->getStyle('D2')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('0F243E');
            $sheetPosventa->getStyle('D2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Encabezados
            $headersPosventa = [
                'Folio',
                'Solicitante',
                'Centro de Costo inicial',
                'Centro de Costo final',
                'Motivo',
                'Fecha Solicitud',
                'Subtotal',
                'Iva',
                'Total',
                'Conceptos',
                'Tipo comprobante',
                'XML',
                'PDF',
                'ESTADO DOCUMENTO',
                'COMENTARIO COMPRAS',
                'FOLIO FISCAL',
                'FOLIO FACTURA',
                'FECHA FACTURA',
                'DESCRIPCIÓN COMPROBANTE',
                'RFC PROVEEDOR',
                'PROVEEDOR',
                'TIPO DE RELACION',
                'CFDI RELACIONADO',
                'LUGAR DE EXPEDICIÓN'

            ];


            $headersPosventa = array_map('strtoupper', $headersPosventa);

            $sheetPosventa->fromArray($headersPosventa, null, 'A5');
            $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headersPosventa));
            $sheetPosventa->getStyle("A5:{$lastCol}5")->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
            $sheetPosventa->getStyle("A5:{$lastCol}5")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('0F243E');
            $sheetPosventa->getStyle("A5:{$lastCol}5")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

            // Ajustar ancho columnas
            for ($col = 1; $col <= count($headersPosventa); $col++) {
                $sheetPosventa->getColumnDimension(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col))->setAutoSize(true);
            }

            $fila = 6; // Fila inicial
            $totalGeneralF = 0;
            $totalGeneralG = 0;
            $totalGeneralH = 0;

            foreach ($posventa as $posvent) {
                $facturas = $posvent['facturas_posventa'] ?? [];
                $inicioBloque = $fila; // Guardamos dónde empieza el bloque para luego fusionar
                $subtotalF = 0;
                $subtotalG = 0;
                $subtotalH = 0;

                if (!empty($facturas) && is_array($facturas)) {
                    foreach ($facturas as $index => $factura) {
                        // Si es la primera fila, guardamos valores en A-E
                        if ($index === 0) {
                            $sheetPosventa->setCellValue("A$fila", $posvent['folio'] ?? '');
                            $sheetPosventa->setCellValue("B$fila", $posvent['solicitante'] ?? '');
                            $sheetPosventa->setCellValue("C$fila", $posvent['centro_costo'] ?? '');
                            $sheetPosventa->setCellValue("D$fila", $posvent['centro_costo_final'] ?? '');
                            // $sheetPosventa->setCellValue("E$fila", $posvent['motivo'] ?? '');
                            $sheetPosventa->setCellValue("F$fila", $posvent['fechacreacion'] ?? '');
                        }

                        // Facturas
                        $sheetPosventa->setCellValue("G$fila", $factura['subtotal'] ?? 0);
                        $sheetPosventa->setCellValue("H$fila", $factura['iva'] ?? 0);
                        $sheetPosventa->setCellValue("I$fila", $factura['total'] ?? 0);
                        $sheetPosventa->setCellValue("J$fila", $factura['concepto'] ?? '');




                        // $sheetPosventa->setCellValue("I$fila", $factura['rutaxml'] ?? '');

                        $tipoFactura = strtolower(trim($factura['tipo'] ?? ''));

                        // Mostrar texto descriptivo en columna K
                        if ($tipoFactura === 'xml') {
                            $sheetPosventa->setCellValue("K$fila", 'FACTURA');
                        } elseif ($tipoFactura === 'ticket') {
                            $sheetPosventa->setCellValue("K$fila", 'TICKET');
                        } else {
                            // Si viene vacío o algo diferente
                            $sheetPosventa->setCellValue("K$fila", '');
                        }


                        $tipoFactura = strtolower(trim($factura['tipo'] ?? ''));

                        // --- RUTA XML ---
                        $rutaXMLR = trim($factura['rutaxml'] ?? '');
                        if ($tipoFactura === 'xml' && $rutaXMLR !== '') {
                            $urlXMLR = $rutaPosventaDocs . $rutaXMLR;
                            $sheetPosventa->setCellValue("L$fila", 'VER XML');
                            $sheetPosventa->getCell("L$fila")->getHyperlink()->setUrl($urlXMLR);
                            $sheetPosventa->getStyle("L$fila")->applyFromArray($estiloEnlace);
                        } else {
                            // Si es ticket o no hay XML, dejar vacío
                            $sheetPosventa->setCellValue("L$fila", '');
                        }

                        // --- RUTA PDF / TICKET ---
                        $rutaPDFR = trim($factura['rutapdf'] ?? '');
                        if ($rutaPDFR !== '') {
                            $urlPDFR = $rutaPosventaDocs . $rutaPDFR;

                            // Texto depende del tipo
                            $textoColM = ($tipoFactura === 'ticket') ? 'VER TICKET' : 'VER PDF';

                            $sheetPosventa->setCellValue("M$fila", $textoColM);
                            $sheetPosventa->getCell("M$fila")->getHyperlink()->setUrl($urlPDFR);
                            $sheetPosventa->getStyle("M$fila")->applyFromArray($estiloEnlace);
                        } else {
                            $sheetPosventa->setCellValue("M$fila", '');
                        }



                        $estatus = match ($factura['estatus'] ?? null) {
                            1 => 'PENDIENTE',
                            2 => 'RECHAZADO',
                            3 => 'APROBADO',
                            4 => 'PENDIENTE DE REENVÍO',
                            default => '', // vacío si no tiene valor o no coincide
                        };

                        $sheetPosventa->setCellValue("N$fila", $estatus);

                        $sheetPosventa->setCellValue("O$fila", $factura['comentarios'] ?? '');


                        $sheetPosventa->setCellValue("P$fila", $factura['uuid'] ?? '');
                        $sheetPosventa->setCellValue("Q$fila", $factura['folio_factura'] ?? '');
                        $sheetPosventa->setCellValue("R$fila", $factura['fechafactura'] ?? '');
                        $sheetPosventa->setCellValue("S$fila", $factura['descripcion'] ?? '');
                        $sheetPosventa->setCellValue("T$fila", $factura['rfcproveedor'] ?? '');
                        $sheetPosventa->setCellValue("U$fila", $factura['proveedor'] ?? '');


                        // Catálogo de tipo relación
                        $catalogoRelacionRem = [
                            '01' => 'Nota de crédito de los documentos relacionados',
                            '02' => 'Nota de débito de los documentos relacionados',
                            '03' => 'Devolución de mercancía sobre facturas o traslados previos',
                            '04' => 'Sustitución de los CFDI previos',
                            '05' => 'Traslados de mercancías facturados previamente',
                            '06' => 'Factura generada por los traslados previos',
                            '07' => 'CFDI por aplicación de anticipo',
                        ];

                        // Valor del tiporelacion (puede venir vacío o no definido)
                        $codigoRelacionrem = $factura['tiporelacion'] ?? '';

                        // Buscar la descripción, si no existe usar el mismo código o vacío
                        $descripcionRelacionrem = $catalogoRelacionRem[$codigoRelacionrem] ?? '';

                        // Mandar la descripción a Excel
                        $sheetPosventa->setCellValue("V$fila", $descripcionRelacionrem);

                        $sheetPosventa->setCellValue("W$fila", $factura['cfdirelacionado'] ?? '');
                        $sheetPosventa->setCellValue("X$fila", $factura['lugarexpedicion'] ?? '');

                        // Acumulamos subtotales
                        $subtotalF += (float)($factura['subtotal'] ?? 0);
                        $subtotalG += (float)($factura['iva'] ?? 0);
                        $subtotalH += (float)($factura['total'] ?? 0);

                        $fila++;
                    }

                    // Fusionar A–E para este bloque
                    if ($fila - $inicioBloque > 1) {
                        foreach (['A', 'B', 'C', 'D', 'E'] as $col) {
                            $sheetPosventa->mergeCells("$col$inicioBloque:$col" . ($fila - 1));
                            $sheetPosventa->getStyle("$col$inicioBloque:$col" . ($fila - 1))
                                ->getAlignment()
                                ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
                                ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                        }
                    }

                    // Agregar fila de SUBTOTAL
                    $sheetPosventa->setCellValue("E$fila", 'SUBTOTAL');
                    $sheetPosventa->setCellValue("G$fila", $subtotalF);
                    $sheetPosventa->setCellValue("H$fila", $subtotalG);
                    $sheetPosventa->setCellValue("I$fila", $subtotalH);

                    // Estilo a la fila subtotal
                    $sheetPosventa->getStyle("A$fila:X$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                        ->getStartColor()->setRGB('FDE9D9'); // gris claro
                    $sheetPosventa->getStyle("A$fila:X$fila")->getFont()->setBold(true);

                    $fila++;

                    // Sumar al total general
                    $totalGeneralF += $subtotalF;
                    $totalGeneralG += $subtotalG;
                    $totalGeneralH += $subtotalH;
                } else {
                    // Caso sin facturas
                    $sheetPosventa->setCellValue("A$fila", $posvent['folio'] ?? '');
                    $sheetPosventa->setCellValue("B$fila", $posvent['solicitante'] ?? '');
                    $sheetPosventa->setCellValue("C$fila", $posvent['centro_costo'] ?? '');
                    $sheetPosventa->setCellValue("D$fila", $posvent['centro_costo_final'] ?? '');
                    $sheetPosventa->setCellValue("E$fila", $posvent['motivo'] ?? '');
                    $sheetPosventa->setCellValue("F$fila", $posvent['fechacreacion'] ?? '');
                    $fila++;
                }
            }


            // Fila final de TOTAL general
            $sheetPosventa->setCellValue("E$fila", 'TOTAL');
            $sheetPosventa->setCellValue("G$fila", $totalGeneralF);
            $sheetPosventa->setCellValue("H$fila", $totalGeneralG);
            $sheetPosventa->setCellValue("I$fila", $totalGeneralH);

            // Estilo a la fila total
            $sheetPosventa->getStyle("A$fila:X$fila")->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setRGB('D46227'); // gris más fuerte
            $sheetPosventa->getStyle("A$fila:X$fila")->getFont()->setBold(true);

            // Formato de miles con comas para F, G, H
            $sheetPosventa->getStyle("F6:H$fila")->getNumberFormat()->setFormatCode('#,##0.00');

            $highestRow = $sheetPosventa->getHighestRow();
            $monedaColumnas = ['G', 'H', 'I'];

            foreach ($monedaColumnas as $col) {
                $sheetPosventa->getStyle("$col" . "6:$col" . $highestRow)
                    ->getNumberFormat()
                    ->setFormatCode('"$"#,##0.00'); // Puedes cambiar a '_("$"* #,##0.00_);_("$"* \(#,##0.00\);_("$"* "-"??_);_(@_)' si quieres formato contable
            };
        }








        // ====================================
        // Exportar
        // ====================================
        ob_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="reporte_viaticos.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }







	// public function ventasMes()
	// {
	// 	if ($_POST) {
	// 		$grafica = "ventasMes";
	// 		$nFecha = str_replace(" ", "", $_POST['fecha']);
	// 		$arrFecha = explode('-', $nFecha);
	// 		$mes = $arrFecha[0];
	// 		$anio = $arrFecha[1];
	// 		$pagos = $this->model->selectVentasMes($anio, $mes);
	// 		$script = getFile("Template/Modals/graficas", $pagos);
	// 		echo $script;
	// 		die();
	// 	}
	// }
	// public function ventasAnio()
	// {
	// 	if ($_POST) {
	// 		$grafica = "ventasAnio";
	// 		$anio = intval($_POST['anio']);
	// 		$pagos = $this->model->selectVentasAnio($anio);
	// 		$script = getFile("Template/Modals/graficas", $pagos);
	// 		echo $script;
	// 		die();
	// 	}
	// }
}
