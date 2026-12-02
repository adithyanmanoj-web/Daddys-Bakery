# Daddy's Bakery — Advanced PHP Academic Project

A responsive bakery storefront built with PHP, HTML, CSS, JavaScript and JSON-file persistence. It intentionally uses **no MySQL/database server**.

## Features
- Responsive landing page, story, contact form and product catalogue with category filters
- Product detail pages, session-based shopping cart and quantity updates
- Customer registration/login using `password_hash()` and `password_verify()`
- Checkout, order history and order confirmation
- Admin dashboard and order status management
- CSRF tokens on POST forms, output escaping, session ID regeneration
- JSON persistence under `data/` with file locking
- Accessible skip link, semantic landmarks, form labels, keyboard-friendly navigation and responsive menu

## Requirements
- PHP 8.1+ (8.2+ recommended)
- Apache or PHP built-in server
- No database server or Composer packages required

## Run locally
1. Install XAMPP (or PHP 8.1+).
2. Copy the `daddys_bakery_project` folder into `htdocs`.
3. Ensure PHP can write to the `data/` folder.
4. Visit `http://localhost/daddys_bakery_project/`.
5. Register a normal customer account to test the customer flow.

### Admin account (development only)
For a first local demo, create the admin account once by running this from the project folder:

```bash
php setup_admin.php
```

Default development login:
- Email: `admin@daddysbakery.local`
- Password: `BakeryDemo!2026`

Change this immediately for any shared or deployed environment. The setup script will not overwrite an existing admin account.

## Data storage
Products are in `data/products.json`. Customer accounts, orders and contact messages are stored in JSON files. The `data/.htaccess` file denies direct Apache access to the data directory; also configure equivalent access restrictions on other servers. Back up the data files regularly.

This file-based design is suitable for a small academic prototype only. It is not a production replacement for a transactional database: simultaneous writes, scaling, reporting and recovery are limited.

## Payment gateway
Checkout includes a clearly labelled demo payment option that does **not** charge money. No real payment gateway is active in this supplied build. To integrate Razorpay, create a Razorpay test account, store the test Key ID and Key Secret as server environment variables, create an order server-side using the secret, pass only the order ID and Key ID to Checkout, then verify the payment signature server-side before marking an order paid. Never put the secret in JavaScript or commit it to source control. A real payment integration also needs HTTPS, webhook verification, idempotency, refunds and proper order reconciliation. Do not claim payment gateway integration is complete until tested with valid sandbox credentials.

## Before submission
- Confirm the real business owner has consented to use of the business name, facts, logo and photographs.
- Replace all sample product descriptions, prices, contact details, address and hours with owner-approved details.
- Replace the decorative SVG/emoji artwork with approved photographs where permission is granted. The supplied illustration is original vector artwork, not a photograph.
- Update `APP_URL` and deploy to a PHP-capable host if your assignment requires a public URL.
- Take actual screenshots from the running application. Do not use mock screenshots.
- Add the four group members' names, roll numbers, institution, guide and date to the report.
- Attach the signed consent form. The blank consent form in the report is a template, not proof of consent.

## Project structure
- `index.php`, `menu.php`, `product.php`, `about.php`, `contact.php`: public pages
- `register.php`, `login.php`, `logout.php`: authentication
- `cart.php`, `checkout.php`, `orders.php`: customer purchase flow
- `admin.php`, `admin_orders.php`: admin workflow
- `config.php`: sessions, JSON helpers, CSRF and common functions
- `assets/`: stylesheet, JavaScript and original SVG artwork
- `data/`: JSON records

## Academic integrity / scope
The website is a demonstration prototype for academic evaluation. It does not represent a live commercial bakery and does not process real payments.

## Menu update (price-board transcription)
The menu has been populated with products and approximate transcriptions from the provided Malayalam bakery price-board photograph, including listed sizes and rupee prices where readable. Some product labels from the photo were unclear and are marked/represented with approximate names; confirm those with the bakery before presenting this as an exact menu. Catalogue photo URLs are served from Unsplash and require an internet connection.
