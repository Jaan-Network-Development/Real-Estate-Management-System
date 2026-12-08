<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Tenancy;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class SettingController extends Controller
{
    private const KEYS = ['site_name', 'currency', 'contact_email', 'timezone', 'annual_sales_target', 'inquiry_retention_months'];

    public function index(): View
    {
        $settings = collect(self::KEYS)->mapWithKeys(fn (string $key) => [$key => Setting::get($key)]);

        return view('admin.settings.index', [
            'settings' => $settings,
            'inquiryFormUrl' => URL::signedRoute('enquiry.create', ['agency' => Tenancy::id()]),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'currency' => ['required', 'string', 'max:10'],
            'contact_email' => ['required', 'email', 'max:255'],
            'timezone' => ['required', 'string', 'max:255'],
            'annual_sales_target' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'inquiry_retention_months' => ['nullable', 'integer', 'min:6', 'max:120'],
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Settings saved.');
    }
}
