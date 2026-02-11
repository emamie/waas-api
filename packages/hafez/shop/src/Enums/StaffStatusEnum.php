<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Active()
 * @method static static Inactive()
 * @method static static Suspended()
 * @method static static Terminated()
 */
final class StaffStatusEnum extends Enum {

    const Active = 'active';
    const Inactive = 'inactive';
    const Suspended = 'suspended';
    const Terminated = 'terminated';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Active => 'فعال',
            self::Inactive => 'غیرفعال',
            self::Suspended => 'معلق',
            self::Terminated => 'ترک کار',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Active, 'title_fa' => self::getTitleFa(self::Active)],
            ['value' => self::Inactive, 'title_fa' => self::getTitleFa(self::Inactive)],
            ['value' => self::Suspended, 'title_fa' => self::getTitleFa(self::Suspended)],
            ['value' => self::Terminated, 'title_fa' => self::getTitleFa(self::Terminated)],
        ];
    }
}
