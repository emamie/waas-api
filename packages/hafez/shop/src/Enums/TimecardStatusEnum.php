<?php declare(strict_types=1);

namespace Hafez\Shop\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static ClockedIn()
 * @method static static OnBreak()
 * @method static static ClockedOut()
 * @method static static Approved()
 * @method static static Rejected()
 */
final class TimecardStatusEnum extends Enum {

    const ClockedIn = 'clocked_in';
    const OnBreak = 'on_break';
    const ClockedOut = 'clocked_out';
    const Approved = 'approved';
    const Rejected = 'rejected';

    public string $title_fa;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title_fa = self::getTitleFa($enumValue);
    }

    public static function getTitleFa($enumValue): string {
        return match ($enumValue) {
            self::ClockedIn => 'در حال کار',
            self::OnBreak => 'استراحت',
            self::ClockedOut => 'خروج',
            self::Approved => 'تأیید شده',
            self::Rejected => 'رد شده',
            default => $enumValue ?? '',
        };
    }

    public static function getAllTypes(): array
    {
        return [
            ['value' => self::ClockedIn, 'title_fa' => self::getTitleFa(self::ClockedIn)],
            ['value' => self::OnBreak, 'title_fa' => self::getTitleFa(self::OnBreak)],
            ['value' => self::ClockedOut, 'title_fa' => self::getTitleFa(self::ClockedOut)],
            ['value' => self::Approved, 'title_fa' => self::getTitleFa(self::Approved)],
            ['value' => self::Rejected, 'title_fa' => self::getTitleFa(self::Rejected)],
        ];
    }
}
