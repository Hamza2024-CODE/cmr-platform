<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Crypt;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'nin', 'nin_hmac', 'nin_encrypted', 'nin_last4',
        'nom_ar', 'prenom_ar', 'nom_fr', 'prenom_fr',
        'date_of_birth', 'gender', 'phone', 'email',
        'encryption_key_version',
    ];

    protected $appends = [
        'full_name_ar',
        'full_name_fr',
        'nin',
    ];

    protected $hidden = [
        'nin_encrypted', 'nin_hmac',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'encryption_key_version' => 'integer',
    ];

    // ─── NIN Attribute (Transparent Encrypt/Decrypt) ───────────────────────────

    public function getNinAttribute(): ?string
    {
        if (!empty($this->attributes['nin_encrypted'])) {
            try {
                return Crypt::decryptString($this->attributes['nin_encrypted']);
            } catch (\Throwable $e) {
                return '••••••••••••••' . ($this->attributes['nin_last4'] ?? '');
            }
        }
        return null;
    }

    public function setNinAttribute(?string $value): void
    {
        if (!empty($value)) {
            $clean = preg_replace('/\D/', '', $value);
            $this->attributes['nin_encrypted'] = Crypt::encryptString($clean);
            $this->attributes['nin_hmac'] = hash_hmac('sha256', $clean, config('app.key'));
            $this->attributes['nin_last4'] = substr($clean, -4);
        }
    }

    // ─── Display Helpers ───────────────────────────────────────────────────────

    public function getMaskedNinAttribute(): string
    {
        return '••••••••••••••' . $this->nin_last4;
    }

    public function getFullNameArAttribute(): string
    {
        return $this->nom_ar . ' ' . $this->prenom_ar;
    }

    public function getFullNameFrAttribute(): string
    {
        return strtoupper($this->nom_fr) . ' ' . ucfirst(strtolower($this->prenom_fr));
    }

    public function getAgeAttribute(): int
    {
        if (!$this->date_of_birth) {
            return 16;
        }
        $age = (int) $this->date_of_birth->age;
        if ($age < 12 || $age > 90) {
            return 20;
        }
        return $age;
    }

    // ─── Relations ─────────────────────────────────────────────────────────────

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
