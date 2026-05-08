# Kod - Laravel Application Development Instructions

**ALWAYS follow these instructions first and only fallback to search or bash commands when information here is incomplete or found to be in error.**

## Project Overview

Kod is a comprehensive Laravel 12.x application for managing unique digital identifiers with Filament admin panel, GrapesJS page builder, and extensive testing infrastructure. The system handles Kod creation, management, analytics, and multi-company operations.

## Critical Environment Requirements

### PHP Version Requirement
- **REQUIRED**: PHP 8.4+ (application will NOT work with PHP 8.3 or lower)
- **ISSUE**: Most environments have PHP 8.3.x installed
- **SOLUTION**: Upgrade PHP to 8.4+ before attempting any setup

### Required PHP Extensions
- `ext-imagick` (image processing)
- `ext-pdo` (database)  
- `ext-zip` (archives)
- `ext-curl` (HTTP requests)

### Database
- **PRIMARY**: PostgreSQL (production and testing)
- **TEST DB**: `kod_test` database required for testing

## Setup Instructions

### NEVER CANCEL Long-Running Commands
**CRITICAL**: All build and install commands can take 15-45 minutes. NEVER CANCEL them.
- Set timeouts to 60+ minutes minimum
- Composer operations: 30+ minutes (due to extensive dependencies)
- NPM operations: 10+ minutes
- Test suites: 20+ minutes

### 1. Install PHP Dependencies

**IMPORTANT**: This step requires PHP 8.4+ and may fail in constrained environments.

```bash
# Check PHP version first
php --version  # Must show 8.4+

# Install dependencies - NEVER CANCEL, takes 30+ minutes
composer install --no-interaction --prefer-dist
```

**Known Issues**:
- Private repository dependency: `git@github.com:sairiz/simple-qrcode.git` requires SSH access
- If composer fails due to private repo: Contact repository owner for access or use alternative QR package
- If PHP version too low: Must upgrade to PHP 8.4+ before proceeding

**Workaround for PHP version (not recommended for production)**:
```bash
composer install --ignore-platform-req=php --no-interaction --prefer-dist
```

### 2. Install Node.js Dependencies

```bash
# Install with Puppeteer skip due to network restrictions - NEVER CANCEL, takes 10+ minutes
PUPPETEER_SKIP_DOWNLOAD=true npm install
```

**Expected**: 3 vulnerabilities (1 low, 1 high, 1 critical) - run `npm audit fix` if needed

### 3. Environment Setup

**CRITICAL**: No .env file exists in repository. You must create one.

```bash
# Copy from example (if available) or create minimal .env
cp .env.example .env  # May not exist

# Generate application key
php artisan key:generate

# Basic .env requirements:
APP_NAME=Kod
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=kod_local
DB_USERNAME=postgres
DB_PASSWORD=

# For testing
DB_TEST_DATABASE=kod_test
```

### 4. Database Setup

```bash
# Create databases (requires PostgreSQL)
createdb kod_local
createdb kod_test

# Run migrations - NEVER CANCEL, may take 5+ minutes
php artisan migrate

# Seed database (optional)
php artisan db:seed
```

### 5. Build Frontend Assets

```bash
# Build for development - NEVER CANCEL, takes 5+ minutes
npm run build

# OR for development with watch
npm run dev
```

**Known Issue**: Build may fail if vendor/livewire files missing due to incomplete composer install.

## Development Workflow

### Start Development Environment

**Recommended**: Use the comprehensive dev command that starts all services:

```bash
# Starts server, queue, logs, and vite concurrently - NEVER CANCEL
composer dev
```

