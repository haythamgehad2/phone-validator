<?php

namespace App\Services\PhoneValidation;

/**
 * Abstract base class for phone number validators.
 * Implements the Strategy pattern for country-specific validation.
 */
abstract class PhoneValidator
{
    /**
     * The country code (e.g., '+237', '+251')
     *
     * @var string
     */
    protected string $countryCode;

    /**
     * The country name (e.g., 'Cameroon', 'Ethiopia')
     *
     * @var string
     */
    protected string $countryName;

    /**
     * The regex pattern for validation
     *
     * @var string
     */
    protected string $pattern;

    /**
     * Validate a phone number.
     *
     * @param string $phoneNumber
     * @return bool
     */
    public function validate(string $phoneNumber): bool
    {
        return (bool) preg_match($this->pattern, $phoneNumber);
    }

    /**
     * Get the country code.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }

    /**
     * Get the country name.
     *
     * @return string
     */
    public function getCountryName(): string
    {
        return $this->countryName;
    }

    /**
     * Get the validation pattern.
     *
     * @return string
     */
    public function getPattern(): string
    {
        return $this->pattern;
    }
}
