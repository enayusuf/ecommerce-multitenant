# Local Development Guideline

This document provides step-by-step instructions for setting up the Multi-Tenant E-commerce project locally. You can choose to use **Docker (via Laravel Sail)**, which is the recommended approach, or a **Native Setup** if you prefer running services directly on your machine.

## Prerequisites

Before starting, ensure you have the following installed if you are **NOT** using Docker:

-   **PHP**: 8.2 or higher
    -   Extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `json`, `mbstring`, `openssl`, `pcre`, `pdo`, `pdo_mysql`, `tokenizer`, `xml`, `zip`
-   **Composer**: Latest version
-   **Node.js**: LTS version (v18+ recommended) & `npm`
-   **Database**: MariaDB 11 or MySQL 8.0+

If you are using **Docker**, you only need:
-   **Docker Desktop** (Mac/Windows) or Docker Engine (Linux)
-   **Git**

---

## Option 1: Docker Setup (Recommended via Laravel Sail)

Laravel Sail is a lightweight command-line interface for interacting with Laravel's default Docker development environment.

### 1. Clone the Repository
```bash
git clone <repository-url>
cd multitenan-ecommerce
```

### 2. Configure Environment
Copy the example environment file:
```bash
cp .env.example .env
```

Open `.env` and ensure the `APP_URL` is set to `http://localhost`.

### 3. Install Dependencies
If you have PHP and Composer installed locally, you can run:
```bash
composer install
```

**If you do NOT have PHP/Composer installed**, use this Docker run command to install dependencies:
```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php82-composer:latest \
    composer install --ignore-platform-reqs
```

### 4. Start the Application
Start the Docker containers using Sail:
```bash
./vendor/bin/sail up -d
```
*Note: You may want to configure a shell alias for `sail` to avoid typing `./vendor/bin/sail` every time. See [Laravel Sail Docs](https://laravel.com/docs/sail#configuring-a-bash-alias).*

### 5. Generate Application Key
```bash
./vendor/bin/sail artisan key:generate
```

### 6. Run Migrations & Seeds
This will set up the **Central Database** and seed it with default users/roles if applicable.
```bash
./vendor/bin/sail artisan migrate --seed
```
*Note: The `TenantSeeder` is included in the default seeding process if configured, otherwise run it manually:*
```bash
./vendor/bin/sail artisan db:seed --class=TenantSeeder
```
This will explicitly create sample tenants (e.g., `foo` and `bar`).

### 7. Install Frontend Dependencies & Compile
```bash
./vendor/bin/sail npm install
./vendor/bin/sail npm run dev
```

---

## Option 2: Native Setup (Without Docker)

### 1. Clone & Configure
```bash
git clone <repository-url>
cd multitenan-ecommerce
cp .env.example .env
```

### 2. Database Setup
1.  Make sure your local MariaDB/MySQL server is running.
2.  Create a database for the project (e.g., `multitenant_ecommerce`).
3.  Update your `.env` file with your database credentials:
    ```dotenv
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=multitenant_ecommerce
    DB_USERNAME=root
    DB_PASSWORD=your_password
    ```

### 3. Install Backend Dependencies
```bash
composer install
php artisan key:generate
```

### 4. Run Migrations & Seeds
```bash
php artisan migrate --seed
```
To run the specific tenant seeder:
```bash
php artisan db:seed --class=TenantSeeder
```

### 5. Install Frontend Dependencies
```bash
npm install
npm run dev
```

### 6. Serve the Application
In a separate terminal:
```bash
php artisan serve
```

---

## Post-Installation: Configuring Tenants & Hosts

This is a **critical step** for multi-tenancy. Since the application uses subdomains to identify tenants (e.g., `foo.localhost`, `bar.localhost`), you must map these domains to your local machine.

### 1. Update Hosts File
**macOS/Linux**: `/etc/hosts`
**Windows**: `C:\Windows\System32\drivers\etc\hosts`

Open the file as Administrator/Sudo and add:
```text
127.0.0.1   localhost
127.0.0.1   foo.localhost
127.0.0.1   bar.localhost
```
*Add any other tenant subdomains you create here.*

### 2. Verify Access
-   **Central Application**: Visit [http://localhost](http://localhost) (or `http://localhost:8000` for `php artisan serve`).
-   **Tenant "Foo"**: Visit [http://foo.localhost](http://foo.localhost) (or `http://foo.localhost:8000`).
-   **Tenant "Bar"**: Visit [http://bar.localhost](http://bar.localhost) (or `http://bar.localhost:8000`).

---

## Troubleshooting

### "SQLSTATE[HY000] [2002] Connection refused"
-   **Docker**: Ensure `DB_HOST` is set to `mariadb` (the service name in `compose.yaml`), not `127.0.0.1` or `localhost`.
-   **Native**: Ensure your local database server is running and `DB_HOST` is `127.0.0.1`.

### Tenant Database Issues
-   When a tenant is created, the system attempts to create a **NEW** database for that tenant.
-   Ensure your database user (`DB_USERNAME`) has `CREATE DATABASE` privileges.
-   For Docker/Sail, the default root user has these privileges.

### Frontend Assets Not Loading
-   Ensure `npm run dev` is running.
-   If using Sail, the Vite server runs on port 5173. Ensure this port is exposed (it is by default in `compose.yaml`).

### Permission Issues (Docker)
If you encounter permission errors with storage or cache:
```bash
./vendor/bin/sail shell
chmod -R 775 storage bootstrap/cache
exit
```
