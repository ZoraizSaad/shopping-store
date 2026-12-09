# Amber Store

A complete Laravel shopping website with a customer storefront and an admin back office.

## Features

### Storefront

- Home page with hero, featured product grid, category grid and new arrivals
- Product catalogue with search, category/subcategory filters, sorting and pagination
- Product detail pages with description, size selection, Buy Now, Add to Cart and verified customer reviews
- Customer reviews unlocked after a delivered order, with star ratings and average scores
- Session-based shopping cart for guests and signed-in customers, including per-size cart lines
- Checkout with delivery details and cash-on-delivery payment
- Atomic stock checks so the last item cannot be sold to two customers
- Low-stock badges when fewer than 15 units remain
- Customer dashboard, order history and order detail pages
- Responsive top navigation with category dropdown, search and cart badge

### Admin

- Dashboard with product, category, order and revenue summaries
- Create, edit and delete categories with a simple name, parent, description and image form
- Create subcategories under any top-level category (one level deep)
- Category image uploads and visibility toggle
- Product management with category assignment, stock quantity, featured flag and visibility
- Add sizes (such as S/M/L or shoe sizes) with separate stock for each size
- Order management with filtering, search and status updates
- User management (existing Breeze admin area)

## Demo accounts

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@gmail.com` | `admin123` |
| Customer | `demo@shop.test` | `password` |

The database seeder adds demo categories, subcategories, products, product sizes, sample orders and verified reviews.

## Requirements

- PHP 8.3+
- Composer
- Node.js and npm
- MySQL (the project is configured for a database named `auth`)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>.

To reset the demo data:

```bash
php artisan migrate:fresh --seed
```

## Tests

The test suite uses an in-memory SQLite database by default (see `phpunit.xml`). If your PHP build does not include `pdo_sqlite`, run the tests against a separate MySQL database:

```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS auth_testing"
DB_CONNECTION=mysql DB_DATABASE=auth_testing DB_HOST=127.0.0.1 php artisan test
```

On PowerShell:

```powershell
$env:DB_CONNECTION='mysql'; $env:DB_DATABASE='auth_testing'; $env:DB_HOST='127.0.0.1'; php artisan test
```

## Main routes

| Method | URI | Description |
| --- | --- | --- |
| GET | `/` | Storefront home |
| GET | `/shop` | Product catalogue and filters |
| GET | `/product/{product}` | Product detail and reviews |
| POST | `/product/{product}/reviews` | Submit a review after delivery |
| GET/POST/PATCH/DELETE | `/cart...` | Cart operations |
| GET/POST | `/checkout` | Checkout (requires login) |
| GET | `/orders` | Customer order history |
| GET | `/admin/categories` | Category and subcategory management |
| GET | `/admin/orders` | Admin order management |
| GET | `/dashboard` | Role-aware dashboard |
| GET | `/products` | Product management / shop grid |

## Key data model

- `categories` – self-referencing `parent_id` for subcategories
- `products` – belongs to a category; `stock`, `is_featured`, `is_active`
- `product_sizes` – optional per-size stock for clothing, shoes and similar products
- `orders` – customer and delivery details, totals and status
- `order_items` – product snapshots (name, size, image, price, quantity)
- `reviews` – one verified review per customer/product, linked to a delivered order

## Notes

- Currency is displayed in Nepalese Rupees (`Rs.`).
- Uploaded images are stored on the `public` disk under `storage/products` and `storage/categories`.
- Seeded demo images use Unsplash URLs; if they cannot load, a local placeholder is shown.
- Shipping is free for orders of Rs. 5,000 or more and Rs. 200 otherwise.
