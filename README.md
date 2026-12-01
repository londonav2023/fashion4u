# Fashion4U 👗

**Fashion4U** is a full e-commerce web application for a clothing store, built with PHP and MySQL.
It was my final project for an Associate Engineer's degree in Software (Technion), completed in April 2018.

The storefront is in Hebrew with a right-to-left (RTL) layout.

---

## Features

### Customers
- **Sign up and log in**, update personal details, change password
- **Browse the store** by group (men, women, kids) and category (shirts, shorts, swimsuits)
- **Filter products** by category, size, color and price range (price-range slider)
- **Search products** by name
- **Product page** with size and color selection and live stock checks (AJAX)
- **Shopping cart**: add, update quantities, remove items
- **Place orders** and view order history and order details
- **Contact / about** page

### Store owner (admin)
- **Product management**: add, update and delete products, update stock per size and color
- **Order management**: view new and in-progress orders and update their status
  (New → In progress → Shipped / Cancelled)
- **Pricing settings**: set the VAT rate and an end-of-season sale discount, applied to all prices
- **Reports**: stock, out-of-stock products, best-selling product, orders by customer and orders by status
- **CSV export** of reports

---

## Tech stack

| Layer | Technologies |
|---|---|
| Back end | PHP 7 (`strict_types`, PDO with prepared statements) |
| Database | MySQL |
| Front end | HTML5, CSS3, JavaScript, jQuery, AJAX |
| UI | Bootstrap 3 (RTL), Font Awesome, noUiSlider, Bootstrap Datetimepicker, Owl Carousel, Magnific Popup |
| Other | parsecsv (CSV export) |
| Dev environment | XAMPP (Apache + MySQL), PhpStorm |

---

## Architecture

The back end follows an MVC-style layered structure:

```
DB/
├── Entities/      # Data classes (Product, Customer, Order, Cart, ...)
├── Models/        # Database access via PDO (one model per table)
│   └── dbClass.php    # Base class: connection settings
└── Controllers/   # Business logic between the pages and the models
*.php              # Pages / views (shop, cart, orders, admin pages, reports)
ajax.php           # AJAX endpoints (stock, sizes and colors, cart updates)
functions.php      # Shared helper functions
js/fash4u.js       # Client-side logic
```

**Main database tables:** `products`, `categories`, `groups`, `sizes`, `colors`, `customers`, `cart`, `orders`, plus settings for the VAT rate and discounts.

---

## Running locally

1. Install [XAMPP](https://www.apachefriends.org/) (Apache + MySQL, PHP 7.x).
2. Clone the repository into `htdocs` and check out the project branch:
   ```bash
   git clone https://github.com/londonav2023/fashion4u.git
   cd fashion4u
   git checkout prod
   ```
3. Create a MySQL database named `fashion4u` and import the database schema.
   > ⚠️ The SQL schema file is not in the repository yet. It will be added soon.
4. If your MySQL credentials differ from the XAMPP defaults (`root`, no password), update them in `DB/Models/dbClass.php`.
5. Open `http://localhost/fashion4u/` in your browser.

---

## Known issues

This project was written in 2018 as a student project. A review in 2026 found these issues, and fixes are planned:

- Some shop filters build SQL from user input without parameters (SQL injection risk).
- Admin pages have no server-side permission checks; the admin menu is only hidden in the UI.
- Products can be deleted with a GET request that has no authentication.
- Passwords are hashed with MD5 instead of `password_hash()`.
- Third-party libraries are copied into the repository instead of being loaded from a package manager or CDN.

---

## Author

**Aviad London**, QA Engineer
[LinkedIn](https://www.linkedin.com/in/aviad-london) · aviad.london@gmail.com
