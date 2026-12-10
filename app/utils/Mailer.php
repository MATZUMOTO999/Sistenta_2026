<?php

// app/utils/Mailer.php
namespace App\Utils;

class Mailer
{
    private const API_URL = 'https://api.brevo.com/v3/smtp/email';

    public static function configurationError(): ?string
    {
        $apiKey = trim((string) getenv('SISVENTAS_BREVO_API_KEY'));
        $from = trim((string) getenv('SISVENTAS_MAIL_FROM'));
        $baseUrl = trim((string) getenv('SISVENTAS_BASE_URL'));

        if ($apiKey === '' || filter_var($from, FILTER_VALIDATE_EMAIL) === false) {
            return 'Configura SISVENTAS_BREVO_API_KEY y SISVENTAS_MAIL_FROM con un remitente verificado en Brevo.';
        }

        if ($baseUrl !== ''
            && (filter_var($baseUrl, FILTER_VALIDATE_URL) === false
                || !in_array(strtolower((string) parse_url($baseUrl, PHP_URL_SCHEME)), ['http', 'https'], true))
        ) {
            return 'SISVENTAS_BASE_URL debe ser una dirección HTTP o HTTPS válida.';
        }

        return null;
    }

    public static function send(string $toEmail, string $toName, string $subject, string $html, string $alt = ''): array
    {
        $configurationError = self::configurationError();
        if ($configurationError !== null) {
            return ['ok' => false, 'error' => $configurationError];
        }

        $apiKey = trim((string) getenv('SISVENTAS_BREVO_API_KEY'));
        $from = trim((string) getenv('SISVENTAS_MAIL_FROM'));
        $fromName = trim((string) (getenv('SISVENTAS_MAIL_FROM_NAME') ?: 'SISVENTAS'));
        $payload = json_encode([
            'sender' => [
                'name' => $fromName,
                'email' => $from
            ],
            'to' => [[
                'name' => $toName,
                'email' => $toEmail
            ]],
            'subject' => $subject,
            'htmlContent' => $html,
            'textContent' => $alt !== '' ? $alt : strip_tags($html)
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($payload === false) {
            error_log('No se pudo preparar el correo de recuperación para Brevo.');
            return ['ok' => false, 'error' => 'No se pudo preparar el correo.'];
        }

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", [
                    'Accept: application/json',
                    'Content-Type: application/json',
                    'api-key: ' . $apiKey
                ]),
                'content' => $payload,
                'timeout' => 15,
                'ignore_errors' => true,
                'follow_location' => 0,
                'max_redirects' => 0
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true
            ]
        ]);

        $responseBody = @file_get_contents(self::API_URL, false, $context);
        $statusCode = 0;
        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('/^HTTP\/\S+\s+(\d{3})/', $header, $matches)) {
                $statusCode = (int) $matches[1];
            }
        }

        if ($responseBody === false && $statusCode === 0) {
            error_log('No se pudo conectar con la API de correo Brevo.');
            return ['ok' => false, 'error' => 'No se pudo conectar con el servicio de correo.'];
        }

        if ($statusCode < 200 || $statusCode >= 300) {
            error_log('La API de correo Brevo respondió con HTTP ' . $statusCode . '.');
            return ['ok' => false, 'error' => 'El servicio de correo rechazó la solicitud.'];
        }

        $response = json_decode((string) $responseBody, true);
        return [
            'ok' => true,
            'error' => null,
            'mid' => is_array($response) && isset($response['messageId'])
                ? (string) $response['messageId']
                : null
        ];
    }
}
