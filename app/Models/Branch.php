<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id',
        'institution_id',
        'specialite_id',
        'academic_year_id',
        'code',
        'name',
        'capacity',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function ($branch) {
            if (empty($branch->public_id)) {
                $branch->public_id = (string) Str::uuid();
            }
        });
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function specialite(): BelongsTo
    {
        return $this->belongsTo(Specialite::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function pvs(): HasMany
    {
        return $this->hasMany(BranchOpeningPv::class);
    }
}
