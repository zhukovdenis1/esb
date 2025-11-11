<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $schedule_id
 * @property string|null $url
 * @property string|null $record_url
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * @property-read Schedule $schedule
 */
class RemoteScheduleDetail extends Model
{
    use HasFactory;

    protected $primaryKey = 'schedule_id';
    public $incrementing = false;

    protected $fillable = [
        'schedule_id',
        'url',
        'record_url',
    ];

    protected $casts = [
        'schedule_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}
