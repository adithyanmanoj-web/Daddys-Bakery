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


## Black & Gold Luxury Theme
The shared visual theme is defined in `assets/style.css` and uses a charcoal-black
foundation, warm metallic-gold accents, and Cormorant Garamond + DM Sans typography.
The theme is shared across customer pages, account pages, cart/checkout, and admin
screens. Existing PHP workflows and JSON storage are retained.


## Real bakery photographs
The supplied Daddy's Bakery photographs are stored in `assets/`:
- `shop-interior.png` — homepage hero and gallery
- `shop-front.png` — About page storefront and gallery
- `display-counter.png` — homepage and About page gallery

Keep these image files in the `assets` folder when copying the project to XAMPP or GitHub.


## Latest visual and checkout update

- Product photographs supplied with the project are stored locally in `assets/products/`.
- The product catalogue in `data/products.json` now points to these local photographs, so the menu and product detail pages do not rely on third-party image URLs.
- Checkout displays UPI, debit/credit card, PayPal and Cash on Delivery / Pay at Store choices.
- COD orders can be placed in this local prototype.
- UPI/card and PayPal choices are currently recorded as awaiting payment gateway setup. No money is charged and the project does not collect card numbers, CVV or UPI PINs.

### Enabling real online payments

This project needs a server-side payment integration before UPI/cards or PayPal can accept real payments. Configure merchant credentials in environment variables (never commit secrets):
- Razorpay: `RAZORPAY_KEY_ID` and `RAZORPAY_KEY_SECRET` for UPI and cards, with server-side order creation and signature verification.
- PayPal: a PayPal REST app Client ID and Secret, with server-side order creation and capture verification.

Do not mark an order as paid based only on a browser redirect or a submitted form. Verify the gateway response on the server.

### Important database note

This uploaded version currently stores catalogue, customer and order data in JSON files under `data/`; it is not yet connected to MySQL. The SQL database previously supplied must be wired into the PHP pages separately before this version satisfies a MySQL-backed database requirement. Back up `data/` before testing or replacing files.


### Customer-supplied product photo update
The latest ZIP update adds local product photographs for Bakery Bun, Masala Bun, Chicken Puff, Jam Biscuit, Cream Biscuits, Tea Cake, Small Bread, Biscuit Cake, Masala Biscuits and Fresh Cream Forest Cake. The product catalogue references these files under `assets/products/`.


## Updated MySQL setup and order checkout (December 2026)
1. Start **Apache** and **MySQL** in XAMPP.
2. Copy this folder to `C:\xampp\htdocs\daddys_bakery_project`.
3. Visit `http://localhost/daddys_bakery_project/setup_database.php` once. The installer creates the `daddys_bakery` database and tables, safely adds the `sort_order` column to older existing `products` tables when needed, and imports the product catalogue and existing JSON users/orders.
4. After the success message, delete `setup_database.php` from the project folder.
5. Open `http://localhost/daddys_bakery_project/`.

Default local MySQL settings are host `127.0.0.1`, user `root`, blank password and database `daddys_bakery`. Override with `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables if needed. The PHP pages use MySQL for users, products, orders and contact enquiries when the database is connected; local JSON files are retained as a fallback if MySQL is unavailable.

Business contact: adithyanmanoj546@gmail.com · +91 96454 066323 · UPI ID `9645406323@upi`.

### Order flow and payment test mode
Checkout now collects contact and address/pickup details, offers Google Pay/UPI (UPI ID or QR display), debit/credit card test selection, PayPal test selection, and cash on delivery / pay at store. `confirm_order.php` displays a review before final submission; `order_success.php` displays the saved order ID, amount, method and payment status. Test mode does not charge money or validate real UPI/card payments. Never collect card numbers, CVV or UPI PIN in this demo. For live payments, integrate a provider such as Razorpay and verify its signature server-side.
#   D a d d y s - B a k e r y  
 