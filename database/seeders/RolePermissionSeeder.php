<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $roles = [
            'super_admin' => ['ar' => 'مدير النظام الرئيسي', 'fr' => 'Super Administrateur'],
            'admin' => ['ar' => 'مدير وطني', 'fr' => 'Administrateur National'],
            'wilaya_manager' => ['ar' => 'مدير ولائي', 'fr' => 'Directeur de Wilaya'],
            'institution_manager' => ['ar' => 'مدير مركز التكوين', 'fr' => 'Directeur d\'Etablissement'],
            'registration_officer' => ['ar' => 'عون التسجيل', 'fr' => 'Agent d\'Inscription'],
        ];

        $roleModels = [];
        foreach ($roles as $name => $labels) {
            $roleModels[$name] = Role::firstOrCreate(
                ['name' => $name],
                ['name_ar' => $labels['ar'], 'name_fr' => $labels['fr']]
            );
        }

        // 2. Permissions
        $permissions = [
            // Applications
            'applications.view' => 'applications',
            'applications.update' => 'applications',
            'applications.override' => 'applications',
            // Applicants
            'applicants.view' => 'applicants',
            'applicants.view_nin' => 'applicants',
            // Documents
            'documents.view' => 'documents',
            'documents.download' => 'documents',
            'documents.verify' => 'documents',
            // Distribution
            'distribution.view' => 'distribution',
            'distribution.execute' => 'distribution',
            'distribution.rollback' => 'distribution',
            // System Administration
            'users.manage' => 'admin',
            'settings.manage' => 'admin',
            'audit.view' => 'admin',
        ];

        $permModels = [];
        foreach ($permissions as $name => $group) {
            $permModels[$name] = Permission::firstOrCreate(
                ['name' => $name],
                ['group' => $group]
            );
        }

        // 3. Attach permissions to roles
        // Super Admin gets all
        $roleModels['super_admin']->permissions()->sync(array_values($permModels));

        // Admin gets most except system dangerous overrides
        $adminPerms = array_filter($permModels, fn ($key) => $key !== 'applications.override', ARRAY_FILTER_USE_KEY);
        $roleModels['admin']->permissions()->sync(array_values($adminPerms));

        // Wilaya Manager
        $wilayaPerms = array_intersect_key($permModels, array_flip([
            'applications.view', 'applications.update', 'applicants.view',
            'documents.view', 'documents.download', 'documents.verify', 'distribution.view',
        ]));
        $roleModels['wilaya_manager']->permissions()->sync(array_values($wilayaPerms));

        // Institution Manager
        $instPerms = array_intersect_key($permModels, array_flip([
            'applications.view', 'documents.view', 'distribution.view',
        ]));
        $roleModels['institution_manager']->permissions()->sync(array_values($instPerms));

        // Registration Officer
        $officerPerms = array_intersect_key($permModels, array_flip([
            'applications.view', 'applications.update', 'documents.view', 'documents.verify',
        ]));
        $roleModels['registration_officer']->permissions()->sync(array_values($officerPerms));

        // 4. Create default SuperAdmin User
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@san3a.gov.dz'],
            [
                'public_id' => (string) Str::uuid(),
                'name' => 'المدير الرئيسي للنظام',
                'password' => Hash::make('Admin@San3a2026!'),
                'wilaya_id' => null,
                'institution_id' => null,
                'active' => true,
            ]
        );

        $superAdmin->roles()->sync([$roleModels['super_admin']->id]);
    }
}
