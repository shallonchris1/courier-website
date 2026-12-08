<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/delivery-options-store.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function delivery_options_api_respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET') {
        delivery_options_api_respond(200, ['options' => delivery_options_get()]);
    }

    if ($method !== 'PUT') {
        header('Allow: GET, PUT');
        delivery_options_api_respond(405, ['message' => 'This method is not allowed.']);
    }

    if (!admin_is_authenticated()) {
        delivery_options_api_respond(401, ['message' => 'Please sign in again to continue.']);
    }

    $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
    if (!is_string($csrfToken) || !admin_csrf_is_valid($csrfToken)) {
        delivery_options_api_respond(419, ['message' => 'Your session expired. Refresh the page and try again.']);
    }

    $body = file_get_contents('php://input');
    if (!is_string($body) || strlen($body) > 20000) {
        delivery_options_api_respond(413, ['message' => 'The delivery options request is too large.']);
    }

    $request = json_decode($body, true);
    if (!is_array($request) || !is_array($request['options'] ?? null)) {
        delivery_options_api_respond(400, ['message' => 'The delivery options request is invalid.']);
    }

    $options = delivery_options_validate($request['options']);
    if ($options === null) {
        delivery_options_api_respond(422, ['message' => 'Enter valid text for every delivery option field.']);
    }

    $saved = delivery_options_save($options);
    delivery_options_api_respond(200, ['options' => $saved, 'message' => 'Delivery options updated successfully.']);
} catch (Throwable $error) {
    error_log('Delivery options API error: ' . $error->getMessage());
    delivery_options_api_respond(500, ['message' => 'Delivery options could not be saved.']);
}
