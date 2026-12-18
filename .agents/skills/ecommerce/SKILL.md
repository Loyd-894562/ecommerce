---
name: ecommerce
description: Design and improve customer-facing e-commerce experiences in this Laravel storefront, especially catalog, product, cart, checkout, and order flows. Use when the user asks for storefront design, product imagery, shopping interactions, or motion.
---

# E-commerce UI for Cebu Market

Make the shop feel like a real, trustworthy local marketplace while keeping shopping tasks quick and clear.

## Project context

- This repository uses Laravel Blade, Bootstrap, and `public/css/storefront.css` for the customer storefront.
- Preserve existing route names, role checks, stock rules, demo-payment messaging, and order-state behavior when changing presentation.
- Avoid adding frontend packages for effects that CSS and the existing stack can handle.

## Design and shopping flow

- Follow the existing Cebu Market color tokens and typography unless the request calls for a deliberate redesign. Use distinctive product photography, a clear content hierarchy, useful whitespace, and responsive product cards.
- Keep the path from browsing to product details, cart, delivery, payment, confirmation, and order tracking obvious. Give each page a clear main action and an easy way to recover or go back.
- Show real state from the application: stock, prices, payment simulation, shipment assignment, and delivery progress. Do not invent reviews, delivery dates, product specifications, or successful payment-provider integrations.
- Prefer locally stored, relevant catalog images with descriptive alt text and stable aspect ratios. Record their source and credit in the repository when using third-party photography. Treat demo photos as representative imagery, not proof of an exact seller SKU; real sellers should supply photos of their own items.
- Preserve a graceful, accessible fallback when a product has no image.

## Motion and interaction

- Use motion to clarify feedback or add subtle emphasis: product-card hover, image zoom, button response, and restrained entrance motion are suitable examples.
- Keep animation short and unobtrusive. Avoid autoplaying media, large parallax, bouncing purchase controls, and movement that delays access to content.
- Respect `prefers-reduced-motion`; essential content and state changes must remain clear without animation.
- Make links, buttons, filters, forms, and cart actions work with keyboard and touch input. Preserve visible focus, readable contrast, meaningful labels, and screen-reader names.

## Implementation

- Inspect existing Blade views, controllers, styles, and product image handling before editing. Keep backend changes limited to those required to connect the requested experience.
- Prefer reusable Blade partials and existing CSS tokens over duplicated page markup.
- Keep product image paths compatible with the existing `products.image_path` field. If the demo seeder supplies photos, make it safe to rerun and do not overwrite seller-managed data beyond its existing demo records.
- After UI edits, compile Blade views and review the diff for accidental route, content, or encoding changes. Run the relevant build or tests only when requested or when a code change requires them.
