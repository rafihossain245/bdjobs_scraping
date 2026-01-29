# BDJobs Listing System

A comprehensive job listing crawler and management system that automatically fetches job postings from BDJobs.com for specific categories and provides an admin dashboard to manage and view them.

## 🚀 Features

- **Automated Job Crawling**: Fetches job listings from BDJobs.com API
- **Detailed Job Information**: Captures job descriptions, requirements, salary, deadlines, and more
- **Admin Dashboard**: User-friendly interface to browse, search, and filter jobs
- **Multi-Category Support**: Crawls jobs for multiple developer categories
- **Real-time Search & Filters**: Search by title, filter by category and status
- **Responsive Design**: Modern UI built with Vue 3 and Tailwind CSS
- **Authentication**: Secure admin access with Laravel Breeze

## 🛠️ Technology Stack

### Backend
- **Laravel 12** - Latest PHP framework
- **PHP 8.2+** - Server-side programming language
- **MySQL** - Relational database management
- **Laravel Breeze** - Authentication scaffolding
- **Inertia.js** - Modern monolithic framework

### Frontend
- **Vue 3** - Progressive JavaScript framework
- **TypeScript** - Type-safe JavaScript
- **Tailwind CSS** - Utility-first CSS framework
- **Vite 7.3.1** - Next-generation frontend tooling
- **Inertia.js** - Server-driven single page applications

### Additional Tools
- **Laravel HTTP Client** - API consumption
- **Composer** - PHP dependency management
- **npm** - JavaScript package management
- **Node.js 20.18.1** - JavaScript runtime

## 📋 Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 20.18.1
- MySQL
- Git

## 📦 Installation

### 1. Clone the Repository
```bash
git clone <repository-url>
cd bdjobs_list
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install JavaScript Dependencies
```bash
npm install --legacy-peer-deps
```

### 4. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configure Database
Edit `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bdjobs_list
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Create Database
```bash
mysql -u root -e "CREATE DATABASE bdjobs_list CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 7. Run Migrations
```bash
php artisan migrate
```

### 8. Create Admin User
```bash
php artisan tinker
```
Then run:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => bcrypt('password')
]);
```

### 9. Build Assets
```bash
npm run build
```

For development:
```bash
npm run dev
```

### 10. Start the Application
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## 🎯 Usage

### Login to Admin Dashboard
- URL: `http://localhost:8000/login`
- Email: `admin@example.com`
- Password: `password`

### Crawl Jobs

#### Using Artisan Command
```bash
# Crawl specific category
php artisan jobs:crawl-bdjobs --category="PHP Developer"

# Crawl all categories
php artisan jobs:crawl-bdjobs
```

#### Using Admin Dashboard
1. Navigate to `/admin/jobs`
2. Click "Crawl Jobs" button
3. Select category (optional)
4. Start crawling

### Job Categories Supported
- PHP Laravel Developer
- PHP Developer
- Software Engineer
- PHP Programmer
- Senior Programmer

## 📊 Database Structure

### jobs_listings Table
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| job_title | varchar(255) | Job title |
| job_url | varchar(500) | Original job URL |
| company_name | varchar(255) | Company name |
| location | varchar(255) | Job location |
| job_category | varchar(100) | Job category |
| job_description | text | Full job description |
| requirements | text | Job requirements |
| responsibilities | text | Job responsibilities |
| salary | varchar(100) | Salary range |
| employment_type | varchar(50) | Full-time, Part-time, etc. |
| experience | text | Experience requirements |
| education | text | Education requirements |
| deadline | date | Application deadline |
| posted_date | date | Job posting date |
| status | enum | active, inactive, expired |

## 🔧 Configuration

### Crawler Settings
Edit `app/Services/BDJobsCrawlerService.php`:
```php
protected array $jobCategories = [
    'PHP Laravel Developer',
    'PHP Developer',
    // Add more categories
];
```

### Pagination
Edit `app/Http/Controllers/Admin/JobListingController.php`:
```php
$jobs = $query->latest()->paginate(20); // Change 20 to desired number
```

## 🌐 API Endpoints

The crawler uses the following BDJobs APIs:

### Job Search API
```
GET https://api.bdjobs.com/Jobs/api/JobSearch/GetJobSearch
```
Parameters:
- keyword: Search term
- pg: Page number
- rpp: Results per page

