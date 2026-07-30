<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingsAdminController extends Controller
{
    public function index()
    {
        if (auth()->user()?->wilaya_id !== null) {
            abort(403, 'غير مسموح لمديريات التكوين بالوصول إلى إعدادات النظام الرئيسية.');
        }

        $primaryColor    = SystemSetting::get('primary_color', '#0A3D91');
        $skyColor        = SystemSetting::get('sky_color', '#6EC2E6');
        $ministryTitle   = SystemSetting::get('ministry_header_title', 'وزارة التكوين والتعليم المهنيين');
        $platformLogoUrl = SystemSetting::get('platform_logo_url', '/uploads/platform_logo.png');
        $heroSubtitle    = SystemSetting::get('hero_subtitle', 'مراكز التكوين المهني تفتح أبوابها لكل شاب من 15 إلى 16 سنة في 6 تخصصات لاكتساب مهارات حقيقية');
        $erpApiKey       = SystemSetting::get('erp_api_key', 'SAN3A-GMAO-ERP-KEY-' . strtoupper(Str::random(12)));
        $heroPosterUrl   = SystemSetting::get('hero_poster_url', '/hero.png');
        $certBgUrl       = SystemSetting::get('cert_bg_url', '/images/cert_bg.jpeg');
        $enableOtp       = SystemSetting::get('enable_otp_verification', '1');

        return view('admin.settings.index', compact(
            'primaryColor',
            'skyColor',
            'ministryTitle',
            'platformLogoUrl',
            'heroSubtitle',
            'erpApiKey',
            'heroPosterUrl',
            'certBgUrl',
            'enableOtp'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'primary_color'         => 'required|string|max:20',
            'sky_color'             => 'required|string|max:20',
            'ministry_header_title' => 'required|string|max:255',
            'hero_subtitle'         => 'required|string|max:1000',
            'platform_logo'         => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:5120',
            'hero_poster'           => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',
            'cert_bg_image'         => 'nullable|image|mimes:png,jpg,jpeg,webp|max:10240',
        ]);

        SystemSetting::set('primary_color', $request->primary_color, 'branding');
        SystemSetting::set('sky_color', $request->sky_color, 'branding');
        SystemSetting::set('ministry_header_title', $request->ministry_header_title, 'branding');
        SystemSetting::set('hero_subtitle', $request->hero_subtitle, 'branding');
        SystemSetting::set('enable_otp_verification', $request->has('enable_otp_verification') ? '1' : '0', 'security');

        if ($request->hasFile('platform_logo')) {
            $file = $request->file('platform_logo');
            $fileName = 'logo_custom_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fileName);
            SystemSetting::set('platform_logo_url', '/uploads/' . $fileName, 'branding');
        }

        if ($request->hasFile('hero_poster')) {
            $file = $request->file('hero_poster');
            $fileName = 'hero_custom_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fileName);
            SystemSetting::set('hero_poster_url', '/uploads/' . $fileName, 'branding');
        }

        if ($request->hasFile('cert_bg_image')) {
            $file = $request->file('cert_bg_image');
            $fileName = 'cert_bg_custom_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $fileName);
            SystemSetting::set('cert_bg_url', '/uploads/' . $fileName, 'branding');
        }

        if ($request->filled('regenerate_api_key')) {
            $newApiKey = 'SAN3A-GMAO-ERP-KEY-' . strtoupper(Str::random(16));
            SystemSetting::set('erp_api_key', $newApiKey, 'api_integration');
        }

        return back()->with('success', 'تم تحديث كافة إعدادات الهوية، ألوان اللوغو والجملة التعريفية، خيار الـ OTP، وصورة الشهادة بنجاح.');
    }

    /**
     * حفظ الأبعاد والمواضع الوطنية لشهادة التأهيل لجميع المؤسسات
     */
    public function saveCertLayout(Request $request)
    {
        $offsets = [
            'title_top_margin'   => (int) $request->input('title_top_margin', 0),
            'title_font_size'    => (int) $request->input('title_font_size', 44),
            'director_top_margin'=> (int) $request->input('director_top_margin', 18),
            'body_top_margin'    => (int) $request->input('body_top_margin', 115),
            'body_font_size'     => (float) $request->input('body_font_size', 17.5),
            'body_line_height'   => (float) $request->input('body_line_height', 1.95),
            'french_left_margin' => (int) $request->input('french_left_margin', 0),
            'french_top_margin'  => (int) $request->input('french_top_margin', 0),
            'french_font_size'  => (int) $request->input('french_font_size', 11),
            'qr_top_margin'      => (int) $request->input('qr_top_margin', 0),
            'qr_left_margin'     => (int) $request->input('qr_left_margin', 0),
            'qr_size'            => (int) $request->input('qr_size', 82),
            'sigs_top_margin'    => (int) $request->input('sigs_top_margin', 0),
            'sigs_font_size'     => (int) $request->input('sigs_font_size', 16),
            'header_top_margin'  => (int) $request->input('header_top_margin', 0),
        ];

        SystemSetting::set('cert_layout_offsets', json_encode($offsets), 'branding');

        return response()->json([
            'status'  => 'success',
            'message' => '✅ تم حفظ كافة مواضع العناصر بنجاح وتطبيقها على جميع المؤسسات.',
            'offsets' => $offsets,
        ]);
    }
}
