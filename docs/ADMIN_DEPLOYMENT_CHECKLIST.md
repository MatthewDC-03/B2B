# System Admin Panel - Deployment Checklist

## ✅ Pre-Deployment Checklist

### 1. Database Preparation
- [ ] **Backup existing database**
  ```bash
  pg_dump -U postgres b2b_database > backup_$(date +%Y%m%d_%H%M%S).sql
  ```

- [ ] **Verify database connection**
  ```bash
  php artisan db:show
  ```

- [ ] **Check migration status**
  ```bash
  php artisan migrate:status
  ```

### 2. Run Migrations
- [ ] **Execute new migrations**
  ```bash
  php artisan migrate
  ```
  
  Expected migrations:
  - `2025_10_04_000001_enhance_admin_system`
  - `2025_10_04_000002_create_system_settings_table`

- [ ] **Verify tables created**
  ```sql
  SELECT table_name FROM information_schema.tables 
  WHERE table_schema = 'public' 
  AND table_name IN ('admin_audit_logs', 'system_settings');
  ```

- [ ] **Verify indexes created**
  ```sql
  SELECT indexname FROM pg_indexes 
  WHERE tablename IN ('users', 'products', 'orders', 'invoices', 'admin_audit_logs');
  ```

### 3. Clear Caches
- [ ] **Clear all application caches**
  ```bash
  php artisan cache:clear
  php artisan config:clear
  php artisan route:clear
  php artisan view:clear
  php artisan optimize:clear
  ```

### 4. Verify Admin Account
- [ ] **Check admin account exists**
  ```sql
  SELECT id, email, role, is_active FROM admins WHERE email = 'admin@b2b.com';
  ```

- [ ] **Update admin password (CRITICAL)**
  ```bash
  php artisan tinker
  >>> $admin = App\Models\Admin::where('email', 'admin@b2b.com')->first();
  >>> $admin->password = bcrypt('YourNewSecurePassword123!');
  >>> $admin->save();
  ```

### 5. Configure Environment
- [ ] **Review .env settings**
  ```env
  APP_ENV=production
  APP_DEBUG=false
  CACHE_DRIVER=redis  # Recommended for production
  QUEUE_CONNECTION=redis  # For async notifications
  SESSION_DRIVER=redis
  ```

- [ ] **Set up Redis (optional but recommended)**
  ```bash
  # Install Redis
  # Configure in .env
  REDIS_HOST=127.0.0.1
  REDIS_PASSWORD=null
  REDIS_PORT=6379
  ```

### 6. Queue Configuration
- [ ] **Set up queue workers**
  ```bash
  # Test queue worker
  php artisan queue:work --once
  
  # For production, use Supervisor
  # Create /etc/supervisor/conf.d/laravel-worker.conf
  ```

- [ ] **Register event listeners**
  
  Add to `app/Providers/EventServiceProvider.php`:
  ```php
  protected $listen = [
      \App\Events\UserRegistered::class => [
          \App\Listeners\NotifyAdminOfNewUser::class,
      ],
      \App\Events\UserApproved::class => [
          // Add listeners as needed
      ],
      \App\Events\ProductListed::class => [
          \App\Listeners\NotifyAdminOfNewProduct::class,
      ],
  ];
  ```

### 7. Test Admin Access
- [ ] **Test admin login**
  - Navigate to `/`
  - Select "Administrator" login type
  - Login with admin credentials
  - Verify redirect to `/dashboard/admin`

- [ ] **Test admin routes**
  ```bash
  php artisan route:list --path=dashboard/admin
  ```

- [ ] **Test API endpoints**
  ```bash
  curl -X GET http://localhost/dashboard/admin/users \
    -H "Cookie: laravel_session=..." \
    -H "Accept: application/json"
  ```

### 8. Security Hardening
- [ ] **Change default admin password**
- [ ] **Review admin permissions**
- [ ] **Enable HTTPS (production)**
- [ ] **Configure CORS if needed**
- [ ] **Set up rate limiting**
  ```php
  // In routes/web.php
  Route::middleware(['throttle:60,1'])->group(function () {
      // Admin routes
  });
  ```

- [ ] **Review .gitignore**
  - Ensure `.env` is ignored
  - Ensure sensitive files are not committed

### 9. Performance Optimization
- [ ] **Optimize autoloader**
  ```bash
  composer install --optimize-autoloader --no-dev
  ```

- [ ] **Cache configuration**
  ```bash
  php artisan config:cache
  php artisan route:cache
  php artisan view:cache
  ```

- [ ] **Enable OPcache (production)**
  ```ini
  ; php.ini
  opcache.enable=1
  opcache.memory_consumption=256
  opcache.max_accelerated_files=20000
  ```

### 10. Monitoring Setup
- [ ] **Configure logging**
  ```env
  LOG_CHANNEL=stack
  LOG_LEVEL=info
  ```

- [ ] **Set up error tracking** (optional)
  - Sentry, Bugsnag, or similar

- [ ] **Database query monitoring**
  ```bash
  # Install Laravel Telescope (development only)
  composer require laravel/telescope --dev
  php artisan telescope:install
  php artisan migrate
  ```

## 🚀 Deployment Steps

### Step 1: Deploy Code
```bash
# Pull latest code
git pull origin main

# Install dependencies
composer install --optimize-autoloader --no-dev

# Set permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### Step 2: Run Migrations
```bash
php artisan migrate --force
```

### Step 3: Clear and Cache
```bash
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Step 4: Restart Services
```bash
# Restart PHP-FPM
sudo systemctl restart php8.2-fpm

# Restart Nginx/Apache
sudo systemctl restart nginx

# Restart queue workers
sudo supervisorctl restart laravel-worker:*
```

