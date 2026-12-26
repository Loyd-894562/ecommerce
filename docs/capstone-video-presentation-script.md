# Cebu Market Capstone Video Presentation Script

**Estimated recording time:** 14 to 16 minutes, including the live walkthrough  
**Project:** Cebu Market: Online Shopping and E-Commerce System  
**Presenter:** Jhon Lyod M. Catalan  
**Course/program:** MIT  
**Capstone subject:** Object-Oriented Software Development (OOSD)  
**Year:** 1  
**Section:** [Add your section]

## Before you record

- Run the app locally and confirm the demo catalog is present. The README has clean setup instructions.
- Have the customer, seller, administrator, and courier demo accounts ready. They all use the same demo password: `password`.
- Start with a fresh seeded database or check the stock first. A successful demo purchase reduces stock.
- Keep this script beside the screen capture window. Hide unrelated windows and notifications.
- Do not show a real `.env` file, real user data, or any real payment credentials. The payment in this application is only a simulation.
- Fill in your section above and in the README before you publish the repository.

The bracketed lines are actions and recording cues. The paragraphs labeled **Say** are written to be read aloud.

## 1. Introduction | 0:00-0:45

**[ON SCREEN: Show the title slide or the Cebu Market home page.]**

**Say:** Hello, my name is Jhon Lyod M. Catalan. I am presenting my Individual Capstone Project for the MIT program, focusing on Object-Oriented Software Development. My project is Cebu Market, an online shopping and e-commerce system.

This application brings together four roles: customers, sellers, administrators, and couriers. I will explain the problem it addresses, describe the design, demonstrate an order from browsing through delivery, and finish with the project README and its setup instructions.

## 2. Project overview and objectives | 0:45-1:30

**[ON SCREEN: Show the storefront catalog.]**

**Say:** A customer shopping from several sellers needs to find products, place an order, and know what happens after checkout. Sellers need a way to manage their own listings and prepare orders. The marketplace administrator needs to manage accounts, categories, and delivery assignments. Cebu Market brings those steps into one role based application.

The main objectives are to make product discovery and cart management straightforward, validate stock and delivery information during checkout, separate actions by user role, and keep the order status connected to its payment and shipment progress. The project scope includes the catalog, customer accounts and cart, checkout, simulated payment, seller listings and fulfillment, administrator management, and courier delivery updates. It does not include real payment processing, carrier integration, or a dedicated report export module.

## 3. Software design | 1:30-2:30

**[ON SCREEN: Open `docs/use-case-diagram.png`, `docs/class-diagram.png`, and briefly show `docs/sequence-diagram.png` and `docs/activity-diagram.png`. Point out the four roles, main relationships, and order flow.]**

**Say:** The application uses Laravel's Model-View-Controller structure. Web routes map requests to controllers. Controllers validate input and coordinate each workflow. Eloquent models represent the application data and relationships. Blade templates render the pages.

The main data entities are users, products, categories, carts and cart items, orders and order items, payments, shipments, and reviews. For example, a seller owns products; a customer owns a cart and can place orders; an order contains order items and may have several payment attempts; and an order can have one shipment assigned to a courier.

Object-oriented design appears in the model classes. They define relationships, casts, and domain helpers, such as checking whether a product has enough stock. The application uses Laravel MVC and Eloquent's Active Record style; it does not rely on a separate frontend API. The route groups use authentication and role middleware, with additional ownership checks for seller listings, orders, and courier shipments. This keeps a user limited to the work allowed for that role.

## 4. Customer: browse and add to cart | 2:30-4:00

**[ON SCREEN: Sign in as `customer@example.com`. Open Shop all. Search, filter by a category, then clear the filter. Open a product detail page.]**

**Say:** I am signed in with the customer demo account. The catalog shows active products, the seller, the category, price, and current stock. I can search by product name, filter by category, and sort by newest or price. The product page includes its description, stock availability, and review information.

I will add an available item to the cart. The quantity can be changed from the product page, and the cart lets me review the items, update quantities, or remove an item. The app checks the current stock when an item is added and checks again at checkout, because stock may have changed in between.

**[ON SCREEN: Add a product. Open the cart, change quantity if useful, and continue to checkout.]**

## 5. Customer: checkout and payment | 4:00-5:45

**[ON SCREEN: Enter recipient and delivery details. Optionally leave one required field blank once and submit to show validation, then complete the form.]**

**Say:** Checkout collects the recipient's name, phone number, and delivery address. The form validates required fields. I will complete the address and place the order.

The application checks the cart and stock again inside a database transaction before it creates the order. At this point the order is awaiting payment, and stock has not yet been deducted.

**[ON SCREEN: On the local demo payment page, show the warning that no real payment provider is connected. Select the declined option and submit.]**

**Say:** This page clearly labels the payment as a local demo. I will first choose a declined attempt to show the failure path. The app records the failed attempt, displays an error, keeps the order awaiting payment, and leaves the product stock unchanged.

**[ON SCREEN: Select the demo card or demo wallet success option and submit. Show the order details.]**

**Say:** I can retry with the demo card or wallet. These options only simulate success. After a successful attempt, the app records the payment, reduces stock, removes the purchased quantity from the cart, and moves the order into processing. The order page shows its items, totals, payment activity, address, and current progress.

## 6. Seller: prepare the order | 5:45-6:40

**[ON SCREEN: Log out. Sign in as the seller who owns the product in the order. Open Listings, then Orders and the order details.]**

