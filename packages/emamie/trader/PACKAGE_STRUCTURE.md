# Package Structure Documentation

## Overview

This document describes the complete structure of the `emamie/trader` Laravel package, following Laravel 12 best practices and mirroring your application's `/app/` directory patterns.

## Directory Structure

```
packages/emamie/trader/
├── src/                          # Main source code
│   ├── Classes/                  # Utility classes
│   │   └── ApiResponseClass.php  # Standardized API response handler
│   ├── Console/                  # Artisan commands
│   │   └── Commands/            # Custom commands (empty, ready for use)
│   ├── Enums/                   # Enum classes with Persian support
│   │   ├── TradeStatusEnum.php  # Trade status enum (Pending, Active, etc.)
│   │   └── TradeTypeEnum.php    # Trade type enum (Buy, Sell)
│   ├── Exceptions/              # Custom exceptions
│   │   └── TradeException.php   # Trade-specific exception handler
│   ├── Helpers/                 # Helper functions
│   │   └── helpers.php          # Package helper functions
│   ├── Http/                    # HTTP layer
│   │   ├── Controllers/         # Controllers organized by version
│   │   │   ├── Admin/V1/       # Admin API controllers
│   │   │   ├── App/V1/         # App API controllers
│   │   │   │   └── TradeController.php  # Main trade controller
│   │   │   ├── System/V1/      # System API controllers
│   │   │   └── Controller.php  # Base controller
│   │   ├── Middleware/         # Custom middleware (empty, ready)
│   │   ├── Requests/           # Form request validation
│   │   │   ├── Admin/V1/       # Admin requests
│   │   │   ├── App/V1/         # App requests
│   │   │   └── System/V1/      # System requests
│   │   ├── Resources/          # API resources
│   │   │   └── TradeResource.php  # Trade API resource
│   │   └── Responses/          # Response classes (empty, ready)
│   ├── Models/                 # Eloquent models
│   │   └── Trade.php           # Trade model with UUID, soft deletes
│   ├── OpenApi/                # OpenAPI/Swagger documentation
│   │   └── OpenApiSpec.php     # OpenAPI schemas and definitions
│   ├── Policies/               # Authorization policies
│   │   └── TradePolicy.php    # Trade authorization policy
│   ├── Providers/              # Service providers
│   │   └── TraderServiceProvider.php  # Main service provider
│   ├── Repositories/           # Repository pattern implementation
│   │   ├── Contracts/          # Repository interfaces
│   │   │   └── TraderRepositoryInterface.php
│   │   └── TraderRepository.php  # Repository implementation
│   ├── Services/               # Business logic layer
│   │   ├── Contracts/          # Service interfaces
│   │   │   └── TraderServiceInterface.php
│   │   └── TraderService.php   # Service implementation
│   └── Traits/                 # Reusable traits
│       └── HasTrade.php        # Trait for models with trades
├── config/                     # Configuration files
│   └── trader.php              # Package configuration
├── database/                   # Database files
│   └── migrations/             # Database migrations
│       └── 2024_01_01_000001_create_trader_trades_table.php
├── routes/                     # Route definitions
│   ├── api.php                 # API routes
│   └── web.php                 # Web routes
├── tests/                      # Test suite
│   ├── Feature/                # Feature tests
│   │   └── TradeTest.php       # Trade feature tests
│   └── Unit/                   # Unit tests
│       └── TraderServiceTest.php  # Service unit tests
├── composer.json               # Composer package definition
├── phpunit.xml                 # PHPUnit configuration
├── README.md                   # Package documentation
├── INSTALLATION.md             # Installation guide
└── .gitignore                  # Git ignore rules
```

## Key Features

### 1. Laravel 12 Compatibility
- Uses Laravel 12 service provider structure
- Compatible with Laravel 12's new features
- Uses `HasVersion4Uuids` for UUID support

### 2. PostgreSQL Optimized
- UUID primary keys
- Proper decimal types for financial data
- Indexes for performance
- Soft deletes support

### 3. Repository Pattern
- Interface-based repositories
- Dependency injection ready
- Easy to mock for testing

### 4. Service Layer
- Business logic separation
- Service interfaces for contracts
- Transaction handling

### 5. OpenAPI Documentation
- Complete Swagger/OpenAPI annotations
- Request/response schemas
- Security definitions

### 6. Enum Support
- BenSampo Enum integration
- Persian translations
- Type-safe enum usage

### 7. API Resources
- Consistent API responses
- Resource transformation
- Nested relationships support

### 8. Policies
- Authorization policies
- User-based access control
- CRUD permissions

### 9. Traits
- Reusable functionality
- Easy model extension
- Relationship helpers

### 10. Helpers
- Package-specific helpers
- Financial calculations
- Formatting utilities

## Patterns Used

All patterns mirror your main application:

1. **Directory Structure**: Matches `/app/` organization
2. **Naming Conventions**: Follows Laravel conventions
3. **Response Format**: Uses `ApiResponseClass` pattern
4. **Validation**: Form request pattern ready
5. **Error Handling**: Custom exception classes
6. **Database**: UUID primary keys, soft deletes
7. **Enums**: Persian translations included
8. **OpenAPI**: Comprehensive documentation

## Next Steps

1. **Customize**: Modify models, controllers, and services for your needs
2. **Extend**: Add more features following the same patterns
3. **Test**: Write additional tests for your use cases
4. **Document**: Add more OpenAPI annotations as needed
5. **Deploy**: Publish to Packagist or use as local package

## Integration with Main Project

The package is configured to work seamlessly with your main Laravel project:

- Auto-discovered by Laravel
- Uses project's database connection
- Shares authentication system
- Follows project's coding standards

