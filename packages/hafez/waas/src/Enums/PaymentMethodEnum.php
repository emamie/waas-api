<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Cash()
 * @method static static CardToCard()
 * @method static static Zarinpal()
 * @method static static Saman()
 * @method static static Mellat()
 * @method static static Parsian()
 * @method static static PayIr()
 * @method static static IdPay()
 * @method static static NextPay()
 */
final class PaymentMethodEnum extends Enum {

    const Cash = 1;          // نقدی
    const CardToCard = 2;    // کارت به کارت
    const Zarinpal = 3;      // زرین‌پال
    const Saman = 4;         // سامان
    const Mellat = 5;        // ملت
    const Parsian = 6;       // پارسیان
    const PayIr = 7;         // پی‌آی‌آر
    const IdPay = 8;         // آی‌دی پی
    const NextPay = 9;       // نکست پی

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Cash => 'نقدی',
            self::CardToCard => 'کارت به کارت',
            self::Zarinpal => 'زرین‌پال',
            self::Saman => 'سامان',
            self::Mellat => 'ملت',
            self::Parsian => 'پارسیان',
            self::PayIr => 'پی‌آی‌آر',
            self::IdPay => 'آی‌دی پی',
            self::NextPay => 'نکست پی',
            default => self::getKey($enumValue),
        };
    }

    /**
     * Get all payment methods as array for API responses
     *
     * @return array
     */
    public static function getAllMethods(): array
    {
        return [
            [
                'value' => self::Cash,
                'title_fa' => self::getTitleFa(self::Cash),
            ],
            [
                'value' => self::CardToCard,
                'title_fa' => self::getTitleFa(self::CardToCard),
            ],
            [
                'value' => self::Zarinpal,
                'title_fa' => self::getTitleFa(self::Zarinpal),
            ],
            [
                'value' => self::Saman,
                'title_fa' => self::getTitleFa(self::Saman),
            ],
            [
                'value' => self::Mellat,
                'title_fa' => self::getTitleFa(self::Mellat),
            ],
            [
                'value' => self::Parsian,
                'title_fa' => self::getTitleFa(self::Parsian),
            ],
            [
                'value' => self::PayIr,
                'title_fa' => self::getTitleFa(self::PayIr),
            ],
            [
                'value' => self::IdPay,
                'title_fa' => self::getTitleFa(self::IdPay),
            ],
            [
                'value' => self::NextPay,
                'title_fa' => self::getTitleFa(self::NextPay),
            ],
        ];
    }
}
