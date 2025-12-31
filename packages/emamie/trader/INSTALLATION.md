# Installation Guide

## Quick Start

### 1. Install Dependencies

Since the package is already added to your main `composer.json`, run:

```bash
composer install
```

Or if you need to update:

```bash
composer update emamie/trader
```

### 2. Publish Configuration

```bash
php artisan vendor:publish --tag=trader-config
```

This will create `config/trader.php` in your main project.

### 3. Publish Migrations

```bash
php artisan vendor:publish --tag=trader-migrations
```

This will copy migrations to `database/migrations/vendor/trader/`.

### 4. Configure Database

Make sure your `.env` file has PostgreSQL configured:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

TRADER_DB_CONNECTION=pgsql
TRADER_DB_PREFIX=trader_
TRADER_PER_PAGE=15
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Verify Installation

The package should be auto-discovered by Laravel. You can verify by running:

```bash
php artisan package:discover
```

You should see `Emamie\Trader\TraderServiceProvider` in the list.

## Using the Package

### Add Trait to User Model

```php
// app/Models/User.php
use Emamie\Trader\Traits\HasTrade;

class User extends Authenticatable
{
    use HasTrade;
    // ...
}
```

### Access API Endpoints

The package automatically registers routes. You can access:

- `GET /api/trader/v1/app/v1/trades`
- `GET /api/trader/v1/app/v1/trades/{id}`
- `POST /api/trader/v1/app/v1/trades`
- `PUT /api/trader/v1/app/v1/trades/{id}`
- `DELETE /api/trader/v1/app/v1/trades/{id}`

### Use in Your Code

```php
use Emamie\Trader\Services\Contracts\TraderServiceInterface;
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;

// In your controller or service
public function __construct(
    private readonly TraderServiceInterface $traderService,
    private readonly TraderRepositoryInterface $traderRepository
) {
}
```

## Troubleshooting

### Package Not Found

If Composer can't find the package, make sure:

1. The `repositories` section in `composer.json` includes the path repository
2. Run `composer dump-autoload`
3. Check that the package directory exists at `packages/emamie/trader`

### Migrations Not Found

If migrations aren't loading:

1. Check that migrations are published: `php artisan vendor:publish --tag=trader-migrations`
2. Verify the migration file exists in `database/migrations/vendor/trader/`
3. Check database connection settings

### Routes Not Working

If routes aren't registered:

1. Clear route cache: `php artisan route:clear`
2. Check that `TraderServiceProvider` is registered
3. Verify routes file exists at `packages/emamie/trader/routes/api.php`

