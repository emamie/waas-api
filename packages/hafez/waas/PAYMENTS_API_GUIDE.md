# راهنمای API پرداخت‌ها (Payments API)

## مقدمه

API پرداخت‌ها (Payments) در پکیج WAAS برای مدیریت پرداخت‌های مربوط به اشتراک‌ها (Subscriptions) استفاده می‌شود. این API از روش‌های مختلف پرداخت شامل پرداخت نقدی، کارت به کارت و درگاه‌های پرداخت آنلاین پشتیبانی می‌کند.

## ساختار API

### روت‌های اصلی

```
GET    /api/waas/admin/v1/payments              # لیست همه پرداخت‌ها
POST   /api/waas/admin/v1/payments              # ایجاد پرداخت جدید
GET    /api/waas/admin/v1/payments/{id}        # جزئیات یک پرداخت
PUT    /api/waas/admin/v1/payments/{id}        # به‌روزرسانی پرداخت
DELETE /api/waas/admin/v1/payments/{id}        # حذف پرداخت
GET    /api/waas/admin/v1/payment-methods      # لیست روش‌های پرداخت
```

## روش‌های پرداخت (Payment Methods)

سیستم از روش‌های پرداخت زیر پشتیبانی می‌کند:

| کد | نام | توضیحات |
|----|-----|---------|
| 1 | نقدی | پرداخت نقدی |
| 2 | کارت به کارت | انتقال کارت به کارت |
| 3 | زرین‌پال | درگاه پرداخت زرین‌پال |
| 4 | سامان | درگاه پرداخت سامان |
| 5 | ملت | درگاه پرداخت ملت |
| 6 | پارسیان | درگاه پرداخت پارسیان |
| 7 | پی‌آی‌آر | درگاه پرداخت پی‌آی‌آر |
| 8 | آی‌دی پی | درگاه پرداخت آی‌دی پی |
| 9 | نکست پی | درگاه پرداخت نکست پی |

### دریافت لیست روش‌های پرداخت

برای دریافت لیست روش‌های پرداخت از endpoint زیر استفاده کنید:

```javascript
GET /api/waas/admin/v1/payment-methods
```

**مثال استفاده:**
```javascript
const getPaymentMethods = async () => {
  const response = await fetch(
    `/api/waas/admin/v1/payment-methods`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    }
  );
  return response.json();
};

// Response:
// {
//   "status": "success",
//   "code": 200,
//   "message": "",
//   "data": [
//     { "value": 1, "title_fa": "نقدی" },
//     { "value": 2, "title_fa": "کارت به کارت" },
//     { "value": 3, "title_fa": "زرین‌پال" },
//     { "value": 4, "title_fa": "سامان" },
//     { "value": 5, "title_fa": "ملت" },
//     { "value": 6, "title_fa": "پارسیان" },
//     { "value": 7, "title_fa": "پی‌آی‌آر" },
//     { "value": 8, "title_fa": "آی‌دی پی" },
//     { "value": 9, "title_fa": "نکست پی" }
//   ]
// }
```

این endpoint برای پر کردن dropdown/select در فرم‌های ایجاد و ویرایش پرداخت استفاده می‌شود.

## وضعیت‌های پرداخت (Payment Status)

| کد | نام | توضیحات |
|----|-----|---------|
| 1 | در انتظار پرداخت | پرداخت هنوز انجام نشده |
| 2 | پرداخت شده | پرداخت با موفقیت انجام شده |
| 3 | ناموفق | پرداخت ناموفق بوده |
| 4 | بازگشت وجه | وجه بازگشت داده شده |

## فیلترها و جستجو

### فیلترهای موجود

- `subscription_id` - فیلتر بر اساس شناسه اشتراک (UUID)
- `customer_id` - فیلتر بر اساس شناسه مشتری (UUID)
- `payment_method` - فیلتر بر اساس روش پرداخت (1-9)
- `status` - فیلتر بر اساس وضعیت پرداخت (1-4)
- `transaction_ref` - جستجو در شماره تراکنش
- `min_amount` - حداقل مبلغ پرداخت
- `max_amount` - حداکثر مبلغ پرداخت
- `paid_from` - تاریخ پرداخت از (ISO 8601)
- `paid_to` - تاریخ پرداخت تا (ISO 8601)
- `search` - جستجو در شماره تراکنش و توضیحات

### مرتب‌سازی

