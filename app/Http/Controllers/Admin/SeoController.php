<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index()
    {
        $settings = SeoSetting::allSettings();
        return view('admin.seo.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $keys = [
            'site_title', 'meta_description', 'meta_keywords',
            'og_image', 'google_analytics_id', 'facebook_pixel_id', 'tiktok_pixel_id',
        ];

        foreach ($keys as $key) {
            if ($request->has($key)) {
                SeoSetting::setValue($key, $request->input($key));
            }
        }

        return redirect()->route('admin.seo.index')->with('success', __('تم حفظ إعدادات SEO'));
    }
}
