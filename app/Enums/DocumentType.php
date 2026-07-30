<?php

namespace App\Enums;

enum DocumentType: string
{
    case NATIONAL_ID = 'national_id';
    case BIRTH_CERTIFICATE = 'birth_certificate';
    case SCHOOL_CERTIFICATE = 'school_certificate';
    case DIPLOMA = 'diploma';
    case PHOTO = 'photo';
    case OTHER = 'other';
}
