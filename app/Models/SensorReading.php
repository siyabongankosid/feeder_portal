<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SensorReading
 * 
 * @property int $id
 * @property float $feed_level
 * @property Carbon $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class SensorReading extends Model
{
	protected $table = 'sensor_readings';

	protected $casts = [
		'feed_level' => 'float'
	];

	protected $fillable = [
		'feed_level'
	];
}
