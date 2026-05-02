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
        return view('admin.settings');
    }

    function addSettings(Request $request){
        $request->validate([
            'scheduled_time',
            'schedule_threshold' => 'numeric|min:0|max:100',
            'schedule_enabled' => 'boolean',
            'auto_enabled' => 'boolean',
            'low_level_threshold' => 'numeric|min:0|max:100',
        ]);
        if($request->schedule_enabled){
            $settings = new Setting();
            $settings->scheduled_time = $request->scheduled_time;
            $settings->low_level_threshold = $request->schedule_threshold;
            $settings->schedule_enabled = true;
            $settings->auto_refill_enabled = false;
            if($settings->save()){
                return redirect()->route('settings')->with('success', 'Scheduled settings saved successfully');
            }
                return redirect()->route('settings')->with('error', 'Failed to save scheduled settings');
        }else{
            $settings = new Setting();
            $settings->low_level_threshold = $request->low_level_threshold;
            $settings->schedule_enabled = false;
            $settings->auto_refill_enabled = true;
            if($settings->save()){
                return redirect()->route('settings')->with('success', 'Auto-refill settings saved successfully');
            }
                return redirect()->route('settings')->with('error', 'Failed to save auto-refill settings');    
        }
    }

    function updateSettings(Request $request){
        $request->validate([
            'scheduled_time',
            'schedule_threshold' => 'numeric|min:0|max:100',

        ]);
    }
}
