<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/shipment-store.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function shipment_api_respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function shipment_api_read_body(): array
{
    $body = file_get_contents('php://input');
    if ($body === false || strlen($body) > 50000) {
        shipment_api_respond(413, ['message' => 'The shipment request is too large.']);
    }

    $data = json_decode($body, true);
    if (!is_array($data)) {
        shipment_api_respond(400, ['message' => 'The shipment request is invalid.']);
    }

    return $data;
}

function shipment_api_clean_text($value, int $maxLength): ?string
{
    if (!is_string($value)) {
        return null;
    }

    $value = preg_replace('/[\x00-\x1F\x7F]/u', ' ', trim($value));
    if (!is_string($value)) {
        return null;
    }
    $value = preg_replace('/\s+/u', ' ', $value);
    if (!is_string($value)) {
        return null;
    }

    return function_exists('mb_substr')
        ? mb_substr($value, 0, $maxLength, 'UTF-8')
        : substr($value, 0, $maxLength);
}

function shipment_api_validate(array $shipment, bool $isUpdate): ?array
{
    $sender = $shipment['sender'] ?? null;
    $receiver = $shipment['receiver'] ?? null;
    if (!is_array($sender) || !is_array($receiver)) {
        return null;
    }

    $limits = [
        'name' => 120,
        'email' => 160,
        'phone' => 60,
        'address' => 500,
    ];
    $cleanSender = [];
    foreach (['name', 'email', 'phone'] as $field) {
        $cleanSender[$field] = shipment_api_clean_text($sender[$field] ?? '', $limits[$field]);
        if ($cleanSender[$field] === null) {
            return null;
        }
    }
    $cleanReceiver = [];
    foreach (['name', 'email', 'phone', 'address'] as $field) {
        $cleanReceiver[$field] = shipment_api_clean_text($receiver[$field] ?? '', $limits[$field]);
        if ($cleanReceiver[$field] === null) {
            return null;
        }
    }

    foreach ([$cleanSender['name'], $cleanSender['phone'], $cleanReceiver['name'], $cleanReceiver['phone'], $cleanReceiver['address']] as $required) {
        if ($required === '') {
            return null;
        }
    }
    foreach ([$cleanSender['email'], $cleanReceiver['email']] as $email) {
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return null;
        }
    }

    $clean = [
        'sender' => $cleanSender,
        'receiver' => $cleanReceiver,
    ];
    foreach (['origin', 'originCountry', 'destination', 'destinationCountry', 'serviceType'] as $field) {
        $clean[$field] = shipment_api_clean_text($shipment[$field] ?? '', 120);
        if ($clean[$field] === null || $clean[$field] === '') {
            return null;
        }
    }

    $weight = $shipment['weight'] ?? null;
    if (!is_string($weight) && !is_int($weight) && !is_float($weight)) {
        return null;
    }
    $weight = trim((string)$weight);
    if (!is_numeric($weight) || (float)$weight <= 0 || strlen($weight) > 40) {
        return null;
    }
    $clean['weight'] = $weight;

    $packageCount = filter_var(
        $shipment['packageCount'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 10000]]
    );
    if ($packageCount === false) {
        return null;
    }
    $clean['packageCount'] = $packageCount;

    if ($isUpdate) {
        $step = filter_var(
            $shipment['currentStep'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 6]]
        );
        $location = shipment_api_clean_text($shipment['currentLocation'] ?? '', 200);
        if ($step === false || $location === null || $location === '') {
            return null;
        }
        $latitude = $shipment['currentLatitude'] ?? null;
        $longitude = $shipment['currentLongitude'] ?? null;
        $hasLatitude = $latitude !== null && $latitude !== '';
        $hasLongitude = $longitude !== null && $longitude !== '';
        if ($hasLatitude !== $hasLongitude) {
            return null;
        }
        if ($hasLatitude) {
            if (
                (!is_string($latitude) && !is_int($latitude) && !is_float($latitude))
                || (!is_string($longitude) && !is_int($longitude) && !is_float($longitude))
                || !is_numeric($latitude)
                || !is_numeric($longitude)
                || !is_finite((float)$latitude)
                || !is_finite((float)$longitude)
                || (float)$latitude < -90
                || (float)$latitude > 90
                || (float)$longitude < -180
                || (float)$longitude > 180
            ) {
                return null;
            }
            $clean['currentLatitude'] = (float)$latitude;
            $clean['currentLongitude'] = (float)$longitude;
        } else {
            $clean['currentLatitude'] = null;
            $clean['currentLongitude'] = null;
        }
        $id = shipment_api_clean_text($shipment['id'] ?? '', 20);
        if ($id === null || !preg_match('/^EAZ-[0-9]{6}$/', $id)) {
            return null;
        }

        $stepTimes = is_array($shipment['stepTimes'] ?? null) ? $shipment['stepTimes'] : [];
        $stepLocations = is_array($shipment['stepLocations'] ?? null) ? $shipment['stepLocations'] : [];
        $clean['id'] = $id;
        $clean['currentStep'] = $step;
        $clean['currentLocation'] = $location;
        $clean['stepTimes'] = $stepTimes;
        $clean['stepLocations'] = $stepLocations;
    } else {
        $time = date('g:i A');
        $clean['id'] = '';
        $clean['currentStep'] = 0;
        $clean['stepTimes'] = ['0' => 'Today, ' . $time, '1' => 'Pending', '2' => 'Pending', '3' => 'Pending', '4' => 'Pending'];
        $clean['stepLocations'] = ['1' => $clean['origin'] . ' Hub', '2' => $clean['origin'] . ' Express'];
        $clean['currentLocation'] = $clean['origin'] . ' facility';
    }

    return $clean;
}

