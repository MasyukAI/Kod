# ToggleSizeable Custom Column - Filament 4.x Compatibility Fix

## Issue Description

The `ToggleSizeable` custom table column was not working after upgrading from Filament 3 to Filament 4. This fix ensures compatibility with Filament 4.x.

## Changes Made

### 1. Updated ToggleSizeable Class (`app/Tables/Columns/ToggleSizeable.php`)

- Added proper `setUp()` method following Filament 4.x best practices
- Ensured the custom view path is properly configured
- Maintained compatibility with the parent `ToggleColumn` class

### 2. Updated Custom View (`resources/views/tables/columns/toggle-sizeable.blade.php`)

- Fixed sizing classes for better responsive behavior
- Adjusted translation values for the toggle switch animation
- Updated icon sizing for better visual consistency
- Ensured compatibility with Filament 4.x Alpine.js patterns

### 3. Updated Composer Dependencies (`composer.json`)

- Upgraded `filament/filament` from `^3.3` to `^4.0`
- Updated related Filament plugin dependencies for v4 compatibility
- Updated Filament Spatie plugins to v4 versions

## Key Differences from Standard ToggleColumn

The `ToggleSizeable` column provides:

1. **Larger toggle size on medium+ screens**: `md:h-8 md:w-16` vs standard size
2. **Improved toggle handle**: Slightly smaller handle (`md:h-7 md:w-7`) for better proportions  
3. **Enhanced icon sizing**: `md:h-4 md:w-4` for better visibility
4. **Adjusted animation**: Proper translation values for the larger toggle

## Usage

```php
use App\Tables\Columns\ToggleSizeable;

// In your resource table method:
ToggleSizeable::make('is_active')
    ->tooltip(fn ($record): string => $record->action_active === 0 ? 'Activate an action to enable <>' : '')
    ->grow(false)
    ->label('Active Status')
    ->afterStateUpdated(function ($record): void {
        // Your custom logic here
    })
    ->disabled(fn ($record): bool => ! $record?->action_active),
```

## Testing

A test script is included (`test_toggle_sizeable.php`) to validate:

- Basic instantiation
- Proper inheritance from ToggleColumn
- Custom view configuration
- View file existence
- Method availability

Run the test with:
```bash
php test_toggle_sizeable.php
```

## Compatibility

This fix ensures the `ToggleSizeable` custom column works with:

- ✅ Filament 4.x
- ✅ Laravel 12.x  
- ✅ PHP 8.4+
- ✅ Alpine.js integration
- ✅ Livewire state management

## Migration Notes

If you're upgrading an existing project:

1. Update your `composer.json` Filament dependencies to v4
2. Run `composer update`
3. Update any other Filament plugins to v4-compatible versions
4. Test the ToggleSizeable column in your tables

The custom column should now work seamlessly with Filament 4.x while maintaining its enhanced sizing behavior.