<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static Card()
 * @method static static Cash()
 * @method static static Link()
 * @method static static Wallet()
 * @method static static BankTransfer()
 */
final class PaymentMethodEnum extends Enum {

    const Card = 'card';
    const Cash = 'cash';
    const Link = 'link';
    const Wallet = 'wallet';
    const BankTransfer = 'bank_transfer';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::Card => 'کارت',
            self::Cash => 'نقدی',
            self::Link => 'لینک پرداخت',
            self::Wallet => 'کیف پول',
            self::BankTransfer => 'انتقال بانکی',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::Card, 'title_fa' => self::getTitleFa(self::Card)],
            ['value' => self::Cash, 'title_fa' => self::getTitleFa(self::Cash)],
            ['value' => self::Link, 'title_fa' => self::getTitleFa(self::Link)],
            ['value' => self::Wallet, 'title_fa' => self::getTitleFa(self::Wallet)],
            ['value' => self::BankTransfer, 'title_fa' => self::getTitleFa(self::BankTransfer)],
        ];
    }
}
