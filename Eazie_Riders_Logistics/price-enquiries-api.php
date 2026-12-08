<?php
require_once __DIR__ . '/admin-auth.php';
require_once __DIR__ . '/price-enquiries-store.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function price_enquiries_api_respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if ($method === 'GET') {
        if (!admin_is_authenticated()) {
            price_enquiries_api_respond(401, ['message' => 'Please sign in again to continue.']);
        }

        $entries = price_enquiries_read();
        foreach ($entries as &$entry) {
            unset($entry['clientHash']);
        }
        unset($entry);
        price_enquiries_api_respond(200, ['enquiries' => $entries]);
    }

    if ($method !== 'POST') {
        header('Allow: GET, POST');
        price_enquiries_api_respond(405, ['message' => 'This method is not allowed.']);
    }

    $body = file_get_contents('php://input');
    if (!is_string($body) || strlen($body) > 10000) {
        price_enquiries_api_respond(413, ['message' => 'The enquiry is too large to submit.']);
    }

    $request = json_decode($body, true);
    if (!is_array($request) || !is_array($request['enquiry'] ?? null)) {
        price_enquiries_api_respond(400, ['message' => 'The enquiry request is invalid.']);
    }

    if (trim((string)($request['website'] ?? '')) !== '') {
        price_enquiries_api_respond(202, ['message' => 'Your request has been received.']);
    }

    $clientAddress = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    $saved = price_enquiries_submit($request['enquiry'], $clientAddress);
    if ($saved === null) {
        price_enquiries_api_respond(429, ['message' => 'Too many requests. Please try again later.']);
    }

    price_enquiries_api_respond(201, ['message' => 'Your price enquiry has been sent to the team.']);
} catch (InvalidArgumentException $error) {
    price_enquiries_api_respond(422, ['message' => $error->getMessage()]);
} catch (Throwable $error) {
    error_log('Price enquiries API error: ' . $error->getMessage());
    price_enquiries_api_respond(500, ['message' => 'Your enquiry could not be saved. Please try again later.']);
}
