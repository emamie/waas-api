# Cursor Rules - WAAS API Project

## Project Overview
This is a Laravel 12 API project following a **package-based architecture**. Development is done in packages located in `/packages`, NOT in the main Laravel structure (`/app`).

## Core Principles

### 1. Package-Based Development Structure
- **Primary development location**: `/packages/{vendor}/{package-name}/`
- **Main Laravel structure** (`/app`) is minimal - only contains core application logic
- Each package is self-contained with its own:
  - `src/` directory (Models, Controllers, Services, Repositories, etc.)
  - `database/migrations/` directory
  - `routes/` directory
  - `config/` directory
  - `composer.json` with proper PSR-4 autoloading

### 2. Package Structure Pattern
```
packages/
├── {vendor}/
│   └── {package-name}/
│       ├── src/
│       │   ├── Models/
│       │   ├── Http/
│       │   │   ├── Controllers/
│       │   │   ├── Middleware/
│       │   │   ├── Requests/
│       │   │   └── Resources/
│       │   ├── Services/
│       │   ├── Repositories/
│       │   ├── Enums/
│       │   ├── Traits/
│       │   ├── Policies/
│       │   ├── Providers/
│       │   └── Helpers/
│       ├── database/
│       │   └── migrations/
│       ├── routes/
│       ├── config/
│       └── composer.json
```

### 3. Current Packages
- `emamie/trader` - Trading functionality with multi-tenant RLS support
- `hafez/waas` - Website as a Service (WAAS) functionality

### 4. Database: PostgreSQL
- **Primary database**: PostgreSQL
- Use UUID primary keys (`HasVersion4Uuids` trait)
- Use JSONB columns for flexible data storage (with GIN indexes)
- Implement Row Level Security (RLS) for multi-tenant scenarios
- Use soft deletes (`SoftDeletes` trait) where appropriate
- Connection configuration via `config('package.database.connection', 'pgsql')`

### 5. 12-Factor App Principles

#### I. Codebase
- One codebase tracked in revision control, many deploys
- Packages are part of the monorepo, not separate repositories

#### II. Dependencies
- Explicitly declare dependencies via `composer.json`
- Use path repositories for local packages: `"type": "path", "url": "./packages/{vendor}/{package}"`
- Never rely on implicit system-wide dependencies

#### III. Config
- Store configuration in environment variables (`.env`)
- Use Laravel's `config()` helper to access configuration
- Package-specific configs in `config/{package-name}.php`
- Never commit secrets or environment-specific values

#### IV. Backing Services
- Treat databases, caches, queues as attached resources
- Use connection names/configs to switch between services
- PostgreSQL is the primary database service
- Redis for caching and sessions

#### V. Build, Release, Run
- Build stage: `composer install`, compile assets
- Release stage: Combine build with config
- Run stage: Execute the app in execution environment
- Strict separation between build and run stages

#### VI. Processes
- Execute the app as one or more stateless processes
- Share nothing between requests
- Store state in database or cache (Redis)

#### VII. Port Binding
- Export services via port binding
- App is self-contained and declares its port dependencies
- Use environment variables for port configuration

#### VIII. Concurrency
- Scale out via the process model
- Design for horizontal scaling
- Use queue workers for background jobs

#### IX. Disposability
- Fast startup and graceful shutdown
- Processes should be disposable
- Handle SIGTERM gracefully
- Use queue workers that can restart

#### X. Dev/Prod Parity
- Keep development, staging, and production as similar as possible
- Use Docker for consistent environments
- Avoid differences in backing services between environments

#### XI. Logs
- Treat logs as event streams
- Write to stdout/stderr
- Use Laravel's logging system
- Configure log drivers via environment variables

#### XII. Admin Processes
- Run admin/management tasks as one-off processes
- Use Laravel Artisan commands
- Run migrations, seeders as separate processes

### 6. Architecture Patterns

#### Repository Pattern
- Use repositories to abstract database access
- Repositories handle query logic
- Controllers call repositories, not models directly

#### Service Layer
- Business logic goes in Services
- Services orchestrate repositories and models
- Controllers are thin - delegate to services

#### API Resources
- Use API Resources for response transformation
- Separate API representation from database structure
- Version resources (V1, V2, etc.)

#### Form Requests
- Use Form Requests for validation
- Keep validation logic out of controllers
- Return proper validation error responses

### 7. Code Standards

#### Naming Conventions
- Models: Singular, PascalCase (e.g., `User`, `Customer`)
- Controllers: Singular + Controller suffix (e.g., `UserController`)
- Services: Singular + Service suffix (e.g., `UserService`)
- Repositories: Singular + Repository suffix (e.g., `UserRepository`)
- Enums: Descriptive + Enum suffix (e.g., `UserStatusEnum`)

#### Enum Conventions
- **Enum Keys**: Use English strings (snake_case) or numeric values for enum constants
  - Example: `const Current = 'current';` or `const Active = 1;`
  - **NEVER** use Persian/Farsi text as enum key values
- **Enum Labels**: Use Persian/Farsi text for labels/titles via `title_fa` property
  - Implement `getTitleFa()` method to map enum values to Persian labels
  - Example: `const Current = 'current';` maps to `'جاری'` in `getTitleFa()`