- `sort_by` - فیلد مرتب‌سازی (پیش‌فرض: `created_at`)
- `sort_order` - ترتیب مرتب‌سازی (`asc` یا `desc`، پیش‌فرض: `desc`)

### Pagination

- `page` - شماره صفحه (پیش‌فرض: 1)
- `per_page` - تعداد آیتم در هر صفحه (پیش‌فرض: 15)

## مثال‌های استفاده

### 1. دریافت لیست پرداخت‌ها

```javascript
// دریافت همه پرداخت‌ها
GET /api/waas/admin/v1/payments

// دریافت پرداخت‌های یک اشتراک خاص
GET /api/waas/admin/v1/payments?subscription_id={uuid}

// دریافت پرداخت‌های یک مشتری خاص
GET /api/waas/admin/v1/payments?customer_id={uuid}

// دریافت پرداخت‌های نقدی
GET /api/waas/admin/v1/payments?payment_method=1

// دریافت پرداخت‌های موفق
GET /api/waas/admin/v1/payments?status=2

// جستجو در شماره تراکنش
GET /api/waas/admin/v1/payments?search=123456

// فیلتر بر اساس بازه مبلغ
GET /api/waas/admin/v1/payments?min_amount=100000&max_amount=500000

// فیلتر بر اساس بازه تاریخ پرداخت
GET /api/waas/admin/v1/payments?paid_from=2024-01-01T00:00:00Z&paid_to=2024-12-31T23:59:59Z
```

**پاسخ نمونه:**
```json
{
  "status": "success",
  "code": 200,
  "message": "",
  "data": {
    "payments": [
      {
        "id": "f47ac10b-58cc-4372-a567-0e02b2c3d479",
        "subscription_id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
        "subscription": {
          "id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
          "title": "اشتراک ماهانه",
          "amount": 100000.00
        },
        "customer_id": "b2c3d4e5-f6a7-8901-bcde-f12345678901",
        "customer": {
          "id": "b2c3d4e5-f6a7-8901-bcde-f12345678901",
          "display_name": "علی احمدی"
        },
        "payment_method": 1,
        "payment_method_title": "نقدی",
        "amount": 100000.00,
        "status": 2,
        "status_title": "پرداخت شده",
        "transaction_ref": "CASH-ABC12345",
        "gateway_response": null,
        "paid_at": "2024-01-15T10:30:00.000000Z",
        "description": "پرداخت اشتراک: اشتراک ماهانه",
        "payment_data": {
          "receipt_number": 1234,
          "payer_name": "علی احمدی",
          "received_by": "ادمین"
        },
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z"
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 15,
      "total": 50,
      "last_page": 4
    }
  }
}
```

### 2. ایجاد پرداخت جدید

#### پرداخت نقدی

```javascript
POST /api/waas/admin/v1/payments
{
  "subscription_id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "payment_method": 1,
  "amount": 100000.00,
  "status": 2,
  "transaction_ref": "CASH-ABC12345",
  "description": "پرداخت نقدی اشتراک",
  "payment_data": {
    "receipt_number": 1234,
    "payer_name": "علی احمدی",
    "received_by": "ادمین"
  },
  "paid_at": "2024-01-15T10:30:00Z"
}
```

#### پرداخت کارت به کارت

```javascript
POST /api/waas/admin/v1/payments
{
  "subscription_id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "payment_method": 2,
  "amount": 100000.00,
  "status": 2,
  "transaction_ref": "C2C-XYZ98765",
  "description": "پرداخت کارت به کارت",
  "payment_data": {
    "source_card": "****1234",
    "destination_card": "****5678",
    "tracking_code": 1234567,
    "bank_name": "بانک ملی"
  },
  "paid_at": "2024-01-15T10:30:00Z"
}
```

#### پرداخت از طریق درگاه (زرین‌پال)

```javascript
POST /api/waas/admin/v1/payments
{
  "subscription_id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "payment_method": 3,
  "amount": 100000.00,
  "status": 2,
  "transaction_ref": "ZAR-1234567890",
  "description": "پرداخت از طریق زرین‌پال",
  "gateway_response": {
    "gateway": "زرین‌پال",
    "ref_id": 1234567890,
    "card_number": "****1234",
    "transaction_id": 123456,
    "status": "success",
    "message": "پرداخت با موفقیت انجام شد"
  },
  "payment_data": {
    "gateway_name": "زرین‌پال",
    "ip": "192.168.1.100"
  },
  "paid_at": "2024-01-15T10:30:00Z"
}
```

