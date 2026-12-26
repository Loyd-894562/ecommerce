# Cebu Market: Online Shopping and E-Commerce System

## Project overview

Cebu Market is a Laravel based marketplace prototype for customers, independent sellers, administrators, and couriers. It addresses the need for one application that connects product discovery and ordering with seller fulfillment and delivery tracking. Customers can browse listings, place an order, make a simulated payment, and follow delivery progress. Sellers maintain their own listings and prepare paid orders, while administrators manage marketplace records and assign couriers.

The application is intended for academic demonstration and local development. Its payment options are simulations; it is not a production payment or shipping service.

## Project objectives

- Provide a clear product catalog with search, category filters, sorting, product details, stock availability, and reviews.
- Support customer accounts, shopping carts, delivery details, order creation, and order tracking.
- Give sellers tools to manage their own listings and prepare paid orders.
- Give administrators tools to manage users, categories, listings, and courier assignments.
- Give couriers a role specific queue for updating assigned deliveries.
- Apply server side validation, role based access, and stock checks throughout the main order workflow.

## Student information

- **Student:** Jhon Lyod M. Catalan
- **Course/program:** MIT
- **Capstone subject:** Object-Oriented Software Development (OOSD)
- **Year:** 1
- **Section:** [Add your section before submission]

## Submission links

