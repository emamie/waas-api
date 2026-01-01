# Multi-Tenant Row Level Security (RLS) Setup

This package implements multi-tenant functionality using PostgreSQL Row Level Security (RLS) policies.

## Overview

The multi-tenant system allows:
- **Main Domain**: Users can view all rows across all sites (no RLS restrictions)
- **Tenant Domains**: Users can only view their own rows (RLS enforced)

## Architecture

### Components

1. **Site Model** (`Emamie\Trader\Models\Site`)
   - Stores domain information
   - Tracks which domain is the main domain
   - Links to owner (user)

2. **RLS Service** (`Emamie\Trader\Services\RlsService`)
   - Manages PostgreSQL session variables for RLS context
   - Sets `app.current_domain` and `app.current_user_id` session variables

3. **SetRlsContext Middleware** (`Emamie\Trader\Http\Middleware\SetRlsContext`)
   - Automatically extracts domain from request
   - Sets RLS context for each request
   - Stores site information in request attributes

4. **RLS Policies**
   - `trader_trades_main_domain_policy`: Allows all operations for main domain
   - `trader_trades_tenant_policy`: Restricts access to user's own rows for tenant domains

## Database Schema

### trader_sites Table
- `id` (UUID, Primary Key)
- `domain` (String, Unique, Indexed)
- `owner_id` (UUID, Foreign Key to users)
- `site_title` (String)
- `is_main_domain` (Boolean, Indexed)
- `created_at`, `updated_at`, `deleted_at`

### trader_trades Table
- `id` (UUID, Primary Key)
- `site_id` (UUID, Foreign Key to trader_sites, Indexed)
- `user_id` (UUID, Indexed)
- ... (other trade fields)

## Setup Instructions

### 1. Run Migrations

```bash
php artisan migrate
```

This will create:
- `trader_sites` table
- Add `site_id` column to `trader_trades` table
- Enable RLS on `trader_trades` table
- Create RLS policies

### 2. Create Sites

You need to create site records in the database:

```php
use Emamie\Trader\Models\Site;

// Create main domain
Site::create([
    'domain' => 'main.example.com',
    'owner_id' => $ownerUserId,
    'site_title' => 'Main Site',
    'is_main_domain' => true,
]);

// Create tenant domain
Site::create([
    'domain' => 'tenant.example.com',
    'owner_id' => $ownerUserId,
    'site_title' => 'Tenant Site',
    'is_main_domain' => false,
]);
```

### 3. Domain Detection

The middleware automatically detects the domain from:
1. `X-Site-Domain` header (if present)
2. Request host (fallback)

You can also manually set the domain in your application:

```php
request()->attributes->set('trader_site_id', $siteId);
```

## How It Works

### Request Flow

1. Request comes in with a domain (from header or host)
2. `SetRlsContext` middleware:
   - Extracts domain from request
   - Looks up site by domain
   - Sets PostgreSQL session variables (`app.current_domain`, `app.current_user_id`)
   - Stores site in request attributes
3. RLS policies automatically filter queries based on:
   - Current domain (main vs tenant)
   - Current user ID (for tenant domains)
4. Context is cleared after request completes

### RLS Policy Logic

**Main Domain Policy:**
- If current domain is main domain → Allow ALL rows
- No restrictions on `site_id` or `user_id`

**Tenant Domain Policy:**
- If current domain is tenant domain → Only allow rows where:
  - `site_id` matches a site with the current domain
  - `user_id` matches the current user ID

## Usage Examples

### Creating a Trade

The `site_id` is automatically set from the middleware context:

```php
$trade = TraderService::createTrade([
    'user_id' => auth()->id(),
    'symbol' => 'BTC/USD',
    'type' => 1,
    'quantity' => 0.5,
    'price' => 50000,
]);
// site_id is automatically set from request context
```

### Querying Trades

RLS automatically filters results:

```php
// Main domain: Returns all trades
// Tenant domain: Returns only current user's trades
$trades = Trade::all();
```

### Getting Current Site

```php
$site = request()->attributes->get('trader_site');
$siteId = request()->attributes->get('trader_site_id');
```

## Configuration

Add to your `.env`:

```env
TRADER_DB_CONNECTION=pgsql
TRADER_DB_PREFIX=trader_
```

## Important Notes

1. **PostgreSQL Required**: RLS is a PostgreSQL feature. This system requires PostgreSQL.

2. **Connection**: Make sure your database connection uses PostgreSQL (`pgsql`).

3. **Session Variables**: The RLS policies use PostgreSQL session variables. These are set per connection and cleared after each request.

4. **Main Domain**: Only one site should have `is_main_domain = true`.

5. **User Authentication**: For tenant domains, user authentication is required for RLS to work properly.

## Troubleshooting

### RLS Not Working

1. Check that RLS is enabled:
   ```sql
   SELECT tablename, rowsecurity FROM pg_tables WHERE tablename = 'trader_trades';
   ```

2. Check policies exist:
   ```sql
   SELECT * FROM pg_policies WHERE tablename = 'trader_trades';
   ```

3. Check session variables are set:
   ```sql
   SHOW app.current_domain;
   SHOW app.current_user_id;
   ```

### All Rows Visible in Tenant Domain

- Verify `is_main_domain` is `false` for tenant sites
- Check that `app.current_user_id` is being set correctly
- Verify the domain matches exactly in the database

### No Rows Visible in Main Domain

- Verify `is_main_domain` is `true` for main site
- Check that `app.current_domain` matches the main domain exactly
- Ensure the site exists in `trader_sites` table

