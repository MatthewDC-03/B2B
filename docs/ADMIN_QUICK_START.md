# Admin System Quick Start Guide

## Installation

### 1. Run Migrations
```bash
php artisan migrate
```

### 2. Verify Admin Account
The default admin account is created automatically:
- **Email:** admin@b2b.com
- **Password:** SuperSecurePassword
- **Role:** super_admin

**⚠️ IMPORTANT:** Change the default password immediately after first login!

### 3. Clear Caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Access the Admin Panel

1. Navigate to your application URL (e.g., `http://localhost`)
2. Select "Administrator" as login type
3. Enter admin credentials
4. You'll be redirected to `/dashboard/admin`

## Admin Routes Overview

### Dashboard
- **Main Dashboard:** `/dashboard/admin`
- **Chart Data API:** `/dashboard/admin/dashboard/chart-data`

### User Management
- **List Users:** `/dashboard/admin/users`
- **View User:** `/dashboard/admin/users/{id}`
- **Approve User:** `POST /dashboard/admin/users/{id}/approve`
- **Reject User:** `POST /dashboard/admin/users/{id}/reject`
- **Activate User:** `POST /dashboard/admin/users/{id}/activate`
- **Deactivate User:** `POST /dashboard/admin/users/{id}/deactivate`
- **Suspend User:** `POST /dashboard/admin/users/{id}/suspend`
- **Reset Password:** `POST /dashboard/admin/users/{id}/reset-password`

### Product Management
- **List Products:** `/dashboard/admin/products`
- **View Product:** `/dashboard/admin/products/{id}`
- **Approve Product:** `POST /dashboard/admin/products/{id}/approve`
- **Reject Product:** `POST /dashboard/admin/products/{id}/reject`
- **Delete Product:** `DELETE /dashboard/admin/products/{id}`

### Order Management
- **List Orders:** `/dashboard/admin/orders`
- **View Order:** `/dashboard/admin/orders/{id}`

### Invoice Management
- **List Invoices:** `/dashboard/admin/invoices`
- **View Invoice:** `/dashboard/admin/invoices/{id}`
- **Mark as Paid:** `POST /dashboard/admin/invoices/{id}/mark-paid`
- **Void Invoice:** `POST /dashboard/admin/invoices/{id}/void`
- **Regenerate:** `POST /dashboard/admin/invoices/{id}/regenerate`

### Catalog Management
- **Categories:** `/dashboard/admin/categories`
- **Attributes:** `/dashboard/admin/attributes`
- **Attribute Values:** `/dashboard/admin/attributes/{attribute}/values`

### System Settings
- **View Settings:** `/dashboard/admin/system-settings`
- **Update Settings:** `PUT /dashboard/admin/system-settings`

### Audit Logs
- **View Logs:** `/dashboard/admin/audit-logs`
- **View Log Details:** `/dashboard/admin/audit-logs/{id}`

## Key Features

### 1. Advanced Filtering
All list views support multiple filters:
```
/dashboard/admin/users?role=buyer&status=active&search=company
/dashboard/admin/products?category_id=5&is_approved=1
/dashboard/admin/orders?status=pending&date_from=2025-01-01
```

### 2. Pagination
Customize items per page:
```
/dashboard/admin/users?per_page=50
```
Options: 10, 25, 50, 100

### 3. Statistics
Each list view shows relevant statistics:
- Users: Total, pending approval, buyers, suppliers
- Products: Total, approved, pending, in/out of stock
- Orders: By status, total value
- Invoices: Unpaid/paid amounts, overdue count

### 4. Audit Logging
All admin actions are automatically logged:
- User approval/rejection
- Product moderation
- Invoice changes
- System settings updates
- Admin login/logout

### 5. System Settings
Configurable platform settings:
- `user_approval_required` - Require admin approval for new users
- `product_approval_required` - Require admin approval for new products
- `max_product_images` - Maximum images per product
- `site_name` - Platform branding
- `admin_email` - Primary admin contact

