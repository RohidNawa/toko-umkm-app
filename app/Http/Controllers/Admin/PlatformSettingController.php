<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePlatformSettingRequest;
use App\Models\PlatformSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PlatformSettingController extends Controller
{
    /**
     * Display global platform configuration settings.
     */
    public function index(): View
    {
        $settings = PlatformSetting::pluck('value', 'key');

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update global platform configuration settings.
     */
    public function update(UpdatePlatformSettingRequest $request): RedirectResponse
    {
        PlatformSetting::setMany($request->validated());

        return redirect()->back()->with('success', 'Konfigurasi global platform berhasil disimpan.');
    }
}
