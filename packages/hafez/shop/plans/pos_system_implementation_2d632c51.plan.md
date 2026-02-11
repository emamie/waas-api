---
name: POS System Implementation
overview: Implement a comprehensive POS and Business Management System in hafez/shop package with Items & Inventory, Orders & Payments, Customers & CRM, and Staff & Team Management modules following Laravel 12 package-based architecture patterns.
todos:
  - id: "1"
    content: Create Modifier entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
  - id: "2"
    content: Create ItemModifier pivot table (Migration, Pivot Model) for M2M relationship between Products and Modifiers
    status: completed
    dependencies:
      - "1"
  - id: "3"
    content: Create Discount entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
  - id: "4"
    content: Create Order entity (Migration, Model, Enums, Repository, Service, Controller, Requests, Resource)
    status: completed
  - id: "5"
    content: Create OrderItem entity (Migration, Model, Repository, Resource)
    status: completed
    dependencies:
      - "4"
  - id: "6"
    content: Create Transaction entity (Migration, Model, Enums, Repository, Service, Controller, Requests, Resource)
    status: completed
    dependencies:
      - "4"
  - id: "7"
    content: Create Invoice entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
    dependencies:
      - "4"
  - id: "8"
    content: Create LoyaltyProgram entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
  - id: "9"
    content: Create MarketingCampaign entity (Migration, Model, Enums, Repository, Service, Controller, Requests, Resource)
    status: completed
  - id: "10"
    content: Create Role entity (Migration, Model, Repository, Service, Controller, Requests, Resource) with JSONB permissions for RBAC
    status: completed
  - id: "11"
    content: Create Staff entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
    dependencies:
      - "10"
  - id: "12"
    content: Create Timecard entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
    dependencies:
      - "11"
  - id: "13"
    content: Create Payroll entity (Migration, Model, Enum, Repository, Service, Controller, Requests, Resource)
    status: completed
    dependencies:
      - "11"
  - id: "14"
    content: Update Product model to add belongsToMany relationship with Modifier via ItemModifier pivot
    status: completed
    dependencies:
      - "1"
      - "2"
  - id: "15"
    content: Update Customer model to add hasOne LoyaltyProgram and update relationships
    status: completed
    dependencies:
      - "8"
  - id: "16"
    content: Register all new repositories and services in ShopServiceProvider
    status: completed
    dependencies:
      - "1"
      - "3"
      - "4"
      - "6"
      - "7"
      - "8"
      - "9"
      - "10"
      - "11"
      - "12"
      - "13"
  - id: "17"
    content: Add all new routes to packages/hafez/shop/routes/api.php with proper prefixes and middleware
    status: completed
    dependencies:
      - "1"
      - "3"
      - "4"
      - "6"
      - "7"
      - "8"
      - "9"
      - "10"
      - "11"
      - "12"
      - "13"
  - id: "18"
    content: Update project_memory.json with all new entities, tables, and relationships
    status: completed
    dependencies:
      - "1"
      - "2"
      - "3"
      - "4"
      - "5"
      - "6"
      - "7"
      - "8"
      - "9"
      - "10"
      - "11"
      - "12"
      - "13"
---

# POS System Implementation Plan

## Overview

Build a comprehensive POS and Business Management System similar to Square in the `hafez/shop` package. This includes 4 main modules with complete CRUD operations, following the existing package patterns.

## Architecture Overview

```mermaid
erDiagram
    Category ||--o{ Product : "has many"
    Product ||--o{ ProductVariant : "has many"
    Product }o--o{ Modifier : "many-to-many"
    Product }o--|| Unit : "belongs to"
    Product }o--|| Category : "belongs to"
    
    Customer ||--o{ Order : "has many"
    Order ||--o{ OrderItem : "has many"
    OrderItem }o--|| ProductVariant : "references"
    Order ||--o{ Transaction : "has many"
    Order ||--o{ Invoice : "has one"
    Order }o--o{ Discount : "applies"
    
    Customer ||--o| LoyaltyProgram : "has one"
    Customer ||--o{ MarketingCampaign : "receives"
    
    Staff }o--|| Role : "belongs to"
    Staff ||--o{ Timecard : "has many"
    Staff ||--o{ Payroll : "has many"
```

