<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/autoload.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $code, bool $success, string $message): never {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
// Esto lee el archivo .env de la raíz y lo inyecta a $_ENV y $_SERVER
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// ---------- CONFIG (idealmente desde variables de entorno o un archivo fuera del webroot) ----------
$esLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
$config = [
    'smtp_host'  => $_ENV['SMTP_HOST'] ?? 'smtp.zoho.mx',
    'smtp_user'  => $_ENV['SMTP_USER'] ?? 'no-reply@pikero.mx',
    'smtp_pass'  => $_ENV['SMTP_PASS'] ?? '',
    'smtp_port'  => (int)($_ENV['SMTP_PORT'] ?? 587),
    'from_email' => 'no-reply@pikero.mx',   // debe ser de TU dominio (SPF/DKIM)
    'from_name'  => 'Formulario Web',
    'to_email'   => 'contacto@pikero.mx',
    'allowed_origins' => array_filter([
        'https://pikero.mx',
        'https://www.pikero.mx', // si usas www
        $esLocal ? 'http://localhost:8888' : null,
    ]),
];

// ---------- 1. Solo POST ----------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, false, 'Método no permitido.');
}

// ---------- 2. Verificar origen (mitiga CSRF básico) ----------

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';

if ($origin !== '' && !in_array($origin, $config['allowed_origins'], true)) {
    respond(403, false, 'Origen no permitido.');
}

// ---------- 3. Rate limit simple por sesión (1 envío cada 30 s, máx. 5 por hora) ----------
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure'   => !empty($_SERVER['HTTPS']),
]);
$now = time();
$_SESSION['envios'] = array_filter($_SESSION['envios'] ?? [], fn($t) => $t > $now - 3600);
if (count($_SESSION['envios']) >= 5 || (end($_SESSION['envios']) ?: 0) > $now - 30) {
    respond(429, false, 'Demasiados intentos. Espera un momento.');
}

// ---------- 4. Leer JSON con límite de tamaño ----------
$raw = file_get_contents('php://input', false, null, 0, 10000);
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    respond(400, false, 'Solicitud inválida.');
}

// ---------- 5. Honeypot: si viene lleno es un bot (respondemos "éxito" para no darle pistas) ----------
if (!empty($data['website'])) {
    respond(200, true, 'Mensaje enviado.');
}

// ---------- 6. Sanitizar y validar ----------
$nombre  = trim((string)($data['nombre']  ?? ''));
$correo  = trim((string)($data['correo']  ?? ''));
$mensaje = trim((string)($data['mensaje'] ?? ''));

// Quitar saltos de línea del nombre (previene header injection)
$nombre = preg_replace('/[\r\n\t]+/', ' ', $nombre);

if ($nombre === '' || mb_strlen($nombre) > 100) {
    respond(422, false, 'Nombre inválido.');
}
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || mb_strlen($correo) > 254) {
    respond(422, false, 'Correo inválido.');
}
if ($mensaje === '' || mb_strlen($mensaje) > 5000) {
    respond(422, false, 'El mensaje es obligatorio (máx. 5000 caracteres).');
}


