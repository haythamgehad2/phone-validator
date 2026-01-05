<?php

namespace App\Services\PhoneValidation\Validators;

use App\Services\PhoneValidation\PhoneValidator;

/**
 * Cameroon phone number validator.
 * Country code: +237
 * Pattern: (237) [2368]XXXXXXX or (237) [2368]XXXXXXXX
 */
class CameroonValidator extends PhoneValidator
{
    protected string $countryCode = '+237';
    protected string $countryName = 'Cameroon';
    protected string $pattern = '/^\(237\)\ ?[2368]\d{7,8}$/';
}
