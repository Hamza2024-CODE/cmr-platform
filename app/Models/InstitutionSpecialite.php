<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionSpecialite extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution_id', 'specialite_id', 'total_capacity', 'available_seats', 'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'total_capacity' => 'integer',
        'available_seats' => 'integer',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function specialite(): BelongsTo
    {
        return $this->belongsTo(Specialite::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeWithSeats($query)
    {
        return $query->where('available_seats', '>', 0);
    }

    /**
     * Atomically decrement available seats using DB-level locking.
     * Must be called inside DB::transaction().
     */
    public function decrementSeat(): bool
    {
        $locked = static::lockForUpdate()->find($this->id);

        if (! $locked || $locked->available_seats <= 0) {
            return false;
        }

        $locked->decrement('available_seats');
        $this->refresh();

        return true;
    }
}