#### پرداخت در انتظار (Pending)

```javascript
POST /api/waas/admin/v1/payments
{
  "subscription_id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "payment_method": 3,
  "amount": 100000.00,
  "status": 1,
  "description": "پرداخت در انتظار تایید"
}
```

### 3. دریافت جزئیات یک پرداخت

```javascript
GET /api/waas/admin/v1/payments/{payment_id}
```

**پاسخ نمونه:**
```json
{
  "status": "success",
  "code": 200,
  "message": "",
  "data": {
    "id": "f47ac10b-58cc-4372-a567-0e02b2c3d479",
    "subscription_id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
    "subscription": {
      "id": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
      "title": "اشتراک ماهانه",
      "amount": 100000.00
    },
    "customer_id": "b2c3d4e5-f6a7-8901-bcde-f12345678901",
    "customer": {
      "id": "b2c3d4e5-f6a7-8901-bcde-f12345678901",
      "display_name": "علی احمدی"
    },
    "payment_method": 1,
    "payment_method_title": "نقدی",
    "amount": 100000.00,
    "status": 2,
    "status_title": "پرداخت شده",
    "transaction_ref": "CASH-ABC12345",
    "gateway_response": null,
    "paid_at": "2024-01-15T10:30:00.000000Z",
    "description": "پرداخت اشتراک: اشتراک ماهانه",
    "payment_data": {
      "receipt_number": 1234,
      "payer_name": "علی احمدی",
      "received_by": "ادمین"
    },
    "created_at": "2024-01-15T10:30:00.000000Z",
    "updated_at": "2024-01-15T10:30:00.000000Z"
  }
}
```

### 4. به‌روزرسانی پرداخت

```javascript
PUT /api/waas/admin/v1/payments/{payment_id}
{
  "status": 2,
  "transaction_ref": "CASH-ABC12345",
  "paid_at": "2024-01-15T10:30:00Z",
  "description": "پرداخت تایید شد"
}
```

**نکته مهم:** هنگام تغییر وضعیت پرداخت به "پرداخت شده" (status: 2)، وضعیت پرداخت اشتراک مربوطه نیز به صورت خودکار به "پرداخت شده" تغییر می‌کند.

### 5. حذف پرداخت

```javascript
DELETE /api/waas/admin/v1/payments/{payment_id}
```

**پاسخ نمونه:**
```json
{
  "status": "success",
  "code": 200,
  "message": "",
  "data": {}
}
```

## ساختار داده‌های پرداخت

### فیلدهای اصلی

| فیلد | نوع | الزامی | توضیحات |
|------|-----|--------|---------|
| `subscription_id` | UUID | بله | شناسه اشتراک |
| `customer_id` | UUID | خیر | شناسه مشتری (در صورت عدم ارسال، از اشتراک گرفته می‌شود) |
| `payment_method` | Integer | بله | روش پرداخت (1-9) |
| `amount` | Decimal | بله | مبلغ پرداخت |
| `status` | Integer | خیر | وضعیت پرداخت (پیش‌فرض: 1 - در انتظار پرداخت) |
| `transaction_ref` | String | خیر | شماره تراکنش / کد پیگیری |
| `gateway_response` | Object | خیر | پاسخ درگاه پرداخت (برای پرداخت‌های آنلاین) |
| `paid_at` | DateTime | خیر | تاریخ و زمان پرداخت |
| `description` | String | خیر | توضیحات |
| `payment_data` | Object | خیر | اطلاعات اضافی پرداخت |

### ساختار `payment_data` برای روش‌های مختلف

#### پرداخت نقدی (`payment_method: 1`)

```json
{
  "receipt_number": 1234,
  "payer_name": "علی احمدی",
  "received_by": "ادمین"
}
```

#### پرداخت کارت به کارت (`payment_method: 2`)

```json
{
  "source_card": "****1234",
  "destination_card": "****5678",
  "tracking_code": 1234567,
  "bank_name": "بانک ملی"
}
```

#### پرداخت از طریق درگاه (`payment_method: 3-9`)

```json
{
  "gateway_name": "زرین‌پال",
  "ip": "192.168.1.100"
}
```

### ساختار `gateway_response` برای درگاه‌های پرداخت

