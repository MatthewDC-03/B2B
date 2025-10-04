# System Admin Panel Documentation

## Overview
This document describes the comprehensive System Admin panel implementation for the B2B e-commerce platform.

## Features Implemented

### 1. User & Company Management
**Controller:** `App\Http\Controllers\Admin\UserAdminController`

**Routes:**
- `GET /dashboard/admin/users` - List all users with filters
- `GET /dashboard/admin/users/{id}` - View user details
- `POST /dashboard/admin/users/{id}/approve` - Approve user
- `POST /dashboard/admin/users/{id}/reject` - Reject user
- `POST /dashboard/admin/users/{id}/activate` - Activate user
- `POST /dashboard/admin/users/{id}/deactivate` - Deactivate user
- `POST /dashboard/admin/users/{id}/suspend` - Suspend user
- `POST /dashboard/admin/users/{id}/reset-password` - Reset user password

**Filters Available:**
- Role (buyer/supplier)
- Approval status
- Activation status
- User status (active/inactive/suspended)
- Industry
- Search (company name, email, phone, company ID)

**Statistics Displayed:**
- Total users
- Pending approval
- Buyers count
- Suppliers count
- Active users
- Inactive users

### 2. Product Management
**Controller:** `App\Http\Controllers\Admin\ProductAdminController`

**Routes:**
- `GET /dashboard/admin/products` - List all products with filters
- `GET /dashboard/admin/products/{id}` - View product details
- `POST /dashboard/admin/products/{id}/approve` - Approve product
- `POST /dashboard/admin/products/{id}/reject` - Reject product (with notes)
- `DELETE /dashboard/admin/products/{id}` - Delete product

**Filters Available:**
- Category
- Seller
- Approval status
- Search (product name, SKU, seller company name)

**Statistics Displayed:**
- Total products
- Approved products
- Pending approval
- In stock
- Out of stock

### 3. Order Management
**Controller:** `App\Http\Controllers\Admin\OrderAdminController`

**Routes:**
- `GET /dashboard/admin/orders` - List all orders with filters
- `GET /dashboard/admin/orders/{id}` - View order details

**Filters Available:**
- Status (pending, approved, shipped, completed, cancelled)
- Buyer
- Seller
- Date range
- Search (order number, company names)

**Statistics Displayed:**
- Total orders
- Pending orders
- Approved orders
- Shipped orders
- Completed orders
- Cancelled orders
- Total order value

### 4. Invoice & Payment Oversight
**Controller:** `App\Http\Controllers\Admin\InvoiceAdminController`

**Routes:**
- `GET /dashboard/admin/invoices` - List all invoices with filters
- `GET /dashboard/admin/invoices/{id}` - View invoice details
- `POST /dashboard/admin/invoices/{id}/mark-paid` - Mark invoice as paid
- `POST /dashboard/admin/invoices/{id}/void` - Void an invoice
- `POST /dashboard/admin/invoices/{id}/regenerate` - Regenerate invoice

**Filters Available:**
- Status (unpaid, paid, void)
- Date range
- Search (invoice number, order number)

**Statistics Displayed:**
- Total invoices
- Unpaid invoices
- Paid invoices
- Void invoices
- Total unpaid amount
- Total paid amount

### 5. Content & Catalog Control
**Controllers:** 
- `App\Http\Controllers\Admin\CategoryController`
- `App\Http\Controllers\Admin\AttributeController`
- `App\Http\Controllers\Admin\AttributeValueController`

**Routes:**
- Resource routes for categories
- Resource routes for attributes
- Nested resource routes for attribute values

### 6. System Settings & Configuration
**Controller:** `App\Http\Controllers\Admin\SystemSettingsController`

**Routes:**
- `GET /dashboard/admin/system-settings` - View all settings
- `POST /dashboard/admin/system-settings` - Create new setting
- `PUT /dashboard/admin/system-settings` - Update settings
- `DELETE /dashboard/admin/system-settings/{id}` - Delete setting

**Default Settings:**
- `site_name` - Platform name
- `site_description` - Platform description
- `admin_email` - Primary admin contact
- `user_approval_required` - Require admin approval for users
- `product_approval_required` - Require admin approval for products
- `max_product_images` - Maximum images per product

### 7. Security & Access Control
**Model:** `App\Models\Admin`

**Features:**
- Role-based access (super_admin, admin)
- Permission system (JSON field)
- Active/inactive status
- Last login tracking
- Password hashing

**Methods:**
- `hasPermission($permission)` - Check if admin has permission
- `isSuperAdmin()` - Check if admin is super admin

### 8. Audit Logging
**Controller:** `App\Http\Controllers\Admin\AuditLogController`
**Model:** `App\Models\AdminAuditLog`

