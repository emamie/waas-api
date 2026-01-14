<?php

namespace Hafez\Waas\Database\Seeders;

use Illuminate\Database\Seeder;
use Hafez\Waas\Models\Payment;
use Hafez\Waas\Models\Subscription;
use Hafez\Waas\Models\Customer;
use Hafez\Waas\Enums\PaymentMethodEnum;
use Hafez\Waas\Enums\PaymentStatusEnum;
use Carbon\Carbon;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $count = Payment::count();
        echo "Payments: {$count}\n";

        if ($count === 0) {
            $this->createPayments();
            $this->createAdditionalTestPayments();
            echo "Payment seeder completed successfully.\n";
        } else {
            // Add more test payments even if some exist
            $this->createAdditionalTestPayments();
            echo "Added additional test payments.\n";
        }
    }

    /**
     * Create sample payments
     */
    private function createPayments(): void
    {
        // Get subscriptions
        $subscriptions = Subscription::with('customer')->get();
        
        if ($subscriptions->isEmpty()) {
            echo "No subscriptions found. Please run SubscriptionSeeder first.\n";
            return;
        }

        $payments = [];

        foreach ($subscriptions as $subscription) {
            // Create payment based on subscription payment_status
            if ($subscription->payment_status === PaymentStatusEnum::Paid) {
                // Create paid payment with different methods
                $paymentMethods = [
                    PaymentMethodEnum::Cash,
                    PaymentMethodEnum::CardToCard,
                    PaymentMethodEnum::Zarinpal,
                    PaymentMethodEnum::Saman,
                    PaymentMethodEnum::Mellat,
                ];

                $paymentMethod = $paymentMethods[array_rand($paymentMethods)];

                $paymentData = [
                    'subscription_id' => $subscription->id,
                    'customer_id' => $subscription->customer_id,
                    'payment_method' => $paymentMethod,
                    'amount' => $subscription->amount ?? 100000.00,
                    'status' => PaymentStatusEnum::Paid,
                    'paid_at' => Carbon::parse($subscription->created_at)->addHours(rand(1, 24)),
                    'description' => "پرداخت اشتراک: {$subscription->title}",
                ];

                // Add method-specific data
                if ($paymentMethod === PaymentMethodEnum::Cash) {
                    $paymentData['transaction_ref'] = 'CASH-' . strtoupper(substr(md5(uniqid()), 0, 8));
                    $paymentData['payment_data'] = [
                        'receipt_number' => rand(1000, 9999),
                        'payer_name' => $subscription->customer->display_name ?? 'نامشخص',
                        'received_by' => 'ادمین',
                    ];
                } elseif ($paymentMethod === PaymentMethodEnum::CardToCard) {
                    $paymentData['transaction_ref'] = 'C2C-' . strtoupper(substr(md5(uniqid()), 0, 10));
                    $paymentData['payment_data'] = [
                        'source_card' => '****' . rand(1000, 9999),
                        'destination_card' => '****' . rand(1000, 9999),
                        'tracking_code' => rand(1000000, 9999999),
                        'bank_name' => ['بانک ملی', 'بانک صادرات', 'بانک ملت', 'بانک پارسیان'][rand(0, 3)],
                    ];
                } else {
                    // Gateway payment
                    $gatewayNames = [
                        PaymentMethodEnum::Zarinpal => 'زرین‌پال',
                        PaymentMethodEnum::Saman => 'سامان',
                        PaymentMethodEnum::Mellat => 'ملت',
                        PaymentMethodEnum::Parsian => 'پارسیان',
                        PaymentMethodEnum::PayIr => 'پی‌آی‌آر',
                        PaymentMethodEnum::IdPay => 'آی‌دی پی',
                        PaymentMethodEnum::NextPay => 'نکست پی',
                    ];

                    $paymentMethodEnum = PaymentMethodEnum::coerce($paymentMethod);
                    $prefix = $paymentMethodEnum ? strtoupper(substr($paymentMethodEnum->key, 0, 3)) : 'PAY';
                    $paymentData['transaction_ref'] = $prefix . '-' . rand(1000000, 9999999);
                    $gatewayName = $paymentMethodEnum && isset($gatewayNames[$paymentMethodEnum->value]) 
                        ? $gatewayNames[$paymentMethodEnum->value] 
                        : 'درگاه پرداخت';
                    $paymentData['gateway_response'] = [
                        'gateway' => $gatewayName,
                        'ref_id' => rand(1000000000, 9999999999),
                        'card_number' => '****' . rand(1000, 9999),
                        'transaction_id' => rand(100000, 999999),
                        'status' => 'success',
                        'message' => 'پرداخت با موفقیت انجام شد',
                    ];
                    $paymentData['payment_data'] = [
                        'gateway_name' => $gatewayName,
                        'ip' => '192.168.1.' . rand(1, 255),
                    ];
                }

                $payments[] = $paymentData;
            } elseif ($subscription->payment_status === PaymentStatusEnum::Pending) {
                // Create pending payment
                $paymentData = [
                    'subscription_id' => $subscription->id,
                    'customer_id' => $subscription->customer_id,
                    'payment_method' => PaymentMethodEnum::Zarinpal,
                    'amount' => $subscription->amount ?? 100000.00,
                    'status' => PaymentStatusEnum::Pending,
                    'description' => "پرداخت در انتظار: {$subscription->title}",
                ];

                $payments[] = $paymentData;
            } elseif ($subscription->payment_status === PaymentStatusEnum::Failed) {
                // Create failed payment
                $paymentData = [
                    'subscription_id' => $subscription->id,
                    'customer_id' => $subscription->customer_id,
                    'payment_method' => PaymentMethodEnum::Zarinpal,
                    'amount' => $subscription->amount ?? 100000.00,
                    'status' => PaymentStatusEnum::Failed,
                    'transaction_ref' => 'FAILED-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                    'description' => "پرداخت ناموفق: {$subscription->title}",
                    'gateway_response' => [
                        'status' => 'failed',
                        'message' => 'موجودی حساب کافی نیست',
                        'error_code' => 'INSUFFICIENT_FUNDS',
                    ],
                ];

                $payments[] = $paymentData;
            }
        }

        // Create additional payments for some subscriptions (multiple payments for one subscription)
        $paidSubscriptions = Subscription::where('payment_status', PaymentStatusEnum::Paid)->limit(2)->get();
        
        foreach ($paidSubscriptions as $subscription) {
            // Create a refunded payment
            $refundPayment = [
                'subscription_id' => $subscription->id,
                'customer_id' => $subscription->customer_id,
                'payment_method' => PaymentMethodEnum::Zarinpal,
                'amount' => ($subscription->amount ?? 100000.00) * 0.5, // Partial refund
                'status' => PaymentStatusEnum::Refunded,
                'transaction_ref' => 'REFUND-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                'paid_at' => Carbon::parse($subscription->created_at)->addDays(rand(1, 10)),
                'description' => "بازگشت وجه جزئی برای اشتراک: {$subscription->title}",
                'gateway_response' => [
                    'status' => 'refunded',
                    'refund_id' => rand(100000, 999999),
                    'refund_amount' => ($subscription->amount ?? 100000.00) * 0.5,
                ],
            ];

            $payments[] = $refundPayment;
        }

        // Create payments
        foreach ($payments as $paymentData) {
            $payment = Payment::create($paymentData);
            echo "Created payment: {$payment->id} - Method: {$payment->payment_method->title_fa} - Status: {$payment->status->title_fa} - Amount: {$payment->amount}\n";
        }
    }

    /**
     * Create additional test payments with various scenarios
     */
    private function createAdditionalTestPayments(): void
    {
        $subscriptions = Subscription::with('customer')->get();
        $customers = Customer::limit(10)->get();
        
        if ($subscriptions->isEmpty()) {
            echo "No subscriptions found. Skipping additional test payments.\n";
            return;
        }

        $allPaymentMethods = [
            PaymentMethodEnum::Cash,
            PaymentMethodEnum::CardToCard,
            PaymentMethodEnum::Zarinpal,
            PaymentMethodEnum::Saman,
            PaymentMethodEnum::Mellat,
            PaymentMethodEnum::Parsian,
            PaymentMethodEnum::PayIr,
            PaymentMethodEnum::IdPay,
            PaymentMethodEnum::NextPay,
        ];

        $allStatuses = [
            PaymentStatusEnum::Pending,
            PaymentStatusEnum::Paid,
            PaymentStatusEnum::Failed,
            PaymentStatusEnum::Refunded,
        ];

        $gatewayNames = [
            PaymentMethodEnum::Zarinpal => 'زرین‌پال',
            PaymentMethodEnum::Saman => 'سامان',
            PaymentMethodEnum::Mellat => 'ملت',
            PaymentMethodEnum::Parsian => 'پارسیان',
            PaymentMethodEnum::PayIr => 'پی‌آی‌آر',
            PaymentMethodEnum::IdPay => 'آی‌دی پی',
            PaymentMethodEnum::NextPay => 'نکست پی',
        ];

        $bankNames = [
            'بانک ملی',
            'بانک صادرات',
            'بانک ملت',
            'بانک پارسیان',
            'بانک تجارت',
            'بانک رفاه',
            'بانک کشاورزی',
            'بانک سینا',
        ];

        // Create 20 additional test payments
        for ($i = 0; $i < 20; $i++) {
            $subscription = $subscriptions->random();
            $customer = $subscription->customer ?? $customers->random();
            $paymentMethod = $allPaymentMethods[array_rand($allPaymentMethods)];
            $status = $allStatuses[array_rand($allStatuses)];
            
            // Random amount between 50,000 and 1,000,000
            $amount = rand(50000, 1000000);
            
            $paymentData = [
                'subscription_id' => $subscription->id,
                'customer_id' => $customer->id,
                'payment_method' => $paymentMethod,
                'amount' => $amount,
                'status' => $status,
                'description' => "پرداخت تستی شماره " . ($i + 1),
            ];

            // Add transaction_ref for non-pending payments
            if ($status !== PaymentStatusEnum::Pending) {
                $paymentMethodEnum = PaymentMethodEnum::coerce($paymentMethod);
                if ($paymentMethod === PaymentMethodEnum::Cash) {
                    $paymentData['transaction_ref'] = 'CASH-' . strtoupper(substr(md5(uniqid() . $i), 0, 8));
                } elseif ($paymentMethod === PaymentMethodEnum::CardToCard) {
                    $paymentData['transaction_ref'] = 'C2C-' . strtoupper(substr(md5(uniqid() . $i), 0, 10));
                } else {
                    $prefix = $paymentMethodEnum ? strtoupper(substr($paymentMethodEnum->key, 0, 3)) : 'PAY';
                    $paymentData['transaction_ref'] = $prefix . '-' . rand(1000000, 9999999);
                }
            }

            // Add paid_at for paid and refunded payments
            if ($status === PaymentStatusEnum::Paid || $status === PaymentStatusEnum::Refunded) {
                $paymentData['paid_at'] = Carbon::now()->subDays(rand(0, 90))->addHours(rand(0, 23));
            }

            // Add method-specific data
            if ($paymentMethod === PaymentMethodEnum::Cash) {
                $paymentData['payment_data'] = [
                    'receipt_number' => rand(1000, 9999),
                    'payer_name' => $customer->display_name ?? 'نامشخص',
                    'received_by' => ['ادمین', 'کارمند', 'مدیر'][rand(0, 2)],
                    'location' => ['دفتر مرکزی', 'شعبه 1', 'شعبه 2'][rand(0, 2)],
                ];
            } elseif ($paymentMethod === PaymentMethodEnum::CardToCard) {
                $paymentData['payment_data'] = [
                    'source_card' => '****' . rand(1000, 9999),
                    'destination_card' => '****' . rand(1000, 9999),
                    'tracking_code' => rand(1000000, 9999999),
                    'bank_name' => $bankNames[array_rand($bankNames)],
                    'transfer_date' => Carbon::now()->subDays(rand(0, 30))->format('Y-m-d H:i:s'),
                ];
            } else {
                // Gateway payment
                $gatewayName = isset($gatewayNames[$paymentMethod]) 
                    ? $gatewayNames[$paymentMethod] 
                    : 'درگاه پرداخت';
                
                if ($status === PaymentStatusEnum::Paid) {
                    $paymentData['gateway_response'] = [
                        'gateway' => $gatewayName,
                        'ref_id' => rand(1000000000, 9999999999),
                        'card_number' => '****' . rand(1000, 9999),
                        'transaction_id' => rand(100000, 999999),
                        'status' => 'success',
                        'message' => 'پرداخت با موفقیت انجام شد',
                        'date' => Carbon::now()->subDays(rand(0, 30))->format('Y-m-d H:i:s'),
                    ];
                } elseif ($status === PaymentStatusEnum::Failed) {
                    $errorMessages = [
                        'موجودی حساب کافی نیست',
                        'کارت نامعتبر است',
                        'رمز کارت اشتباه است',
                        'تراکنش لغو شد',
                        'خطا در ارتباط با درگاه',
                    ];
                    $paymentData['gateway_response'] = [
                        'gateway' => $gatewayName,
                        'status' => 'failed',
                        'message' => $errorMessages[array_rand($errorMessages)],
                        'error_code' => ['INSUFFICIENT_FUNDS', 'INVALID_CARD', 'WRONG_PIN', 'CANCELLED', 'GATEWAY_ERROR'][rand(0, 4)],
                        'transaction_id' => rand(100000, 999999),
                    ];
                } elseif ($status === PaymentStatusEnum::Refunded) {
                    $paymentData['gateway_response'] = [
                        'gateway' => $gatewayName,
                        'status' => 'refunded',
                        'refund_id' => rand(100000, 999999),
                        'refund_amount' => $amount,
                        'refund_date' => Carbon::now()->subDays(rand(0, 10))->format('Y-m-d H:i:s'),
                        'reason' => 'درخواست مشتری',
                    ];
                } else {
                    // Pending gateway payment
                    $paymentData['gateway_response'] = [
                        'gateway' => $gatewayName,
                        'status' => 'pending',
                        'transaction_id' => rand(100000, 999999),
                        'redirect_url' => 'https://gateway.example.com/pay/' . rand(100000, 999999),
                    ];
                }
                
                $paymentData['payment_data'] = [
                    'gateway_name' => $gatewayName,
                    'ip' => '192.168.1.' . rand(1, 255),
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
                ];
            }

            $payment = Payment::create($paymentData);
            echo "Created test payment #{$i}: {$payment->id} - Method: {$payment->payment_method->title_fa} - Status: {$payment->status->title_fa} - Amount: {$payment->amount}\n";
        }

        // Create some payments with different date ranges for testing filters
        $this->createPaymentsWithDateRanges($subscriptions, $customers, $allPaymentMethods, $gatewayNames, $bankNames);
    }

    /**
     * Create payments with various date ranges for testing date filters
     */
    private function createPaymentsWithDateRanges($subscriptions, $customers, $allPaymentMethods, $gatewayNames, $bankNames): void
    {
        // Create payments from last month
        for ($i = 0; $i < 5; $i++) {
            $subscription = $subscriptions->random();
            $customer = $subscription->customer ?? $customers->random();
            $paymentMethod = $allPaymentMethods[array_rand($allPaymentMethods)];
            $amount = rand(100000, 500000);
            
            $paymentData = [
                'subscription_id' => $subscription->id,
                'customer_id' => $customer->id,
                'payment_method' => $paymentMethod,
                'amount' => $amount,
                'status' => PaymentStatusEnum::Paid,
                'paid_at' => Carbon::now()->subMonth()->subDays(rand(0, 30)),
                'transaction_ref' => 'LAST-MONTH-' . rand(1000, 9999),
                'description' => "پرداخت ماه گذشته - تست فیلتر تاریخ",
            ];

            if ($paymentMethod === PaymentMethodEnum::Cash) {
                $paymentData['payment_data'] = [
                    'receipt_number' => rand(1000, 9999),
                    'payer_name' => $customer->display_name ?? 'نامشخص',
                    'received_by' => 'ادمین',
                ];
            } elseif ($paymentMethod === PaymentMethodEnum::CardToCard) {
                $paymentData['payment_data'] = [
                    'source_card' => '****' . rand(1000, 9999),
                    'destination_card' => '****' . rand(1000, 9999),
                    'tracking_code' => rand(1000000, 9999999),
                    'bank_name' => $bankNames[array_rand($bankNames)],
                ];
            } else {
                $gatewayName = isset($gatewayNames[$paymentMethod]) 
                    ? $gatewayNames[$paymentMethod] 
                    : 'درگاه پرداخت';
                $paymentData['gateway_response'] = [
                    'gateway' => $gatewayName,
                    'ref_id' => rand(1000000000, 9999999999),
                    'card_number' => '****' . rand(1000, 9999),
                    'transaction_id' => rand(100000, 999999),
                    'status' => 'success',
                    'message' => 'پرداخت با موفقیت انجام شد',
                ];
                $paymentData['payment_data'] = [
                    'gateway_name' => $gatewayName,
                    'ip' => '192.168.1.' . rand(1, 255),
                ];
            }

            $payment = Payment::create($paymentData);
            echo "Created last month payment: {$payment->id} - Paid at: {$payment->paid_at}\n";
        }

        // Create payments from last week
        for ($i = 0; $i < 5; $i++) {
            $subscription = $subscriptions->random();
            $customer = $subscription->customer ?? $customers->random();
            $paymentMethod = $allPaymentMethods[array_rand($allPaymentMethods)];
            $amount = rand(100000, 500000);
            
            $paymentData = [
                'subscription_id' => $subscription->id,
                'customer_id' => $customer->id,
                'payment_method' => $paymentMethod,
                'amount' => $amount,
                'status' => PaymentStatusEnum::Paid,
                'paid_at' => Carbon::now()->subWeek()->subDays(rand(0, 7)),
                'transaction_ref' => 'LAST-WEEK-' . rand(1000, 9999),
                'description' => "پرداخت هفته گذشته - تست فیلتر تاریخ",
            ];

            if ($paymentMethod === PaymentMethodEnum::Cash) {
                $paymentData['payment_data'] = [
                    'receipt_number' => rand(1000, 9999),
                    'payer_name' => $customer->display_name ?? 'نامشخص',
                    'received_by' => 'ادمین',
                ];
            } elseif ($paymentMethod === PaymentMethodEnum::CardToCard) {
                $paymentData['payment_data'] = [
                    'source_card' => '****' . rand(1000, 9999),
                    'destination_card' => '****' . rand(1000, 9999),
                    'tracking_code' => rand(1000000, 9999999),
                    'bank_name' => $bankNames[array_rand($bankNames)],
                ];
            } else {
                $gatewayName = isset($gatewayNames[$paymentMethod]) 
                    ? $gatewayNames[$paymentMethod] 
                    : 'درگاه پرداخت';
                $paymentData['gateway_response'] = [
                    'gateway' => $gatewayName,
                    'ref_id' => rand(1000000000, 9999999999),
                    'card_number' => '****' . rand(1000, 9999),
                    'transaction_id' => rand(100000, 999999),
                    'status' => 'success',
                    'message' => 'پرداخت با موفقیت انجام شد',
                ];
                $paymentData['payment_data'] = [
                    'gateway_name' => $gatewayName,
                    'ip' => '192.168.1.' . rand(1, 255),
                ];
            }

            $payment = Payment::create($paymentData);
            echo "Created last week payment: {$payment->id} - Paid at: {$payment->paid_at}\n";
        }

        // Create payments with different amount ranges
        $amountRanges = [
            ['min' => 50000, 'max' => 200000, 'label' => 'مبلغ کم'],
            ['min' => 200000, 'max' => 500000, 'label' => 'مبلغ متوسط'],
            ['min' => 500000, 'max' => 1000000, 'label' => 'مبلغ زیاد'],
            ['min' => 1000000, 'max' => 2000000, 'label' => 'مبلغ خیلی زیاد'],
        ];

        foreach ($amountRanges as $range) {
            for ($i = 0; $i < 3; $i++) {
                $subscription = $subscriptions->random();
                $customer = $subscription->customer ?? $customers->random();
                $paymentMethod = $allPaymentMethods[array_rand($allPaymentMethods)];
                $amount = rand($range['min'], $range['max']);
                
                // Create transaction_ref prefix based on range
                $refPrefixes = [
                    'مبلغ کم' => 'LOW',
                    'مبلغ متوسط' => 'MED',
                    'مبلغ زیاد' => 'HIGH',
                    'مبلغ خیلی زیاد' => 'VHIGH',
                ];
                $refPrefix = $refPrefixes[$range['label']] ?? 'AMT';
                
                $paymentData = [
                    'subscription_id' => $subscription->id,
                    'customer_id' => $customer->id,
                    'payment_method' => $paymentMethod,
                    'amount' => $amount,
                    'status' => PaymentStatusEnum::Paid,
                    'paid_at' => Carbon::now()->subDays(rand(0, 30)),
                    'transaction_ref' => 'AMOUNT-' . $refPrefix . '-' . rand(1000, 9999),
                    'description' => "پرداخت {$range['label']} - تست فیلتر مبلغ",
                ];

                if ($paymentMethod === PaymentMethodEnum::Cash) {
                    $paymentData['payment_data'] = [
                        'receipt_number' => rand(1000, 9999),
                        'payer_name' => $customer->display_name ?? 'نامشخص',
                        'received_by' => 'ادمین',
                    ];
                } elseif ($paymentMethod === PaymentMethodEnum::CardToCard) {
                    $paymentData['payment_data'] = [
                        'source_card' => '****' . rand(1000, 9999),
                        'destination_card' => '****' . rand(1000, 9999),
                        'tracking_code' => rand(1000000, 9999999),
                        'bank_name' => $bankNames[array_rand($bankNames)],
                    ];
                } else {
                    $gatewayName = isset($gatewayNames[$paymentMethod]) 
                    ? $gatewayNames[$paymentMethod] 
                    : 'درگاه پرداخت';
                    $paymentData['gateway_response'] = [
                        'gateway' => $gatewayName,
                        'ref_id' => rand(1000000000, 9999999999),
                        'card_number' => '****' . rand(1000, 9999),
                        'transaction_id' => rand(100000, 999999),
                        'status' => 'success',
                        'message' => 'پرداخت با موفقیت انجام شد',
                    ];
                    $paymentData['payment_data'] = [
                        'gateway_name' => $gatewayName,
                        'ip' => '192.168.1.' . rand(1, 255),
                    ];
                }

                $payment = Payment::create($paymentData);
                echo "Created {$range['label']} payment: {$payment->id} - Amount: {$payment->amount}\n";
            }
        }
    }
}