**Say:** Next, I am signed in as the seller who owns the purchased listing. The Listings page lets this seller create, update, activate, deactivate, and delete their own products. A seller only sees and manages listings that belong to their account. Sellers also see orders containing their products.

The payment has succeeded, so the seller can mark the order ready for shipment. That action moves the order to ready for shipment and creates a pending shipment record for the administrator to assign.

**[ON SCREEN: Select Mark ready for dispatch. Show the updated order status.]**

## 7. Administrator: assign the courier | 6:40-7:35

**[ON SCREEN: Log out. Sign in as `admin@example.com`. Show the dashboard counts and briefly open Manage users and Manage categories. Then open Shipments and edit the pending shipment.]**

**Say:** The administrator has a broader management role. The dashboard shows marketplace counts. The administrator can manage user accounts and categories, manage listings across sellers, and manage shipments. I will open the user and category pages to show those administration screens, then assign the courier for this order.

The courier must be an account with the courier role, and the tracking number must be unique. After I save the assignment, the shipment appears in that courier's delivery queue. This is a data management action: the assignment and tracking number are saved on the shipment record.

**[ON SCREEN: Assign `courier@example.com`, enter a demo tracking number such as `DEMO-TRACK-001`, and save.]**

## 8. Courier: update delivery | 7:35-8:25

**[ON SCREEN: Log out. Sign in as `courier@example.com`. Open Deliveries.]**

**Say:** The courier sees shipments assigned to this courier account. The allowed flow is to mark a pending shipment in transit and then mark it delivered. The app prevents marking it delivered before it is in transit, and a courier cannot update another courier's shipment.

**[ON SCREEN: Update the assigned shipment to In transit, then update it to Delivered.]**

When these shipment updates are saved, the related order status follows the shipment. The application also saves the shipped and delivered timestamps.

## 9. Customer: order tracking and reviews | 8:25-9:00

**[ON SCREEN: Log out and sign back in as the customer. Open Orders and select the order.]**

**Say:** Back in the customer account, the order page displays the progress timeline, shipment status, tracking number, assigned courier, and delivery date when it is available. This order record is the main customer facing output of the workflow. Once an order containing the product is delivered, the customer can leave a product review. The dashboards show role specific activity and counts, but there is no separate reporting or analytics export module in this prototype.

## 10. Technical implementation | 9:00-10:00

**[ON SCREEN: Show `composer.json`, `routes/web.php`, one controller, a model, and a related migration briefly. Point out the Bootstrap CDN stylesheet and custom storefront CSS if useful.]**

**Say:** The backend uses PHP 8.3 or later and Laravel 13. The pages use Blade, Bootstrap 5.3 from a CDN, and a custom stylesheet. Eloquent maps the application models to a relational database. SQLite is configured for local setup, and MySQL can be configured through the environment file. Bootstrap is loaded from jsDelivr. There is no external payment or shipping API integration; the payment choices are local simulations.

## 11. Challenges and lessons learned | 10:00-10:55

**[ON SCREEN: Return to the declined payment result, then show the successful order progress page or the activity diagram.]**

**Say:** One important technical challenge was keeping order, payment, and stock changes consistent. Checkout and successful payment use database transactions and request row locks while checking availability. A declined payment is recorded as a failed attempt and does not reduce stock. The exact locking behavior depends on the database driver.

Another design decision was to enforce roles and ownership on the server, instead of relying only on which links are visible in the interface. The main lesson is that an e-commerce workflow is more than a set of screens: each status transition needs a clear rule, and the data must remain consistent when an action succeeds or fails. The included feature tests cover key parts of the customer-to-courier flow, stock validation, role access, and repeatable demo seeding.

## 12. README and repository walkthrough | 10:55-12:10

**[ON SCREEN: Open the GitHub repository root and scroll through `README.md`. Point out the overview, objectives, features, technology, design, setup, demo accounts, limitations, and diagrams.]**

**Say:** The README is the starting point for another developer. It describes the project and its intended users, lists features by role, explains the Laravel MVC design and object relationships, and documents local setup and demo accounts. It also describes the full customer-to-courier demonstration, the payment simulation, known limitations, future improvements, and links to the design diagrams, screenshots, and this presentation script.

The repository contains the application source, configuration, migrations and seeders, Blade views, local product images and their credits, screenshots, diagrams, and feature tests. The setup steps install dependencies, configure the local environment, run migrations and seeding, and start the Laravel development server. I will also point out the GitHub repository link and explain that the video link should be added after the recording is uploaded.

## 13. Conclusion | 12:10-12:40

**[ON SCREEN: Return to the storefront or title slide.]**

**Say:** Cebu Market demonstrates the main prototype flow from browsing products to cart, checkout, simulated payment, seller fulfillment, courier assignment, and delivery tracking. It applies role based access, object-oriented models and relationships, server side validation, and transactional stock handling to that workflow.

Future improvements could include a real payment sandbox integration, carrier integration, notifications, and downloadable sales or inventory reports. Thank you for watching my presentation.

## Recording checklist

- [ ] Add the correct section to this script and the README.
- [ ] Confirm the app opens and the local demo accounts can sign in.
- [ ] Confirm there is enough stock for the product used in the recording.
- [ ] Show the payment simulation notice before selecting an outcome.
- [ ] Show each role transition in order: customer, seller, administrator, courier, customer.
- [ ] Show a validation or declined-payment outcome as well as the successful order path.
- [ ] Open the README and at least one design diagram during the recording.
- [ ] Check that repository and video links will be viewable by the instructor before submission.
