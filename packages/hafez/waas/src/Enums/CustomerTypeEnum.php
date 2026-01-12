<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Natural()
 * @method static static Legal()
 */
final class CustomerTypeEnum extends Enum {

    const Natural = 1; // حقیقی
    const Legal = 2;   // حقوقی

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Natural => 'حقیقی',
            self::Legal => 'حقوقی',
            default => self::getKey($enumValue),
        };
    }
}

