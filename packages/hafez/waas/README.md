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

3. Access the API:
   ```
   http://api.waas.local:8000/api/waas/v1/app/v1/info
   ```

## API Routes

All API routes are prefixed with `api/waas/v1`.

### Available Endpoints

- `GET /api/waas/v1/app/v1/info` - Get WAAS API information

## Structure

```
packages/hafez/waas/
├── src/
│   ├── Classes/
│   │   └── ApiResponseClass.php
│   ├── Http/
│   │   └── Controllers/
│   │       ├── App/V1/
│   │       │   └── InfoController.php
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

## Development

This package follows the same domain-based routing pattern as other packages in the project. See `PACKAGE_DEVELOPMENT.md` in the root directory for more information.

