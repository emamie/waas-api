<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Pending()
 * @method static static Paid()
 * @method static static Failed()
 * @method static static Refunded()
 */
final class PaymentStatusEnum extends Enum {

    const Pending = 1;    // در انتظار پرداخت
    const Paid = 2;        // پرداخت شده
    const Failed = 3;      // ناموفق
    const Refunded = 4;    // بازگشت وجه

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Pending => 'در انتظار پرداخت',
            self::Paid => 'پرداخت شده',
            self::Failed => 'ناموفق',
            self::Refunded => 'بازگشت وجه',
            default => self::getKey($enumValue),
        };
    }
}
