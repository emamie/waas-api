<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Addon()
 * @method static static Optional()
 */
final class ModifierTypeEnum extends Enum {

    const Addon = 'addon'; // Add-on modifier
    const Optional = 'optional'; // Optional modifier

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Addon => 'افزودنی',
            self::Optional => 'اختیاری',
            default => $enumValue ?? '',
        };
    }

    /**
     * Get all modifier types as array for API responses
     *
     * @return array
     */
    public static function getAllTypes(): array
    {
        return [
            [
                'value' => self::Addon,
                'title_fa' => self::getTitleFa(self::Addon),
            ],
            [
                'value' => self::Optional,
                'title_fa' => self::getTitleFa(self::Optional),
            ],
        ];
    }
}
