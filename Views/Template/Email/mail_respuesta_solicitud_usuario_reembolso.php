<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<title>Recuperar cuenta</title>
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
    <table>
        <tr>
            <td align="center" bgcolor="#ffffff">
             
            </td>
        </tr>
        <tr>
            <td>
                <p>Estimado(a)</strong>,</p>
                <p> <?= $data['respuesta']; ?> </p>
                
                <table class="info-table">

                </table>

                <p>Si deseas consultar los comentarios o el estado de tu solicitud, puedes hacerlo ingresando desde el siguiente botón:</p>

                <!-- Botón seguro y compatible -->
                <p style="text-align:center;">
                    <a href="<?= $data['url_recovery'] ?>" target="_blank" class="btn">
                        CONSULTAR
                    </a>
                </p>

                <p>Le agradecemos su pronta atención para evitar retrasos adicionales.</p>

                <div class="footer">
                    <p><a href="<?= WEB_EMPRESA ?>" target="_blank"><?= WEB_EMPRESA ?></a></p>
                    <p>Este es un mensaje automático. Por favor, no responda a este correo.</p>
                </div>
            </td>
        </tr>
    </table>
</body>





	</table>
    
</body>
</html>