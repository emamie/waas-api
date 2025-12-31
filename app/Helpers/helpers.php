<?php

function fixMobile($mobile) {
    $pattern = '/(\+98|0)?9\d{9}/';
    $matches = array();
    preg_match($pattern, $mobile, $matches);
    if (count($matches) > 0) {
        return '0'.substr($matches[0], -10);
    }
    return null;
}