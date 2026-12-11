<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\UpdateSettingsRequest;
use App\Models\Setting;
use App\Mails\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class SettingController extends Controller
{
    public function index(): View
    {
        $this->authorize('manage-settings');

        $allSettings = Setting::all();
        $settings = [];
        foreach ($allSettings as $setting) {
            $settings[$setting->key] = $setting->value;
        }

        $providers = array_keys(Mail::getAvailableProviders());

        return view('admin.settings.index', compact('settings', 'providers'));
    }

    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $checkboxKeys = [
            'require_approval_kits',
            'require_approval_itens',
            'email_notifications',
            'notify_on_reservation',
            'notify_on_issue',
            'google_oauth_enabled',
        ];

        $settings = $request->validated('settings');

        foreach ($checkboxKeys as $key) {
            if (! isset($settings[$key])) {
                $settings[$key] = '0';
            }
        }

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Configurações atualizadas com sucesso.');
    }
}