## Module 1: Items & Inventory

### Existing Entities (Already Implemented)

- `Category` - Categories table exists
- `Product` - Products table exists (equivalent to Item)
- `ProductVariant` - Product variants table exists (equivalent to Variation)
- `Unit` - Units table exists

### New Entities to Create

#### 1. Modifier

**Migration**: `2026_02_XX_XXXXXX_create_shop_modifiers_table.php`

- `id` (UUID, primary)
- `name` (string)
- `display_name` (string, nullable)
- `description` (text, nullable)
- `type` (enum: 'addon', 'optional')
- `price` (decimal)
- `is_active` (boolean)
- `sort_order` (integer)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Modifier.php`

**Enum**: `ModifierTypeEnum` (addon, optional)

**Repository**: `ModifierRepository` + Interface

**Service**: `ModifierService` + Interface (if business logic needed)

**Controller**: `Admin/V1/ModifierController`

**Requests**: `StoreModifierRequest`, `UpdateModifierRequest`

**Resource**: `ModifierResource`

#### 2. ItemModifier (Pivot Table)

**Migration**: `2026_02_XX_XXXXXX_create_shop_item_modifier_pivot_table.php`

- `id` (UUID, primary)
- `product_id` (UUID, FK to shop_products)
- `modifier_id` (UUID, FK to shop_modifiers)
- `is_required` (boolean, default false)
- `sort_order` (integer)
- `timestamps`
- Unique index on `[product_id, modifier_id]`

**Model**: `packages/hafez/shop/src/Models/ItemModifier.php` (Pivot model)

#### 3. Discount

**Migration**: `2026_02_XX_XXXXXX_create_shop_discounts_table.php`

- `id` (UUID, primary)
- `name` (string)
- `description` (text, nullable)
- `type` (enum: 'percentage', 'fixed')
- `value` (decimal)
- `min_purchase_amount` (decimal, nullable)
- `max_discount_amount` (decimal, nullable)
- `start_date` (datetime)
- `end_date` (datetime, nullable)
- `is_active` (boolean)
- `usage_limit` (integer, nullable)
- `usage_count` (integer, default 0)
- `applicable_to` (JSONB: 'all', 'categories', 'products')
- `applicable_items` (JSONB, nullable - array of IDs)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Discount.php`

**Enum**: `DiscountTypeEnum` (percentage, fixed)

**Repository**: `DiscountRepository` + Interface

**Service**: `DiscountService` + Interface (for discount calculation logic)

**Controller**: `Admin/V1/DiscountController`

**Requests**: `StoreDiscountRequest`, `UpdateDiscountRequest`

**Resource**: `DiscountResource`

## Module 2: Orders & Payments

#### 4. Order

**Migration**: `2026_02_XX_XXXXXX_create_shop_orders_table.php`