```json
{
  "gateway": "زرین‌پال",
  "ref_id": 1234567890,
  "card_number": "****1234",
  "transaction_id": 123456,
  "status": "success",
  "message": "پرداخت با موفقیت انجام شد"
}
```

## روابط (Relationships)

### Subscription → Payments

هر اشتراک می‌تواند چندین پرداخت داشته باشد:

```javascript
// دریافت پرداخت‌های یک اشتراک
GET /api/waas/admin/v1/payments?subscription_id={subscription_id}
```

### Customer → Payments

هر مشتری می‌تواند چندین پرداخت داشته باشد:

```javascript
// دریافت پرداخت‌های یک مشتری
GET /api/waas/admin/v1/payments?customer_id={customer_id}
```

## رفتارهای خودکار

### 1. تنظیم خودکار `customer_id`

در صورت عدم ارسال `customer_id` در هنگام ایجاد پرداخت، سیستم به صورت خودکار `customer_id` را از اشتراک مربوطه می‌گیرد.

### 2. به‌روزرسانی وضعیت اشتراک

هنگام تغییر وضعیت پرداخت به "پرداخت شده" (status: 2)، وضعیت پرداخت اشتراک مربوطه (`subscription.payment_status`) نیز به صورت خودکار به "پرداخت شده" تغییر می‌کند.

### 3. تنظیم خودکار `paid_at`

هنگام تغییر وضعیت پرداخت به "پرداخت شده" و در صورت عدم تعیین `paid_at`، سیستم به صورت خودکار `paid_at` را به زمان فعلی تنظیم می‌کند.

## خطاهای رایج

### خطای اعتبارسنجی

```json
{
  "status": "error",
  "code": 422,
  "message": "خطایی رخ داده است",
  "errors": [
    "اشتراک الزامی است.",
    "روش پرداخت الزامی است.",
    "مبلغ پرداخت الزامی است."
  ]
}
```

### خطای عدم یافتن

```json
{
  "status": "error",
  "code": 404,
  "message": "پرداخت مورد نظر یافت نشد.",
  "errors": []
}
```

## نکات مهم

1. **یک اشتراک می‌تواند چندین پرداخت داشته باشد** - برای مواردی مانند پرداخت جزئی یا بازگشت وجه
2. **پرداخت‌های نقدی و کارت به کارت** نیاز به ثبت دستی دارند و از طریق `payment_data` اطلاعات اضافی ذخیره می‌شود
3. **پرداخت‌های آنلاین** از طریق درگاه‌های پرداخت انجام می‌شوند و پاسخ درگاه در `gateway_response` ذخیره می‌شود
4. **قابلیت افزودن روش‌های پرداخت جدید** - می‌توانید با افزودن به `PaymentMethodEnum` روش‌های جدید اضافه کنید
5. **ذخیره‌سازی انعطاف‌پذیر** - فیلدهای `gateway_response` و `payment_data` از نوع JSONB هستند و می‌توانند هر نوع داده‌ای را ذخیره کنند

## مثال‌های کامل Frontend

### دریافت لیست پرداخت‌ها با فیلتر

```javascript
const getPayments = async (filters = {}) => {
  const params = new URLSearchParams(filters);
  const response = await fetch(
    `/api/waas/admin/v1/payments?${params}`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    }
  );
  return response.json();
};

// استفاده
const payments = await getPayments({
  subscription_id: 'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
  status: 2,
  payment_method: 1
});
```

### ایجاد پرداخت نقدی

```javascript
const createCashPayment = async (subscriptionId, amount, receiptData) => {
  const response = await fetch(
    '/api/waas/admin/v1/payments',
    {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        subscription_id: subscriptionId,
        payment_method: 1, // نقدی
        amount: amount,
        status: 2, // پرداخت شده
        transaction_ref: `CASH-${Date.now()}`,
        description: 'پرداخت نقدی',
        payment_data: {
          receipt_number: receiptData.receiptNumber,
          payer_name: receiptData.payerName,
          received_by: receiptData.receivedBy
        },
        paid_at: new Date().toISOString()
      })
    }
  );
  return response.json();
};
```

### به‌روزرسانی وضعیت پرداخت

```javascript
const updatePaymentStatus = async (paymentId, status, transactionRef) => {
  const response = await fetch(
    `/api/waas/admin/v1/payments/${paymentId}`,
    {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        status: status,
        transaction_ref: transactionRef,
        paid_at: status === 2 ? new Date().toISOString() : null
      })
    }
  );
  return response.json();
};
```
