<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Days30()
 * @method static static Days90()
 * @method static static Days180()
 * @method static static Days365()
 */
final class SubscriptionDurationEnum extends Enum {

    const Days30 = 30;
    const Days90 = 90;
    const Days180 = 180;
    const Days365 = 365;

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Days30 => '۳۰ روز',
            self::Days90 => '۹۰ روز',
            self::Days180 => '۱۸۰ روز',
            self::Days365 => '۳۶۵ روز',
            default => (string) $enumValue . ' روز',
        };
    }
}
