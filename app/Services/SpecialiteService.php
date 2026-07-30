<?php

namespace App\Services;

use App\Models\InstitutionSpecialite;
use App\Models\Specialite;
use App\Models\Wilaya;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SpecialiteService
{
    /**
     * Get active specialties with available seat metrics and optional filtering.
     */
    public function getAvailableSpecialites(?string $search = null, ?string $level = null): Collection
    {
        $query = Specialite::where('active', true)
            ->withCount(['institutionSpecialites as total_seats' => function ($q) {
                $q->select(DB::raw('COALESCE(SUM(available_seats), 0)'));
            }]);

        if ($search) {
            $searchTerm = '%' . trim($search) . '%';
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name_ar', 'like', $searchTerm)
                  ->orWhere('name_fr', 'like', $searchTerm)
                  ->orWhere('code', 'like', $searchTerm);
            });
        }

        if ($level) {
            $query->where('code', 'like', '%' . trim($level) . '%');
        }

        return $query->orderBy('display_order')->get();
    }

    /**
     * Aggregate dynamic national platform statistics.
     */
    public function getNationalStats(): array
    {
        return [
            'total_wilayas' => Wilaya::where('active', true)->count(),
            'total_specialites' => Specialite::where('active', true)->count(),
            'total_available_seats' => (int) InstitutionSpecialite::where('active', true)->sum('available_seats'),
            'today_applications' => (int) \App\Models\Application::whereDate('created_at', today())->count(),
        ];
    }
}