This runs:
- `php artisan serve` (Laravel server on http://localhost:8000)
- `php artisan queue:listen --tries=1` (queue worker)
- `php artisan pail --timeout=0` (logs)
- `npm run dev` (Vite development server)

**Manual startup** (if composer dev fails):
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite development
npm run dev

# Terminal 3: Queue worker (if needed)
php artisan queue:work
```

### Application Access
- **Main App**: http://localhost:8000
- **Admin Panel**: http://localhost:8000/company (Filament admin)
- **Builder**: http://localhost:8000/builder (GrapesJS page builder)

## Testing

### NEVER CANCEL Test Commands - Full suite takes 20+ minutes

```bash
# Run all tests (comprehensive) - NEVER CANCEL, takes 20+ minutes
composer test
```

This includes:
- Unit tests (Pest)
- Feature tests (Pest)  
- Browser tests (Dusk)
- Type coverage (90% minimum)
- Lint checks (Pint)
- Static analysis (PHPStan)
- Refactoring checks (Rector)

### Individual Test Commands

```bash
# Unit/Feature tests only - takes 5+ minutes
composer test:main
# OR: ./vendor/bin/pest

# Browser tests - NEVER CANCEL, takes 15+ minutes  
composer test:dusk
# OR: php artisan dusk

# Linting (fast)
composer test:lint
# OR: ./vendor/bin/pint --test

# Static analysis - takes 3+ minutes
composer test:types
# OR: ./vendor/bin/phpstan

# Type coverage - takes 2+ minutes
composer test:type-coverage
```

### Test Database Requirements
- PostgreSQL with `kod_test` database
- Database configured in phpunit.xml
- Tests automatically use test database

## Code Quality

### Before Committing - ALWAYS Run These

```bash
# Format code
composer lint
# OR: ./vendor/bin/pint

# Format frontend code  
npm run format

# Check for issues
composer test:refactor
composer test:types
```

**CI/CD Note**: GitHub Actions will fail if linting/formatting not applied.

## Key Application Components

### Models & Database
- **Kods**: Main entity - unique identifiers with country prefixes, subs
- **Companies**: Multi-tenant support
- **Users**: Authentication with roles/permissions  
- **Presets**: Predefined Kod configurations
- **ActionTypes**: Available actions for Kods

### Admin Interface (Filament)
- Located at `/company`
- Full CRUD for all entities
- Analytics dashboards
- User management
- Company settings

### Page Builder (GrapesJS)
- Located at `/builder`  
- Visual page editor
- Image editing capabilities
- Asset management

### Key Directories
- `app/Models/` - Eloquent models
- `app/Filament/` - Admin panel resources
- `app/Livewire/` - Livewire components
- `resources/js/` - Frontend JavaScript
- `resources/views/` - Blade templates
- `tests/Unit/` - Unit tests
- `tests/Feature/` - Feature tests
- `tests/Browser/` - Dusk browser tests

## Validation After Changes

### Manual Testing Scenarios
1. **Kod Creation Flow**: Create new Kod through admin → verify URL generation
2. **Page Builder**: Open builder → create simple page → save → verify
3. **Analytics**: Check dashboard displays correct data
4. **User Management**: Create user → assign role → test permissions

### Required Validation Steps
```bash
# 1. Always run linting
composer lint

# 2. Run relevant tests
composer test:main  # For backend changes
composer test:dusk  # For UI changes

# 3. Check static analysis
composer test:types

# 4. Verify application starts
php artisan serve  # Should start without errors
```

## Troubleshooting

### Common Issues

**Autoload errors**: Run `composer install` or `composer dump-autoload`

**Missing vendor/autoload.php**: Composer install failed - check PHP version and repository access

**Vite build failures**: Usually due to missing vendor files from incomplete composer install

**Database connection errors**: Verify PostgreSQL running and databases exist

**Permission errors**: Check file permissions on storage/ and bootstrap/cache/

**Queue job failures**: Ensure queue worker running with `php artisan queue:work`

### Performance Notes
- Full application startup: 30+ seconds (due to extensive dependencies)
- First build: 45+ minutes (dependency installation)
- Subsequent builds: 5+ minutes
- Test suite: 20+ minutes for full run

## Environment Limitations

### What Requires External Setup
- **PHP 8.4+**: Most CI environments have older versions
- **Private GitHub Access**: SSH key setup for private dependencies
- **PostgreSQL**: Database server installation/configuration
- **Image Processing**: ImageMagick installation for image features

### Network-Restricted Environments
- Use `PUPPETEER_SKIP_DOWNLOAD=true` for npm install
- Composer may timeout - increase timeout settings
- Some packages may need to download from source vs. dist

## File Structure Quick Reference

```
.
├── app/                    # Laravel application code
│   ├── Models/            # Eloquent models (Kod, User, Company)
│   ├── Filament/          # Admin panel resources
│   └── Livewire/          # Livewire components
├── resources/
│   ├── js/                # Frontend JavaScript (GrapesJS, etc.)
│   ├── css/               # Stylesheets (Tailwind)
│   └── views/             # Blade templates
├── tests/
│   ├── Unit/              # Unit tests
│   ├── Feature/           # Feature tests
│   └── Browser/           # Dusk browser tests
├── database/
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── public/                # Web server document root
├── composer.json          # PHP dependencies
├── package.json           # Node.js dependencies  
├── phpunit.xml           # Test configuration
└── vite.config.js        # Frontend build configuration
```

This application is complex with extensive dependencies. Always allow sufficient time for operations and never cancel long-running processes.