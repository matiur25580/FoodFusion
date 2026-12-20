# FoodFusion — Online Food Ordering System

A PHP and MySQL web application for discovering restaurants, browsing menus, managing a customer cart, placing orders, and operating restaurant and order workflows through an administration area.

**Repository:** [matiur25580/FoodFusion](https://github.com/matiur25580/FoodFusion)  
**Application:** PHP 8.2 · MySQL 8 · MySQLi · Bootstrap · HTML · CSS · JavaScript

---

## Project overview

FoodFusion demonstrates a complete food-ordering workflow with separate customer and administrator experiences. Customers can explore restaurant listings and menus, create an account, maintain a restaurant-scoped cart, place orders, and review order history. Administrators manage restaurant data, menu items, customers, and order operations.

The codebase also includes security and data-integrity controls intended to make the traditional PHP application safer to operate and easier to validate.

## Key capabilities

### Customer experience
- Browse restaurants and their menu items.
- Register and authenticate customer accounts.
- Add, update, and remove cart items.
- Keep an active cart scoped to a single restaurant.
- Review an order before checkout.
- Place orders using current database prices rather than client-submitted prices.
- View order history and order status.

### Administration
- Dedicated administrator sign-in and protected admin pages.
- Restaurant, category, menu, customer, and order management screens.
- Order status and delivery-management workflows.
- Initial administrator bootstrap utility is provided under `scripts/create_initial_admin.php`.

### Security and data integrity
- Prepared MySQLi statements for database operations.
- Password hashing with PHP's password API, including a compatibility upgrade path for legacy MD5 hashes after successful authentication.
- Session cookie hardening, session ID rotation after authentication, and CSRF tokens for protected POST actions.
- Persistent authentication throttling scoped to account identifiers and client IP addresses.
- Server-side validation of cart item IDs, quantities, restaurant ownership, and current prices.
- Transactional order creation with dish rows locked during checkout.
- Upload validation for supported raster image types in the admin image helper.
- Database errors are logged server-side while generic messages are returned to users.

> Security controls are implemented in the application, but this README does not claim an independent penetration test or production security certification.

## Technology stack

| Area | Technology |
|---|---|
| Server-side | PHP 8.2 |
| Database | MySQL 8 / InnoDB |
| Database access | MySQLi with prepared statements |
| Frontend | HTML, CSS, JavaScript, Bootstrap |
| Web server | Apache |
| Containerization | Docker |
| Continuous integration | GitHub Actions |

## Application structure

```text
Online-Food-Ordering-System-in-PHP-main/
├── admin/                 # Administrator interface and workflows
├── connection/            # Database, session, cart, checkout and security helpers
├── css/                   # Stylesheets
├── images/                # Application and menu imagery
├── include/               # Shared presentation components
├── tests/                 # Database integrity and workflow checks
├── DATABASE FILE/         # SQL schema, seed data and migrations
├── checkout.php           # Customer checkout flow
├── dishes.php             # Restaurant menu and cart interaction
├── login.php              # Customer authentication
├── registration.php       # Customer registration
└── your_orders.php        # Customer order history
```

## Getting started locally

### Prerequisites

- PHP 8.2 or compatible PHP runtime.
- MySQL 8.0.
- Apache (XAMPP/Laragon is suitable for local development).
- PHP extensions: `mysqli` and `fileinfo`.

### 1. Clone the repository

```bash
git clone https://github.com/matiur25580/FoodFusion.git
cd FoodFusion/Online-Food-Ordering-System-in-PHP-main
```

### 2. Create the database

Create a MySQL database, for example:

```sql
CREATE DATABASE code_camp_bd_fos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Import the schema and sample data from:

`DATABASE FILE/code_camp_bd_fos.sql`

Apply the SQL migration files in `DATABASE FILE/migrations/` in the documented order when upgrading an existing database. Back up existing data before applying migrations.

### 3. Configure database access

Set these environment variables for the PHP process:

| Variable | Description | Local example |
|---|---|---|
| `DB_HOST` | MySQL hostname | `127.0.0.1` |
| `DB_USER` | Database user | `foodfusion_app` |
| `DB_PASSWORD` | Database password | Set your own secret |
| `DB_NAME` | Database name | `code_camp_bd_fos` |

Use a dedicated database user with only the permissions the application needs. Do not expose database credentials in source control or use a blank-password root account in a deployed environment.

### 4. Create the first administrator

Use the provided `scripts/create_initial_admin.php` bootstrap utility and follow its usage instructions. Create a unique administrator credential; do not reuse credentials from tutorials, screenshots, or sample files. Remove or disable any one-time bootstrap access after initial setup, if applicable.

### 5. Start the application

Place the application directory under your local Apache document root (for example, XAMPP's `htdocs`) and open:

`http://localhost/Online-Food-Ordering-System-in-PHP-main/`

## Docker

A Dockerfile is included in the application directory. Build the image from that directory so the Docker build context contains the PHP application:

```bash
docker build -t foodfusion .
docker run --rm -p 10000:10000 \
  -e DB_HOST=host.docker.internal \
  -e DB_USER=foodfusion_app \
  -e DB_PASSWORD=change-me \
  -e DB_NAME=code_camp_bd_fos \
  foodfusion
```

The database must be reachable from the container. Replace the example credentials and host with values for your environment. For production, use a managed MySQL service, private networking where available, strong secrets, HTTPS, and a persistent database. The container image does not provision or migrate the database automatically.

## Continuous integration

The GitHub Actions workflow in `.github/workflows/ci.yml` currently runs:

1. PHP syntax validation across the repository.
2. MySQL 8 integration checks covering schema integrity, administrator bootstrap, cart isolation, and order lifecycle/cancellation behavior.

Run the database integration test locally after configuring a disposable test database:

```bash
php tests/database-integrity.php
```

Do not point integration tests at a production database.

## Screenshots

The following screenshots are included as a visual reference to the current application. They are displayed in a single vertical sequence for easier review.

### Customer application

![FoodFusion home page](https://user-images.githubusercontent.com/78216965/220661697-31902983-6bcc-4804-864c-37bca11a9cb1.png)

![Restaurant listing](https://user-images.githubusercontent.com/78216965/220664145-781e5d6e-e56a-464a-b3aa-c81e837dd943.png)

![Customer login](https://user-images.githubusercontent.com/78216965/220664347-8cbb77a8-8c64-4b4d-9f86-909286401a9e.png)

![Customer registration](https://user-images.githubusercontent.com/78216965/220664419-cc79fae6-e834-426f-9950-93cd3ec77a26.png)

![Customer order history](https://user-images.githubusercontent.com/78216965/220664502-693d905d-928e-4867-ac70-587f424c5d85.png)

### Administration

![Admin dashboard preview 1](https://user-images.githubusercontent.com/78216965/220664885-02d9d951-6249-4fdf-bf14-4c9c6c060725.png)

<p align="center"><img src="https://user-images.githubusercontent.com/78216965/220664929-6fcaee2a-a3ad-44cd-8e23-0fd7dd66a990.png" alt="Administration preview 02 — FoodFusion administrator user-management screen" width="100%"></p>

[Open Administration preview 02 directly](https://user-images.githubusercontent.com/78216965/220664929-6fcaee2a-a3ad-44cd-8e23-0fd7dd66a990.png)

![Admin dashboard preview 3](https://user-images.githubusercontent.com/78216965/220664963-41a8fd30-b6b9-4bb6-8849-51a4983d6c35.png)

![Admin dashboard preview 4](https://user-images.githubusercontent.com/78216965/220665094-cf456075-395b-4f1c-97f9-19435e6820bb.png)

[Open dashboard screenshot 09 directly](https://user-images.githubusercontent.com/78216965/220665094-cf456075-395b-4f1c-97f9-19435e6820bb.png)

![Admin dashboard preview 5](https://user-images.githubusercontent.com/78216965/220665181-3d522f74-7b54-4953-9149-5fe0168fc321.png)

![Admin dashboard preview 6](https://user-images.githubusercontent.com/78216965/220665234-0159a808-4dc7-47b2-b48e-499ea64912d3.png)

![Admin dashboard preview 7](https://user-images.githubusercontent.com/78216965/220665496-113c0b0c-9d1a-41a7-a70c-46e4fefc2682.png)

## Known limitations and next engineering priorities

- The current order model stores order-line information in the legacy `users_orders` structure; a normalized order header and order-item model would improve reporting, payment integration, and lifecycle management.
- Payment gateway integration, automated email/SMS notifications, and delivery-provider integrations are not represented as completed features.
- Production deployment requires a managed database, environment-specific configuration, HTTPS, backup/restore procedures, and a verified deployment pipeline.
- The legacy application would benefit from broader automated unit, integration, and browser-level tests, plus accessibility and performance audits.

## Contributing

1. Create a focused feature branch.
2. Keep changes scoped and document security or database implications.
3. Run PHP syntax validation and the database integration suite.
4. Open a pull request with a clear summary, test evidence, and screenshots for UI changes.

## Author

**Matiur Rahaman**  
GitHub: [@matiur25580](https://github.com/matiur25580)

---

FoodFusion is a portfolio project demonstrating PHP/MySQL application development, customer workflows, administration, transactional data handling, and practical web security controls.