// ---------- 7. Enviar ----------
// ---------- 7. Enviar ----------
date_default_timezone_set('America/Mexico_City');

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = $config['smtp_host'];
    $mail->SMTPAuth   = true;
    $mail->Username   = $config['smtp_user'];
    $mail->Password   = $config['smtp_pass'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = $config['smtp_port'];
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($config['from_email'], 'Pikero | Formulario Web');
    $mail->addAddress($config['to_email']);
    $mail->addReplyTo($correo, $nombre);

    // Logo incrustado (CID)
    $logoPath = __DIR__ . '/img/logo-sin-bg.png';
    $tieneLogo = is_file($logoPath);
    if ($tieneLogo) {
        $mail->addEmbeddedImage($logoPath, 'logo_pikero', 'logo-sin-bg.png', 'base64', 'image/png');
    }

    $mail->isHTML(true);
    $mail->Subject = 'Nuevo mensaje de contacto de ' . mb_substr($nombre, 0, 60);

    $nombreH  = htmlspecialchars($nombre,  ENT_QUOTES, 'UTF-8');
    $correoH  = htmlspecialchars($correo,  ENT_QUOTES, 'UTF-8');
    $mensajeH = nl2br(htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'));
    $fecha    = date('d/m/Y H:i');
    $replyHref = 'mailto:' . $correoH . '?subject=' . rawurlencode('Re: Tu mensaje a Pikero');

    $logoHtml = $tieneLogo
        ? '<img src="cid:logo_pikero" alt="Pikero - Software para ferreterías" width="160" style="display:block;margin:0 auto;width:160px;max-width:100%;height:auto;border:0;">'
        : '<span style="font-size:28px;font-weight:bold;color:#1f2a44;">Pikero</span>';

    $mail->Body = <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background-color:#f3f4f6;font-family:Arial,Helvetica,sans-serif;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f3f4f6;padding:24px 12px;">
    <tr>
      <td align="center">
        <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background-color:#ffffff;border-radius:12px;overflow:hidden;border:1px solid #e5e7eb;">

          <!-- Barra de color de marca -->
          <tr><td style="height:6px;background-color:#e8491d;font-size:0;line-height:0;">&nbsp;</td></tr>

          <!-- Logo -->
          <tr>
            <td align="center" style="padding:28px 24px 12px 24px;background-color:#ffffff;">
              {$logoHtml}
            </td>
          </tr>

          <!-- Título -->
          <tr>
            <td align="center" style="padding:8px 32px 4px 32px;">
              <h1 style="margin:0;font-size:22px;color:#1f2a44;">Nuevo mensaje de contacto</h1>
              <p style="margin:6px 0 0 0;font-size:13px;color:#6b7280;">Recibido el {$fecha} desde el formulario de la página web</p>
            </td>
          </tr>

          <!-- Datos del contacto -->
          <tr>
            <td style="padding:20px 32px 8px 32px;">
              <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f9fafb;border-radius:8px;border:1px solid #e5e7eb;">
                <tr>
                  <td style="padding:14px 18px;border-bottom:1px solid #e5e7eb;">
                    <div style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:#e8491d;font-weight:bold;">Nombre</div>
                    <div style="font-size:16px;color:#1f2a44;margin-top:2px;">{$nombreH}</div>
                  </td>
                </tr>
                <tr>
                  <td style="padding:14px 18px;">
                    <div style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:#e8491d;font-weight:bold;">Correo</div>
                    <div style="font-size:16px;margin-top:2px;"><a href="mailto:{$correoH}" style="color:#1f2a44;text-decoration:none;">{$correoH}</a></div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Mensaje -->
          <tr>
            <td style="padding:12px 32px 8px 32px;">
              <div style="font-size:11px;letter-spacing:.8px;text-transform:uppercase;color:#e8491d;font-weight:bold;margin-bottom:8px;">Mensaje</div>
              <div style="font-size:15px;line-height:1.6;color:#374151;background-color:#ffffff;border-left:4px solid #e8491d;padding:12px 16px;background:#fff7f4;border-radius:0 8px 8px 0;">
                {$mensajeH}
              </div>
            </td>
          </tr>

          <!-- Botón responder -->
          <tr>
            <td align="center" style="padding:24px 32px 32px 32px;">
              <a href="{$replyHref}" style="display:inline-block;background-color:#e8491d;color:#ffffff;text-decoration:none;font-weight:bold;font-size:15px;padding:12px 28px;border-radius:8px;">Responder a {$nombreH}</a>
            </td>
          </tr>

          <!-- Pie -->
          <tr>
            <td align="center" style="background-color:#1f2a44;padding:16px 24px;">
              <p style="margin:0;font-size:12px;color:#d1d5db;">
                <strong style="color:#ffffff;">Pikero</strong> · Software para ferreterías
              </p>
              <p style="margin:4px 0 0 0;font-size:11px;color:#9ca3af;">
                Este correo se generó automáticamente desde el formulario de contacto.
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;

    $mail->AltBody = "Nuevo mensaje de contacto (Pikero)\n"
                   . "Fecha: {$fecha}\n\n"
                   . "Nombre: {$nombre}\nCorreo: {$correo}\n\nMensaje:\n{$mensaje}";

    $mail->send();

    $_SESSION['envios'][] = $now;
    respond(200, true, 'Mensaje enviado correctamente.');

} catch (Exception $e) {
    error_log('Error al enviar correo: ' . $e->getMessage());
    respond(500, false, 'No se pudo enviar el mensaje. Intenta más tarde. ' . $e->getMessage());
}