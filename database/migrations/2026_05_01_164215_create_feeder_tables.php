<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->time('scheduled_time')->default('08:00:00')->nullable();// Time for scheduled feed
            $table->float('low_level_threshold')->default(10.0); // % level to trigger auto-refill
            $table->boolean('schedule_enabled')->default(true);
            $table->boolean('auto_refill_enabled')->default(false);
            $table->timestamps();
        });
    
        Schema::create('feeding_logs', function (Blueprint $table) {
            $table->id();
            $table->string('trigger_type'); // 'SCHEDULED' or 'AUTO_REFILL'
            $table->float('feed_level_at_time');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('feeding_logs');
    }
};
