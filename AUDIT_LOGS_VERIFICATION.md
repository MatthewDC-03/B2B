# Audit Logs Verification Guide

## ✅ Verification Checklist

### 1. Check for Duplicate Admin Logging

Run this query to verify admins are NOT logged as both admin and user:

```php
// In tinker: php artisan tinker
use App\Models\AdminAuditLog;

// Check for records with BOTH admin_id and user_id set
$duplicates = AdminAuditLog::whereNotNull('admin_id')
    ->whereNotNull('user_id')
    ->get();

echo "Duplicate records (should be 0): " . $duplicates->count();
```

**Expected Result:** 0 records

---

### 2. Verify Admin Logs Have Correct Actor Type

```php
// Check all admin logs have actor_type = 'admin'
$adminLogs = AdminAuditLog::whereNotNull('admin_id')->get();
$incorrectType = $adminLogs->filter(fn($log) => $log->actor_type !== 'admin');

echo "Admin logs with wrong actor_type (should be 0): " . $incorrectType->count();
```

**Expected Result:** 0 records

---

### 3. Verify User Logs Have Correct Actor Type

```php
// Check all user logs have actor_type = 'user'
$userLogs = AdminAuditLog::whereNotNull('user_id')->get();
$incorrectType = $userLogs->filter(fn($log) => $log->actor_type !== 'user');

echo "User logs with wrong actor_type (should be 0): " . $incorrectType->count();
```

**Expected Result:** 0 records

---

### 4. Check Actor Type Distribution

```php
// Get count by actor type
$distribution = AdminAuditLog::selectRaw('actor_type, count(*) as count')
    ->groupBy('actor_type')
    ->get();

foreach ($distribution as $item) {
    echo "{$item->actor_type}: {$item->count}\n";
}
```

**Expected Output:**
```
admin: X
user: Y
system: Z (if any)
```

---

### 5. Verify Foreign Key is Removed

```sql
-- Run in PostgreSQL
SELECT constraint_name 
FROM information_schema.table_constraints 
WHERE table_name = 'admin_audit_logs' 
AND constraint_type = 'FOREIGN KEY';
```

**Expected Result:** Should NOT show `admin_audit_logs_user_id_foreign`

---

### 6. Test Admin Logging

```php
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Auth;

// Simulate admin login
Auth::guard('admin')->loginUsingId(1);

// Log admin action
AdminAuditLog::logAction(
    Auth::guard('admin')->id(),
    'test.action',
    'TestEntity',
    123,
    ['old' => 'value'],
    ['new' => 'value']
);

// Verify the log
$log = AdminAuditLog::latest()->first();
echo "Actor Type: " . $log->actor_type . "\n";
echo "Admin ID: " . $log->admin_id . "\n";
echo "User ID: " . ($log->user_id ?? 'NULL') . "\n";
```

**Expected Output:**
```
Actor Type: admin
Admin ID: 1
User ID: NULL
```

---

### 7. Test User Logging

```php
use App\Services\LoggerService;

// Log user action
LoggerService::logUser(
    action: 'test.action',
    description: 'Testing user logging',
    userId: 1
);

// Verify the log
$log = AdminAuditLog::latest()->first();
echo "Actor Type: " . $log->actor_type . "\n";
echo "Admin ID: " . ($log->admin_id ?? 'NULL') . "\n";
echo "User ID: " . $log->user_id . "\n";
```

**Expected Output:**
```
Actor Type: user
Admin ID: NULL
User ID: 1
```

---

### 8. Check View Rendering

Navigate to:
- **Index:** `/dashboard/admin/audit-logs`
- **Show:** `/dashboard/admin/audit-logs/{id}`

**Verify:**
- ✅ Actor Type filter shows: Admin, User, System
- ✅ Admin logs show purple badge
- ✅ User logs show blue badge
- ✅ Actor column shows correct name (admin email or company name)
- ✅ Description column shows for legacy entries
- ✅ Show page displays correct actor information based on type

---

## 🔍 Common Issues & Solutions

### Issue 1: Foreign Key Error
**Symptom:** `SQLSTATE[23503]: Foreign key violation`

**Solution:**
```bash
php artisan migrate
# This runs the fix migration to remove foreign key
```

---

### Issue 2: Admin Logged as Both Admin and User
**Symptom:** Records have both `admin_id` and `user_id` set

**Solution:**
```php
// Clean up duplicate records
AdminAuditLog::whereNotNull('admin_id')
    ->whereNotNull('user_id')
    ->update(['user_id' => null]);
```

---

