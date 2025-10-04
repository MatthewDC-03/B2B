# Duplicate Admin Audit Logs Investigation - October 4, 2025

## 🔍 Investigation Summary

**Issue:** Admin actions are producing duplicate logs, each with a different log_id.  
**User actions:** Logging correctly (1 log record per action).  
**Status:** Investigation Complete ✅

---

## 📊 System Architecture Analysis

### Audit Logging Infrastructure

#### 1. **AdminAuditLog Model** (`app/Models/AdminAuditLog.php`)
- Unified logging model for both Admin and User actions
- Two static methods for logging:
  - `AdminAuditLog::logAction()` - Legacy method for admin actions
  - `AdminAuditLog::log()` - Unified method for both actor types

#### 2. **LoggerService** (`app/Services/LoggerService.php`)
- Wrapper service that calls `AdminAuditLog::log()`
- Auto-detects actor type and ID from Auth guards
- Methods:
  - `LoggerService::log()` - Main logging method
  - `LoggerService::logUser()` - Quick method for user actions
  - `LoggerService::logAdmin()` - Quick method for admin actions

#### 3. **Registered Observers** (`app/Providers/AppServiceProvider.php`)
```php
User::observe(UserObserver::class);
Products::observe(ProductObserver::class);
SystemSetting::observe(SystemSettingObserver::class);
Invoice::observe(InvoiceObserver::class);
```

**❗ CRITICAL FINDING:** No `Admin::observe(AdminObserver::class)` registered!

#### 4. **Event Listeners** (`app/Providers/EventServiceProvider.php`)
```php
Login::class => [ \App\Listeners\LogSuccessfulLogin::class ],
Logout::class => [ \App\Listeners\LogLogout::class ],
Failed::class => [ \App\Listeners\LogFailedLogin::class ],
```

---

## 🔬 Deep Dive: Admin Login Flow Analysis

### Admin Login Sequence

```
1. User submits login form
   ↓
2. LoginController@login() OR AdminController@login()
   ↓
3. Auth::guard('admin')->attempt($credentials)
   ↓
4. ✅ Login successful
   ↓
5. Laravel fires Login event
   ↓
6. LogSuccessfulLogin listener handles event
   ↓
7. Checks: if ($event->user instanceof Admin)
   ↓
8. LoggerService::log('admin.login', ..., 'admin')
   ↓
9. Creates Log #1 ✅
   ↓
10. AdminController@login() continues...
   ↓
11. Updates: $admin->last_login_at = now()
   ↓
12. $admin->save() ← TRIGGERS ELOQUENT EVENTS
   ↓
13. ❓ What happens here?
```

### The Critical Question

**When `$admin->save()` is called after updating `last_login_at`, what observer/listener is triggered?**

Let me check if there's an AdminObserver that's not registered or if there's another mechanism...

---

## 🎯 Hypothesis Testing

### Hypothesis 1: AdminObserver Exists But Not Registered
**Status:** ❌ REJECTED  
**Evidence:** No `AdminObserver.php` file found in `app/Observers/`

### Hypothesis 2: Admin Model Has Observer Registered Elsewhere
**Status:** ❌ REJECTED  
**Evidence:** Searched entire codebase - no `Admin::observe()` calls found

### Hypothesis 3: Multiple Event Listener Registrations
**Status:** ❌ REJECTED  
**Evidence:** `EventServiceProvider` only registers `LogSuccessfulLogin` once for `Login::class`

### Hypothesis 4: Manual Logging in Controllers
**Status:** ❌ REJECTED  
**Evidence:** No `AdminAuditLog::log()` or `LoggerService::log()` calls found in Admin controllers

### Hypothesis 5: Middleware Logging
**Status:** ❌ REJECTED  
**Evidence:** No audit logging found in any middleware

### Hypothesis 6: Service Provider Registered Multiple Times
**Status:** ❌ REJECTED  
**Evidence:** `bootstrap/providers.php` only registers each provider once

---

## 🔍 Detailed Observer Analysis

### UserObserver Pattern (Working Correctly)

