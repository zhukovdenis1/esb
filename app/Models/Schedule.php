<?php

namespace App\Models;

use App\Models\Discipline;
use App\Models\Group;
use App\Models\LessonPlan;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property \Carbon\Carbon|null $date_time
 * @property int|null $discipline_id
 * @property int|null $profile_id
 * @property string|null $title
 * @property int $duration
 * @property string|null $note
 * @property bool $is_cancel
 * @property string|null $type
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<Group> $groups
 * @property-read RemoteScheduleDetail|null $remoteDetail
 * @property-read UnremoteScheduleDetail|null $unremoteDetail
 */
class Schedule extends Model
{
    use HasFactory;

    protected $table = 'schedule';

    protected $fillable = [
        'date_time',
        'discipline_id',
        'profile_id',
        'title',
        'duration',
        'note',
        'is_cancel',
        'type',
    ];

    protected $casts = [
        'id' => 'integer',
        'date_time' => 'datetime',
        'discipline_id' => 'integer',
        'profile_id' => 'integer',
        'duration' => 'integer',
        'is_cancel' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];


    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_schedule');
    }

    public function remote_details(): HasOne
    {
        return $this->hasOne(RemoteScheduleDetail::class, 'schedule_id');
    }

    public function unremote_details(): HasOne
    {
        return $this->hasOne(UnremoteScheduleDetail::class, 'schedule_id');
    }

    public function lessonPlan(): HasOne
    {
        return $this->hasOne(LessonPlan::class);
    }

  public function profile(): belongsTo
  {
    return $this->belongsTo(Profile::class);
  }

  public function discipline(): belongsTo
  {
    return $this->belongsTo(Discipline::class);
  }
}
