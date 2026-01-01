<?php

namespace Emamie\Trader\Helpers;

use Emamie\Trader\Models\Site;
use Illuminate\Http\Request;

class RlsHelper
{
    /**
     * Get the current site from request
     *
     * @param Request|null $request
     * @return Site|null
     */
    public static function getCurrentSite(?Request $request = null): ?Site
    {
        $request = $request ?? request();
        return $request->attributes->get('trader_site');
    }

    /**
     * Get the current site ID from request
     *
     * @param Request|null $request
     * @return string|null
     */
    public static function getCurrentSiteId(?Request $request = null): ?string
    {
        $request = $request ?? request();
        return $request->attributes->get('trader_site_id');
    }

    /**
     * Check if current site is main domain
     *
     * @param Request|null $request
     * @return bool
     */
    public static function isMainDomain(?Request $request = null): bool
    {
        $site = self::getCurrentSite($request);
        return $site && $site->isMainDomain();
    }
}

