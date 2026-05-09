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

This application is complex with extensive dependencies. Always allow sufficient time for operations and never cancel long-running processes.<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to enhance the user's satisfaction building Laravel applications.

## Foundational Context
This application is a Laravel application and its main Laravel ecosystems package & versions are below. You are an expert with them all. Ensure you abide by these specific packages & versions.

- php - 8.5.5
- filament/filament (FILAMENT) - v5
- laravel/framework (LARAVEL) - v12
- laravel/horizon (HORIZON) - v5
- laravel/octane (OCTANE) - v2
- laravel/pennant (PENNANT) - v1
- laravel/prompts (PROMPTS) - v0
- laravel/pulse (PULSE) - v1
- laravel/sanctum (SANCTUM) - v4
- laravel/socialite (SOCIALITE) - v5
- livewire/livewire (LIVEWIRE) - v4
- larastan/larastan (LARASTAN) - v3
- laravel/dusk (DUSK) - v8
- laravel/mcp (MCP) - v0
- laravel/pint (PINT) - v1
- laravel/sail (SAIL) - v1
- pestphp/pest (PEST) - v4
- phpunit/phpunit (PHPUNIT) - v12
- rector/rector (RECTOR) - v2
- prettier (PRETTIER) - v3
- tailwindcss (TAILWINDCSS) - v4

## Conventions
- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts
- Do not create verification scripts or tinker when tests cover that functionality and prove it works. Unit and feature tests are more important.

## Application Structure & Architecture
- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling
- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Replies
- Be concise in your explanations - focus on what's important rather than explaining obvious details.

## Documentation Files
- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

## Laravel Boost
- Laravel Boost is an MCP server that comes with powerful tools designed specifically for this application. Use them.

## Artisan
- Use the `list-artisan-commands` tool when you need to call an Artisan command to double-check the available parameters.

## URLs
- Whenever you share a project URL with the user, you should use the `get-absolute-url` tool to ensure you're using the correct scheme, domain/IP, and port.

## Tinker / Debugging
- You should use the `tinker` tool when you need to execute PHP to debug code or query Eloquent models directly.
- Use the `database-query` tool when you only need to read from the database.

## Reading Browser Logs With the `browser-logs` Tool
- You can read browser logs, errors, and exceptions using the `browser-logs` tool from Boost.
- Only recent browser logs will be useful - ignore old logs.

## Searching Documentation (Critically Important)
- Boost comes with a powerful `search-docs` tool you should use before any other approaches when dealing with Laravel or Laravel ecosystem packages. This tool automatically passes a list of installed packages and their versions to the remote Boost API, so it returns only version-specific documentation for the user's circumstance. You should pass an array of packages to filter on if you know you need docs for particular packages.
- The `search-docs` tool is perfect for all Laravel-related packages, including Laravel, Inertia, Livewire, Filament, Tailwind, Pest, Nova, Nightwatch, etc.
- You must use this tool to search for Laravel ecosystem documentation before falling back to other approaches.
- Search the documentation before making code changes to ensure we are taking the correct approach.
- Use multiple, broad, simple, topic-based queries to start. For example: `['rate limiting', 'routing rate limiting', 'routing']`.
- Do not add package names to queries; package information is already shared. For example, use `test resource table`, not `filament 4 test resource table`.

### Available Search Syntax
- You can and should pass multiple queries at once. The most relevant results will be returned first.

1. Simple Word Searches with auto-stemming - query=authentication - finds 'authenticate' and 'auth'.
2. Multiple Words (AND Logic) - query=rate limit - finds knowledge containing both "rate" AND "limit".
3. Quoted Phrases (Exact Position) - query="infinite scroll" - words must be adjacent and in that order.
4. Mixed Queries - query=middleware "rate limit" - "middleware" AND exact phrase "rate limit".
5. Multiple Queries - queries=["authentication", "middleware"] - ANY of these terms.

=== php rules ===

## PHP

- Always use strict typing at the head of a `.php` file: `declare(strict_types=1);`.
- Always use curly braces for control structures, even if it has one line.

