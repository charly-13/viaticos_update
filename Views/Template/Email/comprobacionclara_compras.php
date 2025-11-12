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
        color: #D46227;
    }
    .btn {
        display: inline-block;
        padding: 12px 24px;
        margin: 20px auto;
        background-color: #021749ff;
        color: #ffffff !important;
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
            <td align="center" bgcolor="#ffffff" style="padding: 20px;">
                <img src="https://viaticos.ldrhumanresources.com/viaticos/Assets/images/Logotipo_Naranja.png" 
                     alt="Logotipo" 
                     width="140" 
                     style="display: block; margin: auto;">
            </td>
        </tr>
        <tr>
            <td>
                <p>Estimado(a) <strong>,</strong></p>
                 
                <p>Se ha registrado una Solicitud de <strong>Comprobación de gastos Clara,</strong> la cual ya ha sido revisada y aprobada por los jefes superiores./p>

                
                <table class="info-table">
                    <tr>
                        <td class="info-label">Estado actual:</td>
                        <td><strong>Revisión Pendiente</strong></td>
                    </tr>
                </table>

                <!-- Botón seguro y compatible -->
                <p style="text-align:center;">
                    <a href="<?= $data['url_recovery'] ?>" target="_blank" class="btn">
                        CONSULTAR
                    </a>
                </p>

                <p>Agradecemos de antemano tu atención oportuna para evitar posibles retrasos en el proceso.</p>

                <div class="footer">
                    <p><a href="<?= WEB_EMPRESA ?>" target="_blank"><?= WEB_EMPRESA ?></a></p>
                    <p>Este es un mensaje automático. Por favor, no respondas a este correo.</p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
