<?php declare(strict_types=1);

namespace Emamie\Trader\Enums;

use BenSampo\Enum\Enum;

/**
 * Trade Type Enum
 * 
 * @method static static Buy()
 * @method static static Sell()
 */
final class TradeTypeEnum extends Enum
{
    const Buy = 1;
    const Sell = 2;

    public string $title_fa;

    public function __construct($enumValue)
    {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string
    {
        return match ($enumValue) {
            self::Buy => 'خرید',
            self::Sell => 'فروش',
            default => self::getKey($enumValue),
        };
    }
}

