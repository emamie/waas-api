<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Pickup()
 * @method static static Shipping()
 * @method static static InStore()
 */
final class FulfillmentTypeEnum extends Enum {

    const Pickup = 'pickup';
    const Shipping = 'shipping';
    const InStore = 'in_store';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Pickup => 'تحویل حضوری',
            self::Shipping => 'ارسال پستی',
            self::InStore => 'در فروشگاه',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Pickup, 'title_fa' => self::getTitleFa(self::Pickup)],
            ['value' => self::Shipping, 'title_fa' => self::getTitleFa(self::Shipping)],
            ['value' => self::InStore, 'title_fa' => self::getTitleFa(self::InStore)],
        ];
    }
}
