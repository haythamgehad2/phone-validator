<?php

namespace App\Services\PhoneValidation\Validators;

use App\Services\PhoneValidation\PhoneValidator;

/**
 * Ethiopia phone number validator.
 * Country code: +251
 * Pattern: (251) [1-59]XXXXXXXX
 */
class EthiopiaValidator extends PhoneValidator
{
    protected string $countryCode = '+251';
    protected string $countryName = 'Ethiopia';
    protected string $pattern = '/^\(251\)\ ?[1-59]\d{8}$/';
}
