<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Percentage()
 * @method static static Fixed()
 */
final class DiscountTypeEnum extends Enum {

    const Percentage = 'percentage'; // Percentage discount
    const Fixed = 'fixed'; // Fixed amount discount

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Percentage => 'درصدی',
            self::Fixed => 'مبلغ ثابت',
            default => $enumValue ?? '',
        };
    }

    /**
     * Get all discount types as array for API responses
     *
     * @return array
     */
    public static function getAllTypes(): array
    {
        return [
            [
                'value' => self::Percentage,
                'title_fa' => self::getTitleFa(self::Percentage),
            ],
            [
                'value' => self::Fixed,
                'title_fa' => self::getTitleFa(self::Fixed),
            ],
        ];
    }
}
