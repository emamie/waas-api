# Hafez WAAS Package

A Laravel 12 package for WAAS (Website as a Service) functionality with API support.

## Installation

This package is included as a local path repository in the main project's `composer.json`.

## Configuration

The package configuration is located in `config/waas.php` and can be published:

```bash
php artisan vendor:publish --tag=waas-config
```

## Domain-Based Routing

This package uses domain-based routing during development. It's configured to be accessible via `api.waas.local`.

### Setup

1. Add to `/etc/hosts`:
   ```
   127.0.0.1  api.waas.local
   ```

2. Serve the package:
   ```bash
   php artisan package:serve waas
   ```

## API Routes

All API routes are prefixed with `api/waas`.

### Available Endpoints

#### Admin Endpoints

**Customers:**
- `GET /api/waas/admin/v1/customers` - List customers
- `POST /api/waas/admin/v1/customers` - Create customer
- `GET /api/waas/admin/v1/customers/{id}` - Get customer details
- `PUT /api/waas/admin/v1/customers/{id}` - Update customer
- `DELETE /api/waas/admin/v1/customers/{id}` - Delete customer

**Customer Accounts:**
- `GET /api/waas/admin/v1/customer-accounts` - List customer accounts
- `POST /api/waas/admin/v1/customer-accounts` - Create customer account
- `GET /api/waas/admin/v1/customer-accounts/{id}` - Get account details
- `PUT /api/waas/admin/v1/customer-accounts/{id}` - Update account
- `DELETE /api/waas/admin/v1/customer-accounts/{id}` - Delete account

**Subscriptions:**
- `GET /api/waas/admin/v1/subscriptions` - List subscriptions
- `POST /api/waas/admin/v1/subscriptions` - Create subscription
- `GET /api/waas/admin/v1/subscriptions/{id}` - Get subscription details
- `PUT /api/waas/admin/v1/subscriptions/{id}` - Update subscription
- `DELETE /api/waas/admin/v1/subscriptions/{id}` - Delete subscription

**Payments:**
- `GET /api/waas/admin/v1/payments` - List payments
- `POST /api/waas/admin/v1/payments` - Create payment
- `GET /api/waas/admin/v1/payments/{id}` - Get payment details
- `PUT /api/waas/admin/v1/payments/{id}` - Update payment
- `DELETE /api/waas/admin/v1/payments/{id}` - Delete payment

**Sites, Plans, Servers:**
- Similar CRUD endpoints for Sites, Plans, and Servers

## Structure

```
packages/hafez/waas/
├── src/
│   ├── Classes/
│   │   └── ApiResponseClass.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── App/V1/
│   │       └── Controller.php
│   ├── Helpers/
│   │   └── helpers.php
│   └── Providers/
│       └── WaasServiceProvider.php
├── routes/
│   └── api.php
├── config/
│   └── waas.php
└── composer.json
```

## Documentation

- [Customer Accounts API Guide](./ACCOUNTS_API_GUIDE.md) - راهنمای کامل API حساب‌های مشتری
- [Payments API Guide](./PAYMENTS_API_GUIDE.md) - راهنمای کامل API پرداخت‌ها

## Development

This package follows the same domain-based routing pattern as other packages in the project. See `PACKAGE_DEVELOPMENT.md` in the root directory for more information.

## Seeders

To seed the database with sample data:

```bash
php artisan db:seed --class=Hafez\\Waas\\Database\\Seeders\\CustomerSeeder
php artisan db:seed --class=Hafez\\Waas\\Database\\Seeders\\PlanSeeder
php artisan db:seed --class=Hafez\\Waas\\Database\\Seeders\\SiteSeeder
php artisan db:seed --class=Hafez\\Waas\\Database\\Seeders\\SubscriptionSeeder
php artisan db:seed --class=Hafez\\Waas\\Database\\Seeders\\PaymentSeeder
```

