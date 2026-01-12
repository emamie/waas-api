<?php declare(strict_types=1);

namespace Hafez\Waas\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Active()
 * @method static static InActive()
 */
final class CustomerStatusEnum extends Enum {

    const Active = 1;     // فعال
    const InActive = 2;   // غیرفعال

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Active => 'فعال',
            self::InActive => 'غیرفعال',
            default => self::getKey($enumValue),
        };
    }
}

