# Auth Domain

> User authentication, role-based access control, and user management.

---

## 1. Overview

The **Auth** domain handles system access control using a Role-Based Access Control (RBAC) model. It manages user authentication, authorization, and staff account administration.

**Key Responsibilities:**
- User authentication (login/logout)
- Role-based authorization
- User account management
- Password security

---

## 2. Key Concepts

| Term | Definition |
|------|------------|
| **Role** | User access level (super_admin, admin, manager) |
| **Super Admin** | Full system access including settings |
| **Admin** | Operational access, no system settings |
| **Manager** | View-only access |
| **Middleware** | Request filters for auth/role checks |

---

## 3. User Roles

### Role Hierarchy

| Role | Value | Access Level |
|------|-------|--------------|
| **Super Admin** | `super_admin` | Full access to everything |
| **Admin** | `admin` | Operational access |
| **Manager** | `manager` | View-only access |

### Permission Matrix

| Feature | Manager | Admin | Super Admin |
|---------|---------|-------|-------------|
| View Dashboard | ✓ | ✓ | ✓ |
| View Universities/Academics | ✓ | ✓ | ✓ |
| Create/Edit Records | ✗ | ✓ | ✓ |
| Delete Records | ✗ | ✗ | ✓ |
| Merge Duplicates | ✗ | ✗ | ✓ |
| Manage Surveys | ✗ | ✓ | ✓ |
| Conduct Surveys | ✗ | ✓ | ✓ |
| Access Settings | ✗ | ✗ | ✓ |
| Manage Users | ✗ | ✗ | ✓ |
| API Key Management | ✗ | ✗ | ✓ |
| Database Backup | ✗ | ✗ | ✓ |
| Manage Options | ✗ | ✗ | ✓ |

---

## 4. Data Model

### User Model

**File**: `app/Models/User.php`

| Field | Type | Description |
|-------|------|-------------|
| `id` | bigint | Primary key |
| `name` | string | Display name |
| `email` | string | Login email (unique) |
| `password` | string | Hashed password |
| `role` | string | super_admin/admin/manager |
| `email_verified_at` | datetime | Verification timestamp |
| `remember_token` | string | Remember me token |

### Role Check Methods

```php
class User extends Authenticatable
{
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
}
```

---

## 5. Middleware

### Available Middleware

| Alias | Class | Purpose |
|-------|-------|---------|
| `auth` | Laravel built-in | Require authentication |
| `guest` | Laravel built-in | Only unauthenticated |
| `super_admin` | `EnsureSuperAdmin` | Require Super Admin role |
| `admin` | `EnsureAdmin` | Require Admin or Super Admin |

### Middleware Registration

**File**: `bootstrap/app.php`

```php
$middleware->alias([
    'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
    'admin' => \App\Http\Middleware\EnsureAdmin::class,
]);
```

### EnsureSuperAdmin

```php
public function handle(Request $request, Closure $next): Response
{
    if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
        return redirect()->route('dashboard')
            ->with('error', 'Super Admin access required.');
    }
    return $next($request);
}
```

### EnsureAdmin

```php
public function handle(Request $request, Closure $next): Response
{
    if (!auth()->check() || 
        (!auth()->user()->isAdmin() && !auth()->user()->isSuperAdmin())) {
        return redirect()->route('dashboard')
            ->with('error', 'Admin access required.');
    }
    return $next($request);
}
```

---

## 6. Authorization Patterns

### Controller-Level Checks

Most controllers check for Manager role to prevent write operations:

```php
public function store(Request $request)
{
    if (auth()->user()->isManager()) {
        return redirect()->route('universities.index')
            ->with('error', 'View-only access.');
    }
    // ... proceed
}
```

### Super Admin Checks

Destructive operations require Super Admin:

```php
public function destroy(University $university)
{
    if (!auth()->user()->isSuperAdmin()) {
        return redirect()->route('universities.index')
            ->with('error', 'Super Admin access required.');
    }
    // ... proceed
}
```

### Route-Level Protection

```php
// All authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

// Super Admin only
Route::middleware(['auth', 'super_admin'])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index']);
    Route::resource('/users', UserController::class);
});
```

### View-Level Checks

```blade
@if(auth()->user()->isSuperAdmin())
    <a href="{{ route('settings.index') }}">Settings</a>
@endif

@if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
    <button>Edit</button>
@endif

@if(!auth()->user()->isManager())
    <button>Create New</button>
@endif
```

---

## 7. Routes

### Authentication Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/login` | Show login form |
| POST | `/login` | Process login |
| POST | `/logout` | End session |

### User Management Routes

All require `super_admin` middleware.

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/users` | List users |
| GET | `/users/create` | Create form |
| POST | `/users` | Create user |
| GET | `/users/{id}/edit` | Edit form |
| PUT | `/users/{id}` | Update user |
| DELETE | `/users/{id}` | Delete user |
| POST | `/users/{id}/reset-password` | Reset password |

---

## 8. User Management Features

### Password Security

- Automatic hashing via `hashed` cast
- Secure random password generation (12 characters)
- Password reset functionality

```php
// Auto-hashed on set
$user->password = 'plain-text'; // Stored as bcrypt hash

// Generate secure password
$password = Str::random(12);
```

### Self-Protection

Users cannot delete their own accounts:

```php
public function destroy(User $user)
{
    if ($user->id === auth()->id()) {
        return back()->with('error', 'Cannot delete your own account.');
    }
    // ... proceed
}
```

### Emergency Password Reset

Console command for emergency Super Admin password reset:

```bash
php artisan user:reset-super-admin {email} {new_password}
```

---

## 9. Common Operations

### Check Current User Role

```php
// In controller
if (auth()->user()->isSuperAdmin()) {
    // Full access
} elseif (auth()->user()->isAdmin()) {
    // Operational access
} else {
    // View only
}
```

### Create User

```php
$user = User::create([
    'name' => 'John Doe',
    'email' => 'john@example.com',
    'password' => 'secure-password', // Auto-hashed
    'role' => 'admin',
]);
```

### Require Authentication

```php
// In controller
public function __construct()
{
    $this->middleware('auth');
}

// Or in route
Route::middleware('auth')->get('/dashboard', ...);
```

---

## 10. Files Reference

| Type | Path |
|------|------|
| Model | `app/Models/User.php` |
| Controller | `app/Http/Controllers/AuthController.php` |
| Controller | `app/Http/Controllers/UserController.php` |
| Middleware | `app/Http/Middleware/EnsureSuperAdmin.php` |
| Middleware | `app/Http/Middleware/EnsureAdmin.php` |
| Views | `resources/views/auth/` |
| Views | `resources/views/users/` |
| Command | `app/Console/Commands/ResetSuperAdminPassword.php` |

---

## 11. Security Best Practices

1. **Always check roles** before write operations
2. **Use middleware** for route-level protection
3. **Never hardcode passwords** in code
4. **Log authentication events** for audit
5. **Use HTTPS** in production
6. **Implement rate limiting** for login attempts
