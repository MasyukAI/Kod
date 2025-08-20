# ToggleSizeable Column for Filament Tables

This custom column extends Filament's `ToggleColumn` to add size customization capabilities, allowing you to make toggle buttons bigger or smaller based on your design needs.

## Features

- **Size Control**: Use `IconSize` enum values or string values to control toggle size
- **Multiple Size Options**: ExtraSmall, Small, Medium, Large, ExtraLarge
- **Custom CSS Classes**: Automatic size-specific CSS class application
- **Icon Sizing**: Icons within toggles are sized appropriately for each toggle size
- **Responsive Design**: CSS uses Tailwind classes for consistent sizing

## Usage

### Basic Usage

```php
use App\Tables\Columns\ToggleSizeable;
use Filament\Support\Enums\IconSize;

// In your Resource's table() method:
public function table(Table $table): Table
{
    return $table
        ->columns([
            ToggleSizeable::make('is_active')
                ->label('Active')
                ->size(IconSize::Large), // Makes the toggle bigger
        ]);
}
```

### Available Sizes

```php
// Using IconSize enum (recommended)
ToggleSizeable::make('field')->size(IconSize::ExtraSmall)  // Smallest
ToggleSizeable::make('field')->size(IconSize::Small)       
ToggleSizeable::make('field')->size(IconSize::Medium)      // Default
ToggleSizeable::make('field')->size(IconSize::Large)       
ToggleSizeable::make('field')->size(IconSize::ExtraLarge)  // Largest

// Using string values
ToggleSizeable::make('field')->size('xs')  // Extra small
ToggleSizeable::make('field')->size('sm')  // Small
ToggleSizeable::make('field')->size('md')  // Medium (default)
ToggleSizeable::make('field')->size('lg')  // Large
ToggleSizeable::make('field')->size('xl')  // Extra large
```

### Complete Example

```php
use App\Tables\Columns\ToggleSizeable;
use Filament\Support\Enums\IconSize;
use Filament\Tables\Table;

public function table(Table $table): Table
{
    return $table
        ->columns([
            // Regular text columns
            TextColumn::make('name'),
            
            // Small toggle for secondary features
            ToggleSizeable::make('email_notifications')
                ->label('Email Alerts')
                ->size(IconSize::Small),
            
            // Large toggle for important status
            ToggleSizeable::make('is_active')
                ->label('Active Status')
                ->size(IconSize::Large)
                ->onColor('success')
                ->offColor('danger'),
            
            // Extra large toggle for premium features
            ToggleSizeable::make('premium_enabled')
                ->label('Premium')
                ->size(IconSize::ExtraLarge)
                ->onColor('warning'),
        ]);
}
```

## Implementation Details

### Key Changes from Standard ToggleColumn

1. **Size Property**: Added `$toggleSize` property with getter/setter methods
2. **Icon Sizing**: Icons are sized according to the toggle size
3. **CSS Classes**: Automatic application of size-specific CSS classes
4. **Custom Styling**: Added custom CSS classes for additional styling hooks

### CSS Classes Applied

The component automatically applies these CSS classes:

- `fi-toggle-sizeable`: Base class for all sizeable toggles
- `fi-toggle-{size}`: Size-specific class (e.g., `fi-toggle-lg`, `fi-toggle-xl`)
- `fi-ta-toggle-sizeable`: Container class for additional styling

### Custom CSS

The component includes custom CSS rules in `/resources/css/toggle-sizeable.css` that define:

- Toggle button dimensions for each size
- Icon positioning and sizing
- Transition effects
- Container spacing

## Customization

### Adding Custom Sizes

You can extend the CSS to add custom sizes:

```css
.fi-toggle-xxl {
    @apply h-12 w-20;
}

.fi-toggle-xxl > div {
    @apply h-12 w-20;
}

.fi-toggle-xxl > div > div {
    @apply h-11 w-11;
}

.fi-toggle-xxl.fi-toggle-on > div > div:last-child {
    @apply translate-x-9;
}
```

### Styling Hooks

You can target specific elements using these CSS classes:

- `.fi-toggle-sizeable`: All sizeable toggles
- `.fi-toggle-{size}`: Specific size toggles
- `.fi-ta-toggle-sizeable`: Toggle column containers

## Requirements

- FilamentPHP 4.x
- Laravel with Tailwind CSS
- The custom CSS file should be included in your build process

## Installation Notes

1. Include the CSS file in your Tailwind build or add it to your main CSS file
2. Make sure Tailwind CSS classes are available
3. The component uses Filament's existing color and icon systems

This implementation provides a clean, extensible way to customize toggle button sizes while maintaining all the functionality of Filament's standard ToggleColumn.
