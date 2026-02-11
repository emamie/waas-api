<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Pending()
 * @method static static Processing()
 * @method static static Completed()
 * @method static static Shipped()
 * @method static static Delivered()
 * @method static static Cancelled()
 * @method static static Refunded()
 */
final class OrderStatusEnum extends Enum {

    const Pending = 'pending';
    const Processing = 'processing';
    const Completed = 'completed';
    const Shipped = 'shipped';
    const Delivered = 'delivered';
    const Cancelled = 'cancelled';
    const Refunded = 'refunded';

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
            self::Shipped => 'ارسال شده',
            self::Delivered => 'تحویل داده شده',
            self::Cancelled => 'لغو شده',
            self::Refunded => 'بازگشت وجه',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Pending, 'title_fa' => self::getTitleFa(self::Pending)],
            ['value' => self::Processing, 'title_fa' => self::getTitleFa(self::Processing)],
            ['value' => self::Completed, 'title_fa' => self::getTitleFa(self::Completed)],
            ['value' => self::Shipped, 'title_fa' => self::getTitleFa(self::Shipped)],
            ['value' => self::Delivered, 'title_fa' => self::getTitleFa(self::Delivered)],
            ['value' => self::Cancelled, 'title_fa' => self::getTitleFa(self::Cancelled)],
            ['value' => self::Refunded, 'title_fa' => self::getTitleFa(self::Refunded)],
        ];
    }
}
