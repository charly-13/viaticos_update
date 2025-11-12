<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aviso de solicitud con retraso</title>
<style>
    body {
        font-family: Arial, sans-serif;
        color: #444444;
        margin: 0;
        padding: 0;
        background-color: #f7f7f7;
    }
    table {
        max-width: 600px;
        margin: auto;
        background-color: #ffffff;
        border-collapse: collapse;
    }
    h1 {
        color: #e97e2e;
        font-size: 24px;
        margin: 0;
        padding: 20px;
    }
    p {
        font-size: 15px;
        line-height: 1.5;
        margin: 10px 20px;
    }
    .info-table {
        width: 100%;
        border-top: 1px solid #ddd;
        border-bottom: 1px solid #ddd;
        margin: 20px 0;
    }
    .info-table td {
        padding: 8px 20px;
        font-size: 14px;
    }
    .info-label {
        font-weight: bold;
        color: #001d35;
    }
    .btn {
        display: inline-block;
        padding: 12px 24px;
        margin: 20px auto;
        background-color: #001d35;
        color: #ffffff;
        text-decoration: none;
        font-weight: bold;
        border-radius: 4px;
    }
    .footer {
        font-size: 12px;
        color: #888888;
        text-align: center;
        padding: 15px;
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
                <p>Estimado(a) <strong><?= $data['nombreUsuario'] ?></strong>,</p>
                <p>Hemos detectado que la siguiente solicitud de viáticos presenta <strong><?= $data['diasRetraso'] ?> día(s) de retraso</strong> en la entrega de comprobantes.</p>
                

<p style="color:#d9534f; font-weight:bold; margin:10px 20px;">
    Recuerda que solo tienes <strong>5 días naturales</strong> a partir de la fecha de regreso 
    para adjuntar tus comprobantes de gasto
</p>



                <table class="info-table">
                    <tr>
                        <td class="info-label">Folio:</td>
                        <td><?= $data['codigoSolicitud'] ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Estado:</td>
                        <td>Faltan comprobantes</td>
                    </tr>
                    <tr>
                        <td class="info-label">Días de retraso:</td>
                        <td><?= $data['diasRetraso'] ?></td>
                    </tr>
                </table>

                <p>Para adjuntar los comprobantes pendientes, por favor ingrese al siguiente enlace:</p>

                <!-- Botón seguro y compatible -->
                <p style="text-align:center;">
                    <a href="<?= $data['url'] ?>" target="_blank" class="btn">
                        ADJUNTAR COMPROBANTES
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
</html>


