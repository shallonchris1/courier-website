<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/smtp-mailer.php';
admin_auth_start_session();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function client_email_respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function client_email_clean_text($value, int $maxLength, bool $allowNewlines = false): string
{
    if (!is_string($value)) {
        return '';
    }

    $value = str_replace(["\r\n", "\r"], "\n", trim($value));
    $pattern = $allowNewlines
        ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u'
        : '/[\x00-\x1F\x7F]/u';
    $value = preg_replace($pattern, ' ', $value);
    return mb_substr(trim($value), 0, $maxLength, 'UTF-8');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    client_email_respond(405, ['message' => 'Use POST to send an email.']);
}

if (!admin_is_authenticated()) {
    client_email_respond(401, ['message' => 'Please sign in again to continue.']);
}

$csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
if (!admin_csrf_is_valid($csrfToken)) {
    client_email_respond(419, ['message' => 'Your session expired. Refresh the page and try again.']);
}

$requestBody = file_get_contents('php://input');
if (!is_string($requestBody) || strlen($requestBody) > 20000) {
    client_email_respond(413, ['message' => 'The email content is too large to send.']);
}

$request = json_decode($requestBody, true);
if (!is_array($request)) {
    client_email_respond(400, ['message' => 'The email request is invalid.']);
}

$recipient = filter_var(
    client_email_clean_text($request['recipient'] ?? null, 320),
    FILTER_VALIDATE_EMAIL
);
$subject = client_email_clean_text($request['subject'] ?? null, 180);
$body = client_email_clean_text($request['body'] ?? null, 10000, true);
if (!$recipient || $subject === '' || $body === '') {
    client_email_respond(422, ['message' => 'Enter a valid recipient, subject, and message.']);
}

$sentAt = time();
$recentSends = array_filter(
    $_SESSION['client_email_sent_at'] ?? [],
    static function ($timestamp) use ($sentAt): bool {
        return is_int($timestamp) && $timestamp > $sentAt - 3600;
    }
);
if (count($recentSends) >= 10) {
    client_email_respond(429, ['message' => 'Too many emails sent in a short time. Please try again later.']);
}

$result = eazie_smtp_send($recipient, $subject, $body);
if (!$result['sent']) {
    if ($result['status'] === 503) {
        error_log('Client email is unavailable: ' . $result['error']);
        $message = $result['error'] === 'PHP cURL is not enabled.'
            ? 'Email service is unavailable. Please contact the site administrator.'
            : 'Email service is not configured yet. Please contact the site administrator.';
        client_email_respond(503, ['message' => $message]);
    }
    error_log('Client email failed: ' . $result['error']);
    client_email_respond(502, ['message' => 'The email could not be sent. Check the mail settings or try again later.']);
}

$recentSends[] = $sentAt;
$_SESSION['client_email_sent_at'] = array_values($recentSends);
client_email_respond(200, ['message' => 'Email sent to ' . $recipient . '.']);