- `id` (UUID, primary)
- `order_number` (string, unique, indexed)
- `customer_id` (UUID, FK to shop_customers, nullable, indexed)
- `staff_id` (UUID, FK to shop_staff, nullable, indexed)
- `status` (enum: 'pending', 'processing', 'completed', 'shipped', 'delivered', 'cancelled', 'refunded')
- `fulfillment_type` (enum: 'pickup', 'shipping', 'in_store')
- `subtotal` (decimal)
- `tax_amount` (decimal)
- `discount_amount` (decimal)
- `shipping_amount` (decimal, default 0)
- `total_amount` (decimal)
- `payment_status` (enum: 'pending', 'partial', 'paid', 'refunded', 'failed')
- `shipping_address` (JSONB, nullable)
- `billing_address` (JSONB, nullable)
- `notes` (text, nullable)
- `cancelled_at` (datetime, nullable)
- `cancellation_reason` (text, nullable)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Order.php`

**Enums**:

- `OrderStatusEnum` (pending, processing, completed, shipped, delivered, cancelled, refunded)
- `FulfillmentTypeEnum` (pickup, shipping, in_store)
- `PaymentStatusEnum` (pending, partial, paid, refunded, failed)

**Repository**: `OrderRepository` + Interface

**Service**: `OrderService` + Interface (complex business logic for order processing)

**Controller**: `Admin/V1/OrderController`

**Requests**: `StoreOrderRequest`, `UpdateOrderRequest`

**Resource**: `OrderResource`

#### 5. OrderItem

**Migration**: `2026_02_XX_XXXXXX_create_shop_order_items_table.php`

- `id` (UUID, primary)
- `order_id` (UUID, FK to shop_orders, indexed)
- `product_id` (UUID, FK to shop_products, indexed)
- `product_variant_id` (UUID, FK to shop_product_variants, nullable, indexed)
- `product_name` (string) - snapshot at time of order
- `variant_name` (string, nullable)
- `sku` (string, nullable)
- `quantity` (integer)
- `unit_price` (decimal)
- `discount_amount` (decimal, default 0)
- `tax_amount` (decimal, default 0)
- `total_price` (decimal)
- `notes` (text, nullable)
- `timestamps`

**Model**: `packages/hafez/shop/src/Models/OrderItem.php`

**Repository**: `OrderItemRepository` + Interface

**Service**: Part of `OrderService`

**Resource**: `OrderItemResource`

#### 6. Transaction

**Migration**: `2026_02_XX_XXXXXX_create_shop_transactions_table.php`

- `id` (UUID, primary)
- `transaction_number` (string, unique, indexed)
- `order_id` (UUID, FK to shop_orders, indexed)
- `payment_method` (enum: 'card', 'cash', 'link', 'wallet', 'bank_transfer')
- `amount` (decimal)
- `status` (enum: 'pending', 'processing', 'completed', 'failed', 'refunded', 'cancelled')
- `transaction_reference` (string, nullable, indexed)
- `gateway_response` (JSONB, nullable)
- `processed_at` (datetime, nullable)
- `refunded_at` (datetime, nullable)
- `refund_reason` (text, nullable)
- `notes` (text, nullable)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Transaction.php`

**Enums**:

- `PaymentMethodEnum` (card, cash, link, wallet, bank_transfer)
- `TransactionStatusEnum` (pending, processing, completed, failed, refunded, cancelled)

**Repository**: `TransactionRepository` + Interface

**Service**: `TransactionService` + Interface (payment processing logic)

**Controller**: `Admin/V1/TransactionController`

**Requests**: `StoreTransactionRequest`, `UpdateTransactionRequest`

**Resource**: `TransactionResource`

#### 7. Invoice

**Migration**: `2026_02_XX_XXXXXX_create_shop_invoices_table.php`

- `id` (UUID, primary)
- `invoice_number` (string, unique, indexed)
- `order_id` (UUID, FK to shop_orders, unique, indexed)
- `status` (enum: 'draft', 'sent', 'viewed', 'paid', 'overdue', 'cancelled')
- `due_date` (date, nullable)
- `issued_at` (datetime)
- `paid_at` (datetime, nullable)
- `notes` (text, nullable)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Invoice.php`

**Enum**: `InvoiceStatusEnum` (draft, sent, viewed, paid, overdue, cancelled)

**Repository**: `InvoiceRepository` + Interface

**Service**: `InvoiceService` + Interface (invoice generation logic)

**Controller**: `Admin/V1/InvoiceController`

**Requests**: `StoreInvoiceRequest`, `UpdateInvoiceRequest`

**Resource**: `InvoiceResource`

## Module 3: Customers & CRM

### Existing Entity

- `Customer` - Already exists

#### 8. LoyaltyProgram

**Migration**: `2026_02_XX_XXXXXX_create_shop_loyalty_programs_table.php`

- `id` (UUID, primary)
- `customer_id` (UUID, FK to shop_customers, unique, indexed)
- `points_earned` (integer, default 0)
- `points_redeemed` (integer, default 0)
- `points_balance` (integer, default 0)
- `tier_level` (enum: 'bronze', 'silver', 'gold', 'platinum')
- `tier_points_threshold` (JSONB - points required for each tier)
- `last_purchase_at` (datetime, nullable)
- `total_purchases` (integer, default 0)
- `total_spent` (decimal, default 0)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/LoyaltyProgram.php`

