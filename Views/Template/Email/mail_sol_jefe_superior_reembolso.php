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
      <p>Estimado(a) <strong><?= $data['nombre_usuario'] ?? '' ?></strong>,</p>

              <p>
            Se ha generado una <strong>solicitud de reembolso </strong> que requiere su revisión.
            Usted podrá <strong>aprobar</strong> o <strong>rechazar</strong> dicha solicitud desde nuestro sistema.
        </p>

      <p>
        Para continuar con el proceso, por favor acceda al botón
        <strong>"Consultar Solicitud"</strong> 
      </p>

      <table class="info-table" style="margin-top: 15px; border-collapse: collapse;">
        <tr>
          <td class="info-label" style="padding: 6px 10px; color: #555;">Estado actual:</td>
          <td style="padding: 6px 10px;"><strong>Solicitud Pendiente</strong></td>
        </tr>

                <tr>
          <td class="info-label" style="padding: 6px 10px; color: #555;">Folio:</td>
          <td style="padding: 6px 10px;"><strong><?= $data['codigoSolicitud'] ?></strong></td>
        </tr>

                        <tr>
          <td class="info-label" style="padding: 6px 10px; color: #555;">Solicita:</td>
          <td style="padding: 6px 10px;"><strong><?= $data['emailSolicitante'] ?></strong></td>
        </tr>

                                <tr>
          <td class="info-label" style="padding: 6px 10px; color: #555;">Autorizó:</td>
          <td style="padding: 6px 10px;"><strong><?= $data['emailAprobo'] ?></strong></td>
        </tr>

                <tr>
          <td class="info-label" style="padding: 6px 10px; color: #555;">Fecha:</td>
          <td style="padding: 6px 10px;"><strong><?= $data['fechaHora'] ?></strong></td>
        </tr>
      </table>

      <p style="text-align: center; margin-top: 25px;">
        <a href="<?= $data['url_recovery'] ?>" target="_blank" 
           style="background-color: #0c0601ff; color: #fff; text-decoration: none; 
                  padding: 10px 25px; border-radius: 6px; font-weight: bold; 
                  display: inline-block;">
          CONSULTAR SOLICITUD
        </a>
      </p>

      <p style="margin-top: 20px;">
        Para evitar retrasos en el flujo de gestión, le solicitamos revisar esta solicitud a la 
        brevedad posible. Su pronta atención permitirá dar continuidad al proceso sin demoras.
      </p>

      <!-- <p>
        En caso de dudas o comentarios, por favor comuníquese con el área de Compras.
      </p> -->

      <div class="footer" style="margin-top: 25px; font-size: 13px; color: #777; text-align: center;">
        <p>
          <a href="<?= WEB_EMPRESA ?>" target="_blank" style="color: #f57c00; text-decoration: none;">
            <?= WEB_EMPRESA ?>
          </a>
        </p>
        <p>Este es un mensaje automático. Por favor, no responda a este correo.</p>
      </div>
    </td>
  </tr>
</table>


</body>
</html>
