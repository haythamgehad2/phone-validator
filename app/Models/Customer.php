<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'customer';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id',
        'name',
        'phone',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'country',
        'country_code',
        'is_valid',
        'state',
    ];

    /**
     * Get the country from the phone number.
     *
     * @return string|null
     */
    public function getCountryAttribute(): ?string
    {
        $countryCode = $this->getCountryCodeAttribute();
        
        return match ($countryCode) {
            '237', '+237' => 'Cameroon',
            '251', '+251' => 'Ethiopia',
            '212', '+212' => 'Morocco',
            '258', '+258' => 'Mozambique',
            '256', '+256' => 'Uganda',
            default => null,
        };
    }

    /**
     * Get the country code from the phone number.
     *
     * @return string|null
     */
    public function getCountryCodeAttribute(): ?string
    {
        if (preg_match('/^\((\+?)?(\d{3})\)/', $this->phone, $matches)) {
            return $matches[2];
        }
        
        return null;
    }

    /**
     * Get the validation state of the phone number.
     *
     * @return string
     */
    public function getStateAttribute(): string
    {
        return $this->getIsValidAttribute() ? 'OK' : 'NOK';
    }

    /**
     * Check if the phone number is valid.
     *
     * @return bool
     */
    public function getIsValidAttribute(): bool
    {
        $countryCode = $this->getCountryCodeAttribute();
        
        $patterns = [
            '237' => '/^\(237\)\ ?[2368]\d{7,8}$/',  // Cameroon
            '251' => '/^\(251\)\ ?[1-59]\d{8}$/',    // Ethiopia
            '212' => '/^\(212\)\ ?[5-9]\d{8}$/',     // Morocco
            '258' => '/^\(258\)\ ?[28]\d{7,8}$/',    // Mozambique
            '256' => '/^\(256\)\ ?\d{9}$/',          // Uganda
        ];
        
        if (!isset($patterns[$countryCode])) {
            return false;
        }
        
        return (bool) preg_match($patterns[$countryCode], $this->phone);
    }
}
