<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Response;

class SettingController extends Controller
{
    public function general(): Response
    {
        $setting = Setting::where('key', 'like', 'g_%')->orderBy('key', 'asc')->get();

        return inertia('Setting/General', [
            'setting' => $setting,
        ]);
    }

    public function updateGeneral(Request $request): RedirectResponse
    {
        $request->validate([
            'site_name' => 'required|string',
            'site_address' => 'required|string',
            'whatsapp_url' => 'required|url',
            'logo' => 'nullable|image',
            'slide1' => 'nullable|image',
            'slide2' => 'nullable|image',
        ]);

        DB::beginTransaction();
        Setting::where('key', 'G_SITE_NAME')->update(['value' => $request->site_name]);
        Setting::where('key', 'G_SITE_ADDRESS')->update(['value' => $request->site_address]);
        Setting::where('key', 'G_WHATSAPP_URL')->update(['value' => $request->whatsapp_url]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $file->store('uploads', 'public');
            Setting::where('key', 'G_SITE_LOGO')->update(['value' => $file->hashName('uploads')]);
        }

        if ($request->hasFile('slide1')) {
            $file = $request->file('slide1');
            $file->store('uploads', 'public');
            Setting::where('key', 'G_LANDING_SLIDE_1')->update(['value' => $file->hashName('uploads')]);
        }
        if ($request->hasFile('slide2')) {
            $file = $request->file('slide2');
            $file->store('uploads', 'public');
            Setting::where('key', 'G_LANDING_SLIDE_2')->update(['value' => $file->hashName('uploads')]);
        }
        DB::commit();

        Cache::flush();

        return redirect()->route('setting.general')
            ->with('message', ['type' => 'success', 'message' => 'Tersimpan']);
    }

    public function payment(): Response
    {
        $setting = Setting::where('key', 'like', 'midtrans%')
            ->orderBy('key', 'asc')
            ->get();

        return inertia('Setting/Payment', [
            'setting' => $setting,
            'midtrans_notification_url' => route('api.notification.payment'),
        ]);
    }

    public function updatePayment(Request $request): RedirectResponse
    {
        $request->validate([
            'midtrans_client_key' => 'required|string|max:255',
            'midtrans_server_key' => 'required|string|max:255',
            'midtrans_merchant_id' => 'required|string|max:255',
            'midtrans_logo_file' => 'nullable|image',
        ]);

        DB::beginTransaction();
        foreach ($request->except(['midtrans_logo_file']) as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }

        if ($request->hasFile('midtrans_logo_file')) {
            $file = $request->file('midtrans_logo_file');
            $file->store('uploads', 'public');
            Setting::where('key', 'midtrans_logo')->update(['value' => $file->hashName('uploads')]);
        }

        DB::commit();

        Cache::flush();

        return redirect()->route('setting.payment')
            ->with('message', ['type' => 'success', 'message' => 'Tersimpan']);
    }

}