**Enum**: `LoyaltyTierEnum` (bronze, silver, gold, platinum)

**Repository**: `LoyaltyProgramRepository` + Interface

**Service**: `LoyaltyProgramService` + Interface (points calculation logic)

**Controller**: `Admin/V1/LoyaltyProgramController`

**Requests**: `StoreLoyaltyProgramRequest`, `UpdateLoyaltyProgramRequest`

**Resource**: `LoyaltyProgramResource`

#### 9. MarketingCampaign

**Migration**: `2026_02_XX_XXXXXX_create_shop_marketing_campaigns_table.php`

- `id` (UUID, primary)
- `title` (string)
- `content` (text)
- `type` (enum: 'email', 'sms', 'push', 'in_app')
- `target_audience` (JSONB - customer segments, tags, etc.)
- `scheduled_at` (datetime, nullable)
- `sent_at` (datetime, nullable)
- `status` (enum: 'draft', 'scheduled', 'sending', 'sent', 'cancelled')
- `recipient_count` (integer, default 0)
- `opened_count` (integer, default 0)
- `clicked_count` (integer, default 0)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/MarketingCampaign.php`

**Enums**:

- `MarketingTypeEnum` (email, sms, push, in_app)
- `CampaignStatusEnum` (draft, scheduled, sending, sent, cancelled)

**Repository**: `MarketingCampaignRepository` + Interface

**Service**: `MarketingCampaignService` + Interface (campaign execution logic)

**Controller**: `Admin/V1/MarketingCampaignController`

**Requests**: `StoreMarketingCampaignRequest`, `UpdateMarketingCampaignRequest`

**Resource**: `MarketingCampaignResource`

## Module 4: Staff & Team Management

#### 10. Role

**Migration**: `2026_02_XX_XXXXXX_create_shop_roles_table.php`

- `id` (UUID, primary)
- `name` (string, unique)
- `display_name` (string)
- `description` (text, nullable)
- `permissions` (JSONB with GIN index) - RBAC permissions structure
- `is_system` (boolean, default false) - system roles cannot be deleted
- `is_active` (boolean, default true)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Role.php`

**Repository**: `RoleRepository` + Interface

**Service**: `RoleService` + Interface (permission management)

**Controller**: `Admin/V1/RoleController`

**Requests**: `StoreRoleRequest`, `UpdateRoleRequest`

**Resource**: `RoleResource`

#### 11. Staff

**Migration**: `2026_02_XX_XXXXXX_create_shop_staff_table.php`