### Step 5: Verify Deployment
```bash
# Check application status
php artisan about

# Test database connection
php artisan db:show

# Verify routes
php artisan route:list
```

## 🧪 Post-Deployment Testing

### Functional Tests
- [ ] **Admin login works**
- [ ] **User management functions**
  - [ ] View users list
  - [ ] Approve user
  - [ ] Reject user
  - [ ] Activate/deactivate user
  - [ ] View user details

- [ ] **Product management functions**
  - [ ] View products list
  - [ ] Approve product
  - [ ] Reject product
  - [ ] Delete product

- [ ] **Order management functions**
  - [ ] View orders list
  - [ ] Filter orders by status
  - [ ] View order details

- [ ] **Invoice management functions**
  - [ ] View invoices list
  - [ ] Mark invoice as paid
  - [ ] Void invoice

- [ ] **System settings functions**
  - [ ] View settings
  - [ ] Update settings
  - [ ] Settings cache cleared

- [ ] **Audit logs functions**
  - [ ] View audit logs
  - [ ] Filter logs
  - [ ] View log details

### Performance Tests
- [ ] **Dashboard loads in < 1 second**
- [ ] **User list (25 items) loads in < 200ms**
- [ ] **Product list (25 items) loads in < 200ms**
- [ ] **Order list (25 items) loads in < 300ms**
- [ ] **Audit logs load in < 500ms**

### Security Tests
- [ ] **Unauthenticated users redirected**
- [ ] **Non-admin users cannot access admin routes**
- [ ] **CSRF protection working**
- [ ] **SQL injection prevention working**
- [ ] **XSS prevention working**

## 📊 Monitoring Checklist

### Daily Monitoring
- [ ] Check audit logs for suspicious activity
- [ ] Monitor pending user approvals
- [ ] Check system error logs
- [ ] Verify queue workers running

### Weekly Monitoring
- [ ] Review admin login patterns
- [ ] Check database performance
- [ ] Monitor cache hit rates
- [ ] Review pending products (if approval enabled)

### Monthly Monitoring
- [ ] Archive old audit logs (>6 months)
- [ ] Review and update system settings
- [ ] Check database size and optimize
- [ ] Review admin permissions

## 🔧 Troubleshooting

### Issue: Migrations fail
**Solution:**
```bash
# Check migration status
php artisan migrate:status

# Rollback last migration
php artisan migrate:rollback --step=1

# Re-run migration
php artisan migrate
```

### Issue: Admin cannot login
**Solution:**
```bash
# Verify admin exists
php artisan tinker
>>> App\Models\Admin::where('email', 'admin@b2b.com')->first();

# Check is_active status
>>> $admin = App\Models\Admin::where('email', 'admin@b2b.com')->first();
>>> $admin->is_active;

# Reset password
>>> $admin->password = bcrypt('NewPassword123!');
>>> $admin->save();
```

### Issue: Routes not found
**Solution:**
```bash
# Clear route cache
php artisan route:clear

# Verify routes exist
php artisan route:list --path=dashboard/admin

# Re-cache routes
php artisan route:cache
```

### Issue: Statistics showing 0
**Solution:**
```bash
# Clear cache
php artisan cache:clear

# Check database connection
php artisan db:show

# Verify data exists
php artisan tinker
>>> App\Models\User::count();
>>> App\Models\Products::count();
```

### Issue: Audit logs not created
**Solution:**
```bash
# Verify table exists
php artisan tinker
>>> Schema::hasTable('admin_audit_logs');

# Check model
>>> App\Models\AdminAuditLog::count();

# Test logging
>>> App\Models\AdminAuditLog::logAction(1, 'test.action', 'Test', 1);
```

### Issue: Queue workers not processing
**Solution:**
```bash
# Check queue connection
php artisan queue:monitor

# Restart queue workers
sudo supervisorctl restart laravel-worker:*

# Process queue manually
php artisan queue:work --once
```

## 📝 Rollback Plan

If deployment fails:

### Step 1: Restore Database
```bash
# Stop application
php artisan down

# Restore from backup
psql -U postgres b2b_database < backup_YYYYMMDD_HHMMSS.sql
```

### Step 2: Revert Code
```bash
# Checkout previous version
git checkout <previous-commit-hash>

# Reinstall dependencies
composer install
```

### Step 3: Clear Caches
```bash
php artisan optimize:clear
```

### Step 4: Bring Application Up
```bash
php artisan up
```

## ✅ Final Verification

- [ ] All migrations ran successfully
- [ ] Admin can login
- [ ] All admin routes accessible
- [ ] Statistics displaying correctly
- [ ] Audit logging working
- [ ] No errors in logs
- [ ] Performance acceptable
- [ ] Security measures in place
- [ ] Monitoring configured
- [ ] Documentation reviewed

## 📞 Support Contacts

- **Technical Lead:** [Your Name]
- **Database Admin:** [DBA Name]
- **DevOps:** [DevOps Name]
- **Emergency:** [Emergency Contact]

## 📚 Additional Resources

- **Full Documentation:** `/docs/ADMIN_SYSTEM_DOCUMENTATION.md`
- **Quick Start Guide:** `/docs/ADMIN_QUICK_START.md`
- **Implementation Summary:** `/docs/ADMIN_IMPLEMENTATION_SUMMARY.md`
- **Laravel Docs:** https://laravel.com/docs
- **PostgreSQL Docs:** https://www.postgresql.org/docs/

---

**Deployment Date:** _________________

**Deployed By:** _________________

**Sign-off:** _________________
