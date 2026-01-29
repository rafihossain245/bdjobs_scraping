<?php

namespace App\Console\Commands;

use App\Services\BDJobsCrawlerService;
use Illuminate\Console\Command;

class CrawlBDJobsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobs:crawl-bdjobs {--category=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crawl job listings from BDJobs website';

    /**
     * Execute the console command.
     */
    public function handle(BDJobsCrawlerService $crawler)
    {
        $this->info('Starting BDJobs crawler...');
        
        $category = $this->option('category');
        
        if ($category) {
            $this->info("Crawling category: {$category}");
            $results = $crawler->crawlCategory($category);
        } else {
            $this->info('Crawling all categories...');
            $results = $crawler->crawlAllCategories();
        }
        
        $this->newLine();
        $this->info('Crawling completed!');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Success', $results['success']],
                ['Skipped', $results['skipped']],
                ['Failed', $results['failed']],
            ]
        );
        
        return Command::SUCCESS;
    }
}
