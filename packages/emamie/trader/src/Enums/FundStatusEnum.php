<?php declare(strict_types=1);

namespace Emamie\Trader\Enums;

use BenSampo\Enum\Enum;

/**
 * Fund Status Enum
 * 
 * @method static static Active()
 * @method static static Inactive()
 * @method static static ComingSoon()
 */
final class FundStatusEnum extends Enum
{
    const Active = 1;
    const Inactive = 2;
    const ComingSoon = 3;

    public string $title_fa;

    public function __construct($enumValue)
    {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string
    {
        return match ($enumValue) {
            self::Active => 'فعال',
            self::Inactive => 'غیرفعال',
            self::ComingSoon => 'بزودی',
            default => self::getKey($enumValue),
        };
    }
}
