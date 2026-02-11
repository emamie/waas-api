<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Pending()
 * @method static static Processing()
 * @method static static Completed()
 * @method static static Failed()
 * @method static static Refunded()
 * @method static static Cancelled()
 */
final class TransactionStatusEnum extends Enum {

    const Pending = 'pending';
    const Processing = 'processing';
    const Completed = 'completed';
    const Failed = 'failed';
    const Refunded = 'refunded';
    const Cancelled = 'cancelled';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Pending => 'در انتظار',
            self::Processing => 'در حال پردازش',
            self::Completed => 'تکمیل شده',
            self::Failed => 'ناموفق',
            self::Refunded => 'بازگشت وجه',
            self::Cancelled => 'لغو شده',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Pending, 'title_fa' => self::getTitleFa(self::Pending)],
            ['value' => self::Processing, 'title_fa' => self::getTitleFa(self::Processing)],
            ['value' => self::Completed, 'title_fa' => self::getTitleFa(self::Completed)],
            ['value' => self::Failed, 'title_fa' => self::getTitleFa(self::Failed)],
            ['value' => self::Refunded, 'title_fa' => self::getTitleFa(self::Refunded)],
            ['value' => self::Cancelled, 'title_fa' => self::getTitleFa(self::Cancelled)],
        ];
    }
}
