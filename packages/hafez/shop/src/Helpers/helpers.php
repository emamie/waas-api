<?php

if (!function_exists('shop_version')) {
    /**
     * Get the Shop package version
     *
     * @return string
     */
    function shop_version(): string
    {
        return config('shop.version', '1.0.0');
    }
}
