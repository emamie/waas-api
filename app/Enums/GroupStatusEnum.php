<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Active()
 * @method static static InActive()
 * @method static static Suspended()
 * @method static static Pending()
 */
final class GroupStatusEnum extends Enum {

    const Active =    1;
    const InActive =  2;
    const Suspended = 3;
    const Pending =   4;

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {

        return match ($enumValue) {
            self::Active => 'فعال',
            self::InActive => 'غیرفعال',
            self::Suspended => 'تعلیق‌شده',
            self::Pending => 'درانتظارتایید',
            default => self::getKey($enumValue),
        };

    }

}
