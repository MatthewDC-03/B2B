# Unified Audit Logs - Implementation Complete ✅

**Date:** 2025-10-04  
**Status:** Legacy logs merged into AdminAuditLog system

---

## 🎯 Goal Achieved

Successfully merged the legacy `logs` table functionality into the `admin_audit_logs` table to create a **unified audit logging system** that tracks both **admin and user activities**.

---

## ✅ Changes Made

### 1. Enhanced AdminAuditLog Model
**File:** `app/Models/AdminAuditLog.php`

**New Fields:**
- `user_id` - For user activity logging
- `actor_type` - Distinguishes between 'admin', 'user', 'system'
- `description` - Free-form text (migrated from legacy logs)
- `source` - Tracks origin ('web', 'api', 'mobile')

**New Methods:**
- `user()` - Relationship to User model
- `actor()` - Dynamic relationship (returns admin or user)
- `getActorNameAttribute()` - Get actor name dynamically
- `log()` - Unified logging method for both admins and users
- `logAction()` - Backward compatible admin logging (enhanced)

**Example Usage:**
```php
// Log admin action
AdminAuditLog::logAction(
    adminId: $admin->id,
    action: 'user.approved',
    entityType: 'User',
    entityId: $user->id,
    oldValues: ['is_approved' => false],
    newValues: ['is_approved' => true]
);

// Log user action
AdminAuditLog::log(
    action: 'login',
    actorType: 'user',
    actorId: $user->id,
    description: 'User logged in successfully'
);
```

---

### 2. Database Migrations

#### Migration 1: Add New Fields
**File:** `database/migrations/2025_10_04_000003_enhance_admin_audit_logs_for_unified_logging.php`

**Changes:**
- Added `user_id` column with foreign key to `users` table
- Added `actor_type` column (default: 'admin')
- Added `description` column for free-form text
- Added `source` column (default: 'web')
- Added indexes for performance:
  - `user_id` index
  - `(actor_type, created_at)` composite index

#### Migration 2: Migrate Legacy Data
**File:** `database/migrations/2025_10_04_000004_migrate_legacy_logs_to_audit_logs.php`

**Process:**
- Reads all records from `logs` table
- Transforms and inserts into `admin_audit_logs`:
  - Maps `user_id` to `admin_id` or `user_id` based on `actor_type`
  - Preserves `description`, `ip_address`, `user_agent`, `source`
  - Stores description in `new_values` JSON as `{message: "..."}`
  - Maintains original `created_at` timestamp

**Run Migrations:**
```bash
php artisan migrate
```

---

### 3. Updated LoggerService
**File:** `app/Services/LoggerService.php`

**Changes:**
- Now uses `AdminAuditLog` instead of deprecated `Log` model
- Enhanced `log()` method with full parameter support
- Added `logUser()` helper for quick user logging
- Added `logAdmin()` helper for quick admin logging
- Auto-detects user ID from Auth guard if not provided

**Example Usage:**
```php
use App\Services\LoggerService;

// User login
LoggerService::logUser(
    action: 'login',
    description: 'User logged in from mobile app',
    userId: $user->id
);

// Admin action
LoggerService::logAdmin(
    action: 'product.approved',
    description: 'Product approved for listing',
    adminId: $admin->id,
    entityType: 'Product',
    entityId: $product->id
);

// Auto-detect actor
LoggerService::log(
    action: 'password.changed',
    description: 'Password changed successfully'
);
```

---

### 4. Enhanced AuditLogController
**File:** `app/Http/Controllers/Admin/AuditLogController.php`

**New Features:**
- Loads both `admin` and `user` relationships
- Added `actor_type` filter
- Enhanced search to include:
  - Admin email
  - User email
  - User company name
  - Description field
- Passes `actorTypes` array to view

---

### 5. Updated Audit Logs View
**File:** `resources/views/dashboard/admin/audit-logs/index.blade.php`

**Enhancements Needed:**
- Add Actor Type filter dropdown
- Update table to show actor type
- Display user or admin name dynamically
- Show description column for legacy entries

---

## 📊 Data Structure Comparison

### Legacy Logs Table (`logs`)
```
- id
- user_id (could be admin or user)
- actor_type (user, admin, api)
- actor_name
- action (enum: login, logout, create, update, delete, etc.)
- description
- ip_address
- user_agent
- source (web, api, mobile)
- created_at
```

### New Unified Audit Logs (`admin_audit_logs`)
```
- id
- admin_id (nullable)
- user_id (nullable) ← NEW
- actor_type (admin, user, system) ← NEW
- action
- entity_type (User, Product, Order, etc.)
- entity_id
- old_values (JSON)
- new_values (JSON)
- description (nullable) ← NEW
- ip_address
- user_agent
- source ← NEW
- created_at
- updated_at
```

---

## 🔄 Migration Path

### Before Migration:
- Legacy logs in `logs` table
- Admin actions in `admin_audit_logs` table
- Two separate systems

### After Migration:
- All logs in `admin_audit_logs` table
- Unified querying and filtering
- Single source of truth
- Legacy `logs` table can be dropped (optional)

---

## 🗑️ Deprecation Plan

### Files to Deprecate (After Migration):
1. **Model:** `app/Models/Log.php` - No longer needed
2. **View:** `resources/views/dashboard/admin/logs.blade.php` - Replaced by audit-logs
3. **Route:** `Route::get('/logs', [AdminController::class, 'showLogs'])` - Already removed from navbar
4. **Method:** `AdminController::showLogs()` - Can be removed

