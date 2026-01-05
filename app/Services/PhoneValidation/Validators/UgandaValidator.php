<?php

namespace App\Services\PhoneValidation\Validators;

use App\Services\PhoneValidation\PhoneValidator;

/**
 * Uganda phone number validator.
 * Country code: +256
 * Pattern: (256) XXXXXXXXX
 */
class UgandaValidator extends PhoneValidator
{
    protected string $countryCode = '+256';
    protected string $countryName = 'Uganda';
    protected string $pattern = '/^\(256\)\ ?\d{9}$/';
}
