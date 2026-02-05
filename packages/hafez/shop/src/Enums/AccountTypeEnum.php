<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Current()
 * @method static static Savings()
 * @method static static QardAlHasan()
 */
final class AccountTypeEnum extends Enum {

    const Current = 'current'; // Current/Checking Account
    const Savings = 'savings'; // Savings Account
    const QardAlHasan = 'qard_al_hasan'; // Interest-free Account

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Current => 'جاری',
            self::Savings => 'پس‌انداز',
            self::QardAlHasan => 'قرض‌الحسنه',
            default => $enumValue ?? '',
        };
    }

    /**
     * Get all account types as array for API responses
     *
     * @return array
     */
    public static function getAllTypes(): array
    {
        return [
            [
                'value' => self::Current,
                'title_fa' => self::getTitleFa(self::Current),
            ],
            [
                'value' => self::Savings,
                'title_fa' => self::getTitleFa(self::Savings),
            ],
            [
                'value' => self::QardAlHasan,
                'title_fa' => self::getTitleFa(self::QardAlHasan),
            ],
        ];
    }
}
