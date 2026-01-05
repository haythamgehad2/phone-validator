# Phone Number Validation Application

A Laravel-based single-page application for listing and categorizing phone numbers by country with validation status.

## Features

- **Phone Number Listing**: Display all phone numbers from the SQLite database
- **Country Filtering**: Filter phone numbers by country (Cameroon, Ethiopia, Morocco, Mozambique, Uganda)
- **Validation Filtering**: Filter by valid or invalid phone numbers
- **Server-side Pagination**: Paginated results with 10 items per page
- **Clean OOP Architecture**: Follows SOLID principles with service layer pattern
- **No External Libraries**: Custom regex validation implementation

## Technical Requirements

- PHP 8.1 or higher
- Composer
- SQLite 3

## Installation

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd axon
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   
   The `.env` file should already be configured for SQLite. Verify the database path:
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=/absolute/path/to/database/sample.db
   ```

4. **Generate application key** (if not already set)
   ```bash
   php artisan key:generate
   ```

## Running the Application

1. **Start the development server**
   ```bash
   php artisan serve
   ```

2. **Access the application**
   
   Open your browser and navigate to:
   ```
   http://localhost:8000
   ```

## Architecture Overview

### Directory Structure

```
app/
├── Http/
│   └── Controllers/
│       └── PhoneNumberController.php    # Main controller
├── Models/
│   └── Customer.php                      # Customer Eloquent model
└── Services/
    └── PhoneValidation/
        ├── PhoneValidator.php            # Abstract base validator
        ├── PhoneValidationService.php    # Validation service (Factory)
        └── Validators/                   # Country-specific validators
            ├── CameroonValidator.php
            ├── EthiopiaValidator.php
            ├── MoroccoValidator.php
            ├── MozambiqueValidator.php
            └── UgandaValidator.php
```

### Design Patterns Used

1. **Strategy Pattern**: `PhoneValidator` abstract class with country-specific implementations
2. **Factory Pattern**: `PhoneValidationService` manages validator instances
3. **Service Layer Pattern**: Separates business logic from controllers
4. **Repository Pattern**: Laravel Eloquent as data access layer

### OOP Principles Applied

- **Single Responsibility**: Each validator handles one country's validation logic
- **Open/Closed**: Easy to add new country validators without modifying existing code
- **Dependency Injection**: Controllers receive services through constructor
- **Encapsulation**: Validation logic is encapsulated in service classes
- **Inheritance**: Country validators extend base `PhoneValidator`

## Phone Validation Rules

| Country    | Country Code | Regex Pattern                      |
|------------|--------------|-------------------------------------|
| Cameroon   | +237         | `\(237\)\ ?[2368]\d{7,8}$`         |
| Ethiopia   | +251         | `\(251\)\ ?[1-59]\d{8}$`           |
| Morocco    | +212         | `\(212\)\ ?[5-9]\d{8}$`            |
| Mozambique | +258         | `\(258\)\ ?[28]\d{7,8}$`           |
| Uganda     | +256         | `\(256\)\ ?\d{9}$`                 |

## API Endpoints

### GET /
Main page displaying phone numbers with optional filters

**Query Parameters:**
- `country` (optional): Filter by country code (e.g., `+237`, `+251`)
- `state` (optional): Filter by validation state (`valid`, `invalid`)
- `page` (optional): Page number for pagination (default: 1)

**Example URLs:**
```
http://localhost:8000                      # All phone numbers
http://localhost:8000?country=+212         # Morocco phone numbers only
http://localhost:8000?state=valid          # Valid phone numbers only
http://localhost:8000?country=+237&state=invalid&page=2  # Invalid Cameroon numbers, page 2
```

## Database Schema

**Table: customer**
```sql
CREATE TABLE customer (
    id int,
    name varchar(50),
    phone varchar(50)
);
```

## Code Quality

- **Clean Code**: Descriptive variable names, proper formatting, and comments
- **PSR Standards**: Follows PSR-12 coding standards
- **Type Safety**: Uses PHP strict types and type hints
- **Documentation**: PHPDoc blocks for all classes and methods

## Testing the Application

### Manual Testing Checklist

1. ✅ Visit homepage - should display phone numbers table
2. ✅ Filter by country - select a country from dropdown
3. ✅ Filter by state - select "Valid" or "Invalid"
4. ✅ Combined filters - select both country and state
5. ✅ Pagination - navigate through pages using Prev/Next buttons
6. ✅ Verify validation - check that OK/NOK states match the regex rules

### Sample Test Cases

1. **Morocco Valid Numbers**: Filter by Morocco and Valid
   - Should show numbers like: `(212) 6007989253`
   
2. **Uganda Invalid Numbers**: Filter by Uganda and Invalid
   - Should show numbers that don't match the pattern

3. **Pagination**: 
   - Total records: 41
   - Records per page: 10
   - Last page should have 1 record

## Extending the Application

### Adding a New Country Validator

1. Create a new validator class:
   ```php
   // app/Services/PhoneValidation/Validators/NewCountryValidator.php
   namespace App\Services\PhoneValidation\Validators;
   
   use App\Services\PhoneValidation\PhoneValidator;
   
   class NewCountryValidator extends PhoneValidator
   {
       protected string $countryCode = '+123';
       protected string $countryName = 'New Country';
       protected string $pattern = '/^\(123\)\ ?\d{9}$/';
   }
   ```

2. Register it in `PhoneValidationService`:
   ```php
   private function registerValidators(): void
   {
       $validatorClasses = [
           // ... existing validators
           NewCountryValidator::class,
       ];
       // ... rest of the code
   }
   ```

## Technologies Used

- **Laravel 12.x**: PHP framework
- **SQLite 3**: Database
- **Blade Templates**: Templating engine
- **Vanilla CSS**: No CSS frameworks for clean implementation

## Author

Eng. Haytham Mohamed

## License

This project is created as a technical assessment for Axon recruitment.
