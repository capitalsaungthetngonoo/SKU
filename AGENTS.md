# AGENTS.md - Development Guidelines

## Build & Test Commands

- **Dev server**: `composer run dev` (runs Laravel server, queue listener, Vite dev server concurrently)
- **Build frontend**: `npm run build` (Vite build)
- **Run all tests**: `composer run test` (uses Pest)
- **Run single test**: `php artisan test --filter=TestClassName` or `php artisan test tests/Feature/SpecificTest.php`
- **Lint PHP**: `./vendor/bin/pint` (Laravel Pint)
- **Setup project**: `composer run setup`

## Architecture & Structure

**Laravel 12 full-stack framework** with PHP 8.2+. Core directories:
- `app/Http/Controllers/` - Controllers (e.g., MItemController with resource routing)
- `app/Models/` - Eloquent models (M_Item, M_SKU, M_ItemImage, User)
- `routes/` - Web routes
- `database/migrations/` - Database schema
- `resources/views/` - Blade templates
- `tests/Unit|Feature/` - Pest tests

**Frontend**: Vite + Tailwind CSS + Bootstrap 5. **Database**: SQLite (testing), configurable for production. **Auth**: Laravel's built-in authentication.

## Code Style & Conventions

- **PHP**: PSR-12 via Laravel Pint. Indentation: 4 spaces. UTF-8 charset, LF line endings.
- **Imports**: Organize use statements alphabetically (Facades first, then Models, then Requests).
- **Naming**: Controllers use CamelCase with `Controller` suffix; models use PascalCase; database columns use snake_case (e.g., `Item_Code`, `CreatedDate`).
- **Error handling**: Use `abort()` for HTTP errors (e.g., `abort(401, 'Login required')`). Wrap state-changing operations in `DB::transaction()`.
- **Auth**: Access authenticated user via `Auth::user()` or `Auth::id()`. Require auth in constructors: `$this->middleware('auth')`.
- **Models**: Define relationships, use timestamps, leverage Eloquent. Use snake_case for database columns, accessors/mutators for mapping.
- **Comments**: Use Laravel docblock format above methods.
