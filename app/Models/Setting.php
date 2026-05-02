<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Setting
 * 
 * @property int $id
 * @property Carbon $scheduled_time
 * @property float $low_level_threshold
 * @property bool $schedule_enabled
 * @property bool $auto_refill_enabled
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Setting extends Model
{
	protected $table = 'settings';

	protected $casts = [
		'scheduled_time' => 'datetime',
		'low_level_threshold' => 'float',
		'schedule_enabled' => 'bool',
		'auto_refill_enabled' => 'bool'
	];

	protected $fillable = [
		'scheduled_time',
		'low_level_threshold',
		'schedule_enabled',
		'auto_refill_enabled'
	];
}
