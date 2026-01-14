# راهنمای API حساب‌های مشتری (Customer Accounts API)

## ساختار API

حساب‌های مشتری (Customer Accounts) در پکیج WAAS به **دو روش** قابل دسترسی هستند:

### 1. روت‌های مستقل (Independent Routes)
برای مدیریت حساب‌ها به صورت مستقل از مشتری:

```
GET    /api/waas/admin/v1/customer-accounts           # لیست همه حساب‌ها
POST   /api/waas/admin/v1/customer-accounts           # ایجاد حساب جدید
GET    /api/waas/admin/v1/customer-accounts/{id}     # جزئیات یک حساب
PUT    /api/waas/admin/v1/customer-accounts/{id}     # به‌روزرسانی حساب
DELETE /api/waas/admin/v1/customer-accounts/{id}      # حذف حساب
GET    /api/waas/admin/v1/account-types               # لیست انواع حساب
```

**فیلترها برای روت مستقل:**
- `customer_id` - فیلتر بر اساس شناسه مشتری
- `search` - جستجو در شماره حساب، نام بانک، شبا، شماره کارت
- `account_type` - فیلتر بر اساس نوع حساب
- `bank_name` - فیلتر بر اساس نام بانک
- `is_default` - فیلتر حساب پیش‌فرض

**مثال استفاده:**
```javascript
// لیست همه حساب‌های یک مشتری خاص
GET /api/waas/admin/v1/customer-accounts?customer_id={uuid}

// ایجاد حساب جدید (مستقل)
POST /api/waas/admin/v1/customer-accounts
{
  "customer_id": "uuid",
  "account_number": "1234567890",
  "account_type": "current",
  "bank_name": "بانک ملی",
  ...
}
```

### 2. روت‌های Nested (تودرتو)
برای مدیریت حساب‌ها در بستر یک مشتری خاص (رویکرد RESTful):

```
GET    /api/waas/admin/v1/customers/{customer_id}/accounts      # لیست حساب‌های یک مشتری
POST   /api/waas/admin/v1/customers/{customer_id}/accounts      # ایجاد حساب برای مشتری
GET    /api/waas/admin/v1/customers/{customer_id}/accounts/{id} # جزئیات حساب
PUT    /api/waas/admin/v1/customers/{customer_id}/accounts/{id} # به‌روزرسانی حساب
DELETE /api/waas/admin/v1/customers/{customer_id}/accounts/{id} # حذف حساب
```

**مثال استفاده:**
```javascript
// لیست حساب‌های یک مشتری
GET /api/waas/admin/v1/customers/{customer_id}/accounts

// ایجاد حساب جدید برای مشتری (customer_id از URL گرفته می‌شود)
POST /api/waas/admin/v1/customers/{customer_id}/accounts
{
  "account_number": "1234567890",
  "account_type": "current",
  "bank_name": "بانک ملی",
  // نیازی به ارسال customer_id نیست
  ...
}
```

## توصیه برای Frontend

### سناریو 1: صفحه مدیریت مشتری (Customer Detail Page)
**استفاده از روت‌های Nested** - مناسب‌تر و RESTful‌تر:

```javascript
// دریافت لیست حساب‌های یک مشتری
const getCustomerAccounts = async (customerId) => {
  const response = await fetch(
    `/api/waas/admin/v1/customers/${customerId}/accounts`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    }
  );
  return response.json();
};

// ایجاد حساب جدید برای مشتری
const createAccount = async (customerId, accountData) => {
  const response = await fetch(
    `/api/waas/admin/v1/customers/${customerId}/accounts`,
    {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        account_number: accountData.account_number,
        account_type: accountData.account_type,
        bank_name: accountData.bank_name,
        // customer_id خودکار از URL گرفته می‌شود
      })
    }
  );
  return response.json();
};
```

### سناریو 2: صفحه مدیریت همه حساب‌ها (Accounts Management Page)
**استفاده از روت‌های مستقل** - مناسب‌تر:

```javascript
// دریافت همه حساب‌ها با فیلتر
const getAllAccounts = async (filters = {}) => {
  const params = new URLSearchParams(filters);
  const response = await fetch(
    `/api/waas/admin/v1/customer-accounts?${params}`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    }
  );
  return response.json();
};

// فیلتر بر اساس مشتری خاص
const getAccountsByCustomer = async (customerId) => {
  return getAllAccounts({ customer_id: customerId });
};
```

