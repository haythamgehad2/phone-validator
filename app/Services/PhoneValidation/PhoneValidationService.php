<?php

namespace App\Services\PhoneValidation;

use App\Services\PhoneValidation\Validators\CameroonValidator;
use App\Services\PhoneValidation\Validators\EthiopiaValidator;
use App\Services\PhoneValidation\Validators\MoroccoValidator;
use App\Services\PhoneValidation\Validators\MozambiqueValidator;
use App\Services\PhoneValidation\Validators\UgandaValidator;

/**
 * Phone validation service.
 * Manages validators for different countries using the Factory pattern.
 */
class PhoneValidationService
{
    /**
     * Collection of validators indexed by country code.
     *
     * @var array<string, PhoneValidator>
     */
    private array $validators = [];

    /**
     * Constructor - initializes all validators.
     */
    public function __construct()
    {
        $this->registerValidators();
    }

    /**
     * Register all country validators.
     *
     * @return void
     */
    private function registerValidators(): void
    {
        $validatorClasses = [
            CameroonValidator::class,
            EthiopiaValidator::class,
            MoroccoValidator::class,
            MozambiqueValidator::class,
            UgandaValidator::class,
        ];

        foreach ($validatorClasses as $validatorClass) {
            $validator = new $validatorClass();
            $this->validators[$validator->getCountryCode()] = $validator;
        }
    }

    /**
     * Get validator for a specific country code.
     *
     * @param string $countryCode
     * @return PhoneValidator|null
     */
    public function getValidator(string $countryCode): ?PhoneValidator
    {
        return $this->validators[$countryCode] ?? null;
    }

    /**
     * Get all registered validators.
     *
     * @return array<string, PhoneValidator>
     */
    public function getAllValidators(): array
    {
        return $this->validators;
    }

    /**
     * Validate a phone number.
     *
     * @param string $phoneNumber
     * @return bool
     */
    public function validate(string $phoneNumber): bool
    {
        $countryCode = $this->extractCountryCode($phoneNumber);
        
        if (!$countryCode) {
            return false;
        }

        $validator = $this->getValidator($countryCode);
        
        if (!$validator) {
            return false;
        }

        return $validator->validate($phoneNumber);
    }

    /**
     * Extract country code from phone number.
     *
     * @param string $phoneNumber
     * @return string|null
     */
    public function extractCountryCode(string $phoneNumber): ?string
    {
        if (preg_match('/^\((\+?)?(\d{3})\)/', $phoneNumber, $matches)) {
            // Return with + prefix for consistency
            return '+' . $matches[2];
        }
        
        return null;
    }

    /**
     * Get country name by country code.
     *
     * @param string $countryCode
     * @return string|null
     */
    public function getCountryName(string $countryCode): ?string
    {
        $validator = $this->getValidator($countryCode);
        return $validator?->getCountryName();
    }

    /**
     * Get all available countries.
     *
     * @return array<string, string> [country_code => country_name]
     */
    public function getAvailableCountries(): array
    {
        $countries = [];
        
        foreach ($this->validators as $validator) {
            $countries[$validator->getCountryCode()] = $validator->getCountryName();
        }
        
        return $countries;
    }
}
