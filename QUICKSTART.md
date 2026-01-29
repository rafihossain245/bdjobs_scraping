# Quick Start Guide

## First Time Setup

1. **Create/seed an admin user** (Optional):
   ```bash
   php artisan db:seed --class=AdminUserSeeder
   ```
   
   This creates a user with:
   - Email: admin@example.com
   - Password: password

2. **Start the development servers**:
   
   Terminal 1 - Laravel:
   ```bash
   php artisan serve
   ```
   
   Terminal 2 - Vite (if not already running):
   ```bash
   npm run dev
   ```

3. **Access the application**:
   - Open: http://localhost:8000
   - Register a new account or login with seeded admin
   - Go to Dashboard → "Manage Job Listings"

## First Crawl

### Option 1: Via Web Interface
1. Login to dashboard
2. Click "Manage Job Listings"
3. Click "Crawl BDJobs" button
4. Wait for completion message

### Option 2: Via Command Line
```bash
php artisan jobs:crawl-bdjobs
```

## Important Notes

⚠️ **Before First Crawl**: The crawler uses generic CSS selectors. You MUST:

1. Visit https://jobs.bdjobs.com
2. Search for "PHP Developer" 
3. Inspect the HTML structure
4. Update the selectors in `app/Services/BDJobsCrawlerService.php`

### Example selectors to update:

```php
// Line 70-75: Search results page selectors
$crawler->filter('.job-list-item, .job-card, .jobs-panel')->each(...)

// Line 98: Job URL selector
$jobUrl = $node->filter('a')->first()->link()->getUri();

// Line 101: Job title selector
$jobTitle = $node->filter('.job-title, h3, h4, a')->first()->text();

// Line 104-106: Company name selector
$companyName = $node->filter('.company-name, .org-name')->first()->text();

// Line 110-112: Location selector  
$location = $node->filter('.job-location, .location')->first()->text();
```

## Testing Without BDJobs

To test the dashboard without crawling:

```bash
# Create dummy test data
php artisan tinker
```

Then in tinker:
```php
App\Models\JobListing::factory()->count(20)->create([
    'job_category' => 'PHP Laravel Developer',
    'status' => 'active'
]);
```

## Common Commands

```bash
# Run crawler for all categories
php artisan jobs:crawl-bdjobs

# Run crawler for specific category
php artisan jobs:crawl-bdjobs --category="PHP Laravel Developer"

# View all routes
php artisan route:list

# Clear cache
php artisan optimize:clear

# Create test user
php artisan db:seed --class=AdminUserSeeder
```

## Troubleshooting

### Crawler returns 0 results
- Check BDJobs is accessible
- Verify CSS selectors match current HTML
- Check logs: `storage/logs/laravel.log`

### Frontend not updating
```bash
npm run build
# or
npm run dev
```

### Database errors
```bash
php artisan migrate:fresh
php artisan db:seed --class=AdminUserSeeder
```

## Next Steps

1. ✅ Setup complete
2. ✅ Update crawler selectors  
3. ✅ Run first crawl
4. ✅ View jobs in dashboard
5. 📅 Setup scheduled crawling (see README_CRAWLER.md)
