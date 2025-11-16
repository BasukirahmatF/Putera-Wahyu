<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Setting;

class GeneralService
{
    public static function getLocale($default = null)
    {
        $locale = session()->get('locale');
        if (in_array($locale, ['en', null, ''])) {
            $locale = $default;
        }

        return $locale;
    }

    public function getEnablePayment()
    {
        $setting = Setting::getInstance();
        $midtrans_logo = $setting->setting->where('key', 'midtrans_logo')->first();

        $payments = collect();
        if ($midtrans_logo) {
            $payments->add(['name' => Setting::PAYMENT_MIDTRANS, 'logo' => $midtrans_logo->url]);
        }
    

        $customer = auth('customer')->user();

        return $payments->toArray();
    }
}
