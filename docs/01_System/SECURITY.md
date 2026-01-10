# Security

> Authentication, authorization, and security patterns in SS Data.

---

## Authentication

### Overview

SS Data uses Laravel's built-in authentication system with session-based login.

| Component | Implementation |
|-----------|----------------|
| Guard | `web` (session-based) |
| Provider | Eloquent User model |
| Password Hashing | Bcrypt (automatic via `hashed` cast) |
| Session Driver | File (configurable) |

### Login Flow

```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│  Login Form │────►│   Validate  │────►│   Session   │
│  (email,    │     │ Credentials │     │  Created    │
│   password) │     │             │     │             │
└─────────────┘     └─────────────┘     └─────────────┘
```

### Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/login` | GET | Show login form |
| `/login` | POST | Process login |
| `/logout` | POST | Destroy session |

### User Model

```php
// app/Models/User.php

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Auto-hash on set
        ];
    }
}
```

---

## Authorization (Role-Based Access Control)

### User Roles

SS Data implements a simple RBAC system with three roles:

| Role | Value | Access Level |
|------|-------|--------------|
| **Super Admin** | `super_admin` | Full system access |
| **Admin** | `admin` | Operational access, no system settings |
| **Manager** | `manager` | View-only access |

### Role Hierarchy

```
Super Admin
    │
    ├── All Admin permissions
    ├── User management
    ├── System settings
    ├── Database backup/restore
    ├── Legacy import
    ├── Option management
    ├── AI prompt management
    └── Destructive operations (merge, permanent delete)

Admin
    │
    ├── All Manager permissions
    ├── Create/Edit/Delete universities
    ├── Create/Edit/Delete academics
    ├── Create/Edit/Delete employers
    ├── Manage surveys
    └── Add/Remove participants

Manager
    │
    ├── View dashboard
    ├── View universities
    ├── View academics
    ├── View employers
    └── View surveys (no modifications)
```

### Role Check Methods

```php
// app/Models/User.php

public function isManager(): bool
{
    return $this->role === 'manager';
}

public function isAdmin(): bool
{
    return $this->role === 'admin';
}

public function isSuperAdmin(): bool
{
    return $this->role === 'super_admin';
}
```

### Usage in Controllers

```php
// Check role in controller methods
public function destroy(University $university)
{
    if (!auth()->user()->isSuperAdmin()) {
        abort(403, 'Only Super Admins can delete universities.');
    }
    
    $university->delete();
    return redirect()->back()->with('success', 'Deleted.');
}
```

### Usage in Views

```blade
{{-- Show element only to Super Admins --}}
@if(auth()->user()->isSuperAdmin())
    <a href="{{ route('settings.index') }}">Settings</a>
@endif

{{-- Show to Admins and Super Admins --}}
@if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
    <button>Edit</button>
@endif
```

---

## Middleware

### Available Middleware

| Alias | Class | Purpose |
|-------|-------|---------|
| `auth` | Laravel built-in | Require authentication |
| `super_admin` | `EnsureSuperAdmin` | Require Super Admin role |
| `admin` | `EnsureAdmin` | Require Admin or Super Admin role |

### Middleware Registration

```php
// bootstrap/app.php

->withMiddleware(function (Middleware $middleware): void {
    $middleware->web(append: [
        \App\Http\Middleware\PreventSearchEngineIndexing::class,
    ]);
    
    $middleware->alias([
        'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
        'admin' => \App\Http\Middleware\EnsureAdmin::class,
    ]);
})
```

### EnsureSuperAdmin Middleware

```php
// app/Http/Middleware/EnsureSuperAdmin.php

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
            return redirect()->route('dashboard')
                ->with('error', 'Super Admin access required.');
        }

        return $next($request);
    }
}
```

### EnsureAdmin Middleware

```php
// app/Http/Middleware/EnsureAdmin.php

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || (!auth()->user()->isAdmin() && !auth()->user()->isSuperAdmin())) {
            return redirect()->route('dashboard')
                ->with('error', 'Admin access required.');
        }

        return $next($request);
    }
}
```

---

## Route Protection

### Applying Middleware to Routes

```php
// routes/web.php

// Public routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Universities - accessible to all authenticated users
    Route::get('/universities', [UniversityController::class, 'index']);
    
    // Admin-only routes
    Route::middleware('admin')->group(function () {
        Route::post('/universities', [UniversityController::class, 'store']);
        Route::put('/universities/{university}', [UniversityController::class, 'update']);
    });
    
    // Super Admin only routes
    Route::middleware('super_admin')->group(function () {
        Route::get('/settings', [SettingsController::class, 'index']);
        Route::get('/users', [UserController::class, 'index']);
        Route::delete('/universities/{university}', [UniversityController::class, 'destroy']);
    });
});
```

### Route Protection Summary

| Route Pattern | Middleware | Accessible By |
|---------------|------------|---------------|
| `/login` | `guest` | Unauthenticated users |
| `/dashboard` | `auth` | All authenticated users |
| `/universities` (GET) | `auth` | All authenticated users |
| `/universities` (POST/PUT) | `auth`, `admin` | Admin, Super Admin |
| `/universities` (DELETE) | `auth`, `super_admin` | Super Admin only |
| `/settings/*` | `auth`, `super_admin` | Super Admin only |
| `/users/*` | `auth`, `super_admin` | Super Admin only |

