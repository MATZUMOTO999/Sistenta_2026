<?php

// app/utils/Mailer.php
namespace App\Utils;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Mailer
{
    public static function configurationError(): ?string
    {
        $host = trim((string) getenv('SISVENTAS_SMTP_HOST'));
        $username = trim((string) getenv('SISVENTAS_SMTP_USERNAME'));
        $password = (string) getenv('SISVENTAS_SMTP_PASSWORD');
        $from = trim((string) (getenv('SISVENTAS_SMTP_FROM') ?: $username));

        if ($host === '' || $username === '' || $password === ''
            || filter_var($from, FILTER_VALIDATE_EMAIL) === false
        ) {
            return 'Configura SISVENTAS_SMTP_HOST, SISVENTAS_SMTP_USERNAME, SISVENTAS_SMTP_PASSWORD y SISVENTAS_SMTP_FROM.';
        }

        $encryption = strtolower(trim((string) (getenv('SISVENTAS_SMTP_ENCRYPTION') ?: 'tls')));
        if (!in_array($encryption, ['tls', 'ssl'], true)) {
            return 'SISVENTAS_SMTP_ENCRYPTION debe ser tls o ssl.';
        }

        $port = getenv('SISVENTAS_SMTP_PORT');
        if ($port !== false && (!ctype_digit((string) $port) || (int) $port < 1 || (int) $port > 65535)) {
            return 'SISVENTAS_SMTP_PORT no es válido.';
        }

        return null;
    }

    public static function send(string $toEmail, string $toName, string $subject, string $html, string $alt = ''): array
    {
        $configurationError = self::configurationError();
        if ($configurationError !== null) {
            return ['ok' => false, 'error' => $configurationError];
        }

        $host = trim((string) getenv('SISVENTAS_SMTP_HOST'));
        $username = trim((string) getenv('SISVENTAS_SMTP_USERNAME'));
        $password = (string) getenv('SISVENTAS_SMTP_PASSWORD');
        $from = trim((string) (getenv('SISVENTAS_SMTP_FROM') ?: $username));
        $fromName = trim((string) (getenv('SISVENTAS_SMTP_FROM_NAME') ?: 'SISVENTAS'));
        $port = (int) (getenv('SISVENTAS_SMTP_PORT') ?: 587);
        $encryption = strtolower(trim((string) (getenv('SISVENTAS_SMTP_ENCRYPTION') ?: 'tls')));

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $host;
            $mail->SMTPAuth   = true;
            $mail->Username   = $username;
            $mail->Password   = $password;
            $mail->Port       = $port;
            $mail->SMTPSecure = $encryption === 'tls'
                ? PHPMailer::ENCRYPTION_STARTTLS
                : PHPMailer::ENCRYPTION_SMTPS;
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($from, $fromName);
            $mail->Sender   = $from;
            $mail->addAddress($toEmail, $toName);
            $mail->Subject = $subject;
            $mail->isHTML(true);
            $mail->Body    = $html;
            $mail->AltBody = $alt ?: strip_tags($html);

            $ok = $mail->send();
            $mid = $mail->getLastMessageID(); // puede ser null si falla antes
            return ['ok' => $ok, 'error' => $ok ? null : $mail->ErrorInfo, 'mid' => $mid];
        } catch (Exception $e) {
            error_log('Error al enviar correo SISVENTAS: ' . ($mail->ErrorInfo ?: $e->getMessage()));
            return ['ok' => false, 'error' => $mail->ErrorInfo ?: $e->getMessage()];
        }
    }
}