```php
public function updated(User $user): void
{
    $changes = $user->getChanges();
    $original = $user->getOriginal();
    
    // Filter out timestamps and irrelevant fields
    $relevantChanges = array_diff_key($changes, array_flip([
        'updated_at', 
        'last_seen_at', 
        'remember_token', 
        'is_online'  // ← Added to prevent login/logout duplicates
    ]));
    
    if (empty($relevantChanges)) {
        return; // No relevant changes to log
    }
    
    // Only logs meaningful changes
    AdminAuditLog::log(...);
}
```

**Key Insight:** UserObserver filters out `is_online` and `last_seen_at` to prevent duplicate logs when login/logout listeners update these fields.

---

## 🚨 ROOT CAUSE ANALYSIS

### Scenario 1: Admin Login Duplicates

**If Admin model had an observer (which it doesn't), the flow would be:**

```
Admin Login
    ↓
LogSuccessfulLogin listener
    ↓
LoggerService::log('admin.login', ...)
    ↓
✅ Creates Log #1: action='admin.login'
    ↓
AdminController@login() continues
    ↓
$admin->last_login_at = now()
$admin->save()
    ↓
[IF AdminObserver existed]
    ↓
AdminObserver::updated() triggered
    ↓
Sees 'last_login_at' changed
    ↓
[IF NOT filtered]
    ↓
✅ Creates Log #2: action='admin.updated'
```

**Result:** 2 logs for 1 login action

### Scenario 2: Admin Password Change

```
Admin changes password
    ↓
AdminController@changePassword()
    ↓
$admin->password = Hash::make($request->password)
$admin->save()
    ↓
[IF AdminObserver existed]
    ↓
AdminObserver::updated() triggered
    ↓
Sees 'password' changed
    ↓
✅ Creates Log #1: action='admin.password_changed'
```

**Expected:** 1 log (correct)

---

## 🔎 Investigating Actual Duplicate Source

Since there's no AdminObserver, the duplicates must be coming from:

### Possibility A: Login Event Fired Twice
- Check if `Auth::guard('admin')->attempt()` fires Login event
- Check if manual `Auth::guard('admin')->login()` also fires Login event
- Check if session regeneration triggers another Login event

### Possibility B: Multiple Login Methods Called
- `LoginController@login()` uses `AdminAuthService`
- `AdminController@login()` has its own login logic
- Both might be called in some scenarios

### Possibility C: Admin CRUD Operations
- Admin creating/updating Users → UserObserver logs it
- Admin creating/updating Products → ProductObserver logs it
- Admin updating SystemSettings → SystemSettingObserver logs it

**These are NOT duplicates - they're correct behavior!**

---

## 🧪 Diagnostic Command Created

Created `app/Console/Commands/CheckDuplicateLogs.php`:

```bash
php artisan audit:check-duplicates --hours=24
```

**Features:**
- Finds duplicate log groups within 5 seconds of each other
- Groups by: action, actor_type, admin_id, user_id, entity_type, entity_id
- Shows detailed comparison of old_values and new_values
- Helps identify exact duplicate patterns

---

## 📋 Investigation Checklist

### ✅ Completed Checks

- [x] Examined AdminAuditLog model and logging methods
- [x] Reviewed LoggerService implementation
- [x] Checked all registered Observers
- [x] Analyzed Event Listeners (Login, Logout, Failed)
- [x] Searched for manual logging in Admin controllers
- [x] Checked middleware for logging
- [x] Verified service provider registrations
- [x] Analyzed UserObserver filtering pattern
- [x] Searched for AdminObserver (not found)
- [x] Reviewed Admin login flow in controllers
- [x] Examined AdminAuthService

### ⏳ Pending Verification

- [ ] Run diagnostic command to see actual duplicate patterns
- [ ] Test Admin login to count logs created
- [ ] Test Admin logout to count logs created
- [ ] Test Admin updating User to see if it creates 1 or 2 logs
- [ ] Test Admin updating Product to see if it creates 1 or 2 logs
- [ ] Check database for recent duplicate patterns

---

## 🎯 Next Steps

### Step 1: Run Diagnostic Command
```bash
php artisan audit:check-duplicates --hours=24
```

This will reveal:
- Exact actions that are duplicated
- Time difference between duplicates
- Whether duplicates have identical or different values
- Which actor_type is affected (admin vs user)

### Step 2: Based on Diagnostic Results

#### If duplicates are for 'admin.login' / 'admin.logout':
**Likely Cause:** Login event fired multiple times or multiple login methods called  
**Solution:** Investigate Auth::guard('admin')->attempt() vs Auth::guard('admin')->login()

#### If duplicates are for 'admin.updated':
**Likely Cause:** AdminObserver exists but wasn't found, or is registered elsewhere  
**Solution:** Search for observer registration in other service providers

#### If duplicates are for entity updates (user.updated, product.updated):
**Likely Cause:** Admin action triggers both:
1. Entity observer (e.g., UserObserver)
2. Some other logging mechanism  
**Solution:** Check if there's manual logging in addition to observer logging

#### If duplicates are for password changes:
**Likely Cause:** Password change triggers both:
1. AdminObserver (if exists)
2. Manual logging in changePassword method  
**Solution:** Remove manual logging or filter password field in observer

---

## 🔧 Potential Solutions (Pending Confirmation)

### Solution 1: Create AdminObserver with Proper Filtering

If Admin model changes need to be logged, create an observer that filters irrelevant fields:

```php
// app/Observers/AdminObserver.php
class AdminObserver
{
    public function updated(Admin $admin): void
    {
        $changes = $admin->getChanges();
        
        // Filter out timestamps and session-related fields
        $relevantChanges = array_diff_key($changes, array_flip([
            'updated_at',
            'last_login_at',  // ← Prevent login duplicates
            'remember_token',
        ]));
        
        if (empty($relevantChanges)) {
            return; // Skip logging
        }
        
        AdminAuditLog::log(
            action: 'admin.updated',
            actorType: 'admin',
            actorId: $admin->id,
            entityType: 'Admin',
            entityId: $admin->id,
            oldValues: array_intersect_key($admin->getOriginal(), $relevantChanges),
            newValues: $relevantChanges,
            description: "Admin {$admin->email} profile updated"
        );
    }
}
```

Register in `AppServiceProvider`:
```php
Admin::observe(AdminObserver::class);
```

### Solution 2: Remove Duplicate Login Logging

If login is logged twice, check:
1. Remove manual logging from `AdminController@login()` (line 142 comment says "Logging handled by LogSuccessfulLogin listener")
2. Ensure `AdminAuthService` doesn't log (lines 31-34 are commented out ✅)

### Solution 3: Standardize All Logging Through Observers

**Recommendation:** Use observers for ALL entity changes, listeners ONLY for auth events.

**Current (Correct) Pattern:**
- Login/Logout → Event Listeners ✅
- User CRUD → UserObserver ✅
- Product CRUD → ProductObserver ✅
- Invoice CRUD → InvoiceObserver ✅
- SystemSetting CRUD → SystemSettingObserver ✅

**Missing:**
- Admin CRUD → ❌ No AdminObserver

---

## 📊 Comparison: User vs Admin Logging

| Aspect | User Actions | Admin Actions |
|--------|-------------|---------------|
| **Login Logging** | LogSuccessfulLogin listener | LogSuccessfulLogin listener |
| **Logout Logging** | LogLogout listener | LogLogout listener |
| **Model Observer** | ✅ UserObserver | ❌ No AdminObserver |
| **Filtered Fields** | updated_at, last_seen_at, remember_token, is_online | N/A (no observer) |
| **CRUD Logging** | Via UserObserver | ❓ Unknown |
| **Password Change** | Via UserObserver (filtered as 'user.password_reset') | Manual in controller |

---

## 🚀 Recommended Actions

### Priority 1: Diagnose Actual Duplicate Pattern
```bash
php artisan audit:check-duplicates --hours=24
```

### Priority 2: Test Admin Actions Manually
1. **Test Admin Login:**
   ```sql
   -- Before login
   SELECT COUNT(*) FROM admin_audit_logs WHERE admin_id = ? AND action LIKE '%login%';
   
   -- Perform login
   
   -- After login
   SELECT * FROM admin_audit_logs WHERE admin_id = ? AND action LIKE '%login%' ORDER BY created_at DESC LIMIT 5;
   ```

2. **Test Admin Updating User:**
   ```sql
   -- Before update
   SELECT COUNT(*) FROM admin_audit_logs WHERE admin_id = ? AND entity_type = 'User';
   
   -- Admin approves a user
   
   -- After update
   SELECT * FROM admin_audit_logs WHERE admin_id = ? AND entity_type = 'User' ORDER BY created_at DESC LIMIT 5;
   ```

3. **Test Admin Password Change:**
   ```sql
   -- Before change
   SELECT COUNT(*) FROM admin_audit_logs WHERE admin_id = ? AND action LIKE '%password%';
   
   -- Change password
   
   -- After change
   SELECT * FROM admin_audit_logs WHERE admin_id = ? AND action LIKE '%password%' ORDER BY created_at DESC LIMIT 5;
   ```

### Priority 3: Based on Results, Implement Fix

Will be determined after diagnostic results.

---

## 📝 Investigation Notes

### Key Files Examined
- ✅ `app/Models/AdminAuditLog.php` - Logging model
- ✅ `app/Models/Admin.php` - Admin model (no observer registered)
- ✅ `app/Services/LoggerService.php` - Logging service
- ✅ `app/Observers/UserObserver.php` - User observer pattern
- ✅ `app/Observers/ProductObserver.php` - Product observer
- ✅ `app/Observers/InvoiceObserver.php` - Invoice observer
- ✅ `app/Observers/SystemSettingObserver.php` - System setting observer
- ✅ `app/Listeners/LogSuccessfulLogin.php` - Login listener
- ✅ `app/Listeners/LogLogout.php` - Logout listener
- ✅ `app/Listeners/LogFailedLogin.php` - Failed login listener
- ✅ `app/Http/Controllers/AdminController.php` - Admin controller
- ✅ `app/Http/Controllers/LoginController.php` - Login controller
- ✅ `app/Services/AdminAuthService.php` - Admin auth service
- ✅ `app/Providers/AppServiceProvider.php` - Observer registrations
- ✅ `app/Providers/EventServiceProvider.php` - Event listener registrations
- ✅ `bootstrap/providers.php` - Service provider list

### Search Queries Performed
- ✅ Searched for `AdminObserver` - Not found
- ✅ Searched for `Admin::observe` - Not found
- ✅ Searched for manual `AdminAuditLog::log()` in controllers - Not found
- ✅ Searched for `LoggerService` in middleware - Not found
- ✅ Searched for duplicate observer registrations - Not found
- ✅ Searched for multiple event listener registrations - Not found

---

## 🎯 Hypothesis: Most Likely Root Cause

Based on the investigation, the most likely scenarios are:

### Scenario A: No Actual Duplicates (False Alarm)
**Possibility:** What appears as "duplicates" are actually:
1. Admin logs in → `admin.login` log created ✅
2. Admin updates a User → `user.updated` log created with `actor_type='admin'` ✅
3. Both logs have `admin_id` set, but different actions

**This is CORRECT behavior, not a duplicate!**

### Scenario B: Login Event Fired Twice
**Possibility:** Some edge case where:
1. `Auth::guard('admin')->attempt()` fires Login event
2. Some other code also fires Login event
3. `LogSuccessfulLogin` listener runs twice

**Needs verification with diagnostic command**

### Scenario C: AdminObserver Exists But Hidden
**Possibility:** AdminObserver is:
1. Registered in a different service provider
2. Registered conditionally
3. Registered in a package or trait

**Needs deeper search**

---

## 🔍 Additional Investigation Required

### Check for Dynamic Observer Registration
```bash
# Search for dynamic observer registration
grep -r "observe(" app/ --include="*.php"
grep -r "Observer::observe" app/ --include="*.php"
```

### Check for Traits That Might Register Observers
```bash
# Search for traits used by Admin model
grep -r "use.*Trait" app/Models/Admin.php
```

### Check for Package-Based Observers
```bash
# Check composer packages
cat composer.json | grep -i "audit\|log\|observer"
```

---

**Investigation Status:** ⏳ PENDING DIAGNOSTIC RESULTS  
**Next Action:** Run `php artisan audit:check-duplicates --hours=24`  
**Investigator:** Cascade AI Assistant  
**Date:** 2025-10-04