### Constructors
- Use PHP 8 constructor property promotion in `__construct()`.
    - <code-snippet>public function __construct(public GitHub $github) { }</code-snippet>
- Do not allow empty `__construct()` methods with zero parameters unless the constructor is private.

### Type Declarations
- Always use explicit return type declarations for methods and functions.
- Use appropriate PHP type hints for method parameters.

<code-snippet name="Explicit Return Types and Method Params" lang="php">
protected function isAccessible(User $user, ?string $path = null): bool
{
    ...
}
</code-snippet>

## Comments
- Prefer PHPDoc blocks over inline comments. Never use comments within the code itself unless there is something very complex going on.

## PHPDoc Blocks
- Add useful array shape type definitions for arrays when appropriate.

## Enums
- Typically, keys in an Enum should be TitleCase. For example: `FavoritePerson`, `BestLake`, `Monthly`.

=== herd rules ===

## Laravel Herd

- The application is served by Laravel Herd and will be available at: `https?://[kebab-case-project-dir].test`. Use the `get-absolute-url` tool to generate URLs for the user to ensure valid URLs.
- You must not run any commands to make the site available via HTTP(S). It is always available through Laravel Herd.

=== tests rules ===

## Test Enforcement

- Every change must be programmatically tested. Write a new test or update an existing test, then run the affected tests to make sure they pass.
- Run the minimum number of tests needed to ensure code quality and speed. Use `php artisan test --compact` with a specific filename or filter.

=== laravel/core rules ===

## Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using the `list-artisan-commands` tool.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Database
- Always use proper Eloquent relationship methods with return type hints. Prefer relationship methods over raw queries or manual joins.
- Use Eloquent models and relationships before suggesting raw database queries.
- Avoid `DB::`; prefer `Model::query()`. Generate code that leverages Laravel's ORM capabilities rather than bypassing them.
- Generate code that prevents N+1 query problems by using eager loading.
- Use Laravel's query builder for very complex database operations.

### Model Creation
- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `list-artisan-commands` to check the available options to `php artisan make:model`.

### APIs & Eloquent Resources
- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

### Controllers & Validation
- Always create Form Request classes for validation rather than inline validation in controllers. Include both validation rules and custom error messages.
- Check sibling Form Requests to see if the application uses array or string based validation rules.

### Queues
- Use queued jobs for time-consuming operations with the `ShouldQueue` interface.

### Authentication & Authorization
- Use Laravel's built-in authentication and authorization features (gates, policies, Sanctum, etc.).

### URL Generation
- When generating links to other pages, prefer named routes and the `route()` function.

### Configuration
- Use environment variables only in configuration files - never use the `env()` function directly outside of config files. Always use `config('app.name')`, not `env('APP_NAME')`.

### Testing
- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

### Vite Error
- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== laravel/v12 rules ===

## Laravel 12

- Use the `search-docs` tool to get version-specific documentation.
- Since Laravel 11, Laravel has a new streamlined file structure which this project uses.

### Laravel 12 Structure
- In Laravel 12, middleware are no longer registered in `app/Http/Kernel.php`.
- Middleware are configured declaratively in `bootstrap/app.php` using `Application::configure()->withMiddleware()`.
- `bootstrap/app.php` is the file to register middleware, exceptions, and routing files.
- `bootstrap/providers.php` contains application specific service providers.
- The `app\Console\Kernel.php` file no longer exists; use `bootstrap/app.php` or `routes/console.php` for console configuration.
- Console commands in `app/Console/Commands/` are automatically available and do not require manual registration.

### Database
- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.
- Laravel 12 allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models
- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pennant/core rules ===

## Laravel Pennant

- This application uses Laravel Pennant for feature flag management, providing a flexible system for controlling feature availability across different organizations and user types.
- Use the `search-docs` tool, in combination with existing codebase conventions, to assist the user effectively with feature flags.

=== livewire/core rules ===

## Livewire