## Common Tasks

### Approve a Pending User
1. Go to `/dashboard/admin/users`
2. Filter by `is_approved=0` and `is_activated=1`
3. Click on user to view details
4. Click "Approve" button
5. User receives email with company ID

### Moderate a Product
1. Go to `/dashboard/admin/products`
2. Filter by `is_approved=0` to see pending products
3. Click on product to view details
4. Either:
   - Click "Approve" to approve
   - Click "Reject" and add moderation notes

### View Audit Trail
1. Go to `/dashboard/admin/audit-logs`
2. Filter by:
   - Admin (who performed action)
   - Action type (e.g., "user.approved")
   - Entity type (e.g., "User", "Product")
   - Date range
3. Click on log to see old/new values

### Update System Settings
1. Go to `/dashboard/admin/system-settings`
2. Modify setting values
3. Click "Save Changes"
4. Cache is automatically cleared

## Performance Tips

### 1. Dashboard Caching
Dashboard statistics are cached for 5 minutes. To clear:
```bash
php artisan tinker
>>> Cache::forget('admin_dashboard_stats');
```

### 2. Database Indexes
All migrations include optimized indexes for:
- User queries (role, approval status, industry)
- Product queries (seller, category)
- Order queries (status, buyer, seller)
- Invoice queries (status)

### 3. Eager Loading
All controllers use eager loading to prevent N+1 queries:
```php
User::with(['country', 'state', 'city', 'wallet'])->get();
```

## Security Best Practices

### 1. Change Default Password
```sql
UPDATE admins 
SET password = '$2y$10$...' -- Use bcrypt hash
WHERE email = 'admin@b2b.com';
```

Or via admin settings page: `/dashboard/admin/settings/change-password`

### 2. Create Additional Admins
```sql
INSERT INTO admins (email, password, role, is_active, created_at, updated_at)
VALUES ('newadmin@b2b.com', '$2y$10$...', 'admin', true, NOW(), NOW());
```

### 3. Review Audit Logs Regularly
Check `/dashboard/admin/audit-logs` for suspicious activity.

### 4. Set Permissions
For non-super admins, set permissions in JSON format:
```sql
UPDATE admins 
SET permissions = '["users.view", "users.approve", "products.view"]'
WHERE id = 2;
```

## Troubleshooting

### Can't Login
1. Verify admin exists:
   ```sql
   SELECT * FROM admins WHERE email = 'admin@b2b.com';
   ```
2. Check `is_active` is true
3. Clear sessions:
   ```bash
   php artisan session:flush
   ```

### Statistics Not Showing
1. Clear cache:
   ```bash
   php artisan cache:clear
   ```
2. Check database connection
3. Verify migrations ran successfully

### Audit Logs Not Created
1. Check `AdminAuditLog` model is imported
2. Verify `admin_audit_logs` table exists
3. Check admin is authenticated

## Next Steps

### 1. Create Admin Views
The controllers are ready, but you need to create Blade views:
- `resources/views/dashboard/admin/dashboard.blade.php`
- `resources/views/dashboard/admin/users/index.blade.php`
- `resources/views/dashboard/admin/products/index.blade.php`
- etc.

### 2. Add Charts
Integrate Chart.js or ApexCharts for dashboard visualizations.

### 3. Implement Notifications
Set up email notifications for admin actions using Laravel Mail.

### 4. Add Export Functionality
Implement CSV/Excel export for reports.

## API Usage

All routes support JSON responses:

```bash
# Approve user via API
curl -X POST http://localhost/dashboard/admin/users/1/approve \
  -H "Accept: application/json" \
  -H "Cookie: laravel_session=..."

# Response
{
  "success": true,
  "message": "User approved successfully.",
  "companyId": "22110001"
}
```

## Support

- **Documentation:** `/docs/ADMIN_SYSTEM_DOCUMENTATION.md`
- **Laravel Docs:** https://laravel.com/docs
- **PostgreSQL Docs:** https://www.postgresql.org/docs/
