<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\PhoneValidation\PhoneValidationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller for managing phone numbers display and filtering.
 */
class PhoneNumberController extends Controller
{
    /**
     * Phone validation service instance.
     *
     * @var PhoneValidationService
     */
    private PhoneValidationService $validationService;

    /**
     * Constructor - inject dependencies.
     *
     * @param PhoneValidationService $validationService
     */
    public function __construct(PhoneValidationService $validationService)
    {
        $this->validationService = $validationService;
    }

    /**
     * Display the phone numbers list with optional filtering.
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Customer::query();

        // Filter by country code
        $countryFilter = $request->input('country');
        if ($countryFilter) {
            // Remove + prefix if present for database query
            $codeToMatch = str_replace('+', '', $countryFilter);
            $query->where('phone', 'like', "({$codeToMatch})%");
        }

        // Get all customers for filtering
        $allCustomers = $query->get();

        // Filter by validation state (valid/invalid)
        $stateFilter = $request->input('state');
        if ($stateFilter !== null && $stateFilter !== '') {
            $filteredCustomers = $allCustomers->filter(function ($customer) use ($stateFilter) {
                $isValid = $customer->is_valid;
                return ($stateFilter === 'valid' && $isValid) || 
                       ($stateFilter === 'invalid' && !$isValid);
            });
        } else {
            $filteredCustomers = $allCustomers;
        }

        // Convert to array for pagination
        $customersArray = $filteredCustomers->values()->all();

        // Manual pagination
        $perPage = 10;
        $currentPage = $request->input('page', 1);
        $offset = ($currentPage - 1) * $perPage;
        $total = count($customersArray);
        $lastPage = (int) ceil($total / $perPage);
        
        $paginatedCustomers = array_slice($customersArray, $offset, $perPage);

        // Prepare pagination data
        $pagination = [
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'per_page' => $perPage,
            'total' => $total,
            'from' => $offset + 1,
            'to' => min($offset + $perPage, $total),
            'has_more_pages' => $currentPage < $lastPage,
        ];

        // Get available countries for filter
        $availableCountries = $this->validationService->getAvailableCountries();

        return view('phone-numbers.index', [
            'customers' => $paginatedCustomers,
            'pagination' => $pagination,
            'availableCountries' => $availableCountries,
            'filters' => [
                'country' => $countryFilter,
                'state' => $stateFilter,
            ],
        ]);
    }
}