- Use the `search-docs` tool to find exact version-specific documentation for how to write Livewire and Livewire tests.
- Use the `php artisan make:livewire [Posts\CreatePost]` Artisan command to create new components.
- State should live on the server, with the UI reflecting it.
- All Livewire requests hit the Laravel backend; they're like regular HTTP requests. Always validate form data and run authorization checks in Livewire actions.

## Livewire Best Practices
- Livewire components require a single root element.
- Use `wire:loading` and `wire:dirty` for delightful loading states.
- Add `wire:key` in loops:

    ```blade
    @foreach ($items as $item)
        <div wire:key="item-{{ $item->id }}">
            {{ $item->name }}
        </div>
    @endforeach
    ```

- Prefer lifecycle hooks like `mount()`, `updatedFoo()` for initialization and reactive side effects:

<code-snippet name="Lifecycle Hook Examples" lang="php">
    public function mount(User $user) { $this->user = $user; }
    public function updatedSearch() { $this->resetPage(); }
</code-snippet>

## Testing Livewire

<code-snippet name="Example Livewire Component Test" lang="php">
    Livewire::test(Counter::class)
        ->assertSet('count', 0)
        ->call('increment')
        ->assertSet('count', 1)
        ->assertSee(1)
        ->assertStatus(200);
</code-snippet>

<code-snippet name="Testing Livewire Component Exists on Page" lang="php">
    $this->get('/posts/create')
    ->assertSeeLivewire(CreatePost::class);
</code-snippet>

=== pint/core rules ===

## Laravel Pint Code Formatter

- You must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

## Pest
### Testing
- If you need to verify a feature is working, write or update a Unit / Feature test.

### Pest Tests
- All tests must be written using Pest. Use `php artisan make:test --pest {name}`.
- You must not remove any tests or test files from the tests directory without approval. These are not temporary or helper files - these are core to the application.
- Tests should test all of the happy paths, failure paths, and weird paths.
- Tests live in the `tests/Feature` and `tests/Unit` directories.
- Pest tests look and behave like this:
<code-snippet name="Basic Pest Test Example" lang="php">
it('is true', function () {
    expect(true)->toBeTrue();
});
</code-snippet>

### Running Tests
- Run the minimal number of tests using an appropriate filter before finalizing code edits.
- To run all tests: `php artisan test --compact`.
- To run all tests in a file: `php artisan test --compact tests/Feature/ExampleTest.php`.
- To filter on a particular test name: `php artisan test --compact --filter=testName` (recommended after making a change to a related file).
- When the tests relating to your changes are passing, ask the user if they would like to run the entire test suite to ensure everything is still passing.

### Pest Assertions
- When asserting status codes on a response, use the specific method like `assertForbidden` and `assertNotFound` instead of using `assertStatus(403)` or similar, e.g.:
<code-snippet name="Pest Example Asserting postJson Response" lang="php">
it('returns all', function () {
    $response = $this->postJson('/api/docs', []);

    $response->assertSuccessful();
});
</code-snippet>

### Mocking
- Mocking can be very helpful when appropriate.
- When mocking, you can use the `Pest\Laravel\mock` Pest function, but always import it via `use function Pest\Laravel\mock;` before using it. Alternatively, you can use `$this->mock()` if existing tests do.
- You can also create partial mocks using the same import or self method.

### Datasets
- Use datasets in Pest to simplify tests that have a lot of duplicated data. This is often the case when testing validation rules, so consider this solution when writing tests for validation rules.

<code-snippet name="Pest Dataset Example" lang="php">
it('has emails', function (string $email) {
    expect($email)->not->toBeEmpty();
})->with([
    'james' => 'james@laravel.com',
    'taylor' => 'taylor@laravel.com',
]);
</code-snippet>

=== pest/v4 rules ===

## Pest 4

- Pest 4 is a huge upgrade to Pest and offers: browser testing, smoke testing, visual regression testing, test sharding, and faster type coverage.
- Browser testing is incredibly powerful and useful for this project.
- Browser tests should live in `tests/Browser/`.
- Use the `search-docs` tool for detailed guidance on utilizing these features.

