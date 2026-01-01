# Emamie Trader Package

A comprehensive Laravel 12 package for trading functionality with OpenAPI support, Enums, Repository pattern, and PostgreSQL compatibility.

## Features

- ✅ Laravel 12 compatible
- ✅ PostgreSQL optimized
- ✅ OpenAPI/Swagger documentation
- ✅ Repository pattern implementation
- ✅ Service layer architecture
- ✅ Enum support with Persian translations
- ✅ UUID primary keys
- ✅ Soft deletes
- ✅ API Resources
- ✅ Form Request validation
- ✅ Policies for authorization
- ✅ Traits for reusable functionality
- ✅ Helper functions
- ✅ Comprehensive error handling

## Installation

### Step 1: Install via Composer

```bash
composer require emamie/trader
```

### Step 2: Publish Configuration

```bash
php artisan vendor:publish --tag=trader-config
```

### Step 3: Publish Migrations

```bash
php artisan vendor:publish --tag=trader-migrations
```

### Step 4: Run Migrations

```bash
php artisan migrate
```

## Configuration

After publishing the configuration file, you can customize the package settings in `config/trader.php`:

```php
return [
    'database' => [
        'connection' => env('TRADER_DB_CONNECTION', 'pgsql'),
        'prefix' => env('TRADER_DB_PREFIX', 'trader_'),
    ],
    'api' => [
        'version' => 'v1',
        'prefix' => 'api/trader',
    ],
    'pagination' => [
        'per_page' => env('TRADER_PER_PAGE', 15),
    ],
];
```

## Environment Variables

Add these to your `.env` file:

```env
TRADER_DB_CONNECTION=pgsql
TRADER_DB_PREFIX=trader_
TRADER_PER_PAGE=15

# MessageWay SMS Service
MESSAGEWAY_BASE_URL=https://api.msgway.com
MESSAGEWAY_API_KEY=your_api_key_here
MESSAGEWAY_ACCEPT_LANGUAGE=fa
MESSAGEWAY_TIMEOUT=30
MESSAGEWAY_DEFAULT_PROVIDER=1
MESSAGEWAY_DEFAULT_COUNTRY_CODE=98
```

## Usage

### Using the Trait

Add the `HasTrade` trait to your User model:

```php
use Emamie\Trader\Traits\HasTrade;

class User extends Authenticatable
{
    use HasTrade;
    
    // Now you can use:
    // $user->trades()
    // $user->activeTrades()
    // $user->completedTrades()
}
```

### Using the Service

```php
use Emamie\Trader\Services\Contracts\TraderServiceInterface;

class YourController extends Controller
{
    public function __construct(
        private readonly TraderServiceInterface $traderService
    ) {
    }

    public function index(Request $request)
    {
        $trades = $this->traderService->getAllTrades($request);
        return response()->json($trades);
    }
}
```

### Using the Repository

```php
use Emamie\Trader\Repositories\Contracts\TraderRepositoryInterface;

class YourService
{
    public function __construct(
        private readonly TraderRepositoryInterface $traderRepository
    ) {
    }

    public function getTrade(string $id)
    {
        return $this->traderRepository->getOrFailTradeById($id);
    }
}
```

### Using the SMS Service (MessageWay)

The package includes a MessageWay SMS service for sending SMS messages and OTP verification.

#### Configuration

Add these environment variables to your `.env` file:

```env
MESSAGEWAY_BASE_URL=https://api.msgway.com
MESSAGEWAY_API_KEY=your_api_key_here
MESSAGEWAY_ACCEPT_LANGUAGE=fa
MESSAGEWAY_TIMEOUT=30
MESSAGEWAY_DEFAULT_PROVIDER=1
MESSAGEWAY_DEFAULT_COUNTRY_CODE=98
```

