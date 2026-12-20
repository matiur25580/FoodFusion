# FoodFusion — Online Food Ordering System

A team-built PHP and MySQL food-ordering application created as a final-year academic project. The system brings together customer-facing restaurant and menu browsing with account-based ordering and an administration interface.

<p align="center">
  <strong>PHP 8.2 · MySQL 8 · HTML · CSS · JavaScript · Bootstrap</strong>
</p>

<p align="center">
  <a href="https://github.com/matiur25580/FoodFusion">Repository</a> ·
  <a href="./Online-Food-Ordering-System-in-PHP-main/README.md">Setup guide & full documentation</a> ·
  <a href="https://github.com/matiur25580">GitHub profile</a>
</p>

---

## Project at a glance

FoodFusion demonstrates the core flow of an online food-ordering platform: customers can explore restaurants, browse food menus, create accounts, manage a cart, place orders and review order history. An administration area supports restaurant, menu, customer and order-management workflows.

| Area | Details |
|---|---|
| Project type | Final-year academic team project |
| Team | 5 members |
| Duration | 3 months |
| Institute | Bengal Institute of Technology, Kolkata (MAKAUT) |
| Application | Core PHP, MySQL, Bootstrap |
| Local environment | Apache / XAMPP / Laragon |

## My contribution

I worked as the **Frontend Developer for the home page and menu experience**. My documented responsibilities included:

- Building the home-page interface and hero section.
- Creating the menu listing UI with food images, prices and item cards.
- Implementing responsive layouts for mobile, tablet and desktop.
- Styling food-preview sections, navigation and footer components.

**Project attribution:** FoodFusion was developed by a five-member team. Backend architecture, database design, order processing and other administration workflows were handled by other teammates. I do not claim sole authorship of the full application.

## Product capabilities

### Customer-facing experience
- Restaurant discovery and menu browsing.
- Customer registration and sign-in.
- Cart item management.
- Order placement and order-history views.

### Administration experience
- Administrator sign-in and protected management pages.
- Restaurant, category and menu management.
- Customer and order-management screens.

### Engineering and security work in the current codebase
- Parameterized MySQLi database operations.
- PHP password hashing with a legacy-password upgrade path.
- Session hardening and session ID rotation after authentication.
- CSRF protection for protected state-changing requests.
- Server-side cart and price validation.
- Transactional checkout and order-lifecycle checks.
- Upload validation and server-side error logging.

These describe implemented application controls; they are not a claim of independent security certification or a production penetration test.

## Technology

| Layer | Stack |
|---|---|
| Frontend | HTML5, CSS3, JavaScript, Bootstrap |
| Backend | PHP 8.2 |
| Database | MySQL 8 / InnoDB |
| Database access | MySQLi |
| Web server | Apache |
| Containerization | Docker |
| CI | GitHub Actions |

## Dashboard & product gallery

The gallery below presents the available project screenshots in one vertical column. The first five images show customer-facing screens; the remaining seven show administration-side screens from the wider team project.

