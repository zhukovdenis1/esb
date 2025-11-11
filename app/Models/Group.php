<?php

namespace App\Models;

use App\Models\Announce;
use App\Models\Profile;
use App\Models\Assent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $name
 * @property int|null $profile_id
 * @property int|null $semester
 * @property string|null $note
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * @property-read EducationProfile|null $profile
 * @property-read GroupDetail|null $detail
 */
class Group extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'profile_id',
        'semester',
        'note',
        'curriculum_file_url',
    ];

    protected $casts = [
        'id' => 'integer',
        'profile_id' => 'integer',
        'semester' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function details(): HasOne
    {
        return $this->hasOne(GroupDetail::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Profile::class);
    }

    public function announces(): BelongsToMany
    {
        return $this->belongsToMany(Announce::class, 'announce_group')->withTimestamps();
    }

    public function sessionPlans(): HasMany
    {
        return $this->hasMany(SessionPlan::class);
    }

    public function semesters(): HasMany
    {
        return $this->HasMany(Semester::class);
    }

    public function subgroups(): HasMany
    {
        return $this->hasMany(Subgroup::class);
    }

    public function profile(): belongsTo
    {
        return $this->belongsTo(Profile::class);
    }

    public function assents()
    {
        return $this->MorphToMany(Assent::class, 'recipient', 'assent_recipients')
            ->withPivot('semester_discipline_id')
            ->withTimestamps();
    }
}
