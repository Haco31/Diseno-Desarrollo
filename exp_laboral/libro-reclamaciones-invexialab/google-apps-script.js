
function doPost(e) {
  try {
    // 1. Obtener y parsear el payload de la solicitud POST
    var data = JSON.parse(e.postData.contents);

    // 2. Conectar con la hoja de cálculo activa
    var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();

    // Si la hoja está completamente vacía, creamos los encabezados oficiales
    if (sheet.getLastRow() === 0) {
      var headers = [
        "Código Reclamo", "Fecha Registro", "Estado", "Consumidor Nombres",
        "Consumidor Tipo Doc", "Consumidor Nro Doc", "Consumidor Teléfono", "Consumidor Correo",
        "Consumidor Domicilio", "¿Es Menor?", "Apoderado Nombres", "Apoderado Tipo Doc",
        "Apoderado Nro Doc", "Apoderado Teléfono", "Apoderado Correo", "Tipo Bien",
        "Monto Reclamado (S/.)", "Descripción del Bien", "Tipo Incidencia",
        "Detalle de la Incidencia", "Pedido del Consumidor (Solución)"
      ];
      sheet.appendRow(headers);

      // Aplicar formato visual elegante a las cabeceras
      var headerRange = sheet.getRange(1, 1, 1, headers.length);
      headerRange.setBackground("#0f172a"); // Slate 900
      headerRange.setFontColor("#ffffff");
      headerRange.setFontWeight("bold");
      headerRange.setHorizontalAlignment("center");
      sheet.setFrozenRows(1);
    }

    // 3. Insertar la nueva fila con los datos recibidos
    var newRow = [
      data.id,
      data.fecha,
      data.estado,
      data.consumidorNombre,
      data.consumidorDocTipo,
      data.consumidorDocNro,
      data.consumidorTelefono,
      data.consumidorEmail,
      data.consumidorDomicilio,
      data.consumidorEsMenor,
      data.apoderadoNombre,
      data.apoderadoDocTipo,
      data.apoderadoDocNro,
      data.apoderadoTelefono,
      data.apoderadoEmail,
      data.bienTipo,
      data.bienMonto,
      data.bienDescripcion,
      data.incidenciaTipo,
      data.incidenciaDetalle,
      data.incidenciaPedido
    ];
    sheet.appendRow(newRow);

    // 4. Enviar Correo de Confirmación Automático al cliente (si tiene un correo válido)
    if (data.consumidorEmail && data.consumidorEmail.indexOf("@") !== -1) {
      sendConfirmationEmail(data);
    }

    // Retornar JSON de éxito
    return ContentService.createTextOutput(JSON.stringify({
      "status": "success",
      "message": "Reclamación registrada exitosamente con código " + data.id
    })).setMimeType(ContentService.MimeType.JSON);

  } catch (error) {
    // Retornar JSON de error
    return ContentService.createTextOutput(JSON.stringify({
      "status": "error",
      "message": error.toString()
    })).setMimeType(ContentService.MimeType.JSON);
  }
}

/**
 * Función auxiliar para enviar el correo electrónico formateado en HTML
 */
function sendConfirmationEmail(data) {
  var emailDestinatario = data.consumidorEmail;
  var asunto = "Hoja de Reclamación Virtual N° " + data.id + " - " + data.proveedorNombre;

  // HTML estilizado moderno para el correo electrónico del cliente
  var cuerpoHtml = `
    <div style="font-family: 'Segoe UI', Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; background-color: #ffffff;">
      <div style="background-color: #0f172a; padding: 25px; text-align: center; color: #ffffff;">
        <h2 style="margin: 0; font-size: 20px; font-weight: bold; letter-spacing: 0.05em;">LIBRO DE RECLAMACIONES</h2>
        <p style="margin: 5px 0 0 0; font-size: 14px; opacity: 0.85;">Hoja de Reclamación Digital Registrada</p>
      </div>
      
      <div style="padding: 30px; color: #374151; line-height: 1.6;">
        <p style="margin-top: 0; font-size: 16px;">Estimado(a) <strong>${data.consumidorNombre}</strong>,</p>
        <p>Agradecemos tu comunicación. Confirmamos que hemos recibido y registrado de manera exitosa tu disconformidad a través de nuestros canales digitales oficiales.</p>
        
        <div style="background-color: #f3f4f6; border-left: 4px solid #10b981; padding: 15px; border-radius: 4px; margin: 20px 0;">
          <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
            <tr>
              <td style="padding: 4px 0; color: #6b7280; width: 40%;"><strong>Código de Seguimiento:</strong></td>
              <td style="padding: 4px 0; color: #111827; font-weight: bold; font-size: 15px;">${data.id}</td>
            </tr>
            <tr>
              <td style="padding: 4px 0; color: #6b7280;"><strong>Fecha de Envío:</strong></td>
              <td style="padding: 4px 0; color: #111827;">${data.fecha}</td>
            </tr>
            <tr>
              <td style="padding: 4px 0; color: #6b7280;"><strong>Proveedor Razón Social:</strong></td>
              <td style="padding: 4px 0; color: #111827;">${data.proveedorNombre}</td>
            </tr>
            <tr>
              <td style="padding: 4px 0; color: #6b7280;"><strong>RUC del Proveedor:</strong></td>
              <td style="padding: 4px 0; color: #111827;">${data.proveedorRuc}</td>
            </tr>
            <tr>
              <td style="padding: 4px 0; color: #6b7280;"><strong>Tipo de Incidencia:</strong></td>
              <td style="padding: 4px 0; color: #111827; font-weight: bold; color: #ef4444;">${data.incidenciaTipo.toUpperCase()}</td>
            </tr>
          </table>
        </div>
        
        <p><strong>Detalle del Reclamo/Queja:</strong></p>
        <blockquote style="margin: 10px 0; padding: 10px 15px; background-color: #f9fafb; border-left: 3px solid #d1d5db; font-style: italic; font-size: 13px; text-align: justify; color: #4b5563;">
          ${data.incidenciaDetalle}
        </blockquote>
        
        <p><strong>Solución Solicitada:</strong></p>
        <blockquote style="margin: 10px 0; padding: 10px 15px; background-color: #f9fafb; border-left: 3px solid #d1d5db; font-style: italic; font-size: 13px; text-align: justify; color: #4b5563;">
          ${data.incidenciaPedido}
        </blockquote>
        
        <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 25px 0;">
        
        <p style="font-size: 12px; color: #6b7280; text-align: justify;">
          <strong>Nota Legal Relevante:</strong> De conformidad con el D.S. N° 011-2011-PCM, el proveedor brindará una respuesta formal a esta Hoja de Reclamación en un plazo máximo e improrrogable de quince (15) días hábiles contados a partir del día siguiente de su registro. La presentación del reclamo no limita acudir a otras vías de solución ante INDECOPI.
        </p>
      </div>
      
      <div style="background-color: #f9fafb; padding: 15px; text-align: center; border-top: 1px solid #e5e7eb; font-size: 11px; color: #9ca3af;">
        Este es un correo automatizado enviado por el Sistema del Libro de Reclamaciones. Por favor no responder.
      </div>
    </div>
  `;

  // Envío del correo usando la API de Google Apps Script MailApp
  MailApp.sendEmail({
    to: emailDestinatario,
    subject: asunto,
    htmlBody: cuerpoHtml
  });
}