**Routes:**
- `GET /dashboard/admin/audit-logs` - List all audit logs
- `GET /dashboard/admin/audit-logs/{id}` - View log details

**Filters Available:**
- Admin
- Action type
- Entity type
- Date range
- Search (IP address, action, admin email)

**Logged Actions:**
- User approval/rejection/activation/deactivation/suspension
- Product approval/rejection/deletion
- Invoice status changes
- System setting changes
- Admin login/logout

### 9. Dashboard & Analytics
**Controller:** `App\Http\Controllers\Admin\DashboardController`

**Routes:**
- `GET /dashboard/admin` - Main dashboard
- `GET /dashboard/admin/dashboard/chart-data` - Chart data (JSON)
- `POST /dashboard/admin/dashboard/clear-cache` - Clear dashboard cache

**Statistics:**
- User statistics (total, pending, buyers, suppliers, new this month)
- Product statistics (total, approved, pending, in/out of stock)
- Order statistics (by status, total value, monthly value)
- Invoice statistics (unpaid/paid amounts, overdue count)

**Recent Activity:**
- Recent users (last 5)
- Recent orders (last 5)
- Recent products (last 5)
- Recent audit logs (last 10)

**Charts:**
- Orders by status
- Users by role
- Monthly revenue (last 6 months)

## Database Schema

### New Tables

#### `admin_audit_logs`
```sql
- id (bigint, primary key)
- admin_id (foreign key to admins)
- action (string) - e.g., 'user.approved', 'product.deleted'
- entity_type (string) - e.g., 'User', 'Product'
- entity_id (bigint)
- old_values (json)
- new_values (json)
- ip_address (string)
- user_agent (text)
- created_at, updated_at
```

**Indexes:**
- `(admin_id, created_at)`
- `(entity_type, entity_id)`
- `action`

#### `system_settings`
```sql
- id (bigint, primary key)
- key (string, unique)
- value (text)
- type (string) - 'string', 'boolean', 'integer', 'json'
- group (string) - 'general', 'branding', 'email', 'storage'
- description (text)
- created_at, updated_at
```

**Indexes:**
- `group`

### Enhanced Tables

#### `admins` (new columns)
- `permissions` (json) - Array of permission strings
- `is_active` (boolean) - Whether admin account is active
- `last_login_at` (timestamp) - Last login timestamp

#### `users` (new columns)
- `status` (enum: 'active', 'inactive', 'suspended') - User account status

**New Indexes:**
- `(is_approved, created_at)`
- `(role, is_activated)`
- `industry`

#### `products` (new columns)
- `is_approved` (boolean) - Whether product is approved
- `moderation_notes` (text) - Admin notes for rejected products

**New Indexes:**
- `(seller_id, created_at)`
- `(category_id, created_at)`

#### `orders` (new indexes)
- `(status, created_at)`
- `(buyer_id, created_at)`
- `(seller_id, created_at)`

#### `invoices` (new indexes)
- `(status, created_at)`

## Performance Optimizations

### 1. Query Optimization
- **Eager Loading:** All list views use `with()` to prevent N+1 queries
- **Selective Fields:** Use `select()` to load only needed fields
- **Indexes:** Strategic indexes on frequently queried columns

### 2. Caching
- **Dashboard Stats:** Cached for 5 minutes
- **System Settings:** Cached for 1 hour per setting
- **Cache Keys:**
  - `admin_dashboard_stats`
  - `system_setting:{key}`
  - `system_settings_group:{group}`

### 3. Pagination
- Default: 25 items per page
- Options: 10, 25, 50, 100
- Appends query parameters to pagination links

### 4. Database Transactions
- All destructive actions wrapped in transactions
- Automatic rollback on errors
- Audit logging within transactions

## Security Features

### 1. Middleware
- `auth:admin` - Requires admin authentication
- `is.admin` - Verifies admin role
- `prevent-back-history` - Prevents browser back button issues

### 2. Authorization
- Role-based access control
- Permission checking via `hasPermission()`
- Super admin bypass for all permissions

### 3. Audit Trail
- All admin actions logged
- IP address and user agent tracking
- Old/new value comparison
- Immutable log records

### 4. Input Validation
- Request validation on all POST/PUT routes
- SQL injection prevention via Eloquent
- XSS prevention via Blade escaping

## Event-Driven Notifications

### Events
- `UserRegistered` - Fired when new user registers
- `UserApproved` - Fired when admin approves user
- `ProductListed` - Fired when new product is listed

### Listeners
- `NotifyAdminOfNewUser` - Notifies admins of new registrations
- `NotifyAdminOfNewProduct` - Notifies admins of new products (if approval required)

