<?php

use Carbon\Carbon;
use Morilog\Jalali\CalendarUtils;

function jalali_date($datetime): ?string {
    if (!$datetime) return null;
    return jdate($datetime)->format('Y-m-d');
}

function jalali_datetime($datetime): ?string {
    if (!$datetime) return null;
    return jdate($datetime)->format('Y-m-d - H:i');
}

function jalali_date_format1($datetime): ?string {
    if (!$datetime) return null;
    return jdate($datetime)->format('j F Y'); //13 فروردین 1399
}

function jalali_date_format2($datetime): ?string {
    if (!$datetime) return null;
    return jdate($datetime)->format('Ymd'); //13990113
}

function jalali_date_diff(Carbon $datetime, int $now_threshold = 60): string {

    if ($datetime->diffInSeconds() < $now_threshold) return 'همین‌الان!';

    if ($datetime->isToday()) return 'امروز ساعت ' . $datetime->format('H:i');

    if ($datetime->isYesterDay()) return 'دیروز ساعت ' . $datetime->format('H:i');

    if ($datetime->toDateString() === now()->subDays(2)->toDateString()) return 'پریروز ساعت ' . $datetime->format('H:i');

    return jdate($datetime)->format('H:i ساعت Y/m/d');

}

//========================

function gregorian_date($date, $input_separator="-", $output_separator ="-"): ?string {
    if (!$date) return null;
    $explode = explode($input_separator,$date);
    if(count($explode) == 3){
        $gregorian =  CalendarUtils::toGregorian($explode[0],$explode[1],$explode[2]);

        //Day conversion
        if(strlen($gregorian[2]) === 1 ){
            $gregorian[2] = '0' . $gregorian[2];
        }

        //Month conversion
        if(strlen($gregorian[1]) === 1 ){
            $gregorian[1] = '0' . $gregorian[1];
        }

        return $gregorian[0].$output_separator.$gregorian[1].$output_separator.$gregorian[2];
    }else{
        return $date;
    }
}
