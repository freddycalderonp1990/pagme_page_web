<?php

require_once __DIR__ . '/../config/env_loader.php';
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../email/mailer.php';

use App\Email\Mailer;

function contact_post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido.');
}

$sessionToken = $_SESSION['contact_csrf_token'] ?? '';
$submittedToken = contact_post_string('csrf_token');

if (
    !is_string($sessionToken) ||
    $sessionToken === '' ||
    $submittedToken === '' ||
    !hash_equals($sessionToken, $submittedToken)
) {
    http_response_code(403);
    exit('La sesión expiró. Recarga la página e inténtalo nuevamente.');
}

$name = contact_post_string('name');
$email = contact_post_string('email');
$subject = contact_post_string('subject');
$message = contact_post_string('message');

$subject = preg_replace('/[\x00-\x1F\x7F]+/', ' ', $subject) ?? '';
$subject = trim($subject);

if (
    $name === '' ||
    strlen($name) > 100 ||
    preg_match('/[\r\n]/', $name) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 254 ||
    $subject === '' ||
    strlen($subject) > 150 ||
    $message === '' ||
    strlen($message) > 10000
) {
    http_response_code(422);
    exit('Revisa los datos del formulario e inténtalo nuevamente.');
}

$recipient = $_ENV['MAIL_TO'] ?? '';
if (!is_string($recipient) || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
    error_log('Contact form is not configured with a valid recipient.');
    http_response_code(500);
    exit('No se pudo enviar el mensaje. Inténtalo más tarde.');
}

$safeName = htmlspecialchars($name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeEmail = htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$safeMessage = nl2br(
    htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
    false
);

$body = '
    <h3>Nuevo mensaje desde la web de PagMe</h3>
    <p><strong>Nombre:</strong> ' . $safeName . '</p>
    <p><strong>Email:</strong> ' . $safeEmail . '</p>
    <p><strong>Mensaje:</strong><br>' . $safeMessage . '</p>
';

try {
    $result = Mailer::send(
        $recipient,
        'Soporte PagMe',
        $subject,
        $body,
        $email,
        $name
    );
} catch (Throwable $exception) {
    error_log('Contact form mail delivery failed.');
    http_response_code(500);
    exit('No se pudo enviar el mensaje. Inténtalo más tarde.');
}

if ($result !== true) {
    error_log('Contact form mail delivery failed.');
    http_response_code(500);
    exit('No se pudo enviar el mensaje. Inténtalo más tarde.');
}

echo 'OK';
