<?php

namespace App\Http\Controllers;

use App\Models\FeedingLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class FeederController extends Controller
{
    //ESP32 calls this every ~60s to know what mode/thresholds to use
    public function getSettings(Request $request)
    {
        $settings = Setting::first();
        if (!$settings) {
            return response()->json(['error' => 'No settings configured']);
        }
        return response()->json([
            'scheduled_time' => $settings->scheduled_time,
            'low_level_threshold' => $settings->low_level_threshold,
            'schedule_enabled' => (bool) $settings->schedule_enabled,
            'auto_refill_enabled' => (bool) $settings->auto_refill_enabled
        ]);
    }

    // ESP32 calls this every ~30s with the current food level reading
    public function storeFeedLevel(Request $request){
        $request->validate([
            'level_percent' => 'required|numeric|min:0|max:100',
        ]);
        FeedingLog::create([
            'trigger_type' => 'level',
            'feed_level_at_time' => $request->level_percent,
        ]);
        return response()->json(['status' => 'ok']);
    }

    // ESP32 calls this whenever it actually dispenses food
    public function storeDispenseEvent(Request $request){
        $request->validate([
            'trigger' => 'required|in:SCHEDULED,AUTO_REFILL',
            'level_percent' => 'nullable|numeric|min:0|max:100',
        ]);
        FeedingLog::create([
            'trigger_type' => $request->trigger,
            'feed_level_at_time' => $request->level_percent ?? 0,
        ]);
        return response()->json(['status' => 'ok']);

    }
}