Get your `apiKey` from [msgway.com](https://msgway.com/dashboard/projects).

#### Usage Examples

```php
use Emamie\Trader\Services\Contracts\MessageWaySmsServiceInterface;

class YourController extends Controller
{
    public function __construct(
        private readonly MessageWaySmsServiceInterface $smsService
    ) {
    }

    // Send SMS with template
    public function sendSms()
    {
        $result = $this->smsService->send(
            mobile: '09123456789',
            message: '12345', // Template ID
            options: [
                'params' => ['John', '1234'], // Template parameters
                'provider' => 1, // Optional: 1=3000x, 2=2000x, 3=9000x
            ]
        );

        // $result['status'] => 'success'
        // $result['referenceID'] => 'ref_123456'
    }

    // Send OTP
    public function sendOtp()
    {
        $result = $this->smsService->sendOtp(
            mobile: '09123456789',
            templateID: 12345,
            options: [
                'code' => '1234', // Optional: custom OTP code
                'expireTime' => 120, // Optional: expiration in seconds
                'length' => 4, // Optional: OTP length
                'params' => ['John'], // Optional: template parameters
            ]
        );

        // Store $result['referenceID'] for verification
    }

    // Verify OTP
    public function verifyOtp()
    {
        $result = $this->smsService->verifyOtp(
            mobile: '09123456789',
            otp: '1234',
            countryCode: 98 // Optional
        );

        // $result['status'] => 'success' or 'error'
    }

    // Get message status
    public function getStatus()
    {
        $result = $this->smsService->getStatus(
            otpReferenceID: 'ref_123456'
        );

        // $result['OTPStatus'] => status string
        // $result['OTPVerified'] => true/false
    }

    // Send bulk SMS
    public function sendBulk()
    {
        $success = $this->smsService->sendBulk(
            mobiles: ['09123456789', '09187654321'],
            message: '12345', // Template ID
            options: [
                'params' => ['John'],
            ]
        );
    }
}
```

#### Available Methods

- `send(string $mobile, string $message = '', array $options = [])` - Send SMS message
- `sendBulk(array $mobiles, string $message = '', array $options = [])` - Send bulk SMS
- `sendOtp(string $mobile, int $templateID, array $options = [])` - Send OTP via SMS
- `verifyOtp(string $mobile, string $otp, ?int $countryCode = null)` - Verify OTP
- `getStatus(string $otpReferenceID)` - Get message/OTP status

#### Options

- `method` - Message method: `sms`, `ivr`, `messenger`, `smart` (default: `sms`)
- `templateID` - Template ID from msgway.com dashboard
- `provider` - Provider ID: `1` (3000x), `2` (2000x), `3` (9000x) (default: `1`)
- `code` - Custom OTP code (optional)
- `countryCode` - Country code (optional)
- `expireTime` - OTP expiration time in seconds (optional)
- `length` - OTP length (optional)
- `params` - Array of template parameters (max 10, max 40 chars each)

### Using Enums

```php
use Emamie\Trader\Enums\TradeStatusEnum;
use Emamie\Trader\Enums\TradeTypeEnum;

// Get enum value
$status = TradeStatusEnum::Active(); // Returns enum instance
$status->value; // Returns 2
$status->key; // Returns 'Active'
$status->title_fa; // Returns 'فعال'

// Use in queries
Trade::where('status', TradeStatusEnum::Active())->get();
```

### Helper Functions

```php
// Format amount
trader_format_amount(1000.50, 'USD'); // Returns "1,000.50 USD"

// Calculate total
trader_calculate_total(0.5, 50000, 10); // Returns 25010.0
```

## API Endpoints

The package provides RESTful API endpoints:

- `GET /api/trader/v1/app/v1/trades` - List all trades
- `GET /api/trader/v1/app/v1/trades/{id}` - Get a specific trade
- `POST /api/trader/v1/app/v1/trades` - Create a new trade
- `PUT /api/trader/v1/app/v1/trades/{id}` - Update a trade
- `DELETE /api/trader/v1/app/v1/trades/{id}` - Delete a trade

## OpenAPI Documentation

The package includes OpenAPI/Swagger annotations. To generate documentation:

1. Install Swagger UI or use a tool like `darkaonline/l5-swagger`
2. Configure your OpenAPI generator
3. The package includes comprehensive OpenAPI schemas and responses

## Database Schema

### trader_trades Table

| Column | Type | Description |
|--------|------|-------------|
| id | uuid | Primary key |
| user_id | uuid | Foreign key to users table |
| symbol | string(50) | Trading symbol (e.g., BTC/USD) |
| type | smallint | 1=Buy, 2=Sell |
| status | smallint | 1=Pending, 2=Active, 3=Completed, 4=Cancelled, 5=Failed |
| quantity | decimal(20,8) | Trade quantity |
| price | decimal(20,8) | Trade price |
| total_amount | decimal(20,8) | Calculated total amount |
| fee | decimal(20,8) | Trading fee |
| notes | text | Optional notes |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Update timestamp |
| deleted_at | timestamp | Soft delete timestamp |

## Package Structure

```
emamie/trader/
├── src/
│   ├── Classes/
│   │   └── ApiResponseClass.php
│   ├── Enums/
│   │   ├── TradeStatusEnum.php
│   │   └── TradeTypeEnum.php
│   ├── Exceptions/
│   │   └── TradeException.php
│   ├── Helpers/
│   │   └── helpers.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   └── App/V1/
│   │   │       └── TradeController.php
│   │   ├── Resources/
│   │   │   └── TradeResource.php
│   │   └── Middleware/
│   ├── Models/
│   │   └── Trade.php
│   ├── OpenApi/
│   │   └── OpenApiSpec.php
│   ├── Policies/
│   │   └── TradePolicy.php
│   ├── Providers/
│   │   └── TraderServiceProvider.php
│   ├── Repositories/
│   │   ├── Contracts/
│   │   │   └── TraderRepositoryInterface.php
│   │   └── TraderRepository.php
│   ├── Services/
│   │   ├── Contracts/
│   │   │   └── TraderServiceInterface.php
│   │   └── TraderService.php
│   └── Traits/
│       └── HasTrade.php
├── config/
│   └── trader.php
├── database/
│   └── migrations/
│       └── 2024_01_01_000001_create_trader_trades_table.php
├── routes/
│   ├── api.php
│   └── web.php
├── tests/
│   ├── Feature/
│   └── Unit/
├── composer.json
└── README.md
```

## Testing

Run the test suite:

```bash
composer test
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This package is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues and feature requests, please use the [GitHub issue tracker](https://github.com/emamie/trader/issues).

## Changelog

### 1.0.0
- Initial release
- Laravel 12 support
- PostgreSQL compatibility
- OpenAPI documentation
- Repository and Service patterns
- Enum support with Persian translations

