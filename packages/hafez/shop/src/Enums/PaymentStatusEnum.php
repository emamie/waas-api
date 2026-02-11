<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Pending()
 * @method static static Partial()
 * @method static static Paid()
 * @method static static Refunded()
 * @method static static Failed()
 */
final class PaymentStatusEnum extends Enum {

    const Pending = 'pending';
    const Partial = 'partial';
    const Paid = 'paid';
    const Refunded = 'refunded';
    const Failed = 'failed';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Pending => 'در انتظار پرداخت',
            self::Partial => 'پرداخت جزئی',
            self::Paid => 'پرداخت شده',
            self::Refunded => 'بازگشت وجه',
            self::Failed => 'ناموفق',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Pending, 'title_fa' => self::getTitleFa(self::Pending)],
            ['value' => self::Partial, 'title_fa' => self::getTitleFa(self::Partial)],
            ['value' => self::Paid, 'title_fa' => self::getTitleFa(self::Paid)],
            ['value' => self::Refunded, 'title_fa' => self::getTitleFa(self::Refunded)],
            ['value' => self::Failed, 'title_fa' => self::getTitleFa(self::Failed)],
        ];
    }
}
