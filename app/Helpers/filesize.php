<?php

use Illuminate\Support\Facades\File;

function Byte_to_KB($byte) {
    return $byte / 1024;
}

function Byte_to_MB($byte) {
    return $byte / 1024 / 1024;
}

function KB_to_Byte($KB) {
    return $KB * 1024;
}

function MB_to_Byte($MB) {
    return $MB * 1024;
}

function is_filesize_greater_than($file, $size, $unit) {

    switch ($unit){
        case 'B':
            $maxsize_in_byte = $size; break;
        case 'KB':
            $maxsize_in_byte = $size * 1024; break;
        case 'MB':
            $maxsize_in_byte = $size * 1024 * 1024; break;
        case 'GB':
            $maxsize_in_byte = $size * 1024 * 1024 * 1024; break;
        default:
            $maxsize_in_byte = 0;
    }

    return File::size($file) > $maxsize_in_byte;

}

function bytes_to_human($bytes) {

    $units = ['B', 'KB', 'MB', 'GB', 'TB', 'PB'];
    for ($i = 0; $bytes > 1024; $i++) {
        $bytes /= 1024;
    }
    return round($bytes, 1) . ' ' . $units[$i];

}
