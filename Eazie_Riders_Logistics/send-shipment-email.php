<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/smtp-mailer.php';
require_admin_auth();
admin_auth_start_session();
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): void
{
  http_response_code($status);
  echo json_encode($body);
  exit;
}

function cleanText($value, int $maxLength = 500): string
{
  if (!is_string($value)) {
    return '';
  }

  $value = preg_replace('/[\x00-\x1F\x7F]/u', ' ', trim($value));
  return mb_substr($value, 0, $maxLength, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Allow: POST');
  respond(405, ['message' => 'Use POST to send delivery details.']);
}

$csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (empty($_SESSION['shipment_email_csrf']) ||
    !is_string($csrfToken) ||
    !hash_equals($_SESSION['shipment_email_csrf'], $csrfToken)) {
  respond(403, ['message' => 'Your session has expired. Refresh the page and try again.']);
}

$requestBody = file_get_contents('php://input');
if ($requestBody === false || strlen($requestBody) > 20000) {
  respond(413, ['message' => 'The delivery details are too large to email.']);
}

$request = json_decode($requestBody, true);
$shipment = is_array($request) ? ($request['shipment'] ?? null) : null;
if (!is_array($shipment) || !is_array($shipment['sender'] ?? null) ||
    !is_array($shipment['receiver'] ?? null)) {
  respond(400, ['message' => 'The delivery details are incomplete.']);
}

$shipmentId = cleanText($shipment['id'] ?? '', 40);
$recipient = filter_var(cleanText($shipment['sender']['email'] ?? '', 320), FILTER_VALIDATE_EMAIL);
$senderName = cleanText($shipment['sender']['name'] ?? '');
$senderPhone = cleanText($shipment['sender']['phone'] ?? '');
$receiverName = cleanText($shipment['receiver']['name'] ?? '');
$receiverEmailValue = cleanText($shipment['receiver']['email'] ?? '', 320);
$receiverEmail = $receiverEmailValue === '' ? '' : filter_var($receiverEmailValue, FILTER_VALIDATE_EMAIL);
$receiverPhone = cleanText($shipment['receiver']['phone'] ?? '');
$receiverAddress = cleanText($shipment['receiver']['address'] ?? '');
$origin = cleanText($shipment['origin'] ?? '');
$originCountry = cleanText($shipment['originCountry'] ?? '');
$destination = cleanText($shipment['destination'] ?? '');
$destinationCountry = cleanText($shipment['destinationCountry'] ?? '');
$weight = cleanText($shipment['weight'] ?? '', 40);
$packageCountValue = $shipment['packageCount'] ?? null;
$packageCount = filter_var(
  is_int($packageCountValue) || is_string($packageCountValue) ? $packageCountValue : null,
  FILTER_VALIDATE_INT,
  [
  'options' => ['min_range' => 1, 'max_range' => 10000]
  ]
);
$serviceType = cleanText($shipment['serviceType'] ?? '');

if (!$recipient || $shipmentId === '' || $senderName === '' || $senderPhone === '' ||
    $receiverName === '' || $receiverEmail === false || $receiverPhone === '' || $receiverAddress === '' ||
    $origin === '' || $destination === '' || $weight === '' || $packageCount === false ||
    $serviceType === '') {
  respond(400, ['message' => 'The delivery details are missing required information.']);
}

$sentAt = time();
$recentSends = array_filter(
  $_SESSION['shipment_email_sent_at'] ?? [],
  static function ($timestamp) use ($sentAt): bool {
    return is_int($timestamp) && $timestamp > $sentAt - 3600;
  }
);
if (count($recentSends) >= 5) {
  respond(429, ['message' => 'Too many emails sent in a short time. Please try again later.']);
}

$body = implode("\r\n", [
  'Hello ' . $senderName . ',',
  '',
  'Your delivery has been created. Here are the shipment details:',
  '',
  'Tracking number: ' . $shipmentId,
  'Sender: ' . $senderName,
  'Sender phone: ' . $senderPhone,
  'Recipient: ' . $receiverName,
  'Recipient email: ' . ($receiverEmail ?: 'Not provided'),
  'Recipient phone: ' . $receiverPhone,
  'Delivery address: ' . $receiverAddress,
  'From: ' . $origin . ($originCountry !== '' ? ', ' . $originCountry : ''),
  'To: ' . $destination . ($destinationCountry !== '' ? ', ' . $destinationCountry : ''),
  'Packages: ' . $packageCount,
  'Weight: ' . $weight . ' kg',
  'Service: ' . $serviceType,
  '',
  'Use your tracking number to follow your delivery.',
  'Eazie Logistics'
]);
$subject = 'Delivery confirmation - ' . $shipmentId;
$result = eazie_smtp_send($recipient, $subject, $body);
if (!$result['sent']) {
  if ($result['status'] === 503) {
    error_log('Shipment email is unavailable: ' . $result['error']);
    $message = $result['error'] === 'PHP cURL is not enabled.'
      ? 'Email service is unavailable. Please contact the site administrator.'
      : 'Email service is not configured yet. Please contact the site administrator.';
    respond(503, ['message' => $message]);
  }
  error_log('Shipment email failed for ' . $shipmentId . ': ' . $result['error']);
  respond(502, ['message' => 'The delivery email could not be sent. Check the mail settings or try again later.']);
}

$recentSends[] = $sentAt;
$_SESSION['shipment_email_sent_at'] = array_values($recentSends);
respond(200, ['message' => 'Delivery details sent to ' . $recipient . '.']);
