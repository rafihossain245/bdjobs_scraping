# BDJobs Crawler - Laravel Application

A Laravel 12 application that crawls job listings from BDJobs for PHP Developer roles and provides an admin dashboard to manage them.

## Features

- **Automated Web Crawler**: Fetches job listings from BDJobs for:
  - PHP Laravel Developer
  - PHP Developer
  - Software Engineer
  - PHP Programmer
  - Senior Programmer

- **Admin Dashboard**: Full-featured management interface with:
  - View all job listings
  - Search and filter by category, status, location
  - View detailed job information
  - Update job status (active/inactive/expired)
  - Delete jobs
  - Trigger manual crawls

- **Authentication**: Laravel Breeze with Vue.js frontend

## Installation

### Prerequisites

- PHP 8.3+
- Composer
- Node.js 20.19+ (or use Node 20.18.1 with `--legacy-peer-deps`)
- MySQL/MariaDB

### Setup Steps

1. **Clone the repository**
   ```bash
   cd D:\laragon\www\bdjobs_list
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install --legacy-peer-deps
   ```

4. **Configure environment**
   - Copy `.env.example` to `.env`
   - Update database credentials in `.env`

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   # Or for development:
   npm run dev
   ```

8. **Start the server**
   ```bash
   php artisan serve
   ```

## Usage

### Accessing the Application

1. Visit `http://localhost:8000`
2. Register a new account
3. Login and access the dashboard
4. Navigate to "Manage Job Listings"

### Running the Crawler

#### Via Web Interface
- Login to the admin dashboard
- Click "Crawl BDJobs" button on the Job Listings page
- Wait for the process to complete

#### Via Command Line
```bash
# Crawl all categories
php artisan jobs:crawl-bdjobs

# Crawl specific category
php artisan jobs:crawl-bdjobs --category="PHP Laravel Developer"
```

### Schedule Automatic Crawling

Add to your cron (Linux/Mac) or Task Scheduler (Windows):

```bash
# Run crawler daily at 2 AM
0 2 * * * cd /path/to/project && php artisan jobs:crawl-bdjobs
```

Or add to `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    $schedule->command('jobs:crawl-bdjobs')->daily();
}
```

Then run:
```bash
php artisan schedule:work
```

## Database Schema

### jobs_listings Table

| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| job_title | varchar | Job title |
| job_description | text | Full job description |
| company_name | varchar | Company name |
| location | varchar | Job location |
| salary | varchar | Salary information |
| employment_type | varchar | Full-time, Part-time, etc. |
| deadline | date | Application deadline |
| requirements | text | Job requirements |
| responsibilities | text | Job responsibilities |
| experience | varchar | Required experience |
| education | varchar | Education requirements |
| job_url | varchar | Original BDJobs URL (unique) |
| job_category | varchar | Job category |
| status | enum | active, inactive, expired |
| posted_date | timestamp | Date posted |
| created_at | timestamp | Record created |
| updated_at | timestamp | Record updated |

## API Routes

- `GET /admin/jobs` - List all jobs
- `GET /admin/jobs/{id}` - View job details
- `PATCH /admin/jobs/{id}` - Update job status
- `DELETE /admin/jobs/{id}` - Delete job
- `POST /admin/jobs/crawl` - Trigger crawler

## Important Notes

### Web Scraping Considerations

1. **Be Respectful**: The crawler includes delays between requests to avoid overloading BDJobs servers
2. **HTML Structure**: BDJobs may change their HTML structure. You'll need to update the CSS selectors in `BDJobsCrawlerService.php`
3. **Legal Compliance**: Ensure you comply with BDJobs' Terms of Service
4. **Rate Limiting**: Consider implementing additional rate limiting for production use

### Customizing the Crawler

The crawler service is located at `app/Services/BDJobsCrawlerService.php`. You'll need to:

1. Inspect BDJobs HTML structure
2. Update CSS selectors in `extractJobData()` and `fetchJobDetails()` methods
3. Adjust the search URL and parameters

Example selectors to check:
```php
// In extractJobData() method
$jobUrl = $node->filter('.job-link-selector')->first()->link()->getUri();
$jobTitle = $node->filter('.job-title-selector')->first()->text();
$companyName = $node->filter('.company-selector')->first()->text();
```

## Troubleshooting

### Node.js Version Issues
If you encounter Vite errors, ensure you're using Node 20.19+ or install with:
```bash
nvm install 20.18.1
nvm use 20.18.1
npm install --legacy-peer-deps
```

### Crawler Not Finding Jobs
1. Check if BDJobs is accessible
2. Verify CSS selectors match current BDJobs HTML
3. Check logs: `storage/logs/laravel.log`

### Database Connection Issues
Ensure your `.env` has correct database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bdjobs_list
DB_USERNAME=root
DB_PASSWORD=
```

## Development

### Running in Development Mode

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server
npm run dev
```

### Running Tests
```bash
php artisan test
```

## Tech Stack

- **Backend**: Laravel 12, PHP 8.3
- **Frontend**: Vue 3, TypeScript, Inertia.js, Tailwind CSS
- **Database**: MySQL
- **Scraping**: Symfony DomCrawler, Guzzle HTTP Client
- **Authentication**: Laravel Breeze

## License

MIT License

## Author

Created for BDJobs job listing aggregation