### 01 — Homepage and food discovery
![FoodFusion homepage](https://user-images.githubusercontent.com/78216965/220661697-31902983-6bcc-4804-864c-37bca11a9cb1.png)

### 02 — Restaurant listing
![Restaurant listing](https://user-images.githubusercontent.com/78216965/220664145-781e5d6e-e56a-464a-b3aa-c81e837dd943.png)

### 03 — Customer login
![Customer login](https://user-images.githubusercontent.com/78216965/220664347-8cbb77a8-8c64-4b4d-9f86-909286401a9e.png)

### 04 — Customer registration
![Customer registration](https://user-images.githubusercontent.com/78216965/220664419-cc79fae6-e834-426f-9950-93cd3ec77a26.png)

### 05 — Customer order history
![Customer order history](https://user-images.githubusercontent.com/78216965/220664502-693d905d-928e-4867-ac70-587f424c5d85.png)

### 06 — Administration preview 01
![Administration preview 01](https://user-images.githubusercontent.com/78216965/220664885-02d9d951-6249-4fdf-bf14-4c9c6c060725.png)

### 07 — Administration preview 02
<p align="center"><img src="https://user-images.githubusercontent.com/78216965/220664929-6fcaee2a-a3ad-44cd-8e23-0fd7dd66a990.png" alt="Administration preview 02 — FoodFusion administrator user-management screen" width="100%"></p>

[Open Administration preview 02 directly](https://user-images.githubusercontent.com/78216965/220664929-6fcaee2a-a3ad-44cd-8e23-0fd7dd66a990.png)

### 08 — Administration preview 03
![Administration preview 03](https://user-images.githubusercontent.com/78216965/220664963-41a8fd30-b6b9-4bb6-8849-51a4983d6c35.png)

### 09 — Administration preview 04
![Administration preview 04](https://user-images.githubusercontent.com/78216965/220665094-cf456075-395b-4f1c-97f9-19435e6820bb.png)

[Open administration screenshot 09 directly](https://user-images.githubusercontent.com/78216965/220665094-cf456075-395b-4f1c-97f9-19435e6820bb.png)

### 10 — Administration preview 05
![Administration preview 05](https://user-images.githubusercontent.com/78216965/220665181-3d522f74-7b54-4953-9149-5fe0168fc321.png)

### 11 — Administration preview 06
![Administration preview 06](https://user-images.githubusercontent.com/78216965/220665234-0156a808-4dc7-47b2-b48e-499ea64912d3.png)

### 12 — Administration preview 07
![Administration preview 07](https://user-images.githubusercontent.com/78216965/220665496-113c0b0c-9d1a-41a7-a70c-46e4fefc2682.png)

> The administration screenshots are included to show the wider team-built application. My personal contribution remained focused on the home-page and menu frontend.

---

## Run locally

For prerequisites, database setup, environment variables, administrator bootstrap, Docker instructions, CI details and troubleshooting, follow the **[application setup and documentation guide](./Online-Food-Ordering-System-in-PHP-main/README.md)**.

Quick outline:

1. Install PHP 8.2, MySQL 8 and Apache.
2. Create the application database and import `DATABASE FILE/code_camp_bd_fos.sql`.
3. Configure `DB_HOST`, `DB_USER`, `DB_PASSWORD` and `DB_NAME` for the PHP process.
4. Create the initial administrator using the CLI-only `scripts/create_initial_admin.php` utility.
5. Serve the application through Apache.

Do not use development credentials or a blank-password database administrator account in a deployed environment. Never commit secrets.

## Quality checks

The repository's GitHub Actions workflow includes PHP syntax validation and a MySQL integration suite for schema integrity, administrator bootstrap, cart isolation and order lifecycle behavior. See the detailed documentation for the local test command and test-database precautions.

## Current scope and future improvements

Potential next steps include a normalized order-header/order-item data model, payment-provider integration, customer notifications, broader automated browser tests, accessibility and performance audits, and a documented production deployment with managed database backups and recovery procedures. These are improvement opportunities, not features represented as already complete.

## Repository structure

```text
FoodFusion/
├── .github/workflows/       # CI workflow
├── scripts/                 # CLI utilities, including initial admin setup
├── tests/                   # Database integrity tests
├── Online-Food-Ordering-System-in-PHP-main/
│   ├── admin/                # Administration interface
│   ├── connection/           # Database, session and workflow helpers
│   ├── DATABASE FILE/        # SQL schema and migrations
│   ├── css/                  # Stylesheets
│   └── README.md             # Full application setup guide
└── README.md                 # Project overview and screenshot gallery
```

## About

**Matiur Rahaman** · Frontend Contributor (Home + Menu)  
B.Tech, Computer Science & Engineering · Bengal Institute of Technology, Kolkata (MAKAUT), 2023  
[GitHub: @matiur25580](https://github.com/matiur25580)

---

*FoodFusion is an academic team project and portfolio record of collaborative web application development.*
