<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, string $message): never
{
    http_response_code($status);
    echo json_encode(['sent' => $status === 200, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, 'Utilisez le formulaire de contact.');
}

if (($_SERVER['HTTP_ORIGIN'] ?? '') !== 'https://axylan.digitalio.fr') {
    respond(403, 'Ouvrez le formulaire sur axylan.digitalio.fr.');
}

if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 16000) {
    respond(413, 'Votre message est trop long.');
}

function field(string $name, int $maxLength): string
{
    $value = $_POST[$name] ?? '';
    if (!is_string($value) || preg_match('//u', $value) !== 1 || strlen($value) > $maxLength) {
        respond(422, 'Vérifiez les informations saisies.');
    }
    return trim($value);
}

if (field('website', 500) !== '') {
    respond(422, 'Le formulaire contient un champ inattendu.');
}

$name = field('name', 480);
$company = field('company', 640);
$email = field('email', 254);
$phone = field('phone', 32);
$subject = field('subject', 150);
$message = field('message', 8000);
$subjects = ['Demander une démonstration', 'Poser une question sur la solution', 'Échanger sur un partenariat'];
$digits = preg_replace('/[^0-9]/', '', $phone);

if ($name === '' || $company === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || !preg_match('/^\+?[0-9(). -]+$/D', $phone) || strlen($digits) < 7 || strlen($digits) > 15
    || !in_array($subject, $subjects, true)) {
    respond(422, 'Vérifiez les champs obligatoires, notamment votre e-mail et votre numéro de téléphone.');
}

$configPath = dirname(__DIR__, 2) . '/.axylan-mail.php';
$autoload = __DIR__ . '/vendor/autoload.php';
if (!is_readable($configPath) || !is_readable($autoload)) {
    respond(503, 'L’envoi est momentanément indisponible. Écrivez-nous à contact@digitalio.fr.');
}

// Limit attempts per client without storing form contents.
session_start();
$now = time();
$attempts = array_values(array_filter($_SESSION['contact_attempts'] ?? [], fn(int $time) => $time > $now - 600));
if (count($attempts) >= 3) {
    session_write_close();
    respond(429, 'Patientez quelques minutes avant de réessayer.');
}
$attempts[] = $now;
$_SESSION['contact_attempts'] = $attempts;
session_write_close();

try {
    $config = require $configPath;
    require $autoload;
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->Port = 587;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->SMTPAuth = true;
    $mail->Username = $config['username'];
    $mail->Password = $config['app_password'];
    $mail->Timeout = 12;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($mail->Username, 'AXYLAN');
    $mail->addAddress($config['recipient'] ?? 'contact@digitalio.fr');
    $mail->addReplyTo($email);
    $mail->Subject = 'AXYLAN — ' . $subject;
    $mail->Body = "Nom : $name\nEntreprise : $company\nE-mail : $email\nTéléphone : $phone\n\n$message";
    $mail->send();
} catch (Throwable $error) {
    error_log('AXYLAN contact: SMTP submission failed.');
    respond(502, 'Votre message n’a pas pu être envoyé. Réessayez ou écrivez-nous à contact@digitalio.fr.');
}

respond(200, 'Merci, votre demande a bien été envoyée.');
