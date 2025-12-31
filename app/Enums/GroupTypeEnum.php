<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Family()
 * @method static static Friends()
 * @method static static Other()
 */
final class GroupTypeEnum extends Enum {

    const Family =   1;
    const Friends =  2;
    const Other =    3;

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {

        return match ($enumValue) {
            self::Family => 'خانوادگی',
            self::Friends => 'دوستانه',
            self::Other =>   'متفرقه',
            default => self::getKey($enumValue),
        };

    }

}
