<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Unknown()
 * @method static static Male()
 * @method static static Female()
 */
final class UserGenderEnum extends Enum {

    const Unknown = 0;
    const Male = 1;
    const Female = 2;

    public string $title_fa;
    public string $prefix_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
        $this->prefix_fa = self::getPrefixFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Male => 'مرد',
            self::Female => 'زن',
            default => 'نامشخص',
        };
    }

    public static function getPrefixFa($enumValue): string {
        return match ($enumValue) {
            self::Male => 'آقای',
            self::Female => 'خانم',
            default => '',
        };
    }

}
