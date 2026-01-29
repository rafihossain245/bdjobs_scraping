# Setup Checklist ✓

Use this checklist to ensure your BDJobs Crawler is properly configured.

## Pre-Flight Checklist

### ✅ Environment Setup

- [ ] Node.js 20.18.1 installed (via nvm)
- [ ] PHP 8.3+ installed
- [ ] Composer installed
- [ ] MySQL/MariaDB running
- [ ] Laragon running (if using Laragon)

### ✅ Project Installation

- [x] Laravel project created
- [x] Composer dependencies installed (`composer install`)
- [x] NPM dependencies installed (`npm install --legacy-peer-deps`)
- [x] `.env` file configured with database credentials
- [x] Application key generated (`php artisan key:generate`)
- [x] Database migrations run (`php artisan migrate`)
- [x] Laravel Breeze installed and configured

### ✅ BDJobs Crawler Components

- [x] Database table created (`jobs_listings`)
- [x] Job model created (`App\Models\JobListing`)
- [x] Crawler service created (`App\Services\BDJobsCrawlerService`)
- [x] Artisan command created (`jobs:crawl-bdjobs`)
- [x] Admin controller created (`Admin\JobListingController`)
- [x] Routes configured (`/admin/jobs`)
- [x] Vue components created (Index.vue, Show.vue)
- [x] Factory created for testing

### ✅ Authentication

- [x] Breeze installed with Vue + TypeScript
- [x] Auth routes configured
- [x] Admin user seeder created
- [ ] **ACTION REQUIRED**: Seed admin user
  ```bash
  php artisan db:seed --class=AdminUserSeeder
  ```

### ✅ Frontend Build

- [x] Tailwind CSS configured
- [x] Vue components created
- [x] TypeScript types defined
- [ ] **ACTION REQUIRED**: Build assets or start dev server
  ```bash
  npm run dev
  # or
  npm run build
  ```

### ✅ Server Running

- [ ] **ACTION REQUIRED**: Start Laravel server
  ```bash
  php artisan serve
  ```
- [ ] **ACTION REQUIRED**: Access application at http://localhost:8000

## Pre-Crawl Checklist

### ⚠️ CRITICAL: Update Crawler Selectors

Before running the crawler, you MUST update CSS selectors:

- [ ] Visit https://jobs.bdjobs.com
- [ ] Search for "PHP Developer"
- [ ] Inspect HTML structure using browser DevTools
- [ ] Update selectors in `app/Services/BDJobsCrawlerService.php`:
  - [ ] Line 70: Job list container selector
  - [ ] Line 98: Job URL link selector  
  - [ ] Line 101: Job title selector
  - [ ] Line 104-106: Company name selector
  - [ ] Line 110-112: Location selector
  - [ ] Lines 160-195: Job details page selectors

Example inspection:
```javascript
// In browser console on BDJobs search results:
document.querySelector('.jobs-container') // Find container
document.querySelectorAll('.job-item') // Find job items
document.querySelector('.job-title') // Find title
```

### ✅ Testing Setup

- [ ] Create test data (optional):
  ```bash
  php artisan tinker
  App\Models\JobListing::factory()->count(20)->create();
  ```

## First Run Checklist

### ✅ Access Application

- [ ] Visit http://localhost:8000
- [ ] Register new account OR login with:
  - Email: admin@example.com
  - Password: password
- [ ] Navigate to Dashboard
- [ ] Click "Manage Job Listings"

### ✅ Test Crawler

Choose one method:

**Method 1: Command Line (Recommended for first test)**
```bash
php artisan jobs:crawl-bdjobs --category="PHP Developer"
```

**Method 2: Web Interface**
- [ ] Click "Crawl BDJobs" button
- [ ] Wait for completion message
- [ ] Check results table

### ✅ Verify Results

- [ ] Jobs appear in the table
- [ ] Search functionality works
- [ ] Filter by category works
- [ ] Filter by status works
- [ ] Click on a job to view details
- [ ] Update job status works
- [ ] Delete job works
- [ ] Pagination works (if >20 jobs)

### ✅ Check Logs

If crawler returns 0 results:
```bash
tail -f storage/logs/laravel.log
```

Look for:
- HTTP errors
- Selector errors
- PHP errors

## Post-Setup Checklist

### ✅ Optional Enhancements

- [ ] Setup scheduled crawling (see README_CRAWLER.md)
- [ ] Configure email notifications
- [ ] Add additional job categories
- [ ] Customize admin dashboard
- [ ] Setup production environment
- [ ] Configure backup strategy

### ✅ Production Readiness

If deploying to production:

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Generate production app key
- [ ] Configure production database
- [ ] Run `npm run build`
- [ ] Setup queue workers (if using queues)
- [ ] Configure proper cron jobs
- [ ] Setup error monitoring (Sentry, etc.)
- [ ] Enable HTTPS
- [ ] Configure proper permissions
- [ ] Setup backups

## Troubleshooting Checklist

### ❌ If Something Goes Wrong

**Frontend Not Loading**
- [ ] Check if `npm run dev` is running
- [ ] Clear browser cache
- [ ] Run `npm run build`
- [ ] Check browser console for errors

**Database Errors**
- [ ] Verify `.env` database credentials
- [ ] Check if MySQL is running
- [ ] Run `php artisan migrate:fresh`
- [ ] Check database exists

**Crawler Not Working**
- [ ] Verify BDJobs is accessible
- [ ] Check internet connection
- [ ] Verify CSS selectors are correct
- [ ] Check logs: `storage/logs/laravel.log`
- [ ] Test HTTP connection in tinker

**Authentication Issues**
- [ ] Clear cache: `php artisan optimize:clear`
- [ ] Check session configuration
- [ ] Verify APP_KEY is set

**Permission Errors**
- [ ] Run: `chmod -R 775 storage bootstrap/cache`
- [ ] Check file ownership

## Success Criteria ✨

Your setup is complete when:

- ✅ You can login to the application
- ✅ Dashboard loads without errors
- ✅ Job listings page is accessible
- ✅ Crawler runs and fetches jobs (even if 0 initially)
- ✅ You can view, search, filter jobs
- ✅ You can update job status
- ✅ You can delete jobs
- ✅ No PHP/JavaScript errors in logs/console

## Quick Reference

```bash
# Start development
php artisan serve          # Terminal 1
npm run dev               # Terminal 2

# Run crawler
php artisan jobs:crawl-bdjobs

# Create test data
php artisan tinker
>>> App\Models\JobListing::factory(20)->create();

# View logs
tail -f storage/logs/laravel.log

# Clear cache
php artisan optimize:clear

# Check routes
php artisan route:list | grep admin

# Run migrations
php artisan migrate

# Seed admin
php artisan db:seed --class=AdminUserSeeder
```

---

## 🎉 Ready to Go!

Once all boxes are checked, your BDJobs Crawler is fully operational!

For detailed information, see:
- `QUICKSTART.md` - Quick start guide
- `README_CRAWLER.md` - Full documentation
- `IMPLEMENTATION_SUMMARY.md` - Feature overview