### Job Details API
```
GET https://gateway.bdjobs.com/jobapply/api/JobSubsystem/Job-Details
```
Parameters:
- jobId: Job ID
- ln: Language (1 for English)
- IsCorporate: false

## 🎨 Admin Dashboard Features

### Job Listing Page (`/admin/jobs`)
- View all jobs in a table
- Search jobs by title
- Filter by category
- Filter by status (active/inactive/expired)
- Pagination support
- Crawl new jobs

### Job Details Page (`/admin/jobs/{id}`)
- View complete job information
- Job description
- Requirements and responsibilities
- Company details
- Salary information
- Application deadline
- Link to original job posting

## 📝 Artisan Commands

### Crawl BDJobs
```bash
php artisan jobs:crawl-bdjobs [--category="PHP Developer"]
```

### Test Job Details API
```bash
php artisan test:job-details [jobId]
```

## 🚦 Development

### Run Development Server
```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite dev server
npm run dev
```

### Clear Cache
```bash
php artisan optimize:clear
```

### View Routes
```bash
php artisan route:list
```

### Database Queries
```bash
php artisan tinker
```

## 📈 Performance Optimization

### Crawler Rate Limiting
The crawler includes delays to respect BDJobs API:
- 0.5 seconds between detail API calls
- 2 seconds between page requests

### Queue-Based Crawling (Future Enhancement)
For large-scale crawling, consider implementing Laravel queues:
```bash
php artisan queue:work
```

## 🔒 Security

- Authentication required for admin access
- CSRF protection enabled
- SQL injection prevention via Eloquent ORM
- XSS protection via Vue template escaping
- Rate limiting on routes

## 🐛 Troubleshooting

### Vite Not Found
```bash
npm install
npm run dev
```

### Node Version Issues
```bash
nvm use 20.18.1
npm install --legacy-peer-deps
```

### Database Connection Error
Check `.env` file and ensure MySQL is running:
```bash
mysql -u root -p
```

### Inertia Page Not Found
Ensure proper capitalization:
- `resources/js/Pages/` (not `pages/`)
- `resources/js/Pages/Auth/` (not `auth/`)

### No Jobs Appearing
Run the crawler:
```bash
php artisan jobs:crawl-bdjobs --category="PHP Developer"
```

## 📚 Project Structure

```
bdjobs_list/
├── app/
│   ├── Console/Commands/
│   │   ├── CrawlBDJobsCommand.php
│   │   └── TestJobDetailsCommand.php
│   ├── Http/Controllers/
│   │   └── Admin/
│   │       └── JobListingController.php
│   ├── Models/
│   │   ├── JobListing.php
│   │   └── User.php
│   └── Services/
│       └── BDJobsCrawlerService.php
├── database/
│   └── migrations/
│       └── 2026_01_25_183144_create_jobs_listings_table.php
├── resources/
│   ├── css/
│   │   └── app.css
│   └── js/
│       ├── Pages/
│       │   └── Admin/
│       │       └── Jobs/
│       │           ├── Index.vue
│       │           └── Show.vue
│       ├── app.ts
│       └── ssr.ts
├── routes/
│   └── web.php
├── .env
├── composer.json
├── package.json
├── vite.config.ts
└── README.md
```

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Open a pull request

## 📄 License

This project is open-source and available under the MIT License.

## 👨‍💻 Author

Built with ❤️ for automated job listing management

## 📞 Support

For issues and questions:
- Check the troubleshooting section
- Review Laravel documentation: https://laravel.com/docs
- Review Vue documentation: https://vuejs.org/
- Review Inertia.js documentation: https://inertiajs.com/

## 🔄 Updates

### Version 1.0.0
- Initial release
- BDJobs crawler implementation
- Admin dashboard with CRUD operations
- Search and filter functionality
- Full job details display
- MySQL database support

## 🎯 Future Enhancements

- [ ] Schedule automatic daily crawling
- [ ] Email notifications for new jobs
- [ ] Job application tracking
- [ ] Export jobs to PDF/CSV
- [ ] Advanced filtering options
- [ ] Job statistics dashboard
- [ ] Multi-language support
- [ ] API for mobile app integration
- [ ] Job recommendation system
- [ ] User job alerts and favorites
