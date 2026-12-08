# Automotive Garage

A responsive, multi-page appointment booking website built with PHP 8+, MySQL, HTML, CSS and vanilla JavaScript.

## Run locally

1. Install PHP 8+ and MySQL. Make sure PHP's `pdo_mysql` extension is enabled.
2. Import `database.sql` in phpMyAdmin or run `mysql -u root -p < database.sql`.
3. Copy `config.example.php` to `config.local.php` and edit the MySQL credentials there. The local config is ignored by Git.
4. From this folder run `php -S localhost:8000` and visit [http://localhost:8000](http://localhost:8000). If you need a project-specific PHP config, create a local `php.ini` that enables `pdo_mysql`.

## Pages

Home, log in, sign up, book a service, gallery, about us, contact, garage locations and profile with booking history/logout. Service and garage records load from MySQL. New appointment requests are saved with a pending status and appear in the signed-in customer's profile.

## Before a public launch

Configure production database credentials and HTTPS, set secure cookie options, add email verification/password recovery, and connect email notifications. The contact page currently confirms submissions in the browser; wire it to your preferred mail provider for delivery. Replace sample garage addresses and phone numbers with your real locations. Gallery photography loads from Unsplash and requires internet access.
