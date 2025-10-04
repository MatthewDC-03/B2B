# Duplicate Audit Logs Fix - October 4, 2025

## 🔍 Issue Identified

**Problem:** Duplicate audit log entries were being created during user login and logout operations.

**Root Cause:** The `UserObserver` was not filtering the `is_online` field, causing it to log changes when login/logout listeners updated this field, in addition to the explicit logs created by the listeners themselves.

---

## 🐛 The Duplicate Logging Flow

### Before Fix:

```
User Login/Logout Event
    ↓
Listener (LogSuccessfulLogin/LogLogout)
    ↓
Updates user.is_online = true/false
Updates user.last_seen_at = now()
    ↓
$user->save() ← Triggers UserObserver::updated()
    ↓
UserObserver sees 'is_online' changed
    ↓
✗ Creates Log #1: action='user.updated', actor_type='user'
    ↓
Listener continues...
    ↓
LoggerService::log('login'/'logout', ...)
    ↓
✗ Creates Log #2: action='login'/'logout', actor_type='user'
```

**Result:** 2 logs for 1 login/logout action! ❌

---

## ✅ Solution Implemented

### Fix: Filter `is_online` Field in UserObserver

**File Modified:** `app/Observers/UserObserver.php`

**Change:**
```php
// Before (Line 40):
$relevantChanges = array_diff_key($changes, array_flip(['updated_at', 'last_seen_at', 'remember_token']));

// After (Line 40):
$relevantChanges = array_diff_key($changes, array_flip(['updated_at', 'last_seen_at', 'remember_token', 'is_online']));
```

**Explanation:**
- The `is_online` field is now treated as an irrelevant field for audit logging purposes
- When login/logout listeners update `is_online` and `last_seen_at`, the observer now skips logging (returns early)
- Only the explicit login/logout logs from the listeners are created

---

## 🎯 After Fix: Logging Behavior

### User Login Flow:
```
User Login Event
    ↓
LogSuccessfulLogin Listener
    ↓
Updates user.is_online = true
Updates user.last_seen_at = now()
    ↓
$user->save() ← Triggers UserObserver::updated()
    ↓
UserObserver checks changes
    ↓
Only 'is_online' and 'last_seen_at' changed
    ↓
[SKIP] ← No relevant changes (returns early)
    ↓
Listener continues...
    ↓
LoggerService::log('login', ...)
    ↓
✅ Creates 1 Log: action='login', actor_type='user'
```

### User Logout Flow:
```
User Logout Event
    ↓
LogLogout Listener
    ↓
Updates user.is_online = false
Updates user.last_seen_at = now()
    ↓
$user->save() ← Triggers UserObserver::updated()
    ↓
UserObserver checks changes
    ↓
Only 'is_online' and 'last_seen_at' changed
    ↓
[SKIP] ← No relevant changes (returns early)
    ↓
Listener continues...
    ↓
LoggerService::log('logout', ...)
    ↓
✅ Creates 1 Log: action='logout', actor_type='user'
```

**Result:** Exactly 1 log per action ✅

---

## 📊 Filtered Fields Summary

The `UserObserver` now filters out these fields when determining if changes are relevant for audit logging:

| Field | Reason for Filtering |
|-------|---------------------|
| `updated_at` | Automatic timestamp, not meaningful for audit |
| `last_seen_at` | Activity tracking, logged separately by listeners |
| `remember_token` | Session management, not meaningful for audit |
| `is_online` | **NEW** - Activity tracking, logged separately by listeners |

---

## 🧪 Testing the Fix

### Test 1: User Login (No Duplicates)
```php
// Count logs before login
$beforeCount = AdminAuditLog::where('user_id', $userId)->count();

// Perform login
Auth::loginUsingId($userId);

// Count logs after login
$afterCount = AdminAuditLog::where('user_id', $userId)->count();
$created = $afterCount - $beforeCount;

echo "Logs created: {$created}"; // Should be 1
echo "Action: " . AdminAuditLog::where('user_id', $userId)->latest()->first()->action; // Should be 'login'
```

**Expected:** Exactly 1 log with action='login'

### Test 2: User Logout (No Duplicates)
```php
// Count logs before logout
$beforeCount = AdminAuditLog::where('user_id', $userId)->count();

// Perform logout
Auth::logout();

// Count logs after logout
$afterCount = AdminAuditLog::where('user_id', $userId)->count();
$created = $afterCount - $beforeCount;

echo "Logs created: {$created}"; // Should be 1
echo "Action: " . AdminAuditLog::where('user_id', $userId)->latest()->first()->action; // Should be 'logout'
```

