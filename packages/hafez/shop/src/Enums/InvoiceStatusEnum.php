<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Draft()
 * @method static static Sent()
 * @method static static Viewed()
 * @method static static Paid()
 * @method static static Overdue()
 * @method static static Cancelled()
 */
final class InvoiceStatusEnum extends Enum {

    const Draft = 'draft';
    const Sent = 'sent';
    const Viewed = 'viewed';
    const Paid = 'paid';
    const Overdue = 'overdue';
    const Cancelled = 'cancelled';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Draft => 'پیش‌نویس',
            self::Sent => 'ارسال شده',
            self::Viewed => 'مشاهده شده',
            self::Paid => 'پرداخت شده',
            self::Overdue => 'سررسید گذشته',
            self::Cancelled => 'لغو شده',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Draft, 'title_fa' => self::getTitleFa(self::Draft)],
            ['value' => self::Sent, 'title_fa' => self::getTitleFa(self::Sent)],
            ['value' => self::Viewed, 'title_fa' => self::getTitleFa(self::Viewed)],
            ['value' => self::Paid, 'title_fa' => self::getTitleFa(self::Paid)],
            ['value' => self::Overdue, 'title_fa' => self::getTitleFa(self::Overdue)],
            ['value' => self::Cancelled, 'title_fa' => self::getTitleFa(self::Cancelled)],
        ];
    }
}