---

## CSRF Protection

All POST, PUT, PATCH, DELETE requests require a CSRF token.

### In Forms

```blade
<form method="POST" action="{{ route('universities.store') }}">
    @csrf
    <!-- form fields -->
</form>
```

### In AJAX Requests

```javascript
// Get token from meta tag
const token = document.querySelector('meta[name="csrf-token"]').content;

// Include in fetch request
fetch('/api/endpoint', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token
    },
    body: JSON.stringify(data)
});
```

### Meta Tag in Layout

```blade
{{-- resources/views/layouts/app.blade.php --}}
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
```

---

## Password Security

### Hashing

Passwords are automatically hashed using the `hashed` cast:

```php
// User model
protected function casts(): array
{
    return [
        'password' => 'hashed',
    ];
}

// Usage - password is auto-hashed
User::create([
    'name' => 'John',
    'email' => 'john@example.com',
    'password' => 'plain-text-password', // Stored as hash
]);
```

### Password Reset Command

Emergency password reset for Super Admin:

```bash
php artisan user:reset-super-admin {email} {new_password}
```

---

## Input Validation

### Request Validation

All user input is validated before processing:

```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'country' => 'required|string|exists:countries,slug',
        'status' => 'required|in:active,inactive',
    ]);

    // Only validated data is used
    University::create($validated);
}
```

### Common Validation Rules

| Rule | Purpose |
|------|---------|
| `required` | Field must be present and not empty |
| `string` | Must be a string |
| `max:255` | Maximum length |
| `email` | Valid email format |
| `unique:table,column` | Must not exist in database |
| `exists:table,column` | Must exist in database |
| `in:val1,val2` | Must be one of specified values |
| `numeric` | Must be numeric |
| `integer` | Must be integer |
| `boolean` | Must be boolean |
| `array` | Must be array |
| `nullable` | Can be null |

---

## XSS Prevention

### Blade Escaping

Blade automatically escapes output to prevent XSS:

```blade
{{-- Escaped (safe) --}}
{{ $user->name }}

{{-- Unescaped (use only for trusted HTML) --}}
{!! $trustedHtml !!}
```

### Best Practices

1. **Always use `{{ }}`** for user-provided data
2. **Never use `{!! !!}`** for user input
3. **Sanitize HTML** if you must accept it (use HTMLPurifier)

---

## SQL Injection Prevention

### Eloquent ORM

Eloquent uses parameterized queries by default:

```php
// Safe - parameters are escaped
University::where('name', $userInput)->get();

// Safe - using query builder
DB::table('universities')->where('name', '=', $userInput)->get();
```

### Raw Queries

When using raw queries, always use bindings:

```php
// Safe - using bindings
DB::select('SELECT * FROM universities WHERE name = ?', [$userInput]);

// UNSAFE - never do this
DB::select("SELECT * FROM universities WHERE name = '$userInput'");
```

---

## Session Security

### Configuration

```php
// config/session.php (defaults)

'driver' => env('SESSION_DRIVER', 'file'),
'lifetime' => 120, // minutes
'expire_on_close' => false,
'encrypt' => false,
'secure' => env('SESSION_SECURE_COOKIE', false), // true in production
'http_only' => true,
'same_site' => 'lax',
```

### Secure Cookie Settings (Production)

```env
SESSION_SECURE_COOKIE=true
```

---

## API Security

### Search Engine Prevention

The application prevents search engine indexing:

```php
// app/Http/Middleware/PreventSearchEngineIndexing.php

class PreventSearchEngineIndexing
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        
        return $response;
    }
}
```

### HTTPS Enforcement

In production, HTTPS is forced:

```php
// app/Providers/AppServiceProvider.php

public function boot(): void
{
    if (config('app.env') === 'production' || request()->header('X-Forwarded-Proto') === 'https') {
        URL::forceScheme('https');
    }
}
```

---

## Audit Logging

All significant actions are logged for security auditing:

```php
// ActivityLog captures
ActivityLog::create([
    'user_id' => Auth::id(),           // Who
    'subject_type' => 'App\Models\University',
    'subject_id' => $university->id,   // What
    'action' => 'updated',             // Action
    'old_values' => $original,         // Previous state
    'new_values' => $changes,          // New state
    'ip_address' => request()->ip(),   // From where
    'user_agent' => request()->userAgent(),
]);
```

---

## Security Checklist

When implementing new features:

- [ ] Require authentication (`auth` middleware)
- [ ] Check role permissions (controller or middleware)
- [ ] Validate all input (`$request->validate()`)
- [ ] Use CSRF protection (`@csrf` in forms)
- [ ] Escape output in views (`{{ }}`)
- [ ] Use Eloquent/Query Builder (avoid raw SQL)
- [ ] Log significant actions (Observer or manual)
- [ ] Never expose sensitive data in responses

---

## Related Documentation

- **[Architecture](./ARCHITECTURE.md)** - System architecture
- **[Code Patterns](./CODE_PATTERNS.md)** - Common patterns
- **[Guidelines](./GUIDELINES.md)** - Coding standards
