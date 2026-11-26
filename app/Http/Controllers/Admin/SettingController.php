<?php

namespace App\Http\Controllers\Admin;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends AdminController
{
    private const KEYS = ['bkash_number', 'nagad_number', 'rocket_number', 'payment_note'];

    public function edit()
    {
        $values = [];
        foreach (self::KEYS as $k) {
            $values[$k] = Setting::get($k, '');
        }

        return view('admin.settings', compact('values'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'bkash_number' => ['nullable', 'max:20'],
            'nagad_number' => ['nullable', 'max:20'],
            'rocket_number' => ['nullable', 'max:20'],
            'payment_note' => ['nullable', 'max:500'],
        ], $this->msgs());

        foreach (self::KEYS as $k) {
            Setting::put($k, trim((string) ($data[$k] ?? '')));
        }

        return back()->with('ok', __('admin.saved'));
    }
}
