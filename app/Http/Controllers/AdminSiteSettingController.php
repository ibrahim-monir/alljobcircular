<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;

class AdminSiteSettingController extends Controller
{
    public function edit()
    {
        $settings = SiteSetting::current();

        return view('dashboard.site-settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_eyebrow_en' => 'required|string|max:120',
            'hero_eyebrow_bn' => 'required|string|max:120',
            'hero_title_en' => 'required|string|max:180',
            'hero_title_bn' => 'required|string|max:180',
            'hero_subtitle_en' => 'required|string|max:250',
            'hero_subtitle_bn' => 'required|string|max:250',
            'featured_jobs_heading_en' => 'required|string|max:120',
            'featured_jobs_heading_bn' => 'required|string|max:120',
            'latest_jobs_heading_en' => 'required|string|max:120',
            'latest_jobs_heading_bn' => 'required|string|max:120',
        ]);

        foreach (['hero_eyebrow', 'hero_title', 'hero_subtitle', 'featured_jobs_heading', 'latest_jobs_heading'] as $field) {
            $data[$field] = $data[$field.'_en'];
        }

        SiteSetting::current()->update($data);
        SiteSetting::setFlags(['show_sector_ribbon' => $request->boolean('show_sector_ribbon')]);

        return back()->with('success', __('Homepage content updated.'));
    }
}
