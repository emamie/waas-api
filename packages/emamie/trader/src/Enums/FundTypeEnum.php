<?php declare(strict_types=1);

namespace Emamie\Trader\Enums;

use BenSampo\Enum\Enum;

/**
 * Fund Type Enum
 * 
 * @method static static Tether()
 * @method static static Gold()
 * @method static static Bitcoin()
 */
final class FundTypeEnum extends Enum
{
    const Tether = 1;
    const Gold = 2;
    const Bitcoin = 3;

    public string $title_fa;

    public function __construct($enumValue)
    {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string
    {
        return match ($enumValue) {
            self::Tether => 'تتر',
            self::Gold => 'گلد',
            self::Bitcoin => 'بیت کوین',
            default => self::getKey($enumValue),
        };
    }
}
