CREATE DATABASE IF NOT EXISTS eazie_riders_logistics
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE eazie_riders_logistics;

CREATE TABLE IF NOT EXISTS shipments (
  tracking_id VARCHAR(20) NOT NULL,
  duplicate_key CHAR(64) NOT NULL,
  shipment_json LONGTEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (tracking_id),
  KEY idx_shipments_duplicate_key (duplicate_key),
  KEY idx_shipments_created_at (created_at)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

CREATE OR REPLACE VIEW shipment_details AS
SELECT
  tracking_id,
  created_at,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.sender.name')) AS sender_name,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.sender.email')) AS sender_email,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.sender.phone')) AS sender_phone,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.receiver.name')) AS receiver_name,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.receiver.email')) AS receiver_email,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.receiver.phone')) AS receiver_phone,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.receiver.address')) AS receiver_address,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.origin')) AS origin,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.originCountry')) AS origin_country,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.destination')) AS destination,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.destinationCountry')) AS destination_country,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.weight')) AS weight,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.packageCount')) AS package_count,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.serviceType')) AS service_type,
  JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.currentLocation')) AS current_location,
  CAST(JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.currentStep')) AS UNSIGNED) AS status_step,
  CASE CAST(JSON_UNQUOTE(JSON_EXTRACT(shipment_json, '$.currentStep')) AS UNSIGNED)
    WHEN 0 THEN 'Processing'
    WHEN 1 THEN 'Picked up'
    WHEN 2 THEN 'In transit'
    WHEN 3 THEN 'In air'
    WHEN 4 THEN 'In ship'
    WHEN 5 THEN 'Out for delivery'
    WHEN 6 THEN 'Delivered'
    ELSE 'Processing'
  END AS shipment_status
FROM shipments;

CREATE TABLE IF NOT EXISTS shipping_prices (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  standard_currency CHAR(3) NOT NULL,
  standard_value BIGINT UNSIGNED NOT NULL,
  express_currency CHAR(3) NOT NULL,
  express_value BIGINT UNSIGNED NOT NULL,
  freight_currency CHAR(3) NOT NULL,
  freight_value BIGINT UNSIGNED NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
 