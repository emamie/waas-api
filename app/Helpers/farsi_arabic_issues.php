<?php

function to_en_numeric(?string $string): ?string {
    if (is_null($string)) return null;
    if (empty($string) && $string !== '0') return '';
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١','٠'];
    $english= range(0, 9);
    $convertedPersianNums = str_replace($persian, $english, $string);
    return str_replace($arabic, $english, $convertedPersianNums);
}

function to_fa_numeric(?string $string): ?string {
    if (is_null($string)) return null;
    if (empty($string) && $string !== '0') return '';
    $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
    $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١','٠'];
    $english= range(0, 9);
    $convertedEnglishNums = str_replace($english, $persian, $string);
    return str_replace($arabic, $persian, $convertedEnglishNums);
}

function to_fa_letter(?string $string): ?string {
    if (is_null($string)) return null;
    if (empty($string) && $string !== '0') return '';
    $arabic_letters = ['ي', 'ك', 'ؤ', 'ۀ'];
    $persian_letters = ['ی', 'ک', 'و', 'ه'];
    return str_replace($arabic_letters, $persian_letters, $string);
}

function no_width_to_full_width_space($string): ?string {
    return str_replace('‌', ' ', $string);
}
