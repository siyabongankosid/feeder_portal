<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //dashboard
    public function index(){
        return view('admin.dashboard');
    }

    //settings
    public function settings(){
        $setting = Setting::first();
        $activeTab = 'schedule';
        if($setting && $setting->auto_refill_enabled){
            $activeTab = 'auto';
        }
        return view('admin.settings', compact('setting', 'activeTab'));
    }

    function addSettings(Request $request)
{
    $request->validate([
        'scheduled_time'      => 'nullable',
        'schedule_threshold'  => 'nullable|numeric|min:0|max:100',
        'schedule_enabled'    => 'boolean',
        'auto_enabled'        => 'boolean',
        'low_level_threshold' => 'nullable|numeric|min:0|max:100',
    ]);

    if ($request->schedule_enabled) {
        $data = [
            'scheduled_time'      => $request->scheduled_time,
            'low_level_threshold' => $request->schedule_threshold,
            'schedule_enabled'    => true,
            'auto_refill_enabled' => false,
        ];
        $message = 'Schedule settings saved successfully';
    } else {
        $data = [
            'low_level_threshold' => $request->low_level_threshold,
            'schedule_enabled'    => false,
            'auto_refill_enabled' => true,
            'scheduled_time'      => null,
            'schedule_threshold'  => null,
        ];
        $message = 'Auto-refill settings saved successfully';
    }

    // Updates the existing row if it exists, otherwise creates it
    Setting::updateOrCreate(['id' => 1], $data);

    return redirect()->route('settings')->with('success', $message);
}

    function updateSettings(Request $request){
        $request->validate([
            'scheduled_time',
            'schedule_threshold' => 'numeric|min:0|max:100',

        ]);
    }
}
