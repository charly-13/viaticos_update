<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>Solicitud</title>
	<style type="text/css">
		p{
			font-family: arial;
			letter-spacing: 1px;
			color: #7f7f7f;
			font-size: 15px;
		}
		a{
			color: #e97e2e;
			font-family: arial;
			text-decoration: none;
			text-align: center;
			display: block;
			font-size: 18px;
		}
		.x_sgwrap p{
			font-size: 20px;
		    line-height: 32px;
		    color: #001d35;
		    font-family: arial;
		    text-align: center;
		}
		.x_title_gray {
		    color: #e97e2e;
		    padding: 5px 0;
		    font-size: 15px;
			border-top: 1px solid #CCC;
		}
		.x_title_blue {
		    padding: 08px 0;
		    line-height: 25px;
		    text-transform: uppercase;
			border-bottom: 1px solid #CCC;
		}
		.x_title_blue h1{
			color: #e97e2e;
			font-size: 25px;
			font-family: 'arial';
		}
		.x_bluetext {
		    color: #244180 !important;
		}
		.x_title_gray a{
			text-align: center;
			padding: 10px;
			margin: auto;
			color: #00639b;
		}
		.x_text_white a{
			color: #FFF;
		}
		.x_button_link {
		    width: 100%;
			max-width: 470px;
		    height: 40px;
		    display: block;
		    color: #FFF;
		    margin: 20px auto;
		    line-height: 40px;
		    text-transform: uppercase;
		    font-family: Arial Black,Arial Bold,Gadget,sans-serif;
		}
		.x_link_blue {
		    background-color: #001d35;
		}
		.x_textwhite {
		    background-color: rgb(50, 67, 128);
		    color: #ffffff;
		    padding: 10px;
		    font-size: 15px;
		    line-height: 20px;
		}
	</style>
</head>
<body>
	<table align="center" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="text-align:center;">
		<tbody>
			<tr>
				<td>
					<div class="x_sgwrap x_title_blue">
						<h1><?= NOMBRE_EMPESA ?></h1>
					</div>
				</td>
			</tr>
			<tr>
				<td>
					<div class="x_sgwrap">
						<p>Estimado(a)</p>
					</div>
					<p>El área de compras ha solicitado la devolución de viáticos por un monto de <strong><?= $data['monto']; ?> MXN</strong></p>
					<p><?= $data['texto']; ?></p>
					<!-- <p>Para adjuntar el comprobante de transferencia o depósito correspondiente, haz clic en el siguiente botón.</p> -->
					<p class="x_text_white">
					<!-- <a href="<?= $data['url_recovery']; ?>" target="_blank" class="x_button_link x_link_blue">  Adjuntar devolución</a> -->
					</p>
					<br>

					          <!-- ✅ BOTÓN COMPATIBLE CON OUTLOOK -->
          <table border="0" cellspacing="0" cellpadding="0" align="center" style="margin: 20px auto;">
            <tr>
              <td align="center" bgcolor="#001d35" style="border-radius: 4px;">
                <a href="<?= $data['url_recovery']; ?>" target="_blank" 
                   style="font-size: 16px; font-family: Arial, sans-serif; color: #ffffff; text-decoration: none; 
                          padding: 12px 24px; display: inline-block; font-weight: bold;">
                  GESTIONAR
                </a>
              </td>
            </tr>
          </table>
				
					<p class="x_title_gray"><a href="https://www.ldrsolutions.mx/" target="_blanck"><?= WEB_EMPRESA; ?></a></p>
				</td>
			</tr>
		</tbody>
	</table>
</body>
</html>