### Service
**`AdminNotificationService`** provides methods:
- `notifyNewUserRegistration($user)`
- `notifyNewProductListing($product)`
- `notifyHighValueOrder($order, $threshold)`
- `notifyOverdueInvoices()`

## API Endpoints (JSON)

All admin routes support JSON responses when `Accept: application/json` header is present.

**Example:**
```bash
curl -X POST /dashboard/admin/users/1/approve \
  -H "Accept: application/json" \
  -H "Authorization: Bearer {token}"
```

**Response:**
```json
{
  "success": true,
  "message": "User approved successfully.",
  "companyId": "22110001"
}
```

## Usage Examples

### Approve a User
```php
POST /dashboard/admin/users/1/approve
```
**Response:**
```json
{
  "success": true,
  "message": "User approved successfully.",
  "companyId": "22110001"
}
```

### Reject a Product
```php
POST /dashboard/admin/products/5/reject
Content-Type: application/json

{
  "notes": "Product images are not clear. Please upload better quality images."
}
```

### Update System Settings
```php
PUT /dashboard/admin/system-settings
Content-Type: application/json

{
  "settings": [
    {
      "key": "user_approval_required",
      "value": "true"
    },
    {
      "key": "max_product_images",
      "value": "15"
    }
  ]
}
```

### Filter Orders
```php
GET /dashboard/admin/orders?status=pending&date_from=2025-01-01&per_page=50
```

## Migration Instructions

### 1. Run Migrations
```bash
php artisan migrate
```

This will:
- Create `admin_audit_logs` table
- Create `system_settings` table with default settings
- Add new columns to `admins`, `users`, `products` tables
- Add performance indexes to multiple tables

### 2. Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### 3. Verify Admin Account
Check that your admin account exists:
```sql
SELECT * FROM admins WHERE email = 'admin@b2b.com';
```

### 4. Test Login
Navigate to `/` and login with admin credentials using "Administrator" login type.

## Recommendations

### 1. Performance
- **Database Connection Pooling:** Use pgBouncer for PostgreSQL connection pooling
- **Redis Cache:** Configure Redis for caching instead of file-based cache
- **Queue Workers:** Run queue workers for async notifications
  ```bash
  php artisan queue:work --queue=default,notifications
  ```

### 2. Security
- **Rate Limiting:** Add rate limiting to admin routes
  ```php
  Route::middleware(['throttle:60,1'])->group(function () {
      // Admin routes
  });
  ```
- **Two-Factor Authentication:** Implement 2FA for admin accounts
- **IP Whitelisting:** Restrict admin access to specific IP addresses

### 3. Monitoring
- **Log Monitoring:** Set up log aggregation (e.g., ELK stack)
- **Performance Monitoring:** Use Laravel Telescope or New Relic
- **Uptime Monitoring:** Configure uptime monitoring for admin panel

### 4. Backup
- **Database Backups:** Schedule daily backups
  ```bash
  php artisan backup:run
  ```
- **Audit Log Archival:** Archive old audit logs (>6 months) to separate table

### 5. User Experience
- **Create Admin Views:** Implement Blade views for all admin routes
- **Add Charts:** Integrate Chart.js or ApexCharts for dashboard visualizations
- **Export Functionality:** Add CSV/Excel export for reports
- **Bulk Actions:** Implement bulk approve/reject for users and products

## Future Enhancements

1. **Admin Notifications Table:** Create dedicated `admin_notifications` table
2. **Email Templates Management:** Admin UI for managing email templates
3. **Report Generation:** Scheduled reports (daily/weekly/monthly)
4. **Advanced Analytics:** Revenue forecasting, trend analysis
5. **Multi-Admin Support:** Team management with granular permissions
6. **Activity Dashboard:** Real-time activity feed
7. **Data Export:** Comprehensive data export functionality
8. **API Documentation:** Auto-generated API docs using Swagger/OpenAPI

## Troubleshooting

### Issue: Migration fails on indexes
**Solution:** Check if indexes already exist. Drop them manually if needed:
```sql
DROP INDEX IF EXISTS users_is_approved_created_at_index;
```

### Issue: Cache not clearing
**Solution:** Clear all caches:
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Issue: Audit logs not created
**Solution:** Check that `AdminAuditLog` model is imported in controllers:
```php
use App\Models\AdminAuditLog;
```

### Issue: Dashboard stats showing 0
**Solution:** Clear dashboard cache:
```bash
php artisan tinker
>>> Cache::forget('admin_dashboard_stats');
```

## Support

For issues or questions, refer to:
- Laravel Documentation: https://laravel.com/docs
- PostgreSQL Documentation: https://www.postgresql.org/docs/
- Project README: `/README.md`