function shipment_api_duplicate_key(array $shipment): string
{
    $normalize = static function (string $value): string {
        $value = preg_replace('/\s+/u', ' ', trim($value));
        $value = is_string($value) ? $value : trim($value);
        return function_exists('mb_strtolower') ? mb_strtolower($value, 'UTF-8') : strtolower($value);
    };
    $weight = rtrim(rtrim(number_format((float)$shipment['weight'], 8, '.', ''), '0'), '.');
    $values = [
        $normalize($shipment['sender']['name']),
        $normalize($shipment['sender']['email']),
        $normalize($shipment['sender']['phone']),
        $normalize($shipment['receiver']['name']),
        $normalize($shipment['receiver']['email']),
        $normalize($shipment['receiver']['phone']),
        $normalize($shipment['receiver']['address']),
        $normalize($shipment['origin']),
        $normalize($shipment['originCountry']),
        $normalize($shipment['destination']),
        $normalize($shipment['destinationCountry']),
        $weight,
        (string)$shipment['packageCount'],
        $normalize($shipment['serviceType']),
    ];

    return hash('sha256', json_encode($values, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

function shipment_api_require_admin(): void
{
    if (!admin_is_authenticated()) {
        shipment_api_respond(401, ['message' => 'Please sign in again to continue.']);
    }
}

function shipment_api_require_admin_csrf(): void
{
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!is_string($token) || !admin_csrf_is_valid($token)) {
        shipment_api_respond(403, ['message' => 'Your session has expired. Refresh the page and try again.']);
    }
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

    if ($method === 'GET') {
        $id = strtoupper(trim((string)($_GET['id'] ?? '')));
        if ($id !== '') {
            if (!preg_match('/^EAZ-[0-9]{6}$/', $id)) {
                shipment_api_respond(400, ['message' => 'Enter a valid tracking number.']);
            }
            $result = shipment_store_run(static function (array &$shipments) use ($id): array {
                if (!isset($shipments[$id]) || !is_array($shipments[$id])) {
                    return ['status' => 404, 'body' => ['message' => 'We could not find that tracking number. Please check it and try again.']];
                }
                return ['status' => 200, 'body' => ['shipment' => $shipments[$id]]];
            });
            if ($result['status'] !== 200) {
                shipment_api_respond($result['status'], $result['body']);
            }
            shipment_api_respond(200, $result['body']);
        }

        admin_auth_start_session();
        shipment_api_require_admin();
        $shipments = shipment_store_run(static function (array &$shipments): array {
            return ['shipments' => (object)$shipments];
        });
        shipment_api_respond(200, $shipments);
    }

    if ($method === 'POST') {
        admin_auth_start_session();
        $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (
            empty($_SESSION['shipment_email_csrf'])
            || !is_string($csrfToken)
            || !hash_equals($_SESSION['shipment_email_csrf'], $csrfToken)
        ) {
            shipment_api_respond(403, ['message' => 'Your session has expired. Refresh the page and try again.']);
        }
        $request = shipment_api_read_body();
        if (!is_array($request['shipment'] ?? null)) {
            shipment_api_respond(400, ['message' => 'Check the shipment details and try again.']);
        }
        $shipment = shipment_api_validate($request['shipment'], false);
        if ($shipment === null) {
            shipment_api_respond(400, ['message' => 'Check the shipment details and try again.']);
        }

        $result = shipment_store_run(static function (array &$shipments) use ($shipment, $request): array {
            $duplicateKey = shipment_api_duplicate_key($shipment);
            if (empty($request['forceDuplicate'])) {
                foreach ($shipments as $existing) {
                    if (is_array($existing) && shipment_api_duplicate_key($existing) === $duplicateKey) {
                        return ['status' => 200, 'body' => ['duplicate' => true, 'shipment' => $existing]];
                    }
                }
            }

            do {
                $shipment['id'] = 'EAZ-' . random_int(100000, 999999);
            } while (isset($shipments[$shipment['id']]));
            $shipment['createdAt'] = date(DATE_ATOM);
            $shipments[$shipment['id']] = $shipment;

            return ['status' => 201, 'body' => ['duplicate' => false, 'shipment' => $shipment]];
        }, true);
        shipment_api_respond($result['status'], $result['body']);
    }

    if ($method === 'PUT') {
        admin_auth_start_session();
        shipment_api_require_admin();
        shipment_api_require_admin_csrf();
        $request = shipment_api_read_body();
        $id = strtoupper(trim((string)($request['id'] ?? '')));
        if (!is_array($request['shipment'] ?? null)) {
            shipment_api_respond(400, ['message' => 'Check the shipment details and try again.']);
        }
        $shipment = shipment_api_validate($request['shipment'], true);
        if (!preg_match('/^EAZ-[0-9]{6}$/', $id) || $shipment === null || $shipment['id'] !== $id) {
            shipment_api_respond(400, ['message' => 'Check the shipment details and try again.']);
        }

        $result = shipment_store_run(static function (array &$shipments) use ($id, $shipment): array {
            if (!isset($shipments[$id])) {
                return ['status' => 404, 'body' => ['message' => 'That shipment is no longer available. Refresh the list and try again.']];
            }
            $existing = $shipments[$id];
            $existingStep = is_array($existing) ? filter_var($existing['currentStep'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 6]]) : 0;
            if ($existingStep !== false && $existingStep > 0 && $shipment['currentStep'] === 0) {
                $shipment['currentStep'] = $existingStep;
            }
            $existingStepTimes = is_array($existing['stepTimes'] ?? null) ? $existing['stepTimes'] : [];
            $incomingStepTimes = is_array($shipment['stepTimes'] ?? null) ? $shipment['stepTimes'] : [];
            $shipment['stepTimes'] = array_merge($existingStepTimes, $incomingStepTimes);
            $shipment['createdAt'] = $existing['createdAt'] ?? date(DATE_ATOM);
            $shipments[$id] = $shipment;
            return ['status' => 200, 'body' => ['shipment' => $shipment]];
        }, true);
        shipment_api_respond($result['status'], $result['body']);
    }

    if ($method === 'DELETE') {
        admin_auth_start_session();
        shipment_api_require_admin();
        shipment_api_require_admin_csrf();
        $id = strtoupper(trim((string)($_GET['id'] ?? '')));
        if (!preg_match('/^EAZ-[0-9]{6}$/', $id)) {
            shipment_api_respond(400, ['message' => 'Enter a valid tracking number.']);
        }
        $result = shipment_store_run(static function (array &$shipments) use ($id): array {
            if (!isset($shipments[$id])) {
                return ['status' => 404, 'body' => ['message' => 'That shipment is no longer available. Refresh the list and try again.']];
            }
            unset($shipments[$id]);
            return ['status' => 200, 'body' => ['message' => 'Shipment deleted.']];
        }, true);
        shipment_api_respond($result['status'], $result['body']);
    }

    header('Allow: GET, POST, PUT, DELETE');
    shipment_api_respond(405, ['message' => 'This request method is not supported.']);
} catch (Throwable $error) {
    error_log('Shipment API error: ' . $error->getMessage());
    shipment_api_respond(503, ['message' => 'Shipment storage is unavailable. Check that the server can write to its private shipment data folder.']);
}
