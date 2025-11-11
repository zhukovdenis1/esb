<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $group_id
 * @property int|null $specialty_id
 * @property string|null $edu_form
 * @property string|null $level
 * @property int|null $faculty_id
 * @property int|null $education_profile_id
 * @property string|null $decree
 * @property string|null $decree_num
 * @property string|null $decree_date
 * @property array|null $files
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 *
 * @property-read Group $group
 * @property-read Specialty|null $specialty
 * @property-read Faculty|null $faculty
 * @property-read EducationProfile|null $educationProfile
 */
class GroupDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'group_id';
    public $incrementing = false;

    protected $fillable = [
        'group_id',
        'specialty_id',
        'edu_form',
        'level',
        'faculty_id',
        'education_profile_id',
        'decree',
        'decree_num',
        'decree_date',
        'files',
    ];

    protected $casts = [
        'group_id' => 'integer',
        'specialty_id' => 'integer',
        'faculty_id' => 'integer',
        'education_profile_id' => 'integer',
        'decree_date' => 'date',
        'files' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, );
    }

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function educationProfile(): BelongsTo
    {
        return $this->belongsTo(EducationProfile::class);
    }
}
