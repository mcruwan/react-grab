# Authentication & User Management Domain Documentation

## 1. Domain Overview
The **Authentication & Users** domain handles system access control. It uses a Role-Based Access Control (RBAC) model to restrict sensitive operations (like deleting universities or changing API keys) to authorized personnel only.

**Key Responsibilities:**
- **Authentication**: Secure login/logout functionality.
- **Authorization**: Enforcing permissions based on user roles.
- **User Management**: Creating and managing staff accounts.

---

## 2. User Roles

The system defines three distinct roles in the `User` model:

| Role | Access Level | Typical Actions |
|------|-------------|-----------------|
| **Super Admin** (`super_admin`) | **Full Access** | Manage users, API settings, Database backups, Merge universities, Delete records. |
| **Admin** (`admin`) | **Operational Access** | Create/Edit universities & academics, Manage surveys. Cannot manage system settings. |
| **Manager** (`manager`) | **View-Only** | View lists and details. **Cannot** create, edit, or delete any data. |

---

## 3. Key Models

### User Model
- **[`app/Models/User.php`](../app/Models/User.php)**
  - **Purpose**: Represents a staff member.
  - **Key Fields**: `name`, `email`, `role`, `password`.
  - **Helper Methods**: 
    - `isSuperAdmin()`
    - `isAdmin()`
    - `isManager()`

---

## 4. Authorization Logic

Permissions are enforced primarily within **Controllers** and **Middleware**.

### Controller Checks
Most controllers explicitly check for the `manager` role to prevent write operations.

```php
// Example from UniversityController
public function update(Request $request, University $university)
{
    if (auth()->user()->isManager()) {
        return redirect()->route('...')->with('error', 'View-only access.');
    }
    // ... proceed with update
}
```

### Middleware
- **`auth`**: Requires login for all dashboard routes.
- **`super_admin`**: Restricted middleware for the `/settings` group (defined in `Kernel.php` or route files).

---

## 5. User Management
**Controller**: [`app/Http/Controllers/UserController.php`](../app/Http/Controllers/UserController.php)

- **Creation**: Admins can create new users.
- **Password Generation**: The system automatically generates a secure 12-character random password (`generateSecurePassword`) when creating a user or resetting a password.
- **Self-Protection**: Users cannot delete their own accounts.

---

## 6. Routes

### Authentication
- `GET /login` - Show login form.
- `POST /login` - Authenticate.
- `POST /logout` - End session.

### User Management
- Prefix: `/settings/users`
- Middleware: `auth`, `super_admin` (typically).
- Standard Resource: `index`, `create`, `store`, `edit`, `update`, `destroy`.

---

## 7. Database Schema Summary

### `users`
| Field | Type | Note |
|-------|------|------|
| `id` | bigint | PK |
| `name` | string | |
| `email` | string | Unique |
| `role` | string | 'super_admin', 'admin', 'manager' |
| `password` | string | Hashed |

