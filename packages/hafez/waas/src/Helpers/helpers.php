<?php

if (!function_exists('waas_version')) {
    /**
     * Get the WAAS package version
     *
     * @return string
     */
    function waas_version(): string
    {
        return config('waas.version', '1.0.0');
    }
}