### Issue 3: Wrong Actor Type
**Symptom:** `actor_type` doesn't match the ID field

**Solution:**
```php
// Fix admin logs
AdminAuditLog::whereNotNull('admin_id')
    ->where('actor_type', '!=', 'admin')
    ->update(['actor_type' => 'admin']);

// Fix user logs
AdminAuditLog::whereNotNull('user_id')
    ->whereNull('admin_id')
    ->where('actor_type', '!=', 'user')
    ->update(['actor_type' => 'user']);
```

---

## 📊 Database Schema Verification

### Expected Columns in `admin_audit_logs`:

```sql
SELECT column_name, data_type, is_nullable
FROM information_schema.columns
WHERE table_name = 'admin_audit_logs'
ORDER BY ordinal_position;
```

**Expected Columns:**
- `id` - bigint - NO
- `admin_id` - bigint - YES
- `user_id` - bigint - YES ✅ NEW
- `actor_type` - varchar - NO ✅ NEW
- `action` - varchar - NO
- `entity_type` - varchar - YES
- `entity_id` - bigint - YES
- `old_values` - json - YES
- `new_values` - json - YES
- `description` - text - YES ✅ NEW
- `ip_address` - inet - YES
- `user_agent` - varchar - YES
- `source` - varchar - NO ✅ NEW
- `created_at` - timestamp - YES
- `updated_at` - timestamp - YES

---

## ✅ Final Verification Script

Run this complete verification:

```php
use App\Models\AdminAuditLog;

echo "=== AUDIT LOGS VERIFICATION ===\n\n";

// 1. Check for duplicates
$duplicates = AdminAuditLog::whereNotNull('admin_id')
    ->whereNotNull('user_id')
    ->count();
echo "1. Duplicate records (admin_id AND user_id): {$duplicates} (should be 0)\n";

// 2. Check admin logs
$adminLogs = AdminAuditLog::where('actor_type', 'admin')->count();
$adminWithId = AdminAuditLog::whereNotNull('admin_id')->count();
echo "2. Admin logs: {$adminLogs} | With admin_id: {$adminWithId}\n";

// 3. Check user logs
$userLogs = AdminAuditLog::where('actor_type', 'user')->count();
$userWithId = AdminAuditLog::whereNotNull('user_id')->whereNull('admin_id')->count();
echo "3. User logs: {$userLogs} | With user_id: {$userWithId}\n";

// 4. Check for orphaned records
$orphaned = AdminAuditLog::whereNull('admin_id')
    ->whereNull('user_id')
    ->count();
echo "4. Orphaned logs (no actor): {$orphaned}\n";

// 5. Check actor type distribution
echo "\n5. Actor Type Distribution:\n";
$distribution = AdminAuditLog::selectRaw('actor_type, count(*) as count')
    ->groupBy('actor_type')
    ->get();
foreach ($distribution as $item) {
    echo "   - {$item->actor_type}: {$item->count}\n";
}

// 6. Check for new fields
$sample = AdminAuditLog::latest()->first();
if ($sample) {
    echo "\n6. Sample Log Fields:\n";
    echo "   - Has user_id column: " . (isset($sample->user_id) ? 'YES' : 'NO') . "\n";
    echo "   - Has actor_type: " . (isset($sample->actor_type) ? 'YES' : 'NO') . "\n";
    echo "   - Has description: " . (isset($sample->description) ? 'YES' : 'NO') . "\n";
    echo "   - Has source: " . (isset($sample->source) ? 'YES' : 'NO') . "\n";
}

echo "\n=== VERIFICATION COMPLETE ===\n";
```

---

## 🎯 Success Criteria

All checks should pass:
- ✅ No duplicate records (both admin_id and user_id set)
- ✅ All admin logs have `actor_type = 'admin'`
- ✅ All user logs have `actor_type = 'user'`
- ✅ Admin logs have `admin_id` set, `user_id` is NULL
- ✅ User logs have `user_id` set, `admin_id` is NULL
- ✅ Foreign key constraint removed
- ✅ New columns exist (user_id, actor_type, description, source)
- ✅ Views render correctly with actor type badges

---

## 📝 Summary

The unified audit logging system ensures:
1. **No Duplication:** Admins are logged ONLY as 'admin' with admin_id
2. **Clear Separation:** Users are logged ONLY as 'user' with user_id
3. **Proper Typing:** actor_type always matches the ID field set
4. **Immutable Logs:** No foreign key constraints allow orphaned records
5. **Complete Tracking:** All fields (description, source) properly stored

Run the verification scripts above to confirm everything is working correctly!
