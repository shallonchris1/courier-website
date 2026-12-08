<?php
require_once __DIR__ . '/database.php';

function shipment_store_paths(): array
{
    $directory = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . 'eazie-riders-logistics-data';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('The private shipment storage directory could not be created.');
    }

    return [
        'data' => $directory . DIRECTORY_SEPARATOR . 'shipments.json',
        'lock' => $directory . DIRECTORY_SEPARATOR . 'shipments.lock',
    ];
}

function shipment_store_duplicate_key(array $shipment): string
{
    $sender = is_array($shipment['sender'] ?? null) ? $shipment['sender'] : [];
    $receiver = is_array($shipment['receiver'] ?? null) ? $shipment['receiver'] : [];
    $parts = [
        $sender['name'] ?? '', $sender['email'] ?? '', $sender['phone'] ?? '',
        $receiver['name'] ?? '', $receiver['email'] ?? '', $receiver['phone'] ?? '', $receiver['address'] ?? '',
        $shipment['origin'] ?? '', $shipment['originCountry'] ?? '',
        $shipment['destination'] ?? '', $shipment['destinationCountry'] ?? '',
        $shipment['weight'] ?? '', $shipment['packageCount'] ?? '', $shipment['serviceType'] ?? '',
    ];
    return hash('sha256', strtolower(preg_replace('/\s+/', ' ', implode('|', array_map('strval', $parts)))));
}

function shipment_store_load_mysql(): array
{
    database_initialize();
    $statement = database_connection()->query('SELECT tracking_id, shipment_json FROM shipments ORDER BY created_at ASC');
    $shipments = [];
    foreach ($statement->fetchAll() as $row) {
        $shipment = json_decode((string)$row['shipment_json'], true);
        if (is_array($shipment)) {
            $shipment['id'] = $shipment['id'] ?? $row['tracking_id'];
            $shipments[(string)$row['tracking_id']] = $shipment;
        }
    }
    return $shipments;
}

function shipment_store_load_json(): array
{
    $paths = shipment_store_paths();
    $contents = is_file($paths['data']) ? file_get_contents($paths['data']) : '{}';
    if ($contents === false) throw new RuntimeException('Shipment records could not be read.');
    $shipments = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
    return is_array($shipments) ? $shipments : [];
}

function shipment_store_save_mysql(array $shipments): void
{
    database_initialize();
    $pdo = database_connection();
    $pdo->beginTransaction();
    try {
        $pdo->exec('DELETE FROM shipments');
        $insert = $pdo->prepare('INSERT INTO shipments (tracking_id, duplicate_key, shipment_json) VALUES (?, ?, ?)');
        foreach ($shipments as $id => $shipment) {
            if (!is_array($shipment)) continue;
            $trackingId = (string)($shipment['id'] ?? $id);
            $json = json_encode($shipment, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $insert->execute([$trackingId, shipment_store_duplicate_key($shipment), $json]);
        }
        $pdo->commit();
    } catch (Throwable $error) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        throw $error;
    }
}

function shipment_store_run(callable $operation, bool $write = false): array
{
    try {
        database_initialize();
        $shipments = shipment_store_load_mysql();

        if (!$write && $shipments === []) {
            $jsonShipments = shipment_store_load_json();
            if ($jsonShipments !== []) {
                shipment_store_save_mysql($jsonShipments);
                $shipments = $jsonShipments;
            }
        }

        $result = $operation($shipments);
        if (!is_array($result)) throw new RuntimeException('The shipment storage operation returned an invalid result.');
        if ($write) shipment_store_save_mysql($shipments);
        return $result;
    } catch (PDOException $error) {
        $shipments = shipment_store_load_json();
        $result = $operation($shipments);
        if (!is_array($result)) throw new RuntimeException('The shipment storage operation returned an invalid result.');
        if ($write) {
            $paths = shipment_store_paths();
            $lock = fopen($paths['lock'], 'c+b');
            if ($lock === false) throw new RuntimeException('The private shipment storage lock could not be opened.');
            if (!flock($lock, LOCK_EX)) {
                fclose($lock);
                throw new RuntimeException('The private shipment storage lock could not be acquired.');
            }
            $encoded = json_encode((object)$shipments, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            file_put_contents($paths['data'], $encoded, LOCK_EX);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
        return $result;
    }
}
