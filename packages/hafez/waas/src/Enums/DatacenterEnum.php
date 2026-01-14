<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Tehran1()
 * @method static static Tehran2()
 * @method static static Isfahan()
 * @method static static Mashhad()
 * @method static static Shiraz()
 * @method static static Other()
 */
final class DatacenterEnum extends Enum {

    const Tehran1 = 1;    // تهران 1
    const Tehran2 = 2;    // تهران 2
    const Isfahan = 3;    // اصفهان
    const Mashhad = 4;    // مشهد
    const Shiraz = 5;     // شیراز
    const Other = 99;     // سایر

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Tehran1 => 'تهران 1',
            self::Tehran2 => 'تهران 2',
            self::Isfahan => 'اصفهان',
            self::Mashhad => 'مشهد',
            self::Shiraz => 'شیراز',
            self::Other => 'سایر',
            default => self::getKey($enumValue),
        };
    }
}
