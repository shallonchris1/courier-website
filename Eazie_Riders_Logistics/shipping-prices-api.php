<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/shipping-prices-store.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function shipping_prices_api_respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        shipping_prices_api_respond(200, ['prices' => shipping_prices_get()]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
        header('Allow: GET, PUT');
        shipping_prices_api_respond(405, ['message' => 'This method is not allowed.']);
    }

    if (!admin_is_authenticated()) {
        shipping_prices_api_respond(401, ['message' => 'Please sign in again to continue.']);
    }

    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!is_string($token) || !admin_csrf_is_valid($token)) {
        shipping_prices_api_respond(419, ['message' => 'Your session expired. Refresh the page and try again.']);
    }

    $body = file_get_contents('php://input');
    $data = is_string($body) ? json_decode($body, true) : null;
    if (!is_array($data) || !is_array($data['prices'] ?? null)) {
        shipping_prices_api_respond(400, ['message' => 'The shipping prices request is invalid.']);
    }

    $input = $data['prices'];
    $clean = [];
    $supportedCurrencies = shipping_prices_supported_currencies();
    foreach (['standard', 'express', 'freight'] as $key) {
        $currencyKey = $key . 'Currency';
        $currency = strtoupper(trim((string)($input[$currencyKey] ?? '')));
        if (!in_array($currency, $supportedCurrencies, true)) {
            shipping_prices_api_respond(422, ['message' => 'Select a supported currency for each service.']);
        }
        $clean[$currencyKey] = $currency;

        $value = $input[$key] ?? null;
        if (!is_int($value) && !is_float($value) && !is_string($value)) {
            shipping_prices_api_respond(422, ['message' => 'Enter a valid shipping amount for every service.']);
        }
        $value = trim((string)$value);
        if ($value === '' || !is_numeric($value)) {
            shipping_prices_api_respond(422, ['message' => 'Enter a valid shipping amount for every service.']);
        }
        $amount = (int)round((float)$value);
        if ($amount < 0 || $amount > 10000000) {
            shipping_prices_api_respond(422, ['message' => 'Shipping amounts must be between 0 and 10,000,000.']);
        }
        $clean[$key] = $amount;
    }

    $saved = shipping_prices_run(static fn(array $_prices): array => $clean, true);
    shipping_prices_api_respond(200, ['prices' => $saved, 'message' => 'Shipping prices updated successfully.']);
} catch (Throwable $error) {
    error_log('Shipping prices API error: ' . $error->getMessage());
    shipping_prices_api_respond(500, ['message' => 'Shipping prices could not be saved.']);
}
