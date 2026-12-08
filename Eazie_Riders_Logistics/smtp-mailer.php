<?php

function eazie_smtp_send(string $recipient, string $subject, string $body): array
{
    $smtpHost = getenv('SMTP_HOST') ?: '';
    $smtpPort = filter_var(getenv('SMTP_PORT') ?: '587', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535]
    ]);
    $smtpUsername = getenv('SMTP_USERNAME') ?: '';
    $smtpPassword = getenv('SMTP_PASSWORD') ?: '';
    $smtpEncryption = strtolower(getenv('SMTP_ENCRYPTION') ?: 'starttls');
    $fromEmail = filter_var(getenv('SMTP_FROM_EMAIL') ?: '', FILTER_VALIDATE_EMAIL);
    $fromName = getenv('SMTP_FROM_NAME') ?: 'Eazie Logistics';

    if ($smtpHost === '' || !preg_match('/^[A-Za-z0-9.-]+$/D', $smtpHost) ||
        !$smtpPort || $smtpUsername === '' || $smtpPassword === '' || !$fromEmail ||
        !in_array($smtpEncryption, ['starttls', 'ssl'], true)) {
        return ['sent' => false, 'status' => 503, 'error' => 'SMTP environment configuration is incomplete or invalid.'];
    }

    if (!function_exists('curl_init')) {
        return ['sent' => false, 'status' => 503, 'error' => 'PHP cURL is not enabled.'];
    }

    $fromName = preg_replace('/[\x00-\x1F\x7F]/', ' ', trim($fromName));
    $fromName = function_exists('mb_substr') ? mb_substr($fromName, 0, 100, 'UTF-8') : substr($fromName, 0, 100);
    $escapedFromName = addcslashes($fromName, '"\\');
    $encodedSubject = function_exists('mb_encode_mimeheader')
        ? mb_encode_mimeheader($subject, 'UTF-8', 'B', "\r\n")
        : $subject;
    $message = implode("\r\n", [
        'From: "' . $escapedFromName . '" <' . $fromEmail . '>',
        'To: <' . $recipient . '>',
        'Subject: ' . $encodedSubject,
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        '',
        $body
    ]) . "\r\n";

    $smtpScheme = $smtpEncryption === 'ssl' ? 'smtps://' : 'smtp://';
    $curl = curl_init($smtpScheme . $smtpHost . ':' . $smtpPort);
    if ($curl === false) {
        return ['sent' => false, 'status' => 502, 'error' => 'Could not initialize the SMTP connection.'];
    }

    $offset = 0;
    curl_setopt_array($curl, [
        CURLOPT_PROTOCOLS => CURLPROTO_SMTP | CURLPROTO_SMTPS,
        CURLOPT_USERNAME => $smtpUsername,
        CURLOPT_PASSWORD => $smtpPassword,
        CURLOPT_MAIL_FROM => $fromEmail,
        CURLOPT_MAIL_RCPT => [$recipient],
        CURLOPT_UPLOAD => true,
        CURLOPT_INFILESIZE => strlen($message),
        CURLOPT_READFUNCTION => static function ($handle, $stream, int $length) use (&$offset, $message): string {
            $chunk = substr($message, $offset, $length);
            $offset += strlen($chunk);
            return $chunk;
        },
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);
    if ($smtpEncryption === 'starttls') {
        curl_setopt($curl, CURLOPT_USE_SSL, CURLUSESSL_ALL);
    }

    $sent = curl_exec($curl);
    $smtpError = curl_error($curl);
    curl_close($curl);
    if ($sent === false) {
        return ['sent' => false, 'status' => 502, 'error' => $smtpError];
    }

    return ['sent' => true, 'status' => 200, 'error' => ''];
}
