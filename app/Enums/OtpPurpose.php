<?php

namespace App\Enums;

enum OtpPurpose: string
{
    case REGISTRATION = 'registration';
    case LOGIN = 'login';
    case PHONE_VERIFICATION = 'phone_verification';
    case EMAIL_VERIFICATION = 'email_verification';
    case PASSWORD_RESET = 'password_reset';
}
