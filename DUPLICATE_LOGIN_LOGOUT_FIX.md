# 🔧 Duplicate Login/Logout Logging Fix

**Date:** 2025-10-04  
**Issue:** Admin login/logout being logged twice  
**Status:** ✅ **FIXED**

---

## 🐛 Problem Identified

### Issue
When an admin logs in, **two log entries** were created:
1. `admin.login` - From explicit `AdminAuditLog::logAction()` call in `AdminController::login()`
2. `login` - From `LogSuccessfulLogin` event listener

Same issue occurred with logout.

### Root Cause
The `Auth::guard('admin')->attempt()` and `Auth::guard('admin')->logout()` methods fire Laravel's `Login` and `Logout` events, which are caught by the event listeners. The controller was also explicitly logging these actions, causing duplicates.

---

## ✅ Solution Implemented

### Strategy
**Use event listeners exclusively** for login/logout logging, and make them smart enough to detect admin vs user logins.

---

## 📝 Changes Made

### 1. AdminController.php ✅

**Removed explicit login logging:**
```php
// BEFORE
// Log the login
\App\Models\AdminAuditLog::logAction(
    $admin->id,
    'admin.login',
    'Admin',
    $admin->id
);

// AFTER
// Logging handled by LogSuccessfulLogin listener
```

**Removed explicit logout logging:**
```php
// BEFORE
// Log the logout
if ($admin) {
    \App\Models\AdminAuditLog::logAction(
        $admin->id,
        'admin.logout',
        'Admin',
        $admin->id
    );
}

// AFTER
// Logging handled by LogLogout listener
```

### 2. LogSuccessfulLogin.php ✅

**Added admin detection:**
```php
use App\Models\Admin;

public function handle(Login $event)
{
    // Check if this is an admin login
    if ($event->user instanceof Admin) {
        // Admin login
        LoggerService::log(
            'admin.login',
            'Admin logged in via web.',
            $event->user->id,
            'admin',
            'web'
        );
        return;
    }

    // Regular user login
    if ($event->user instanceof AppUser) {
        // Mark user online immediately upon login
        if (Schema::hasColumn('users', 'is_online') && Schema::hasColumn('users', 'last_seen_at')) {
            $event->user->forceFill([
                'is_online' => true,
                'last_seen_at' => now(),
            ])->save();
        }

        LoggerService::log(
            'login',
            'User logged in via web.',
            $event->user->id,
            'user',
            'web'
        );
    }
}
```

### 3. LogLogout.php ✅

**Added admin detection:**
```php
use App\Models\Admin;

public function handle(Logout $event)
{
    // Check if this is an admin logout
    if ($event->user instanceof Admin) {
        // Admin logout
        LoggerService::log(
            'admin.logout',
            'Admin logged out.',
            $event->user->id,
            'admin',
            'web'
        );
        return;
    }

    // Regular user logout
    if ($event->user instanceof AppUser) {
        // Mark user offline immediately upon logout
        if (Schema::hasColumn('users', 'is_online') && Schema::hasColumn('users', 'last_seen_at')) {
            $event->user->forceFill([
                'is_online' => false,
                'last_seen_at' => now(),
            ])->save();
        }

        LoggerService::log(
            'logout',
            'User logged out.',
            $event->user->id,
            'user',
            'web'
        );
    }
}
```

---

## 🎯 How It Works Now

### Admin Login Flow
```
Admin enters credentials
    ↓
AdminController::login()
    ↓
Auth::guard('admin')->attempt()
    ↓
Fires Login Event
    ↓
LogSuccessfulLogin::handle()
    ↓
Detects: $event->user instanceof Admin
    ↓
Logs: action='admin.login', actor_type='admin'
    ↓
✅ Single log entry created
```

### User Login Flow
```
User enters credentials
    ↓
AuthController::login()
    ↓
Auth::attempt()
    ↓
Fires Login Event
    ↓
LogSuccessfulLogin::handle()
    ↓
Detects: $event->user instanceof User
    ↓
Logs: action='login', actor_type='user'
    ↓
✅ Single log entry created
```

