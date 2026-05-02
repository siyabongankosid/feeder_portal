<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class FeedingLog
 * 
 * @property int $id
 * @property string $trigger_type
 * @property float $feed_level_at_time
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class FeedingLog extends Model
{
	protected $table = 'feeding_logs';

	protected $casts = [
		'feed_level_at_time' => 'float'
	];

	protected $fillable = [
		'trigger_type',
		'feed_level_at_time'
	];
}
