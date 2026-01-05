<?php

namespace App\Services\PhoneValidation\Validators;

use App\Services\PhoneValidation\PhoneValidator;

/**
 * Morocco phone number validator.
 * Country code: +212
 * Pattern: (212) [5-9]XXXXXXXX
 */
class MoroccoValidator extends PhoneValidator
{
    protected string $countryCode = '+212';
    protected string $countryName = 'Morocco';
    protected string $pattern = '/^\(212\)\ ?[5-9]\d{8}$/';
}
