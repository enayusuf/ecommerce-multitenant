# Multi-Tenant Architecture Documentation

## Overview
This project implements a **multi-tenant, multi-database** architecture using Laravel and the [stancl/tenancy](https://tenancyforlaravel.com/) package (v3). Each tenant is completely isolated with its own separate database, ensuring data privacy and preventing data leakage between tenants.

## Key Architectural Decisions

### 1. Database-Per-Tenant Strategy
- **Isolation**: Every tenant has their own dedicated database.
- **Bootstrapping**: The application automatically switches the default database connection to the tenant's database when a tenant is identified.
- **Naming Convention**: Tenant databases are named using the prefix separate in `config/tenancy.php` (default: `tenant`) followed by the tenant's UUID (e.g., `tenant[UUID]`).

### 2. Tenant Identification
- **Method**: Domain/Subdomain identification.
- **Mechanism**: The application determines the current tenant based on the hostname of the incoming request.
- **Middleware**: `Stancl\Tenancy\Middleware\InitializeTenancyByDomain` is responsible for parsing the domain and initializing the correct tenant context.
- **Central Domains**: Domains mapped to the central (landing/admin) application are defined in `config/tenancy.php` (e.g., `localhost`, `127.0.0.1`).

## Key Components

### Tenant Model
- **Path**: `app/Models/Tenant.php`
- **Traits**:
  - `HasDatabase`: Enables automatic database creation and management.
  - `HasDomains`: Allows attaching multiple domains/subdomains to a single tenant.
- **Implementation**: Implements `TenantWithDatabase` contract.

### Service Provider
- **Path**: `app/Providers/TenancyServiceProvider.php`
- **Responsibilities**:
  - Defines the lifecycle events for tenancy.
  - **TenantCreated Event**: Triggers a job pipeline to:
    1. `CreateDatabase`: Creates the new database schema.
    2. `MigrateDatabase`: Runs migrations from `database/migrations/tenant`.
  - **TenantDeleted Event**: Triggers `DeleteDatabase` to clean up resources.
  - Maps tenant-specific routes.

### Configuration
- **Path**: `config/tenancy.php`
- **Bootstrappers**: Configures which parts of Laravel are "tenant-aware":
  - `DatabaseTenancyBootstrapper`: Switches DB connection.
  - `CacheTenancyBootstrapper`: Tags cache entries with tenant ID.
  - `FilesystemTenancyBootstrapper`: Suffixes storage paths (e.g., `storage/app/public/tenant{id}/`).
  - `QueueTenancyBootstrapper`: Makes queues tenant-aware.

## Routing Structure

The application splits routes into two distinct contexts:

### 1. Central Routes
- **File**: `routes/web.php`
- **Purpose**: Landing page, tenant registration, central admin.
- **Condition**: Only accessible via domains listed in `tenancy.central_domains`.

### 2. Tenant Routes
- **File**: `routes/tenant.php`
- **Purpose**: The actual e-commerce application logic for a specific store.
- **Middleware Group**:
  - `InitializeTenancyByDomain`: Finds the tenant.
  - `PreventAccessFromCentralDomains`: Blocks access if accessed via a central domain.
- **Frontend Serving**: The route `/{any?}` serves the Vue.js Single Page Application (SPA).

## Database Migrations
The project maintains two sets of migrations:
1.  **Central Migrations**: Located in `database/migrations/`. These run on the central database (managing tenants, domains, etc.).
2.  **Tenant Migrations**: Located in `database/migrations/tenant/`. These define the schema for the individual e-commerce stores (products, orders, etc.) and run automatically when a tenant is created.

## Frontend Integration
- **Vue.js**: The frontend is built with Vue.js.
- **Tenancy Support**: Typically, the API endpoints called by the frontend (under `api/`) are also scoped by the domain, ensuring that API requests interact with the correct tenant database automatically.
