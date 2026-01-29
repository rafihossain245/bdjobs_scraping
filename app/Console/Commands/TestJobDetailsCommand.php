<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TestJobDetailsCommand extends Command
{
    protected $signature = 'test:job-details {jobId=1447461}';
    protected $description = 'Test fetching job details from API';

    public function handle()
    {
        $jobId = $this->argument('jobId');
        
        $this->info("Fetching details for job ID: {$jobId}");
        
        $response = Http::timeout(30)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'Accept' => 'application/json',
            ])
            ->get('https://gateway.bdjobs.com/jobapply/api/JobSubsystem/Job-Details', [
                'jobId' => $jobId,
                'ln' => '1',
                'IsCorporate' => 'false',
            ]);

        if (!$response->successful()) {
            $this->error("Failed: HTTP {$response->status()}");
            return 1;
        }

        $data = $response->json();
        $details = $data['data'][0] ?? null;
        
        if (!$details) {
            $this->error('No details found');
            return 1;
        }

        $this->info("Job Title: " . ($details['JobTitle'] ?? 'N/A'));
        $this->info("Company: " . ($details['CompnayName'] ?? 'N/A'));
        $this->info("Salary: " . ($details['JobSalaryRangeText'] ?? 'N/A'));
        $this->newLine();
        
        $description = strip_tags($details['JobDescription'] ?? '');
        $this->info("Description Length: " . strlen($description));
        $this->info("Description Preview: " . substr($description, 0, 200) . '...');
        
        return 0;
    }
}
