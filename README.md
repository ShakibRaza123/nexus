# XYZ Corp — Laravel RBAC Admin Panel

Role-based access control system built with **Laravel 11** + **Tailwind CSS**.
Single login URL (`/login`) routes each user to their role-specific dashboard.

---

## Roles

| Role       | Dashboard URL        | Capabilities                          |
|------------|----------------------|---------------------------------------|
| `admin`    | `/admin/dashboard`   | Full access — create/edit/delete users, view activity log |
| `hr`       | `/hr/dashboard`      | HR workspace                          |
| `accounts` | `/accounts/dashboard`| Finance workspace                     |
| `employee` | `/employee/dashboard`| Personal workspace                    |

---

## Default Seed Accounts

| Role     | Email               | Password        |
|----------|---------------------|-----------------|
| Admin    | admin@xyz.com       | Admin@1234      |
| HR       | hr@xyz.com          | Hr@1234         |
| Accounts | accounts@xyz.com    | Accounts@1234   |
| Employee | employee@xyz.com    | Employee@1234   |

---

## Setup

### 1. Create a new Laravel project
```bash
composer create-project laravel/laravel xyz-portal
cd xyz-portal
```

### 2. Copy all files from this repo into the project root
Replace the following generated files with the ones provided:
- `bootstrap/app.php`
- `routes/web.php`
- `resources/css/app.css`
- `resources/js/app.js`
- `resources/js/bootstrap.js`
- `tailwind.config.js`
- `vite.config.js`
- `postcss.config.js`
- `package.json`
- `app/` directory
- `database/` directory
- `resources/views/` directory

### 3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```
APP_URL=https://xyz.com
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=xyz_portal
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Run migrations & seed
```bash
php artisan migrate --seed
```

### 5. Install & build frontend
```bash
npm install
npm run build      # production
# or
npm run dev        # development with hot reload
```

### 6. Serve
```bash
php artisan serve
# visit http://localhost:8000/login
```

---

## File Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php        Login · Logout · Role redirect
│   │   ├── AdminController.php       User CRUD + Activity log
│   │   ├── DashboardController.php   HR / Accounts / Employee dashboards
│   │   └── ProfileController.php     Own profile + password change
│   └── Middleware/
│       └── RoleMiddleware.php        role:admin,hr,accounts,employee
├── Models/
│   ├── User.php                      Role helpers + badge attributes
│   └── ActivityLog.php               Audit log model + static recorder
└── Providers/
    └── AppServiceProvider.php        Tailwind pagination

bootstrap/
└── app.php                           Middleware alias registration

database/
├── migrations/
│   ├── ..._create_users_table.php
│   └── ..._create_activity_logs_table.php
└── seeders/
    └── DatabaseSeeder.php            4 default accounts

resources/
├── css/app.css                       Tailwind + all component classes
├── js/
│   ├── app.js
│   └── bootstrap.js
└── views/
    ├── auth/login.blade.php          Dark login page (single URL)
    ├── layouts/app.blade.php         Sidebar layout (all dashboards)
    ├── admin/
    │   ├── dashboard.blade.php       Stats · Recent users · Activity feed
    │   ├── activity.blade.php        Full audit trail
    │   ├── partials/sidebar.blade.php Shared admin nav
    │   └── users/
    │       ├── index.blade.php       Table · Search · Filter · CRUD
    │       ├── create.blade.php      Create user form
    │       └── edit.blade.php        Edit user + optional password reset
    ├── hr/dashboard.blade.php
    ├── accounts/dashboard.blade.php
    ├── employee/dashboard.blade.php
    ├── profile/show.blade.php        Profile + password for all roles
    └── errors/
        ├── 403.blade.php
        └── 404.blade.php

routes/web.php                        All routes with role middleware groups
tailwind.config.js
vite.config.js
postcss.config.js
```

---

## Key Design Decisions

- **Zero inline CSS** — every style uses Tailwind utility classes or named `@layer components` classes defined in `app.css`
- **Single `/login` URL** — role detection happens server-side after authentication
- **Middleware alias** — `role:admin` / `role:hr,admin` protects route groups
- **Activity logging** — every login, logout, user create/update/delete/toggle is recorded with IP and actor
- **Soft deactivation** — accounts can be deactivated without deletion; deactivated users are kicked out on next request
- **Admin self-protection** — admin cannot delete or deactivate their own account
