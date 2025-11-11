<?php

namespace App\Models;

use App\Models\Discipline;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SemesterDiscipline extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'semester_id',
        'discipline_id',
        'profile_id',
        'part',
        'control_form',
        'index'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'semester_id' => 'integer',
            'discipline_id' => 'integer',
            'profile_id' => 'integer',
            'part' => 'integer',
            'control_form' => 'string',
        ];
    }

    /**
     * Get the semester that owns the semester discipline.
     */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /**
     * Get the discipline that owns the semester discipline.
     */
    public function discipline(): BelongsTo
    {
        return $this->belongsTo(Discipline::class);
    }

    /**
     * Get the profile that owns the semester discipline.
     */
    public function profile(): BelongsTo
    {
        return $this->belongsTo(Profile::class);
    }
}