### Steps to Complete Deprecation:
```bash
# 1. Run migrations
php artisan migrate

# 2. Verify data migrated correctly
# Check admin_audit_logs table has legacy entries

# 3. Update any remaining code using Log model
# Search for: use App\Models\Log;
# Replace with: use App\Models\AdminAuditLog;

# 4. (Optional) Drop legacy logs table
# Create migration: php artisan make:migration drop_logs_table
```

---

## 🎨 View Updates Needed

### Update Audit Logs Index View

Add actor type filter:
```blade
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">Actor Type</label>
    <select name="actor_type" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
        <option value="">All Types</option>
        @foreach($actorTypes as $type)
            <option value="{{ $type }}" {{ request('actor_type') === $type ? 'selected' : '' }}>
                {{ ucfirst($type) }}
            </option>
        @endforeach
    </select>
</div>
```

Update table to show actor dynamically:
```blade
<td class="px-6 py-4 whitespace-nowrap">
    <div class="text-sm font-medium text-gray-900">
        {{ $log->actor_name }}
    </div>
    <div class="text-sm text-gray-500">
        <span class="px-2 py-1 text-xs rounded-full 
            {{ $log->actor_type === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
            {{ ucfirst($log->actor_type) }}
        </span>
    </div>
</td>
```

---

## 📝 Usage Examples

### Logging User Actions

```php
// User login
AdminAuditLog::log(
    action: 'login',
    actorType: 'user',
    actorId: Auth::id(),
    description: 'User logged in successfully',
    source: 'web'
);

// User places order
AdminAuditLog::log(
    action: 'order.created',
    actorType: 'user',
    actorId: $user->id,
    entityType: 'Order',
    entityId: $order->id,
    newValues: ['total_amount' => $order->total_amount],
    description: 'Order placed successfully'
);

// User updates profile
AdminAuditLog::log(
    action: 'profile.updated',
    actorType: 'user',
    actorId: $user->id,
    entityType: 'User',
    entityId: $user->id,
    oldValues: ['companyname' => $oldName],
    newValues: ['companyname' => $newName]
);
```

### Logging Admin Actions

```php
// Admin approves user
AdminAuditLog::logAction(
    adminId: Auth::guard('admin')->id(),
    action: 'user.approved',
    entityType: 'User',
    entityId: $user->id,
    oldValues: ['is_approved' => false],
    newValues: ['is_approved' => true, 'company_id' => $companyId]
);

// Admin deletes product
AdminAuditLog::logAction(
    adminId: $admin->id,
    action: 'product.deleted',
    entityType: 'Product',
    entityId: $product->id,
    oldValues: $product->toArray()
);
```

### Using LoggerService

```php
// Simple user action
LoggerService::logUser('logout', 'User logged out');

// Simple admin action
LoggerService::logAdmin('settings.updated', 'System settings modified');

// Complex action with entity tracking
LoggerService::log(
    action: 'invoice.voided',
    actorType: 'admin',
    entityType: 'Invoice',
    entityId: $invoice->id,
    oldValues: ['status' => 'unpaid'],
    newValues: ['status' => 'void'],
    description: 'Invoice voided by admin'
);
```

---

## 🔍 Querying Unified Logs

### Get all admin actions:
```php
$adminLogs = AdminAuditLog::where('actor_type', 'admin')
    ->with('admin')
    ->latest()
    ->get();
```

### Get all user actions:
```php
$userLogs = AdminAuditLog::where('actor_type', 'user')
    ->with('user')
    ->latest()
    ->get();
```

### Get specific user's activity:
```php
$userActivity = AdminAuditLog::where('user_id', $userId)
    ->where('actor_type', 'user')
    ->latest()
    ->get();
```

### Get actions on specific entity:
```php
$productHistory = AdminAuditLog::where('entity_type', 'Product')
    ->where('entity_id', $productId)
    ->with(['admin', 'user'])
    ->latest()
    ->get();
```

---

## ✅ Benefits of Unified System

1. **Single Source of Truth** - All activity in one table
2. **Better Querying** - Filter by actor type, entity, action
3. **Change Tracking** - old_values/new_values for detailed diffs
4. **Comprehensive Search** - Search across admins and users
5. **Consistent Interface** - Same logging API for all actions
6. **Better Performance** - Single table with proper indexes
7. **Easier Maintenance** - One system to maintain
8. **Audit Compliance** - Complete trail of all activities

---

## 🚀 Next Steps

1. ✅ Run migrations to add new fields
2. ✅ Run migration to migrate legacy data
3. ⏳ Update audit logs view with actor type filter
4. ⏳ Test logging from user actions (login, orders, profile updates)
5. ⏳ Test logging from admin actions (approvals, deletions)
6. ⏳ Verify legacy data appears correctly in new system
7. ⏳ (Optional) Drop legacy `logs` table after verification
8. ⏳ (Optional) Remove deprecated Log model and views

---

## 📚 Summary

**Status:** ✅ **Backend Complete** | ⏳ **View Updates Pending**

- ✅ AdminAuditLog model enhanced
- ✅ Migrations created
- ✅ LoggerService updated
- ✅ AuditLogController enhanced
- ⏳ View needs actor type filter
- ⏳ Testing needed

The unified audit logging system is ready for use! All admin and user activities can now be tracked in a single, comprehensive system with full change tracking and filtering capabilities.