### Browser Testing
- You can use Laravel features like `Event::fake()`, `assertAuthenticated()`, and model factories within Pest 4 browser tests, as well as `RefreshDatabase` (when needed) to ensure a clean state for each test.
- Interact with the page (click, type, scroll, select, submit, drag-and-drop, touch gestures, etc.) when appropriate to complete the test.
- If requested, test on multiple browsers (Chrome, Firefox, Safari).
- If requested, test on different devices and viewports (like iPhone 14 Pro, tablets, or custom breakpoints).
- Switch color schemes (light/dark mode) when appropriate.
- Take screenshots or pause tests for debugging when appropriate.

### Example Tests

<code-snippet name="Pest Browser Test Example" lang="php">
it('may reset the password', function () {
    Notification::fake();

    $this->actingAs(User::factory()->create());

    $page = visit('/sign-in'); // Visit on a real browser...

    $page->assertSee('Sign In')
        ->assertNoJavascriptErrors() // or ->assertNoConsoleLogs()
        ->click('Forgot Password?')
        ->fill('email', 'nuno@laravel.com')
        ->click('Send Reset Link')
        ->assertSee('We have emailed your password reset link!')

    Notification::assertSent(ResetPassword::class);
});
</code-snippet>

<code-snippet name="Pest Smoke Testing Example" lang="php">
$pages = visit(['/', '/about', '/contact']);

$pages->assertNoJavascriptErrors()->assertNoConsoleLogs();
</code-snippet>

=== tailwindcss/core rules ===

## Tailwind CSS

- Use Tailwind CSS classes to style HTML; check and use existing Tailwind conventions within the project before writing your own.
- Offer to extract repeated patterns into components that match the project's conventions (i.e. Blade, JSX, Vue, etc.).
- Think through class placement, order, priority, and defaults. Remove redundant classes, add classes to parent or child carefully to limit repetition, and group elements logically.
- You can use the `search-docs` tool to get exact examples from the official documentation when needed.

### Spacing
- When listing items, use gap utilities for spacing; don't use margins.

<code-snippet name="Valid Flex Gap Spacing Example" lang="html">
    <div class="flex gap-8">
        <div>Superior</div>
        <div>Michigan</div>
        <div>Erie</div>
    </div>
</code-snippet>

### Dark Mode
- If existing pages and components support dark mode, new pages and components must support dark mode in a similar way, typically using `dark:`.

=== tailwindcss/v4 rules ===

## Tailwind CSS 4

- Always use Tailwind CSS v4; do not use the deprecated utilities.
- `corePlugins` is not supported in Tailwind v4.
- In Tailwind v4, configuration is CSS-first using the `@theme` directive — no separate `tailwind.config.js` file is needed.

<code-snippet name="Extending Theme in CSS" lang="css">
@theme {
  --color-brand: oklch(0.72 0.11 178);
}
</code-snippet>

- In Tailwind v4, you import Tailwind using a regular CSS `@import` statement, not using the `@tailwind` directives used in v3:

<code-snippet name="Tailwind v4 Import Tailwind Diff" lang="diff">
   - @tailwind base;
   - @tailwind components;
   - @tailwind utilities;
   + @import "tailwindcss";
</code-snippet>

### Replaced Utilities
- Tailwind v4 removed deprecated utilities. Do not use the deprecated option; use the replacement.
- Opacity values are still numeric.

| Deprecated |	Replacement |
|------------+--------------|
| bg-opacity-* | bg-black/* |
| text-opacity-* | text-black/* |
| border-opacity-* | border-black/* |
| divide-opacity-* | divide-black/* |
| ring-opacity-* | ring-black/* |
| placeholder-opacity-* | placeholder-black/* |
| flex-shrink-* | shrink-* |
| flex-grow-* | grow-* |
| overflow-ellipsis | text-ellipsis |
| decoration-slice | box-decoration-slice |
| decoration-clone | box-decoration-clone |
</laravel-boost-guidelines>
