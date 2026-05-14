<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Queue Management System'),
            'site_logo' => Setting::get('site_logo'),
            'display_video' => Setting::get('display_video'),
            'kiosk_background' => Setting::get('kiosk_background'),
            'printer_name' => Setting::get('printer_name'),
            'ticket_width' => Setting::get('ticket_width', '80'),
            'ticket_height' => Setting::get('ticket_height', '150'),
        ];

        // Fetch 5 announcement tickers
        for ($i = 1; $i <= 5; $i++) {
            $settings["display_ticker_$i"] = Setting::get("display_ticker_$i", ($i == 1 ? 'Welcome to our facility! Please wait for your number to be called.' : ''));
        }

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [
            'site_name' => 'required|string|max:255',
            'site_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'display_video' => 'nullable|file|mimes:mp4,mov,ogg,qt|max:51200',
            'kiosk_background' => 'nullable|file|mimes:mp4,mov,ogg,qt,jpeg,png,jpg,gif|max:51200',
            'printer_name' => 'nullable|string|max:255',
            'ticket_width' => 'nullable|numeric|min:20|max:300',
            'ticket_height' => 'nullable|numeric|min:20|max:500',
        ];

        // Add rules for 5 tickers
        for ($i = 1; $i <= 5; $i++) {
            $rules["display_ticker_$i"] = 'nullable|string|max:500';
        }

        $validated = $request->validate($rules);

        Setting::set('site_name', $validated['site_name']);
        Setting::set('printer_name', $validated['printer_name']);
        Setting::set('ticket_width', $validated['ticket_width'] ?? '80');
        Setting::set('ticket_height', $validated['ticket_height'] ?? '150');

        // Update 5 tickers
        for ($i = 1; $i <= 5; $i++) {
            Setting::set("display_ticker_$i", $validated["display_ticker_$i"] ?? '');
        }

        if ($request->hasFile('site_logo')) {
            $path = $request->file('site_logo')->store('logos', 'public');
            Setting::set('site_logo', $path);
        }

        if ($request->hasFile('display_video')) {
            $path = $request->file('display_video')->store('videos', 'public');
            Setting::set('display_video', $path);
        }

        if ($request->hasFile('kiosk_background')) {
            $path = $request->file('kiosk_background')->store('kiosk', 'public');
            Setting::set('kiosk_background', $path);
        }

        return back()->with('success', 'Settings updated successfully.');
    }
}
