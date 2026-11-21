# Online Shopping / E-Commerce System

A Laravel storefront and order-management prototype. Customers can browse products, manage a cart, check out, and track delivery. Sellers manage listings and prepare paid orders. Administrators manage users, categories, and courier assignments. Couriers update shipment status.

## Technology

- PHP 8.3 or later and Laravel 13
- SQLite for local setup and automated tests; MySQL can be configured for a shared development database
- Laravel Blade, Bootstrap 5.3 (loaded from jsDelivr), and Eloquent migrations

The browser needs internet access to load Bootstrap from the CDN. The application does not currently build local frontend assets with Vite.

## Local setup

1. Install PHP 8.3+, Composer, Git, and the `pdo_sqlite` PHP extension for the default SQLite setup. Clone the repository and install the PHP dependencies. Confirm that the CLI PHP configuration shown by `php --ini` loads `pdo_sqlite` (`php -m` should list it):

   ```powershell
   composer install
   ```

2. Create `.env` from `.env.example` if this is a fresh checkout. The example uses SQLite and the repository includes an empty `database/database.sqlite` file.

   ```powershell
   Copy-Item .env.example .env
   ```

   If the SQLite file is missing, create it with `New-Item -ItemType File database/database.sqlite` in PowerShell or `touch database/database.sqlite` in macOS/Linux.

3. Generate the application key, apply the migrations, and load the local demo data:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

4. Start the Laravel development server:

   ```powershell
   php artisan serve
   ```

5. Open the URL printed by Artisan, usually `http://127.0.0.1:8000`.

To use MySQL instead, update the `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in `.env` before migrating.

## Demo accounts

`php artisan migrate --seed` creates five local accounts and an eight-product catalog. All demo accounts use the password `password`.

| Role | Email |
| --- | --- |
| Customer | `customer@example.com` |
| Seller | `seller@example.com` |
| Second seller | `seller2@example.com` |
| Administrator | `admin@example.com` |
| Courier | `courier@example.com` |

These accounts and credentials are for local demonstration only. The demo seeder refuses to run when the application environment is `production`. Do not reuse these credentials or seed demo data in a deployed environment.

The seeder is repeatable: it updates its own named accounts, categories, and products without duplicating them. Re-running it restores the example catalog values, including stock quantities.

## Demonstration workflow

1. Sign in as the customer, browse the catalog, and add an available product to the cart.
2. Enter delivery details and place the order. Checkout checks stock before creating a pending-payment order.
3. Choose a successful demo payment. Stock is deducted only after a successful attempt; a declined attempt leaves the order unpaid and stock unchanged.
4. Sign in as the seller who owns the product and mark the paid order ready for shipment.
5. Sign in as the administrator, assign the courier, and enter a tracking number.
6. Sign in as the courier and update the shipment to in transit, then delivered. The order status follows the shipment status.

Payment is simulated locally. No card or wallet details are collected, and the application is not connected to a payment provider.

## Tests

Run the feature and unit test suites against an isolated in-memory SQLite database:

```powershell
php -d extension=pdo_sqlite vendor\bin\phpunit
```

If `pdo_sqlite` is already enabled in `php.ini`, `php artisan test` works as well.

The end-to-end feature test covers cart stock validation, declined and successful demo payment, seller fulfillment, administrator courier assignment, and courier shipment transitions.

## UML diagrams

- [Use case diagram](docs/use-case-diagram.png)
- [Class diagram](docs/class-diagram.png)
- [Sequence diagram](docs/sequence-diagram.png)
- [Activity diagram](docs/activity-diagram.png)

The project roles are Customer, Seller, Admin, and Courier. Payment is represented as an application workflow. A failed payment does not confirm the order or begin fulfillment.
