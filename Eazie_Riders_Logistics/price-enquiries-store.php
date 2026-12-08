<?php

function price_enquiries_storage_paths(): array
{
    $directory = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'eazie-riders-logistics-data';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('The private enquiry storage directory could not be created.');
    }

    return [
        'data' => $directory . DIRECTORY_SEPARATOR . 'price-enquiries.json',
        'lock' => $directory . DIRECTORY_SEPARATOR . 'price-enquiries.lock',
    ];
}

function price_enquiries_clean_text($value, int $maxLength): ?string
{
    if (!is_string($value)) {
        return null;
    }

    $value = preg_replace('/[\x00-\x1F\x7F]/u', ' ', trim($value));
    if (!is_string($value)) {
        return null;
    }
    $value = preg_replace('/\s+/u', ' ', $value);
    if (!is_string($value) || $value === '') {
        return null;
    }

    $length = function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
    return $length <= $maxLength ? $value : null;
}

function price_enquiries_read(): array
{
    $paths = price_enquiries_storage_paths();
    if (!is_file($paths['data'])) {
        return [];
    }

    $contents = file_get_contents($paths['data']);
    if ($contents === false) {
        throw new RuntimeException('Price enquiries could not be read.');
    }

    $entries = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    return is_array($entries) ? $entries : [];
}

function price_enquiries_submit(array $input, string $clientAddress): ?array
{
    $name = price_enquiries_clean_text($input['name'] ?? null, 100);
    $email = price_enquiries_clean_text($input['email'] ?? null, 160);
    $phone = price_enquiries_clean_text($input['phone'] ?? null, 60);
    $service = price_enquiries_clean_text($input['service'] ?? null, 40);
    $origin = price_enquiries_clean_text($input['origin'] ?? null, 120);
    $destination = price_enquiries_clean_text($input['destination'] ?? null, 120);
    $details = price_enquiries_clean_text($input['details'] ?? null, 1200);
    $services = ['Standard Delivery', 'Express Delivery', 'Freight & Cargo'];

    if (
        $name === null || $email === null || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || $phone === null || $service === null || !in_array($service, $services, true)
        || $origin === null || $destination === null || $details === null
    ) {
        throw new InvalidArgumentException('Complete every field with valid information.');
    }

    $paths = price_enquiries_storage_paths();
    $lock = fopen($paths['lock'], 'c+b');
    if ($lock === false) {
        throw new RuntimeException('The price enquiry lock could not be opened.');
    }
    if (!flock($lock, LOCK_EX)) {
        fclose($lock);
        throw new RuntimeException('The price enquiry lock could not be acquired.');
    }

    try {
        $entries = price_enquiries_read();
        $now = time();
        $clientHash = $clientAddress === '' ? '' : hash('sha256', $clientAddress);
        $recentCount = 0;
        if ($clientHash !== '') {
            foreach ($entries as $entry) {
                $createdAt = strtotime((string)($entry['createdAt'] ?? ''));
                if (($entry['clientHash'] ?? '') === $clientHash && $createdAt !== false && $createdAt >= $now - 3600) {
                    $recentCount++;
                }
            }
        }
        if ($recentCount >= 5) {
            return null;
        }

        $record = [
            'id' => bin2hex(random_bytes(8)),
            'createdAt' => date(DATE_ATOM),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'service' => $service,
            'origin' => $origin,
            'destination' => $destination,
            'details' => $details,
            'clientHash' => $clientHash,
        ];
        array_unshift($entries, $record);
        $entries = array_slice($entries, 0, 1000);
        $encoded = json_encode($entries, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (file_put_contents($paths['data'], $encoded, LOCK_EX) === false) {
            throw new RuntimeException('The price enquiry could not be saved.');
        }
        @chmod($paths['data'], 0600);

        return $record;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}
