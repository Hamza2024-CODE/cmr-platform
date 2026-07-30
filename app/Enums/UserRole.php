<?php

namespace App\Enums;

enum UserRole: string
{
    case SUPER_ADMIN = 'super_admin';
    case ADMIN = 'admin';
    case WILAYA_MANAGER = 'wilaya_manager';
    case INSTITUTION_MANAGER = 'institution_manager';
    case REGISTRATION_OFFICER = 'registration_officer';

    public function labelAr(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'مدير النظام الرئيسي',
            self::ADMIN => 'مدير وطني',
            self::WILAYA_MANAGER => 'مدير ولائي',
            self::INSTITUTION_MANAGER => 'مدير مركز التكوين',
            self::REGISTRATION_OFFICER => 'عون التسجيل',
        };
    }

    public function labelFr(): string
    {
        return match ($this) {
            self::SUPER_ADMIN => 'Super Administrateur',
            self::ADMIN => 'Administrateur National',
            self::WILAYA_MANAGER => 'Directeur de Wilaya',
            self::INSTITUTION_MANAGER => 'Directeur d\'Etablissement',
            self::REGISTRATION_OFFICER => 'Agent d\'Inscription',
        };
    }
}
