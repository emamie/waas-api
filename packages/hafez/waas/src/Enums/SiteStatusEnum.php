<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static UnderConstruction()
 * @method static static Active()
 * @method static static Suspended()
 */
final class SiteStatusEnum extends Enum {

    const UnderConstruction = 1;  // در حال ساخت
    const Active = 2;              // فعال
    const Suspended = 3;           // معلق

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::UnderConstruction => 'در حال ساخت',
            self::Active => 'فعال',
            self::Suspended => 'معلق',
            default => self::getKey($enumValue),
        };
    }
}
