<?php

namespace App\Http\Controllers;

use App\Models\FeedingLog;
use App\Models\SensorReading;
use App\Models\Setting;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    //dashboard
    public function index(){
        $latestLog = SensorReading::latest()->first();
        $feedingLogs = SensorReading::latest()->take(10)->get();
        $lastDispensed = FeedingLog::whereIn('trigger_type', ['SCHEDULED', 'AUTO_REFILL'])->latest()->first();

        //--analytics--------
        //feed per day gor last 7 days
        $feedsPerDay = FeedingLog::whereIn('trigger_type', ['SCHEDULED', 'AUTO_REFILL'])
        ->where('created_at', '>=', now()->subDays(7))
        ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        //yesterday's feed count
        $yesterdayCount = FeedingLog::whereIn('trigger_type', ['SCHEDULED', 'AUTO_REFILL'])
        ->whereDate('created_at', now()->subDay())
        ->count();

        //today's feed count
        $todayCount = FeedingLog::whereIn('trigger_type', ['SCHEDULED', 'AUTO_REFILL'])
        ->whereDate('created_at', now())
        ->count();

        //feeding time distrubution (hour of day)
        $timeDistribution = FeedingLog::whereIn('trigger_type', ['SCHEDULED', 'AUTO_REFILL'])
        ->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
        ->groupBy('hour')
        ->orderBy('hour')
        ->get();

        //feed level over last 24h
        $levelHistory = SensorReading::where('created_at', '>=', now()->subHours(24))
        ->orderBy('created_at')
        ->get(['feed_level', 'created_at']);

        //average feed level
        $avgLevel = SensorReading::avg('feed_level');
        return view('admin.dashboard', compact('latestLog', 'feedingLogs', 'lastDispensed', 'feedsPerDay', 'yesterdayCount', 'todayCount', 'timeDistribution', 'levelHistory', 'avgLevel'));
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

    function history(){
    $feedingLogs = FeedingLog::orderBy('created_at', 'desc')
        ->when(request('type'), fn($q, $type) => $q->where('trigger_type', $type))
        ->paginate(15);

    return view('admin.history', compact('feedingLogs'));
}
}
