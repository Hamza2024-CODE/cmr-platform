<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Specialite extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name_ar', 'name_fr', 'description', 'icon', 'image',
        'display_order', 'min_age', 'max_age', 'max_seats', 'active',
        'branch', 'level', 'duration_value', 'duration_unit',
    ];

    protected $casts = [
        'active'        => 'boolean',
        'min_age'       => 'integer',
        'max_age'       => 'integer',
        'max_seats'     => 'integer',
        'display_order' => 'integer',
        'level'         => 'integer',
        'duration_value'=> 'integer',
    ];

    /**
     * Human-readable duration label, e.g. "24 شهراً" or "5 أيام"
     */
    public function getDurationLabelAttribute(): string
    {
        $val  = $this->duration_value ?? 0;
        $unit = $this->duration_unit ?? 'months';
        return $unit === 'days'
            ? $val . ' يوماً'
            : $val . ' شهراً';
    }

    public function institutions(): BelongsToMany
    {
        return $this->belongsToMany(Institution::class, 'institution_specialites')
            ->withPivot(['total_capacity', 'available_seats', 'active'])
            ->withTimestamps();
    }

    public function institutionSpecialites(): HasMany
    {
        return $this->hasMany(InstitutionSpecialite::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}
