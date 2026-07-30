<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ─────────────────────────────────────────────────────────────
        $roles = [
            ['name' => 'super_admin',          'name_ar' => 'المدير العام',         'name_fr' => 'Super Administrateur'],
            ['name' => 'admin',                 'name_ar' => 'مدير النظام',          'name_fr' => 'Administrateur'],
            ['name' => 'wilaya_manager',        'name_ar' => 'مسؤول الولاية',       'name_fr' => 'Responsable Wilaya'],
            ['name' => 'institution_manager',   'name_ar' => 'مسؤول المؤسسة',       'name_fr' => 'Responsable Établissement'],
            ['name' => 'registration_officer',  'name_ar' => 'مسؤول التسجيل',       'name_fr' => 'Agent Inscription'],
            ['name' => 'read_only',             'name_ar' => 'مستخدم قراءة فقط',   'name_fr' => 'Lecture Seule'],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(['name' => $r['name']], $r);
        }

        // ── Permissions ───────────────────────────────────────────────────────
        $permissions = [
            // Applications
            ['name' => 'application.view',    'group' => 'applications'],
            ['name' => 'application.create',  'group' => 'applications'],
            ['name' => 'application.update',  'group' => 'applications'],
            ['name' => 'application.delete',  'group' => 'applications'],
            ['name' => 'application.approve', 'group' => 'applications'],
            ['name' => 'application.reject',  'group' => 'applications'],
            ['name' => 'application.assign',  'group' => 'applications'],
            ['name' => 'application.export',  'group' => 'applications'],
            // Wilayas
            ['name' => 'wilaya.view',    'group' => 'wilayas'],
            ['name' => 'wilaya.create',  'group' => 'wilayas'],
            ['name' => 'wilaya.update',  'group' => 'wilayas'],
            ['name' => 'wilaya.delete',  'group' => 'wilayas'],
            // Specialites
            ['name' => 'specialite.view',    'group' => 'specialites'],
            ['name' => 'specialite.create',  'group' => 'specialites'],
            ['name' => 'specialite.update',  'group' => 'specialites'],
            ['name' => 'specialite.delete',  'group' => 'specialites'],
            // Institutions
            ['name' => 'institution.view',    'group' => 'institutions'],
            ['name' => 'institution.create',  'group' => 'institutions'],
            ['name' => 'institution.update',  'group' => 'institutions'],
            ['name' => 'institution.delete',  'group' => 'institutions'],
            // Distribution
            ['name' => 'distribution.view',       'group' => 'distribution'],
            ['name' => 'distribution.run',         'group' => 'distribution'],
            ['name' => 'distribution.simulate',    'group' => 'distribution'],
            ['name' => 'distribution.rollback',    'group' => 'distribution'],
            // Reports
            ['name' => 'report.view',   'group' => 'reports'],
            ['name' => 'report.export', 'group' => 'reports'],
            // Users
            ['name' => 'user.view',    'group' => 'users'],
            ['name' => 'user.create',  'group' => 'users'],
            ['name' => 'user.update',  'group' => 'users'],
            ['name' => 'user.delete',  'group' => 'users'],
            // Settings
            ['name' => 'settings.view',   'group' => 'settings'],
            ['name' => 'settings.update', 'group' => 'settings'],
            // Audit
            ['name' => 'audit.view',    'group' => 'audit'],
            ['name' => 'security.view', 'group' => 'audit'],
        ];

        foreach ($permissions as $p) {
            Permission::updateOrCreate(['name' => $p['name']], $p);
        }

        // ── Assign All Permissions to super_admin ──────────────────────────────
        $superAdmin = Role::where('name', 'super_admin')->first();
        $superAdmin->permissions()->sync(Permission::all()->pluck('id'));

        // ── Assign Permissions to admin (all except user.delete & security override) ─
        $admin = Role::where('name', 'admin')->first();
        $adminPerms = Permission::whereNotIn('name', ['distribution.rollback'])->pluck('id');
        $admin->permissions()->sync($adminPerms);

        // ── Wilaya Manager permissions ─────────────────────────────────────────
        $wilayaManager = Role::where('name', 'wilaya_manager')->first();
        $wilayaManager->permissions()->sync(
            Permission::whereIn('name', [
                'application.view', 'application.approve', 'application.reject', 'application.export',
                'institution.view', 'specialite.view', 'wilaya.view',
                'distribution.view', 'distribution.simulate',
                'report.view', 'report.export',
            ])->pluck('id')
        );

        // ── Institution Manager permissions ────────────────────────────────────
        $institutionManager = Role::where('name', 'institution_manager')->first();
        $institutionManager->permissions()->sync(
            Permission::whereIn('name', [
                'application.view', 'application.export',
                'institution.view', 'specialite.view',
                'report.view', 'report.export',
            ])->pluck('id')
        );

        // ── Registration Officer permissions ───────────────────────────────────
        $officer = Role::where('name', 'registration_officer')->first();
        $officer->permissions()->sync(
            Permission::whereIn('name', [
                'application.view', 'application.create', 'application.update',
                'wilaya.view', 'specialite.view', 'institution.view',
            ])->pluck('id')
        );

        // ── Read Only ──────────────────────────────────────────────────────────
        $readOnly = Role::where('name', 'read_only')->first();
        $readOnly->permissions()->sync(
            Permission::whereIn('name', [
                'application.view', 'wilaya.view', 'specialite.view',
                'institution.view', 'report.view',
            ])->pluck('id')
        );
    }
}