- **Enum Structure**: All enums should:
  - Extend `BenSampo\Enum\Enum`
  - Include `public string $title_fa;` property
  - Implement `getTitleFa($enumValue)` static method for Persian label mapping
  - Optionally implement `getAllTypes()` method for API responses with `value` and `title_fa` keys

#### Database Conventions
- Table names: plural, snake_case (e.g., `users`, `waas_customers`)
- Column names: snake_case
- Foreign keys: `{table}_id` (e.g., `user_id`, `site_id`)
- Primary keys: UUID (string type, not auto-incrementing)
- Timestamps: `created_at`, `updated_at`, `deleted_at` (soft deletes)

#### Route Conventions
- API routes: `/api/v1/{resource}` or `/admin/v1/{resource}` or `/app/v1/{resource}`
- System routes: `/system/v1/{resource}`
- Use route groups with middleware
- Name routes: `{context}.{resource}.{action}`

### 8. Security Practices
- Use JWT authentication (`firebase/php-jwt`) - Primary JWT library for token creation and validation
- JWT implementation uses RS256 algorithm with public/private key pairs
- JWT services: `AppAuthService`, `AdminAuthService`, `AppAuthServerService`, `AdminAuthServerService`
- Implement authorization via Policies
- Validate all inputs via Form Requests
- Use parameterized queries (Eloquent ORM handles this)
- Sanitize user inputs
- Use HTTPS in production
- Implement rate limiting

### 9. Testing
- Write Feature tests for API endpoints
- Write Unit tests for services and repositories
- Use factories for test data
- Test packages independently using Orchestra Testbench

### 10. Documentation
- Use OpenAPI/Swagger annotations (`zircote/swagger-php`)
- Document API endpoints with proper annotations
- Keep README files updated in packages
- Document complex business logic

### 11. Error Handling
- Use custom exceptions for domain-specific errors
- Return consistent error response format
- Log errors appropriately
- Use Sentry for error tracking in production

### 12. Performance
- Use database indexes appropriately
- Implement caching where needed (Redis)
- Use eager loading to avoid N+1 queries
- Optimize database queries
- Use pagination for list endpoints

### 13. Multi-Tenancy (RLS)
- Use PostgreSQL Row Level Security for multi-tenant data isolation
- Set RLS context via middleware (`SetRlsContext`)
- Main domain has unrestricted access
- Tenant domains have restricted access based on user_id

### 14. Package Development Workflow
1. Create package structure in `/packages/{vendor}/{package-name}/`
2. Set up `composer.json` with proper autoloading
3. Create Service Provider in `src/Providers/`
4. Register routes in `routes/api.php` or `routes/web.php`
5. Create migrations in `database/migrations/`
6. Register package in main `composer.json` repositories
7. Add PSR-4 autoload mapping in main `composer.json`
8. Register Service Provider in `bootstrap/providers.php` or via auto-discovery

### 14.1. Package Management Commands

#### package:publish Command
The `package:publish` command (from `emamie/base` package) is used to publish and run migrations and seeders for packages.

**Usage:**
```bash
php artisan package:publish {package} [options]
```

**Package Names:**
- Short names: `waas`, `trader`, `base`, `storage`
- Full names: `hafez/waas`, `emamie/trader`, `emamie/base`, `emamie/storage`

**Options:**
- `--config` - Publish configuration files only
- `--migrations` - Publish migrations only
- `--migrate` - Run migrations only
- `--seed` - Run seeders only
- `--force` - Overwrite existing files

**Examples:**
```bash
# Publish everything (config, migrations) and run migrations and seeders
php artisan package:publish waas

# Run migrations and seeders only
php artisan package:publish waas --migrate --seed

# Run seeders only
php artisan package:publish waas --seed

# Run migrations only
php artisan package:publish trader --migrate

# Publish config files only
php artisan package:publish waas --config

# Use full package name
php artisan package:publish hafez/waas --migrate --seed
```

**Important Notes:**
- All migrations and seeders are located in packages
- Use `package:publish` command instead of running `php artisan migrate` or `php artisan db:seed` directly
- The command automatically finds and runs all seeders in `packages/{vendor}/{package}/database/seeders/`
- Migrations are loaded via `loadMigrationsFrom()` in Service Providers, so they don't need to be published

### 15. Environment Configuration
- Use `.env` for environment-specific values
- Package configs should have sensible defaults
- Use `env()` helper in config files, not in application code
- Document required environment variables

### 16. Versioning
- API versioning via URL prefix (`/v1/`, `/v2/`)
- Use semantic versioning for packages
- Maintain backward compatibility when possible

## Important Reminders
- **DO NOT** develop in `/app` - use packages instead
- **DO** follow the package structure pattern
- **DO** use PostgreSQL-specific features (JSONB, RLS, UUID)
- **DO** follow 12-factor app principles
- **DO** keep packages self-contained and reusable
- **DO** use proper PSR-4 autoloading
- **DO** write tests for your code
- **DO** document your APIs with OpenAPI annotations
