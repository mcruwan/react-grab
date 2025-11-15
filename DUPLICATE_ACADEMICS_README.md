# Duplicate Academics Command

This command allows you to duplicate existing academic data to test your system's capacity with larger datasets.

## Usage

### Basic Usage (Creates 100 academics total)
```bash
php artisan academics:duplicate
```

### Custom Count
To create a specific number of academics:
```bash
php artisan academics:duplicate --count=200
```

This will create duplicates until you have 200 total academics in the system.

## How It Works

1. The command reads all existing academics from your database
2. It duplicates each academic with slight variations to avoid exact duplicates:
   - Names get unique suffixes
   - Email addresses are modified to be unique
   - Phone numbers are varied slightly
   - Years in academia, publications, and h-index are varied
   - Universities are randomly assigned
3. All related data (emails) are also duplicated
4. The command shows a progress bar while creating duplicates

## Example

If you currently have 10 academics and run:
```bash
php artisan academics:duplicate --count=100
```

The command will:
- Detect you have 10 academics
- Create 90 duplicates (10 × 9 variations)
- Result: 100 total academics

## Notes

- The command preserves all academic data structure and relationships
- Profile photos and ORCID IDs are not duplicated (set to null)
- Each duplicate gets unique email addresses
- Universities are randomly assigned from available universities
- All duplicates maintain the same data structure as originals

## Testing System Capacity

You can use this to test:
- Database query performance with larger datasets
- Pagination performance
- Search functionality
- Filtering capabilities
- Export functionality
- Overall system responsiveness

## Running Multiple Times

You can run the command multiple times to increase the count:
```bash
# First run: 10 → 100
php artisan academics:duplicate --count=100

# Second run: 100 → 500
php artisan academics:duplicate --count=500
```

The command will only create the additional academics needed to reach your target count.

