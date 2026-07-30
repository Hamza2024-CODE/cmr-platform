<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'wilaya_id', 'code', 'name_ar', 'name_fr',
        'address', 'phone', 'email', 'total_capacity', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'total_capacity' => 'integer',
    ];

    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function specialites(): BelongsToMany
    {
        return $this->belongsToMany(Specialite::class, 'institution_specialites')
            ->withPivot(['total_capacity', 'available_seats', 'active'])
            ->withTimestamps();
    }

    public function institutionSpecialites(): HasMany
    {
        return $this->hasMany(InstitutionSpecialite::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeInWilaya($query, int $wilayaId)
    {
        return $query->where('wilaya_id', $wilayaId);
    }
}