- `id` (UUID, primary)
- `first_name` (string)
- `last_name` (string)
- `email` (string, unique, indexed)
- `phone` (string, nullable, indexed)
- `role_id` (UUID, FK to shop_roles, indexed)
- `hourly_rate` (decimal, nullable)
- `status` (enum: 'active', 'inactive', 'suspended', 'terminated')
- `hire_date` (date, nullable)
- `termination_date` (date, nullable)
- `employee_id` (string, unique, nullable, indexed)
- `address` (text, nullable)
- `emergency_contact` (JSONB, nullable)
- `notes` (text, nullable)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Staff.php`

**Enum**: `StaffStatusEnum` (active, inactive, suspended, terminated)

**Repository**: `StaffRepository` + Interface

**Service**: `StaffService` + Interface

**Controller**: `Admin/V1/StaffController`

**Requests**: `StoreStaffRequest`, `UpdateStaffRequest`

**Resource**: `StaffResource`

#### 12. Timecard

**Migration**: `2026_02_XX_XXXXXX_create_shop_timecards_table.php`

- `id` (UUID, primary)
- `staff_id` (UUID, FK to shop_staff, indexed)
- `clock_in_at` (datetime, indexed)
- `clock_out_at` (datetime, nullable, indexed)
- `break_duration` (integer, default 0) - minutes
- `total_hours` (decimal, nullable) - calculated
- `status` (enum: 'clocked_in', 'on_break', 'clocked_out', 'approved', 'rejected')
- `approved_by` (UUID, FK to shop_staff, nullable)
- `approved_at` (datetime, nullable)
- `notes` (text, nullable)
- `timestamps`

**Model**: `packages/hafez/shop/src/Models/Timecard.php`

**Enum**: `TimecardStatusEnum` (clocked_in, on_break, clocked_out, approved, rejected)

**Repository**: `TimecardRepository` + Interface

**Service**: `TimecardService` + Interface (time calculation logic)

**Controller**: `Admin/V1/TimecardController`

**Requests**: `StoreTimecardRequest`, `UpdateTimecardRequest`

**Resource**: `TimecardResource`

#### 13. Payroll

**Migration**: `2026_02_XX_XXXXXX_create_shop_payrolls_table.php`

- `id` (UUID, primary)
- `payroll_number` (string, unique, indexed)
- `staff_id` (UUID, FK to shop_staff, indexed)
- `period_start` (date, indexed)
- `period_end` (date, indexed)
- `total_hours` (decimal)
- `hourly_rate` (decimal)
- `gross_pay` (decimal)
- `deductions` (JSONB, nullable) - tax, insurance, etc.
- `net_pay` (decimal)
- `status` (enum: 'draft', 'calculated', 'approved', 'paid', 'cancelled')
- `paid_at` (datetime, nullable)
- `payment_method` (string, nullable)
- `notes` (text, nullable)
- `timestamps`, `softDeletes`

**Model**: `packages/hafez/shop/src/Models/Payroll.php`

**Enum**: `PayrollStatusEnum` (draft, calculated, approved, paid, cancelled)

**Repository**: `PayrollRepository` + Interface

**Service**: `PayrollService` + Interface (payroll calculation logic)

**Controller**: `Admin/V1/PayrollController`

**Requests**: `StorePayrollRequest`, `UpdatePayrollRequest`

**Resource**: `PayrollResource`

## Implementation Details

### Database Patterns

- All tables use UUID primary keys (`$table->uuid('id')->primary()`)
- All tables include `timestamps()` and `softDeletes()` (except pivot tables)
- Foreign keys use `onDelete('set null')` or `onDelete('cascade')` as appropriate
- JSONB columns use GIN indexes for PostgreSQL
- Proper indexes on foreign keys and frequently queried fields

### Model Patterns

- All models use: `HasFactory`, `SoftDeletes`, `HasVersion4Uuids`
- Connection: `config('shop.database.connection', 'pgsql')`
- `$incrementing = false`, `$keyType = 'string'`
- Define `casts()` method for enums and types
- Define relationship methods
- Auto-generate UUID in `boot()` method

### Enum Patterns

- Extend `BenSampo\Enum\Enum`
- Use English constants (snake_case or string values)
- Implement `getTitleFa()` method for Persian translations
- Include `getAllTypes()` method for API responses

### Repository Pattern

- Interface in `src/Repositories/Contracts/`
- Implementation in `src/Repositories/`
- Methods: `getAll{Entity}s()`, `get{Entity}ById()`, `create{Entity}()`, `update{Entity}()`, `delete{Entity}()`
- Return types: `LengthAwarePaginator`, `Collection`, `{Entity}`, `bool`

### Service Pattern (Where Needed)

- Interface in `src/Services/Contracts/`
- Implementation in `src/Services/`
- Complex business logic: OrderService, TransactionService, PayrollService, DiscountService, LoyaltyProgramService

### Controller Pattern

- Location: `src/Http/Controllers/Admin/V1/{Entity}Controller.php`
- Extend base `Controller`
- Methods: `list()`, `store()`, `single()`, `update()`, `delete()`
- Use OpenAPI annotations (`#[OA\Get]`, `#[OA\Post]`, etc.)
- Return responses using `ApiResponseClass`
- Use Form Requests for validation
- Use Resources for response transformation

