<?php

namespace App\Http\Controllers;

use App\Models\FeedingLog;
use App\Models\SensorReading;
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
    public function storeFeedLevel(Request $request)
    {
        $request->validate([
            'level_percent' => 'required|numeric|min:0|max:100',
        ]);

        SensorReading::create([
            'type'          => 'level',
            'feed_level' => $request->level_percent,
        ]);

        return response()->json(['status' => 'ok']);
    }

    public function getStatus()
    {
        $latest = SensorReading::latest()->first();

        $online = false;
        $lastSeen = null;

        if ($latest) {
            $lastSeen = $latest->created_at;
            $online = $lastSeen->diffInMinutes(now()) < 2;
        }

        return response()->json([
            'online'        => $online,
            'last_seen'     => $lastSeen?->format('D, g:i A'),
            'level'         => $latest?->feed_level,
            'trigger'       => $latest?->trigger_type,
            'last_dispensed' => FeedingLog::latest()->first()?->created_at->format('D, g:i A') ?? 'Never',
        ]);
    }

    public function getPredictions()
    {
        // Get level readings from last 7 days ordered by time
        $readings = SensorReading::where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at')
            ->get(['feed_level', 'created_at']);

        // ── Find eating windows (level drops > 5% between readings) ──
        $eatingHours   = array_fill(0, 24, 0);
        $inactiveHours = array_fill(0, 24, 0);

        for ($i = 1; $i < count($readings); $i++) {
            $prev = $readings[$i - 1];
            $curr = $readings[$i];

            // Only compare readings within 5 minutes of each other
            $minutesDiff = $prev->created_at->diffInMinutes($curr->created_at);
            if ($minutesDiff > 5) continue;

            $drop = $prev->feed_level - $curr->feed_level;
            $hour = $curr->created_at->hour;

            if ($drop > 3) {
                // Level dropped — chickens eating
                $eatingHours[$hour]++;
            } elseif (abs($drop) <= 1) {
                // Level stable — no activity
                $inactiveHours[$hour]++;
            }
        }

        // Find peak eating hour
        $peakEatingHour = array_search(max($eatingHours), $eatingHours);

        // ── Predict next dispense ──
        // Calculate average consumption rate (% per hour)
        $totalDrop  = 0;
        $totalHours = 0;
        $dispenses  = FeedingLog::whereIn('trigger_type', ['SCHEDULED', 'AUTO_REFILL'])
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at')
            ->get();

        // Average time between dispenses in hours
        $avgHoursBetweenDispenses = null;
        if ($dispenses->count() > 1) {
            $totalMinutes = 0;
            for ($i = 1; $i < count($dispenses); $i++) {
                $totalMinutes += $dispenses[$i - 1]->created_at->diffInMinutes($dispenses[$i]->created_at);
            }
            $avgMinutes = $totalMinutes / ($dispenses->count() - 1);
            $avgHoursBetweenDispenses = round($avgMinutes / 60, 1);
        }

        // Current level
        $currentLevel = SensorReading::latest()->first()?->feed_level ?? 0;

        // Get low level threshold from settings
        $threshold = Setting::first()?->low_level_threshold ?? 15;

        // Estimate hours until next dispense based on avg consumption
        $hoursUntilDispense = null;
        if ($avgHoursBetweenDispenses && $dispenses->count() > 0) {
            $lastDispense = $dispenses->last()->created_at;
            $hoursSinceLast = $lastDispense->diffInHours(now());
            $hoursUntilDispense = max(0, round($avgHoursBetweenDispenses - $hoursSinceLast, 1));
        }

        return response()->json([
            'eating_hours'              => $eatingHours,
            'inactive_hours'            => $inactiveHours,
            'peak_eating_hour'          => $peakEatingHour,
            'peak_eating_hour_label'    => $this->formatHour($peakEatingHour),
            'avg_hours_between_dispenses' => $avgHoursBetweenDispenses,
            'hours_until_next_dispense' => $hoursUntilDispense,
            'current_level'             => $currentLevel,
            'threshold'                 => $threshold,
            'total_dispenses_7d'        => $dispenses->count(),
        ]);
    }

    private function formatHour(int $hour): string
    {
        $suffix = $hour < 12 ? 'AM' : 'PM';
        $h      = $hour % 12 === 0 ? 12 : $hour % 12;
        return "{$h}:00 {$suffix}";
    }
    // ESP32 calls this whenever it actually dispenses food
    public function storeDispenseEvent(Request $request)
    {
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
