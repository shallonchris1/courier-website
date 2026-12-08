# Shipment storage

Shipment records and shipping prices are stored in MySQL by default.

The database is `eazie_riders_logistics`, with these tables:

- `shipments`: tracking ID, duplicate key, shipment JSON, and creation timestamp
- `shipping_prices`: standard, express, and freight prices and currencies

Local XAMPP uses `127.0.0.1:3306`, username `root`, and an empty password until [database-config.example.php](database-config.example.php) is copied to `C:\xampp\eazie-database-config.php` with real credentials.

Run [setup-database.php](setup-database.php) once after configuring XAMPP. Existing JSON records in `C:\xampp\eazie-riders-logistics-data` are migrated to MySQL automatically when the shipment list is first read.

JSON remains as a fallback only if MySQL becomes unavailable. The fallback files are outside `htdocs`, so they are not served as public website files.

## Outgoing email

Shipment confirmations and admin client emails use the configured SMTP server. Set these environment variables for the PHP/Apache process, then restart Apache:

- `SMTP_HOST`
- `SMTP_PORT` (usually `587` for STARTTLS)
- `SMTP_USERNAME`
- `SMTP_PASSWORD`
- `SMTP_ENCRYPTION` (`starttls` or `ssl`)
- `SMTP_FROM_EMAIL`
- `SMTP_FROM_NAME` (optional; defaults to `Eazie Logistics`)

Keep SMTP credentials out of the web root and source control. The admin dashboard provides an **Email client** action for price enquiries and shipments with a sender email address.

## Shipment map locations

When an administrator saves a current-location address without coordinates, the admin page looks it up with the OpenStreetMap Nominatim service. The current-location text, origin city, and origin country may be sent to that service to determine the map pin; include a street or place name, city, and country for reliable results. Lookup errors appear in the admin edit dialog. Enter latitude and longitude manually to avoid this lookup. The tracking map displays the entered current-location text beside the pin and as a map label. The map uses Esri street-map tiles with OpenStreetMap fallback and attribution.