### سناریو 3: دریافت اطلاعات مشتری با حساب‌ها
**استفاده از Customer API** - حساب‌ها به صورت embedded می‌آیند:

```javascript
// دریافت اطلاعات مشتری (حساب‌ها به صورت خودکار شامل می‌شوند)
const getCustomer = async (customerId) => {
  const response = await fetch(
    `/api/waas/admin/v1/customers/${customerId}`,
    {
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      }
    }
  );
  const data = await response.json();
  // data.data.accounts شامل لیست حساب‌ها است
  return data;
};
```

## ساختار Response

### Response موفق:
```json
{
  "status": "success",
  "code": 200,
  "message": "",
  "data": {
    "accounts": [
      {
        "id": "uuid",
        "customer_id": "uuid",
        "account_number": "1234567890",
        "account_type": "current",
        "bank_name": "بانک ملی",
        "iban": "IR123456789012345678901234",
        "card_number": "6037991234567890",
        "is_default": true,
        "description": "حساب اصلی",
        "created_at": "2024-01-01T00:00:00.000000Z",
        "updated_at": "2024-01-01T00:00:00.000000Z"
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 10,
      "total": 1,
      "last_page": 1
    }
  }
}
```

### Response خطا:
```json
{
  "status": "error",
  "code": 422,
  "message": "خطا در اعتبارسنجی داده‌ها",
  "errors": [
    "شماره حساب الزامی است.",
    "این شماره حساب قبلاً استفاده شده است."
  ]
}
```

## انواع حساب (Account Types)

برای دریافت لیست انواع حساب:

```javascript
const getAccountTypes = async () => {
  const response = await fetch(
    `/api/waas/admin/v1/account-types`,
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
//   "data": [
//     { "value": "current", "title_fa": "جاری" },
//     { "value": "savings", "title_fa": "پس‌انداز" },
//     { "value": "qard_al_hasan", "title_fa": "قرض‌الحسنه" }
//   ]
// }
```

## بهترین روش‌ها (Best Practices)

1. **استفاده از روت‌های Nested در صفحات Customer Detail:**
   - کد تمیزتر و قابل فهم‌تر
   - customer_id خودکار از URL گرفته می‌شود
   - خطای کمتر در ارسال داده

2. **استفاده از روت‌های مستقل در صفحات مدیریت کلی:**
   - امکان فیلتر و جستجوی پیشرفته
   - مناسب برای داشبوردهای مدیریتی

3. **استفاده از Customer API برای نمایش سریع:**
   - حساب‌ها به صورت embedded در response مشتری می‌آیند
   - مناسب برای نمایش اولیه بدون نیاز به درخواست جداگانه

4. **مدیریت حساب پیش‌فرض:**
   - هنگام ایجاد یا به‌روزرسانی حساب با `is_default: true`
   - سایر حساب‌های همان مشتری به صورت خودکار `is_default: false` می‌شوند

## مثال کامل React Component

```jsx
import { useState, useEffect } from 'react';

const CustomerAccounts = ({ customerId }) => {
  const [accounts, setAccounts] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchAccounts();
  }, [customerId]);

  const fetchAccounts = async () => {
    try {
      const response = await fetch(
        `/api/waas/admin/v1/customers/${customerId}/accounts`,
        {
          headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json'
          }
        }
      );
      const data = await response.json();
      if (data.status === 'success') {
        setAccounts(data.data.accounts);
      }
    } catch (error) {
      console.error('Error fetching accounts:', error);
    } finally {
      setLoading(false);
    }
  };

  const handleCreateAccount = async (accountData) => {
    try {
      const response = await fetch(
        `/api/waas/admin/v1/customers/${customerId}/accounts`,
        {
          method: 'POST',
          headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json'
          },
          body: JSON.stringify(accountData)
        }
      );
      const data = await response.json();
      if (data.status === 'success') {
        fetchAccounts(); // Refresh list
      }
    } catch (error) {
      console.error('Error creating account:', error);
    }
  };

  if (loading) return <div>Loading...</div>;

  return (
    <div>
      <h2>حساب‌های مشتری</h2>
      {accounts.map(account => (
        <div key={account.id}>
          <p>شماره حساب: {account.account_number}</p>
          <p>نام بانک: {account.bank_name}</p>
          {account.is_default && <span>پیش‌فرض</span>}
        </div>
      ))}
    </div>
  );
};

export default CustomerAccounts;
```
