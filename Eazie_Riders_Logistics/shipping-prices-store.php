<?php
require_once __DIR__ . '/database.php';

function shipping_prices_defaults(): array
{
    return [
        'standardCurrency' => 'NGN',
        'standard' => 2500,
        'expressCurrency' => 'NGN',
        'express' => 5500,
        'freightCurrency' => 'NGN',
        'freight' => 0,
    ];
}

function shipping_prices_supported_currencies(): array
{
    return ['NGN', 'USD', 'EUR', 'GBP', 'CAD', 'AUD', 'JPY', 'CNY', 'INR', 'ZAR', 'AED', 'SAR'];
}

function shipping_prices_store_paths(): array
{
    $directory = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'eazie-riders-logistics-data';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('The private settings storage directory could not be created.');
    }

    return [
        'data' => $directory . DIRECTORY_SEPARATOR . 'shipping-prices.json',
        'lock' => $directory . DIRECTORY_SEPARATOR . 'shipping-prices.lock',
    ];
}

function shipping_prices_normalize(array $prices): array
{
    $defaults = shipping_prices_defaults();
    $supportedCurrencies = shipping_prices_supported_currencies();
    $legacyCurrency = strtoupper(trim((string)($prices['currency'] ?? 'NGN')));
    $legacyCurrency = in_array($legacyCurrency, $supportedCurrencies, true) ? $legacyCurrency : 'NGN';
    $normalized = [];

    foreach (['standard', 'express', 'freight'] as $key) {
        $currencyKey = $key . 'Currency';
        $currency = strtoupper(trim((string)($prices[$currencyKey] ?? $legacyCurrency)));
        $normalized[$currencyKey] = in_array($currency, $supportedCurrencies, true) ? $currency : 'NGN';

        $value = $prices[$key] ?? $defaults[$key];
        if (!is_int($value) && !is_float($value) && !is_string($value)) {
            $value = $defaults[$key];
        }
        $value = trim((string)$value);
        $normalized[$key] = is_numeric($value)
            ? max(0, min(10000000, (int)round((float)$value)))
            : $defaults[$key];
    }

    return $normalized;
}

function shipping_prices_run(callable $operation, bool $write = false): array
{
    try {
        database_initialize();
        $pdo = database_connection();
        $row = $pdo->query('SELECT * FROM shipping_prices WHERE id = 1')->fetch();

        if (is_array($row)) {
            $stored = [
                'standardCurrency' => $row['standard_currency'],
                'standard' => (int)$row['standard_value'],
                'expressCurrency' => $row['express_currency'],
                'express' => (int)$row['express_value'],
                'freightCurrency' => $row['freight_currency'],
                'freight' => (int)$row['freight_value'],
            ];
        } else {
            $paths = shipping_prices_store_paths();
            $contents = is_file($paths['data']) ? file_get_contents($paths['data']) : '{}';
            $stored = $contents === '' ? [] : json_decode((string)$contents, true, 512, JSON_THROW_ON_ERROR);
            $stored = is_array($stored) ? $stored : [];
        }

        $prices = shipping_prices_normalize($stored);
        $result = $operation($prices);
        if (!is_array($result)) {
            throw new RuntimeException('The shipping prices operation returned an invalid result.');
        }

        if ($write) {
            $result = shipping_prices_normalize($result);
            $statement = $pdo->prepare('INSERT INTO shipping_prices
                (id, standard_currency, standard_value, express_currency, express_value, freight_currency, freight_value)
                VALUES (1, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                standard_currency = VALUES(standard_currency), standard_value = VALUES(standard_value),
                express_currency = VALUES(express_currency), express_value = VALUES(express_value),
                freight_currency = VALUES(freight_currency), freight_value = VALUES(freight_value)');
            $statement->execute([
                $result['standardCurrency'], $result['standard'],
                $result['expressCurrency'], $result['express'],
                $result['freightCurrency'], $result['freight'],
            ]);
        }

        return $result;
    } catch (PDOException $error) {
        $paths = shipping_prices_store_paths();
        $contents = is_file($paths['data']) ? file_get_contents($paths['data']) : '{}';
        $stored = $contents === '' ? [] : json_decode((string)$contents, true, 512, JSON_THROW_ON_ERROR);
        $stored = is_array($stored) ? $stored : [];
        $prices = shipping_prices_normalize($stored);
        $result = $operation($prices);
        if (!is_array($result)) throw new RuntimeException('The shipping prices operation returned an invalid result.');
        if ($write) {
            $result = shipping_prices_normalize($result);
            file_put_contents($paths['data'], json_encode($result, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), LOCK_EX);
        }
        return $result;
    }
}

function shipping_prices_get(): array
{
    return shipping_prices_run(static fn(array $prices): array => $prices);
}
