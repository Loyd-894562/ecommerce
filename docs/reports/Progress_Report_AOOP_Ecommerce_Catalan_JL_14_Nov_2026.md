# AOOP Progress Report: Online Shopping / E-Commerce System

**Student:** Jhon Lyod M. Catalan  
**Institution:** Cebu Institute of Technology - University  
**Report date:** 14 November 2026  
**Project status:** Core prototype workflows are present; systematic validation and testing remain.

## Reporting note

The available repository history records no commits after 7 November. Further implementation work during 8-14 November cannot be verified from the files provided, so this report carries forward the last confirmed project state and identifies the next steps.

## Confirmed implementation

- **Customer shopping:** Public product browsing, name search and category filtering, product details, registration and login, cart updates/removal, and delivery details at checkout.
- **Order and payment flow:** Checkout validates stock and creates an order. The local demo payment simulates successful and declined attempts; only successful attempts reduce stock and move the order into processing.
- **Role workflows:** Route access distinguishes customers, sellers, administrators, and couriers. Sellers manage listings and prepare orders; administrators manage users, categories, and shipments.
- **Delivery:** Administrators can assign couriers and tracking numbers. Couriers can update assigned shipments to in transit and delivered.

## Remaining work

- Payment is a local simulation; there is no external provider integration or real transaction settlement.
- The test suite still contains Laravel starter examples. Add feature coverage for role access, cart and stock rules, payment outcomes, and shipment status transitions.
- The database seeder creates a sample user but no product or category catalog. Add representative data and validate setup from a clean database.

## Plan for the next reporting period

1. Add a representative product/category catalog and role accounts, then confirm migrations and seeding work from a clean database.
2. Run and record the customer-to-courier workflow end to end, then fix defects found during the walkthrough.
3. Polish empty, validation, and error states; review responsive layout; update setup and verification notes.

**Evidence basis:** The 7 November progress report and the available project repository history (latest recorded commit: 7 November 2026).
