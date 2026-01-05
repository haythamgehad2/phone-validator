# Quick Setup Guide

## Prerequisites
- PHP 8.1 or higher
- Composer
- SQLite 3

## Installation Steps

1. **Clone the repository**
   ```bash
   git clone <your-repository-url>
   cd axon
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Copy environment file**
   ```bash
   cp .env.example .env
   ```

4. **Update .env database configuration**
   
   Edit `.env` and set the absolute path to the database:
   ```
   DB_CONNECTION=sqlite
   DB_DATABASE=/full/path/to/axon/database/sample.db
   ```
   
   Replace `/full/path/to/axon` with your actual project path.

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Start the server**
   ```bash
   php artisan serve
   ```

7. **Open in browser**
   
   Navigate to: `http://localhost:8000`

## Quick Test

Once the application is running, you can test:

1. **View all phone numbers**: Visit `http://localhost:8000`
2. **Filter by country**: Select "Morocco" from the country dropdown
3. **Filter by validity**: Select "Valid" from the valid phone numbers dropdown
4. **Test pagination**: Click "Next" to navigate through pages

## Troubleshooting

### Database Error
If you see a database error, ensure:
- The `database/sample.db` file exists
- The `DB_DATABASE` path in `.env` is absolute (not relative)
- You have read permissions on the database file

### Server Port Already in Use
If port 8000 is already in use:
```bash
php artisan serve --port=8080
```

Then access at `http://localhost:8080`

## Project Structure

```
app/
├── Http/Controllers/PhoneNumberController.php  # Main controller
├── Models/Customer.php                          # Customer model
└── Services/PhoneValidation/                    # Validation services
    ├── PhoneValidator.php                       # Base validator
    ├── PhoneValidationService.php               # Service class
    └── Validators/                              # Country validators
        ├── CameroonValidator.php
        ├── EthiopiaValidator.php
        ├── MoroccoValidator.php
        ├── MozambiqueValidator.php
        └── UgandaValidator.php

resources/views/phone-numbers/index.blade.php    # Main view
routes/web.php                                    # Application routes
database/sample.db                                # SQLite database
```

## Features Implemented

✅ Display all phone numbers from database  
✅ Filter by country (5 countries supported)  
✅ Filter by validation state (valid/invalid)  
✅ Server-side pagination (10 items per page)  
✅ Clean OOP architecture with design patterns  
✅ Custom regex validation (no external libraries)  
✅ Responsive UI matching the mockup design

## Support

For issues or questions, please refer to the main [README.md](README.md) file.
