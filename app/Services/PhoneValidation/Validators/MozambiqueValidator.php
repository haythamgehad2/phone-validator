<?php

namespace App\Services\PhoneValidation\Validators;

use App\Services\PhoneValidation\PhoneValidator;

/**
 * Mozambique phone number validator.
 * Country code: +258
 * Pattern: (258) [28]XXXXXXX or (258) [28]XXXXXXXX
 */
class MozambiqueValidator extends PhoneValidator
{
    protected string $countryCode = '+258';
    protected string $countryName = 'Mozambique';
    protected string $pattern = '/^\(258\)\ ?[28]\d{7,8}$/';
}