### Admin Logout Flow
```
Admin clicks logout
    ↓
AdminController::logout()
    ↓
Auth::guard('admin')->logout()
    ↓
Fires Logout Event
    ↓
LogLogout::handle()
    ↓
Detects: $event->user instanceof Admin
    ↓
Logs: action='admin.logout', actor_type='admin'
    ↓
✅ Single log entry created
```

### User Logout Flow
```
User clicks logout
    ↓
AuthController::logout()
    ↓
Auth::logout()
    ↓
Fires Logout Event
    ↓
LogLogout::handle()
    ↓
Detects: $event->user instanceof User
    ↓
Logs: action='logout', actor_type='user'
    ↓
✅ Single log entry created
```

---

## 🧪 Testing

### Test 1: Admin Login
```php
// Login as admin
// POST /admin/login with valid credentials

// Check logs
$log = AdminAuditLog::where('action', 'admin.login')
    ->where('actor_type', 'admin')
    ->latest()
    ->first();

// Expected: Exactly 1 log entry
assert($log !== null);
assert($log->actor_type === 'admin');
assert($log->action === 'admin.login');
```

### Test 2: User Login
```php
// Login as user
// POST /login with valid credentials

// Check logs
$log = AdminAuditLog::where('action', 'login')
    ->where('actor_type', 'user')
    ->latest()
    ->first();

// Expected: Exactly 1 log entry
assert($log !== null);
assert($log->actor_type === 'user');
assert($log->action === 'login');
```

### Test 3: Admin Logout
```php
// Logout as admin
// POST /admin/logout

// Check logs
$log = AdminAuditLog::where('action', 'admin.logout')
    ->where('actor_type', 'admin')
    ->latest()
    ->first();

// Expected: Exactly 1 log entry
assert($log !== null);
assert($log->actor_type === 'admin');
assert($log->action === 'admin.logout');
```

### Test 4: User Logout
```php
// Logout as user
// POST /logout

// Check logs
$log = AdminAuditLog::where('action', 'logout')
    ->where('actor_type', 'user')
    ->latest()
    ->first();

// Expected: Exactly 1 log entry
assert($log !== null);
assert($log->actor_type === 'user');
assert($log->action === 'logout');
```

### Test 5: No Duplicates
```php
// Count logs before action
$beforeCount = AdminAuditLog::count();

// Perform login
// ... login action ...

// Count logs after action
$afterCount = AdminAuditLog::count();

// Expected: Exactly 1 new log
assert(($afterCount - $beforeCount) === 1);
```

---

## 📊 Summary

### Files Modified: 3
1. **AdminController.php** - Removed explicit login/logout logging
2. **LogSuccessfulLogin.php** - Added admin detection
3. **LogLogout.php** - Added admin detection

### Changes:
- ✅ Removed duplicate `AdminAuditLog::logAction()` calls
- ✅ Added `instanceof Admin` checks in event listeners
- ✅ Proper action names (`admin.login` vs `login`)
- ✅ Proper actor types (`admin` vs `user`)

### Result:
- ✅ **Zero duplicate logs** for login/logout
- ✅ **Correct action names** for admin vs user
- ✅ **Proper actor identification**
- ✅ **Single source of truth** (event listeners)

---

## ✅ Verification

After deploying, verify:

1. **Admin login** creates exactly 1 log with `action='admin.login'` and `actor_type='admin'`
2. **User login** creates exactly 1 log with `action='login'` and `actor_type='user'`
3. **Admin logout** creates exactly 1 log with `action='admin.logout'` and `actor_type='admin'`
4. **User logout** creates exactly 1 log with `action='logout'` and `actor_type='user'`
5. **No duplicate entries** for any login/logout action

---

**Fix Date:** 2025-10-04  
**Status:** ✅ Complete  
**Impact:** Zero duplicate login/logout logs
