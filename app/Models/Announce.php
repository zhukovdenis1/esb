<?php

namespace App\Models;

use App\Models\AnnounceType;
use App\Models\Group;
use App\Models\Profile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announce extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'text',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'bool',
        ];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(AnnounceType::class, 'announce_type_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Profile::class, 'profile_id');
    }

    public function readers()
    {
        return $this->belongsToMany(Profile::class, 'announce_profile')->withTimestamps();
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'announce_group')->withTimestamps();
    }
}
