<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BranchOpeningPv extends Model
{
    use HasFactory;

    protected $table = 'branch_pvs';

    protected $fillable = [
        'public_id',
        'branch_id',
        'institution_id',
        'specialite_id',
        'wilaya_id',
        'academic_year_id',
        'pv_number',
        'pv_date',
        'qualification_level',
        'training_start_date',
        'training_end_date',
        'training_organization_mode',
        'management_mode',
        'branch_manager',
        'foreign_trainees_count',
        'special_needs_count',
        'total_trainees',
        'female_trainees',
        'snapshot_data',
        'status',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'pv_date' => 'date',
        'training_start_date' => 'date',
        'training_end_date' => 'date',
        'approved_at' => 'datetime',
        'snapshot_data' => 'array',
        'foreign_trainees_count' => 'integer',
        'special_needs_count' => 'integer',
        'total_trainees' => 'integer',
        'female_trainees' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function ($pv) {
            if (empty($pv->public_id)) {
                $pv->public_id = (string) Str::uuid();
            }
        });
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function specialite(): BelongsTo
    {
        return $this->belongsTo(Specialite::class);
    }

    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