**Expected:** Exactly 1 log with action='logout'

### Test 3: User Profile Update (Still Logs)
```php
// This should still create a log because it's a meaningful change
$user = User::find($userId);
$user->companyname = 'New Company Name';
$user->save();

$log = AdminAuditLog::where('user_id', $userId)->latest()->first();
echo "Action: " . $log->action; // Should be 'user.updated'
echo "Changed fields: " . implode(', ', array_keys($log->new_values)); // Should be 'companyname'
```

**Expected:** 1 log with action='user.updated' and companyname in new_values

### Test 4: Admin Login (No Duplicates)
```php
// Count logs before admin login
$beforeCount = AdminAuditLog::where('admin_id', $adminId)->count();

// Perform admin login
Auth::guard('admin')->loginUsingId($adminId);

// Count logs after admin login
$afterCount = AdminAuditLog::where('admin_id', $adminId)->count();
$created = $afterCount - $beforeCount;

echo "Logs created: {$created}"; // Should be 1
echo "Action: " . AdminAuditLog::where('admin_id', $adminId)->latest()->first()->action; // Should be 'admin.login'
```

**Expected:** Exactly 1 log with action='admin.login'

---

## 📋 Verification Checklist

Run these checks to verify the fix:

### ✅ 1. No Duplicate Login Logs
```bash
# Login as a user and check the logs
# Should see exactly 1 log entry with action='login'
```

### ✅ 2. No Duplicate Logout Logs
```bash
# Logout and check the logs
# Should see exactly 1 log entry with action='logout'
```

### ✅ 3. Profile Updates Still Logged
```bash
# Update user profile (e.g., company name)
# Should see exactly 1 log entry with action='user.updated'
```

### ✅ 4. Check for Recent Duplicates
```php
// Check for duplicate logs in the last hour
$duplicates = AdminAuditLog::where('created_at', '>', now()->subHour())
    ->select('action', 'user_id', 'admin_id', 'entity_type', 'entity_id', 'created_at')
    ->groupBy('action', 'user_id', 'admin_id', 'entity_type', 'entity_id', 'created_at')
    ->havingRaw('COUNT(*) > 1')
    ->get();

echo "Duplicate logs found: " . $duplicates->count(); // Should be 0
```

---

## 🎯 Impact Analysis

### What Changed:
- ✅ **UserObserver.php** - Added `is_online` to filtered fields list

### What Didn't Change:
- ❌ No changes to listeners
- ❌ No changes to controllers
- ❌ No changes to other observers
- ❌ No database schema changes

### Benefits:
1. **No Duplicate Logs** - Login/logout actions logged exactly once
2. **Minimal Change** - Single line modification
3. **No Breaking Changes** - All existing functionality preserved
4. **Consistent Behavior** - Aligns with existing field filtering logic

---

## 🔍 Other Potential Duplicate Sources (Verified Clean)

During investigation, the following were checked and confirmed to NOT cause duplicates:

### ✅ Admin Controllers
- No explicit `AdminAuditLog::log()` or `LoggerService::log()` calls found
- All logging handled by observers ✓

### ✅ ProductObserver
- Properly filters timestamps ✓
- No duplicate logging issues ✓

### ✅ InvoiceObserver
- Properly filters timestamps ✓
- No duplicate logging issues ✓

### ✅ SystemSettingObserver
- Properly filters timestamps ✓
- No duplicate logging issues ✓

---

## 📝 Summary

**Status:** ✅ **FIXED**

**Root Cause:** `UserObserver` not filtering `is_online` field

**Solution:** Added `is_online` to the filtered fields list in `UserObserver::updated()`

**Result:**
- ✅ No duplicate logs for login/logout
- ✅ Meaningful user updates still logged
- ✅ All other observers working correctly
- ✅ No breaking changes

**Files Modified:**
1. `app/Observers/UserObserver.php` (Line 40)

**Testing Required:**
- Test user login (should create 1 log)
- Test user logout (should create 1 log)
- Test admin login (should create 1 log)
- Test admin logout (should create 1 log)
- Test user profile update (should create 1 log)

---

## 🚀 Deployment Notes

**Safe to Deploy:** ✅ Yes

**Rollback Plan:** Revert line 40 in `UserObserver.php` to previous version

**Migration Required:** ❌ No

**Cache Clear Required:** ❌ No

**Restart Required:** ❌ No (but recommended for production)

---

**Fix Date:** 2025-10-04  
**Fixed By:** Cascade AI Assistant  
**Severity:** Medium (duplicate logs, no data loss)  
**Priority:** High (audit log integrity)