### Route Registration

- All routes in `packages/hafez/shop/routes/api.php`
- Use package prefix: `api/shop`
- Route groups: `admin/v1/{entity}`
- Register in `ShopServiceProvider->loadRoutes()`

### Service Provider Registration

- Register all repository bindings in `ShopServiceProvider->register()`
- Register service bindings if services exist
- Routes auto-loaded via `loadRoutes()` method

## Files to Create/Modify

### Migrations (13 new migrations)

1. `create_shop_modifiers_table.php`
2. `create_shop_item_modifier_pivot_table.php`
3. `create_shop_discounts_table.php`
4. `create_shop_orders_table.php`
5. `create_shop_order_items_table.php`
6. `create_shop_transactions_table.php`
7. `create_shop_invoices_table.php`
8. `create_shop_loyalty_programs_table.php`
9. `create_shop_marketing_campaigns_table.php`
10. `create_shop_roles_table.php`
11. `create_shop_staff_table.php`
12. `create_shop_timecards_table.php`
13. `create_shop_payrolls_table.php`

### Models (13 new models)

All in `packages/hafez/shop/src/Models/`

### Enums (15 new enums)

All in `packages/hafez/shop/src/Enums/`

### Repositories (13 interfaces + 13 implementations)

In `packages/hafez/shop/src/Repositories/`

### Services (8 interfaces + 8 implementations - for complex entities)

In `packages/hafez/shop/src/Services/`

### Controllers (13 new controllers)

In `packages/hafez/shop/src/Http/Controllers/Admin/V1/`

### Form Requests (26 new requests - Store + Update for each)

In `packages/hafez/shop/src/Http/Requests/`

### Resources (13 new resources)

In `packages/hafez/shop/src/Http/Resources/`

### Routes

Update `packages/hafez/shop/routes/api.php` with all new routes

### Service Provider

Update `packages/hafez/shop/src/Providers/ShopServiceProvider.php` with all bindings

## Relationships Summary

- `Product` hasMany `ProductVariant` (already exists)
- `Product` belongsToMany `Modifier` via `ItemModifier` pivot
- `Order` belongsTo `Customer`
- `Order` belongsTo `Staff` (who processed the order)
- `Order` hasMany `OrderItem`
- `Order` hasMany `Transaction`
- `Order` hasOne `Invoice`
- `OrderItem` belongsTo `Product`
- `OrderItem` belongsTo `ProductVariant`
- `Customer` hasOne `LoyaltyProgram`
- `Customer` receives many `MarketingCampaign` (via target_audience JSONB)
- `Staff` belongsTo `Role`
- `Staff` hasMany `Timecard`
- `Staff` hasMany `Payroll`

## Notes

- Single-tenant application (no RLS needed for this package)
- All monetary values use `decimal(15, 2)` for precision
- JSONB fields for flexible data (permissions, addresses, gateway responses)
- Proper indexing for performance
- Soft deletes for audit trail
- UUIDs for all primary keys
- Persian translations in enums via `title_fa`
- Standard API response format using `ApiResponseClass`
- OpenAPI documentation for all endpoints