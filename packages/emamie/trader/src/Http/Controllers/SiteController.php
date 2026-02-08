<?php

namespace Emamie\Trader\Http\Controllers;

use Emamie\Trader\Classes\ApiResponseClass;
use Emamie\Trader\Http\Controllers\Controller;
use Emamie\Trader\Models\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Exception;

class SiteController extends Controller
{
    /**
     * Get site settings/information
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function settings(Request $request): JsonResponse
    {
        try {
            // Get site from middleware
            $site = $request->attributes->get('trader_site');
            
            if (!$site) {
                return ApiResponseClass::sendResponse([], 'سایت یافت نشد.', 404);
            }

            return ApiResponseClass::sendResponse([
                'site' => [
                    'id' => $site->id,
                    'domain' => $site->domain,
                    'site_title' => $site->site_title,
                    'main_slogan' => $site->main_slogan,
                    'sub_slogan' => $site->sub_slogan,
                    'logo' => $site->logo,
                    'logo_url' => $site->logo_url,
                    'primary_color' => $site->primary_color,
                    'primary_complementary_color' => $site->primary_complementary_color,
                    'secondary_color' => $site->secondary_color,
                    'secondary_complementary_color' => $site->secondary_complementary_color,
                    'whatsapp_number' => $site->whatsapp_number,
                ]
            ], '', 200);

        } catch (Exception $e) {
            Log::error('Failed to get site settings', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return ApiResponseClass::sendResponse([], 'خطا در دریافت اطلاعات سایت: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Update site information (logo, title, colors, whatsapp number)
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request): JsonResponse
    {
        try {
            // Get site from middleware
            $site = $request->attributes->get('trader_site');
            
            if (!$site) {
                return ApiResponseClass::sendResponse([], 'سایت یافت نشد.', 404);
            }

            $updateData = [];

            // Update site title if provided
            if ($request->has('site_title')) {
                $updateData['site_title'] = $request->input('site_title');
            }

            // Update main slogan if provided
            if ($request->has('main_slogan')) {
                $updateData['main_slogan'] = $request->input('main_slogan');
            }

            // Update sub slogan if provided
            if ($request->has('sub_slogan')) {
                $updateData['sub_slogan'] = $request->input('sub_slogan');
            }

            // Update primary color if provided
            if ($request->has('primary_color')) {
                $updateData['primary_color'] = $request->input('primary_color');
            }

            // Update primary complementary color if provided
            if ($request->has('primary_complementary_color')) {
                $updateData['primary_complementary_color'] = $request->input('primary_complementary_color');
            }

            // Update secondary color if provided
            if ($request->has('secondary_color')) {
                $updateData['secondary_color'] = $request->input('secondary_color');
            }

            // Update secondary complementary color if provided
            if ($request->has('secondary_complementary_color')) {
                $updateData['secondary_complementary_color'] = $request->input('secondary_complementary_color');
            }

            // Update WhatsApp number if provided
            if ($request->has('whatsapp_number')) {
                $updateData['whatsapp_number'] = $request->input('whatsapp_number');
            }

            // Handle logo upload if provided
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                
                // Validate file type
                $allowedMimes = ['image/jpeg', 'image/png', 'image/svg+xml', 'image/gif', 'image/webp'];
                if (!in_array($file->getMimeType(), $allowedMimes)) {
                    return ApiResponseClass::sendResponse([], 'فرمت فایل لوگو معتبر نیست. فرمت‌های مجاز: JPEG, PNG, SVG, GIF, WebP', 400);
                }

                // Validate file size (max 5MB)
                if ($file->getSize() > 5 * 1024 * 1024) {
                    return ApiResponseClass::sendResponse([], 'حجم فایل لوگو نباید بیشتر از 5 مگابایت باشد.', 400);
                }

                // Delete old logo if exists
                if ($site->logo && Storage::disk('public')->exists($site->logo)) {
                    Storage::disk('public')->delete($site->logo);
                }

                // Store new logo
                $logoPath = $file->store('sites', 'public');
                $updateData['logo'] = $logoPath;
            }

            // Update site if there's data to update
            if (!empty($updateData)) {
                $site->update($updateData);
                
                Log::info('Site updated', [
                    'site_id' => $site->id,
                    'updated_fields' => array_keys($updateData),
                ]);

                return ApiResponseClass::sendResponse([
                    'site' => [
                        'id' => $site->id,
                        'domain' => $site->domain,
                        'site_title' => $site->site_title,
                        'main_slogan' => $site->main_slogan,
                        'sub_slogan' => $site->sub_slogan,
                        'logo' => $site->logo,
                        'logo_url' => $site->logo_url,
                        'primary_color' => $site->primary_color,
                        'primary_complementary_color' => $site->primary_complementary_color,
                        'secondary_color' => $site->secondary_color,
                        'secondary_complementary_color' => $site->secondary_complementary_color,
                        'whatsapp_number' => $site->whatsapp_number,
                    ]
                ], 'اطلاعات سایت با موفقیت به‌روزرسانی شد.', 200);
            }

            return ApiResponseClass::sendResponse([], 'هیچ فیلدی برای به‌روزرسانی ارسال نشده است.', 400);

        } catch (Exception $e) {
            Log::error('Failed to update site', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return ApiResponseClass::sendResponse([], 'خطا در به‌روزرسانی اطلاعات سایت: ' . $e->getMessage(), 500);
        }
    }
}

