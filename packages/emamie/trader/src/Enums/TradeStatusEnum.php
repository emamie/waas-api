<?php declare(strict_types=1);

namespace Emamie\Trader\Enums;

use BenSampo\Enum\Enum;

/**
 * Trade Status Enum
 * 
 * @method static static Pending()
 * @method static static Active()
 * @method static static Completed()
 * @method static static Cancelled()
 * @method static static Failed()
 */
final class TradeStatusEnum extends Enum
{
    const Pending = 1;
    const Active = 2;
    const Completed = 3;
    const Cancelled = 4;
    const Failed = 5;

    public string $title_fa;

    public function __construct($enumValue)
    {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string
    {
        return match ($enumValue) {
            self::Pending => 'در انتظار',
            self::Active => 'فعال',
            self::Completed => 'تکمیل شده',
            self::Cancelled => 'لغو شده',
            self::Failed => 'ناموفق',
            default => self::getKey($enumValue),
        };
    }
}

