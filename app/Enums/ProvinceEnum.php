<?php

namespace App\Enums;

use BenSampo\Enum\Enum;
use BenSampo\Enum\Exceptions\InvalidEnumUserException;

/**
 * @method static static AzarbayjanSharghi()
 * @method static static AzarbayjanGharbi()
 * @method static static Ardebil()
 * @method static static Isfahan()
 * @method static static Alborz()
 * @method static static Ilam()
 * @method static static Booshehr()
 * @method static static Tehran()
 * @method static static ChaharmahalVaBakhtiyari()
 * @method static static KhorasanJonoobi()
 * @method static static KhorasanRazavi()
 * @method static static KhorasanShomali()
 * @method static static Khoozestan()
 * @method static static Zanjan()
 * @method static static Semnan()
 * @method static static SistanVaBaloochestan()
 * @method static static Fars()
 * @method static static Qazvin()
 * @method static static Qom()
 * @method static static Kordestan()
 * @method static static Kerman()
 * @method static static Kermanshah()
 * @method static static KohgelooyeVaBoyerAhmad()
 * @method static static Golestan()
 * @method static static Gilan()
 * @method static static Lorestan()
 * @method static static Mazandaran()
 * @method static static Markazi()
 * @method static static Hormozgan()
 * @method static static Hamedan()
 * @method static static Yazd()
 */
final class ProvinceEnum extends Enum {

    const AzarbayjanSharghi =   1;
    const AzarbayjanGharbi =   2;
    const Ardebil = 3;
    const Isfahan = 4;
    const Alborz = 5;
    const Ilam = 6;
    const Booshehr = 7;
    const Tehran = 8;
    const ChaharmahalVaBakhtiyari = 9;
    const KhorasanJonoobi = 10;
    const KhorasanRazavi = 11;
    const KhorasanShomali = 12;
    const Khoozestan = 13;
    const Zanjan = 14;
    const Semnan = 15;
    const SistanVaBaloochestan = 16;
    const Fars = 17;
    const Qazvin = 18;
    const Qom = 19;
    const Kordestan = 20;
    const Kerman = 21;
    const Kermanshah = 22;
    const KohgelooyeVaBoyerAhmad = 23;
    const Golestan = 24;
    const Gilan = 25;
    const Lorestan = 26;
    const Mazandaran = 27;
    const Markazi = 28;
    const Hormozgan = 29;
    const Hamedan = 30;
    const Yazd = 31;

    public string $title;

    public function __construct($enumValue) {
        parent::__construct($enumValue);
        $this->title = self::getTitle($enumValue);
    }

    public static function getTitle($value): string {
        switch ($value) {
            case self::AzarbayjanSharghi:             return 'آذربایجان شرقی';
            case self::AzarbayjanGharbi:              return 'آذربایجان غربی';
            case self::Ardebil:                       return 'اردبیل';
            case self::Isfahan:                       return 'اصفهان';
            case self::Alborz:                        return 'البرز';
            case self::Ilam:                          return 'ایلام';
            case self::Booshehr:                      return 'بوشهر';
            case self::Tehran:                        return 'تهران';
            case self::ChaharmahalVaBakhtiyari:       return 'چهارمحال و بختیاری';
            case self::KhorasanJonoobi:               return 'خراسان جنوبی';
            case self::KhorasanRazavi:                return 'خراسان رضوی';
            case self::KhorasanShomali:               return 'خراسان شمالی';
            case self::Khoozestan:                    return 'خوزستان';
            case self::Zanjan:                        return 'زنجان';
            case self::Semnan:                        return 'سمنان';
            case self::SistanVaBaloochestan:          return 'سیستان و بلوچستان';
            case self::Fars:                          return 'فارس';
            case self::Qazvin:                        return 'قزوین';
            case self::Qom:                           return 'قم';
            case self::Kordestan:                     return 'کردستان';
            case self::Kerman:                        return 'کرمان';
            case self::Kermanshah:                    return 'کرمانشاه';
            case self::KohgelooyeVaBoyerAhmad:        return 'کهگلویه و بویراحمد';
            case self::Golestan:                      return 'گلستان';
            case self::Gilan:                         return 'گیلان';
            case self::Lorestan:                      return 'لرستان';
            case self::Mazandaran:                    return 'مازندران';
            case self::Markazi:                       return 'مرکزی';
            case self::Hormozgan:                     return 'هرمزگان';
            case self::Hamedan:                       return 'همدان';
            case self::Yazd:                          return 'یزد';
            default:                                  return 'نامعلوم';
        }
    }

}
