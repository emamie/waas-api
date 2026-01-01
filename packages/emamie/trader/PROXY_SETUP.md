# OtoTrader API Proxy Setup

This package includes an intermediary/proxy service that forwards requests from your Laravel application to the external OtoTrader API at `https://api.ototrader.ir/`.

## Architecture

```
Frontend → Laravel API (emamie/trader) → External API (https://api.ototrader.ir/)
```

Instead of the frontend directly calling the external API, all requests go through your Laravel application, which provides:

- Centralized authentication handling via `ExtractBearerToken` middleware
- Automatic Bearer token extraction and forwarding
- Request/response logging
- Error handling and transformation
- Rate limiting (if needed)
- Caching (if needed)
- Request validation

## Configuration

Add these environment variables to your `.env` file:

```env
OTOTRADER_API_URL=https://api.ototrader.ir
OTOTRADER_API_TIMEOUT=30
```

## Routes

All proxy routes are prefixed with `/api/proxy/`:

### Account Endpoints
- `POST /api/proxy/Account/Login`
- `POST /api/proxy/Account/LoginTwoFactor`
- `POST /api/proxy/Account/Register`
- `GET /api/proxy/Account/GetProfile`
- `POST /api/proxy/Account/EditProfile`
- `POST /api/proxy/Account/ChangePassword`
- `POST /api/proxy/Account/ForgotPassword`
- `POST /api/proxy/Account/ResetPassword`
- `GET /api/proxy/Account/GetUserRoles`

### Bot Endpoints
- `GET /api/proxy/Bot/SmartBotReport`
- `GET /api/proxy/Bot/DashboardInfo`
- `GET /api/proxy/Bot/WalletBalance`
- `GET /api/proxy/Bot/AgentUsersInfo`
- `GET /api/proxy/Bot/SmartBotTransaction`
- `POST /api/proxy/Bot/InsertBot`
- `POST /api/proxy/Bot/InsertSmartTrade`
- `POST /api/proxy/Bot/InsertScalper`
- `POST /api/proxy/Bot/InsertSmartGrid`
- `GET /api/proxy/Bot/SmartGridDetail`
- `POST /api/proxy/Bot/Simulate`
- `GET /api/proxy/Bot/UserTotalPNL`
- `GET /api/proxy/Bot/UserDailyTotalPNL`
- `GET /api/proxy/Bot/SmartBotList`
- `GET /api/proxy/Bot/BotDailyPNL`
- `GET /api/proxy/Bot/BotTransactionList`
- `GET /api/proxy/Bot/BotSuspendedList`
- `GET /api/proxy/Bot/BotOutOfRangeList`
- `POST /api/proxy/Bot/BotTransactionReport`
- `GET /api/proxy/Bot/BestBotList`
- `POST /api/proxy/Bot/GetBasketItems`
- `POST /api/proxy/Bot/SetBasketBots`
- `POST /api/proxy/Bot/GetBasketList`
- `POST /api/proxy/Bot/GetBasketBotList`

### ApiInfo Endpoints
- `POST /api/proxy/ApiInfo/Insert`
- `POST /api/proxy/ApiInfo/Update`
- `GET /api/proxy/ApiInfo/Get`
- `GET /api/proxy/ApiInfo/GetWallet`

### ETF Endpoints
- `GET /api/proxy/ETF/List`
- `POST /api/proxy/ETF/ETFInfo`
- `POST /api/proxy/ETF/ETFInfoUpdate`
- `GET /api/proxy/ETF/ETFAsset`
- `POST /api/proxy/ETF/InvestorTransaction`
- `POST /api/proxy/ETF/GetHistory`
- `POST /api/proxy/ETF/DoSettlement`
- `POST /api/proxy/ETF/GetSettlementList`
- `POST /api/proxy/ETF/SetPayment`
- `POST /api/proxy/ETF/GetPaymentList`
- `POST /api/proxy/ETF/CreateBill`
- `GET /api/proxy/ETF/GetBill`
- `GET /api/proxy/ETF/BillList`

### Market Endpoints
- `GET /api/proxy/Market/MarketList`

## Authentication

The proxy uses the `ExtractBearerToken` middleware to automatically extract the Bearer token from the `Authorization` header and make it available to all proxy controllers via `$request->attributes->get('bearer_token')`. The token is then automatically forwarded to the external API.

For endpoints that don't require authentication (like Login, Register), the token is optional and will be `null` if not provided.

## Usage Example

### Frontend Request (Before)
```javascript
// Direct call to external API
fetch('https://api.ototrader.ir/api/Account/Login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    userName: 'user@example.com',
    password: 'password123'
  })
})
```

### Frontend Request (After)
```javascript
// Call through Laravel proxy
fetch('/api/proxy/Account/Login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    userName: 'user@example.com',
    password: 'password123'
  })
})
```

### Authenticated Request
```javascript
// With Bearer token
fetch('/api/proxy/Bot/DashboardInfo', {
  method: 'GET',
  headers: {
    'Authorization': 'Bearer your-token-here',
    'Content-Type': 'application/json',
  }
})
```

## Logging

All requests and responses are logged automatically. Check your Laravel logs for:
- Request details (method, URL, query params, data)
- Response status and body
- Errors and exceptions

## Error Handling

The proxy handles errors gracefully:
- Network errors are caught and returned as 500 responses
- External API errors are forwarded with their original status codes
- All errors are logged for debugging

## Customization

You can extend the proxy functionality by:

1. **Adding Middleware**: Add custom middleware in `routes/proxy.php`
2. **Request Transformation**: Modify controllers to transform requests before forwarding
3. **Response Transformation**: Modify controllers to transform responses before returning
4. **Caching**: Add caching layer in the service or controllers
5. **Rate Limiting**: Add rate limiting middleware

## Testing

Test the proxy endpoints using:

```bash
# Login
curl -X POST http://your-app.test/api/proxy/Account/Login \
  -H "Content-Type: application/json" \
  -d '{"userName":"test@example.com","password":"password"}'

# Get Profile (with token)
curl -X GET http://your-app.test/api/proxy/Account/GetProfile \
  -H "Authorization: Bearer your-token-here"
```

