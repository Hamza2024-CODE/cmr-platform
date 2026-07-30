<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilaya extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'integer';

    protected $fillable = [
        'id',
        'code',
        'name_ar',
        'name_fr',
        'parent_wilaya_id',
        'directorate_name_ar',
        'directorate_name_fr',
        'active',
        'registration_open',
    ];

    protected $casts = [
        'active' => 'boolean',
        'registration_open' => 'boolean',
    ];

    public function parentWilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class, 'parent_wilaya_id');
    }

    public function childWilayas(): HasMany
    {
        return $this->hasMany(Wilaya::class, 'parent_wilaya_id');
    }

    public function institutions(): HasMany
    {
        return $this->hasMany(Institution::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeRegistrationOpen($query)
    {
        return $query->where('active', true)->where('registration_open', true);
    }
}