- **GitHub repository:** [Loyd-894562/ecommerce](https://github.com/Loyd-894562/ecommerce)
- **Video presentation:** [Add the public or unlisted video URL]

## Features by role

### Customer

- Register and sign in to a customer account.
- Browse active products, search by product name, filter by category, and sort by newest or price.
- View product descriptions, seller, availability, product reviews, and average rating.
- Add products to a cart, change quantities, and remove items. Available stock is checked when adding to the cart and again during checkout.
- Submit recipient and delivery address details and create an order.
- Choose a successful demo card or wallet payment, or simulate a declined payment.
- View order details, payment attempts, delivery details, and the order progress timeline.
- Review a product after an order containing it has been delivered.

### Seller

- Create, update, activate/deactivate, and delete the seller's own product listings.
- View orders that contain products owned by the seller.
- Mark a paid order ready for shipment. This creates a pending shipment for the order.

### Administrator

- View marketplace totals and all orders.
- Manage user accounts, categories, and product listings.
- View shipments, assign a courier, and enter a unique tracking number.
- Mark an eligible paid order ready for shipment.

### Courier

- View only shipments assigned to the signed-in courier.
- Mark an assigned shipment in transit and then delivered. The related order status and shipment timestamps update with these transitions.

## Technology stack

- **PHP 8.3+** and **Laravel 13** (`laravel/framework` `^13.17`)
- **Laravel Blade** server-rendered templates and **Eloquent ORM**
- **Bootstrap 5.3.3** from jsDelivr and the custom storefront stylesheet at `public/css/storefront.css`
- **SQLite** for the default local database; **MySQL** can be configured in `.env`
- **Composer** for PHP dependencies
- **PHPUnit** for the included feature tests
- **Git** and **GitHub** for source control and submission

The storefront loads Bootstrap CSS and JavaScript from a CDN, so the browser needs internet access for those styles and interactive components. The current Blade layout loads the custom CSS directly from `public/`; Vite is present in the repository package configuration but is not needed to run the storefront as currently wired.

## Software design and architecture

The application follows Laravel's Model-View-Controller structure:

1. **Routes** in `routes/web.php` map browser requests to controller actions and group protected operations behind authentication and role middleware.
2. **Controllers** validate requests and coordinate application work. For example, `CheckoutController` creates an order inside a database transaction, while `PaymentController` records the demo payment and updates stock after a successful result.
3. **Eloquent models** represent marketplace entities and their database relationships.
4. **Blade views** in `resources/views/` render the storefront, role dashboards, management screens, and order flow. Shared layout and checkout steps are implemented as reusable templates.
5. **Migrations** in `database/migrations/` define the relational schema. `DemoStoreSeeder` supplies repeatable local demo accounts, categories, and products.

Role authorization is enforced on the server through authenticated route groups, the `role` middleware, and ownership checks in controllers. Form input is validated before it is saved. Checkout and successful payment use database transactions and request row locks while rechecking stock and changing order state. The database driver determines the locking behavior available at runtime.

### Main domain relationships

- A **User** can act as a customer, seller, administrator, or courier. A seller owns many **Products**; a customer has one **Cart**, can place many **Orders**, and can write **Reviews**; a courier can be assigned many **Shipments**.
- A **Product** belongs to a seller and optionally a **Category**. Products can appear in many carts through **CartItems** and in many orders through **OrderItems**.
- An **Order** belongs to its customer, contains **OrderItems**, may have multiple **Payments** (including failed attempts), and can have one **Shipment**.
- A **Shipment** belongs to an order and may be assigned to a courier. Its status drives the order's delivery status.

The implementation uses Laravel's MVC conventions and Eloquent's Active Record style model/ORM. It separates HTTP handling, domain data and relationships, and presentation. It does not depend on a separate frontend API or a third-party payment provider.

### Object-oriented principles demonstrated

- **Encapsulation:** model classes define fillable fields, casts, relationships, and domain helpers such as `Product::isAvailable()` and `Cart::calculateTotal()`.
- **Abstraction:** controllers and views use Eloquent relationships and model methods instead of duplicating raw SQL for common domain operations.
- **Separation of responsibilities:** routes, middleware, controllers, models, migrations, seeders, and Blade templates each have distinct roles in the application.
- **Composition through relationships:** orders are built from order items and payments, and shipments connect delivery work to an order and courier.

### Diagrams

The project includes design diagrams in `docs/`:

| Diagram | File |
| --- | --- |
| Use case diagram | [docs/use-case-diagram.png](docs/use-case-diagram.png) |
| Class diagram | [docs/class-diagram.png](docs/class-diagram.png) |
| Sequence diagram | [docs/sequence-diagram.png](docs/sequence-diagram.png) |
| Activity diagram | [docs/activity-diagram.png](docs/activity-diagram.png) |

## Screenshots

The following screens were captured from the seeded local application and cover the main presentation walkthrough for each role. They use demo records only.

### Public storefront

| Product catalog | Product details |
| --- | --- |
| ![Cebu Market catalog with search, categories, sorting, and demo products](docs/screenshots/catalog.png) | ![Product details showing description, seller, price, and stock](docs/screenshots/product-details.png) |

| Sign in | Registration |
| --- | --- |
| ![Marketplace sign-in form](docs/screenshots/login.png) | ![Customer account registration form](docs/screenshots/registration.png) |

### Customer journey

| Customer dashboard | Shopping cart | Checkout |
| --- | --- | --- |
| ![Customer dashboard with account activity and order information](docs/screenshots/customer-dashboard.png) | ![Customer cart showing selected product and quantity](docs/screenshots/customer-cart.png) | ![Checkout form for recipient and delivery details](docs/screenshots/customer-checkout.png) |

| Demo payment | Order tracking |
| --- | --- |
| ![Simulated payment choices for a demo order](docs/screenshots/customer-payment.png) | ![Customer order detail and delivery progress timeline](docs/screenshots/customer-order-tracking.png) |

![Customer product review form available after delivery](docs/screenshots/customer-review.png)

### Seller workflow

| Seller listings | Edit product listing |
| --- | --- |
| ![Seller product listings with management actions](docs/screenshots/seller-listings.png) | ![Seller edit form for product details, price, stock, category, and status](docs/screenshots/seller-product-edit.png) |

| Seller orders list | Order fulfillment |
| --- | --- |
| ![Seller orders list showing customer, date, status, and total](docs/screenshots/seller-orders-list.png) | ![Seller order detail with the ready-for-dispatch action](docs/screenshots/seller-order-fulfillment.png) |

### Administrator workflow

| Admin dashboard | Category management | Shipment assignment |
| --- | --- | --- |
| ![Administrator dashboard with marketplace activity totals](docs/screenshots/admin-dashboard.png) | ![Administrator category management list and actions](docs/screenshots/admin-categories.png) | ![Administrator form to assign a courier and tracking number](docs/screenshots/admin-shipment-assignment.png) |

The administrator dashboard is the application's current analytics view. It shows marketplace activity totals; a separate report or export module is not included.

### Courier workflow

| Delivery queue | Delivered shipment |
| --- | --- |
| ![Courier delivery queue showing assigned shipments and available status actions](docs/screenshots/courier-deliveries.png) | ![Courier view showing a delivered shipment and tracking details](docs/screenshots/courier-delivered.png) |

## Installation and setup

### Requirements

- PHP 8.3 or later with the `pdo_sqlite` extension enabled for the default SQLite setup
- Composer
- Git
- A modern browser

### Run locally (PowerShell)

1. Clone the repository and open a terminal in its root directory. Install the PHP dependencies:

   ```powershell
   git clone <repository-url>
   cd ecommerce
   composer install
   ```

2. Create the environment file if it does not already exist:

   ```powershell
   Copy-Item .env.example .env
   ```

3. Ensure the SQLite database file exists, generate the application key, then create the schema and demo data:

   ```powershell
   if (-not (Test-Path database/database.sqlite)) { New-Item -ItemType File database/database.sqlite }
   php artisan key:generate
   php artisan migrate --seed
   ```

4. Start the development server:

   ```powershell
   php artisan serve
   ```

5. Open the local URL printed by Artisan, usually `http://127.0.0.1:8000`.

For a shared MySQL database, update `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` before running the migrations.

### Demo accounts

The local demo seeder creates five role accounts and an eight product catalog across five categories. Each account uses the password `password`.

| Role | Demo email |
| --- | --- |
| Customer | `customer@example.com` |
| Seller | `seller@example.com` |
| Second seller | `seller2@example.com` |
| Administrator | `admin@example.com` |
| Courier | `courier@example.com` |

These accounts are for local demonstration only. The seeder refuses to run in the production environment. Do not use these credentials or seed demo data in a deployed environment. The seeder is repeatable and restores its sample catalog values, including stock quantities, when rerun.

The catalog uses locally stored representative sample photos. See [docs/product-photo-credits.md](docs/product-photo-credits.md) for image sources and replacement guidance.

The project-specific storefront design notes are in [.agents/skills/ecommerce/SKILL.md](.agents/skills/ecommerce/SKILL.md).

## End-to-end demonstration flow

The recommended demonstration exercises the full path from product discovery to delivery:

1. Sign in as `customer@example.com` and browse, search, filter, or sort the product catalog.
2. Open a product, review its price and stock, then add an available quantity to the cart.
3. Update the cart if needed and continue to checkout. Enter recipient and delivery address details.
4. Checkout rechecks the requested stock and creates an order with `pending_payment` status. Stock is not reduced at this step.
5. Optionally select the declined demo payment first. The failed attempt is recorded, but the order stays unpaid and stock remains unchanged. Then retry with the demo card or wallet option. A successful simulated payment records a paid attempt, reduces stock, clears the purchased cart quantity, and moves the order to `processing`.
6. Sign in as the seller who owns the ordered product and open the order. Mark the paid order ready for shipment; the application creates a pending shipment.
7. Sign in as the administrator, open shipment management, assign the demo courier, and enter a tracking number.
8. Sign in as the courier, open the assigned delivery queue, and update the shipment to `in_transit`, then `delivered`. The order status follows those transitions.
9. Return to the customer account to show the order timeline and delivery details. After delivery, the customer can submit a product review.

Use a fresh order or reset/reseed the local database for repeated recordings because successful demo payments reduce catalog stock.

## Payment and delivery behavior

Payment choices are local simulations: `demo_card` and `demo_wallet` succeed, while `demo_declined` records a failure. The application does not collect card or wallet details and does not connect to a payment processor. No real transaction is made. The current checkout sets the shipping fee to zero. Courier assignment and tracking are entered by an administrator; no external shipping carrier API is connected.

## Repository structure

```text
app/Http/Controllers/    Request handling and workflow logic
app/Http/Middleware/     Role access control
app/Models/              Marketplace entities and relationships
database/migrations/     Relational schema
database/seeders/        Local demo accounts and catalog
docs/                    Design diagrams, photo credits, reports, and screenshots
public/css/              Storefront stylesheet
public/images/products/  Locally stored demo product photos
resources/views/         Blade pages and shared partials
routes/web.php           Web routes and role protected route groups
tests/                   PHPUnit feature and unit tests
```

## Tests

The feature tests include the customer-to-courier order lifecycle, stock validation, checkout validation, role access restrictions, and repeatable demo seeding. If `pdo_sqlite` is enabled in the CLI PHP configuration, run:

```powershell
php -d extension=pdo_sqlite vendor\bin\phpunit
```

## Known limitations

- Payment is simulated and is not connected to a payment processor.
- Shipping fee is currently zero; there is no carrier integration or automatic shipping quote.
- Courier assignment and tracking numbers are managed manually by an administrator.
- An order may contain products from multiple sellers, but fulfillment and shipment are currently tracked at the whole-order level rather than split into separate seller shipments.
- Demo product photos are representative and may not depict the exact product a seller would deliver.
- The current application is a local academic prototype; production hosting, monitoring, privacy controls, and operational procedures are outside its current scope.
- The dashboard presents role specific activity and counts. A dedicated analytics/report export module is not included.

## Future improvements

- Integrate a payment provider using its supported sandbox and production flows.
- Add shipping quotes and carrier status updates through a courier API.
- Split multi-seller orders into seller-specific fulfillment and payout records.
- Add downloadable sales, inventory, and order reports for sellers and administrators.
- Add notifications for payment, fulfillment, and delivery status changes.
- Add pagination/search improvements and broader automated coverage for management workflows.
- Replace representative catalog images with seller supplied photos and product information.

## Capstone video script

The companion read-aloud script follows the presentation structure in the capstone guidelines and contains a customer-to-courier walkthrough, technical explanation, and README walkthrough:

- [Open the presentation script (Markdown)](docs/capstone-video-presentation-script.md)
- [Download the presentation script (PDF)](docs/capstone-video-presentation-script.pdf)
