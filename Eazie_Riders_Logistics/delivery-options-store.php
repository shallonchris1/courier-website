<?php

function delivery_options_defaults(): array
{
    return [
        'standard' => [
            'badge' => 'Standard',
            'title' => 'Standard Delivery',
            'description' => 'Reliable nationwide delivery for everyday shipments within Nigeria.',
            'highlight' => '2-5 business days',
            'features' => ['Nationwide coverage', 'Real-time tracking', 'Door-to-door delivery'],
        ],
        'express' => [
            'badge' => 'Priority',
            'title' => 'Express Delivery',
            'description' => 'Priority handling for time-sensitive deliveries in supported cities.',
            'highlight' => 'Same-day options',
            'features' => ['Priority dispatch', 'Fast city delivery', 'Delivery updates and tracking'],
        ],
        'freight' => [
            'badge' => 'International',
            'title' => 'Freight & Cargo',
            'description' => 'Flexible air and sea freight for larger or international consignments.',
            'highlight' => 'Air & sea routes',
            'features' => ['Worldwide destinations', 'International tracking', 'Bulk and commercial shipments'],
        ],
    ];
}

function delivery_options_storage_paths(): array
{
    $directory = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'eazie-riders-logistics-data';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('The private delivery options directory could not be created.');
    }

    return [
        'data' => $directory . DIRECTORY_SEPARATOR . 'delivery-options.json',
        'lock' => $directory . DIRECTORY_SEPARATOR . 'delivery-options.lock',
    ];
}

function delivery_options_clean_text($value, int $maxLength): ?string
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

function delivery_options_validate(array $options): ?array
{
    $limits = [
        'badge' => 40,
        'title' => 80,
        'description' => 240,
        'highlight' => 80,
    ];
    $clean = [];

    foreach (delivery_options_defaults() as $service => $defaults) {
        $option = $options[$service] ?? null;
        if (!is_array($option)) {
            return null;
        }

        foreach ($limits as $field => $maxLength) {
            $cleanValue = delivery_options_clean_text($option[$field] ?? null, $maxLength);
            if ($cleanValue === null) {
                return null;
            }
            $clean[$service][$field] = $cleanValue;
        }

        $features = $option['features'] ?? null;
        if (!is_array($features) || count($features) !== 3) {
            return null;
        }
        $cleanFeatures = [];
        foreach (array_values($features) as $feature) {
            $cleanFeature = delivery_options_clean_text($feature, 120);
            if ($cleanFeature === null) {
                return null;
            }
            $cleanFeatures[] = $cleanFeature;
        }
        $clean[$service]['features'] = $cleanFeatures;
    }

    return $clean;
}

function delivery_options_get(): array
{
    $paths = delivery_options_storage_paths();
    if (!is_file($paths['data'])) {
        return delivery_options_defaults();
    }

    $contents = file_get_contents($paths['data']);
    if ($contents === false) {
        throw new RuntimeException('Delivery options could not be read.');
    }

    try {
        $options = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $error) {
        return delivery_options_defaults();
    }

    if (!is_array($options)) {
        return delivery_options_defaults();
    }

    return delivery_options_validate($options) ?? delivery_options_defaults();
}

function delivery_options_save(array $options): array
{
    $clean = delivery_options_validate($options);
    if ($clean === null) {
        throw new InvalidArgumentException('Enter valid text for every delivery option field.');
    }

    $paths = delivery_options_storage_paths();
    $lock = fopen($paths['lock'], 'c+b');
    if ($lock === false) {
        throw new RuntimeException('The delivery options lock could not be opened.');
    }
    if (!flock($lock, LOCK_EX)) {
        fclose($lock);
        throw new RuntimeException('The delivery options lock could not be acquired.');
    }

    try {
        $encoded = json_encode($clean, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (file_put_contents($paths['data'], $encoded, LOCK_EX) === false) {
            throw new RuntimeException('Delivery options could not be saved.');
        }
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }

    return $clean;
}
