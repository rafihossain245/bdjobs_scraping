<?php

namespace App\Services;

use App\Models\JobListing;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\DomCrawler\Crawler;

class BDJobsCrawlerService
{
    protected array $jobCategories = [
        'PHP Laravel Developer',
        'PHP Developer',
        'Software Engineer',
        'PHP Programmer',
        'Senior Programmer',
    ];

    protected string $baseUrl = 'https://api.bdjobs.com';
    protected string $jobDetailsBaseUrl = 'https://bdjobs.com/h/details/';
    protected string $jobDetailsApiUrl = 'https://gateway.bdjobs.com/jobapply/api/JobSubsystem/Job-Details';

    public function crawlAllCategories(): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        foreach ($this->jobCategories as $category) {
            Log::info("Starting crawl for category: {$category}");
            $categoryResults = $this->crawlCategory($category);
            
            $results['success'] += $categoryResults['success'];
            $results['failed'] += $categoryResults['failed'];
            $results['skipped'] += $categoryResults['skipped'];
        }

        return $results;
    }

    public function crawlCategory(string $category, int $maxPages = 5): array
    {
        $results = [
            'success' => 0,
            'failed' => 0,
            'skipped' => 0,
        ];

        try {
            for ($page = 1; $page <= $maxPages; $page++) {
                Log::info("Crawling {$category} - Page {$page}");
                
                // BDJobs API endpoint
                $apiUrl = $this->baseUrl . '/Jobs/api/JobSearch/GetJobSearch';
                
                // Make request to API
                $response = Http::timeout(30)
                    ->withHeaders([
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                        'Accept' => 'application/json',
                    ])
                    ->get($apiUrl, [
                        'keyword' => $category,
                        'pg' => $page,
                        'rpp' => 50, // Results per page
                        'ToggleJobs' => 'true',
                        'isPro' => '0',
                        'isFresher' => 'false',
                        'Icat' => '',
                        'industry' => '',
                        'category' => '',
                        'org' => '',
                        'jobNature' => '',
                        'Fcat' => '',
                        'location' => '',
                        'Qot' => '',
                        'jobType' => '',
                        'jobLevel' => '',
                        'postedWithin' => '',
                        'deadline' => '',
                        'qAge' => '',
                        'Salary' => '',
                        'experience' => '',
                        'gender' => '',
                        'MExp' => '',
                        'genderB' => '',
                        'MPostings' => '',
                        'MCat' => '',
                        'version' => '',
                        'Newspaper' => '',
                        'armyp' => '',
                        'QDisablePerson' => '',
                        'pwd' => '',
                        'workplace' => '',
                        'facilitiesForPWD' => '',
                        'SaveFilterList' => '',
                        'UserFilterName' => '',
                        'HUserFilterName' => '',
                        'earlyJobAccess' => '',
                    ]);

                if (!$response->successful()) {
                    Log::error("Failed to fetch jobs for category: {$category}, page {$page}");
                    break;
                }

                $data = $response->json();
                
                // Check if there are jobs in the response
                if (empty($data) || !isset($data['data']) || empty($data['data'])) {
                    Log::info("No more jobs found for {$category} at page {$page}");
                    break;
                }

                // Process each job
                foreach ($data['data'] as $job) {
                    try {
                        $jobData = $this->extractJobDataFromApi($job, $category);
                        
                        if ($jobData) {
                            // Fetch detailed job information
                            $jobId = $job['Jobid'] ?? $job['jobId'] ?? $job['id'] ?? null;
                            if ($jobId) {
                                $detailedData = $this->fetchJobDetailsFromApi($jobId);
                                if ($detailedData) {
                                    $jobData = array_merge($jobData, $detailedData);
                                }
                            }
                            
                            if ($this->saveJob($jobData)) {
                                $results['success']++;
                            } else {
                                $results['skipped']++;
                            }
                        } else {
                            $results['skipped']++;
                        }
                    } catch (\Exception $e) {
                        Log::error("Error extracting job: " . $e->getMessage());
                        $results['failed']++;
                    }
                }

                // Be polite - add delay between pages
                if ($page < $maxPages) {
                    sleep(2);
                }
            }

        } catch (\Exception $e) {
            Log::error("Error crawling category {$category}: " . $e->getMessage());
            $results['failed']++;
        }

        return $results;
    }

    protected function extractJobDataFromApi(array $job, string $category): ?array
    {
        try {
            // Extract job ID and build URL
            $jobId = $job['Jobid'] ?? $job['jobId'] ?? $job['id'] ?? null;
            if (!$jobId) {
                Log::warning("Job ID missing in API response");
                return null;
            }
            
            $jobUrl = $this->jobDetailsBaseUrl . $jobId;
            
            // Extract job title
            $jobTitle = $job['jobTitle'] ?? $job['title'] ?? 'Unknown';

            // Extract company name
            $companyName = $job['companyName'] ?? $job['company'] ?? null;

            // Extract location
            $location = $job['location'] ?? $job['jobLocation'] ?? null;

            // Extract experience
            $experience = $job['experience'] ?? null;
            
            // Extract education
            $education = $job['eduRec'] ?? $job['education'] ?? null;
            
            // Extract deadline
            $deadline = null;
            if (isset($job['deadlineDB'])) {
                $deadline = $this->parseDate($job['deadlineDB']);
            } elseif (isset($job['deadline'])) {
                $deadline = $this->parseDate($job['deadline']);
            }
            
            // Parse posted date
            $postedDate = null;
            if (isset($job['publishDate'])) {
                $postedDate = $this->parseDate($job['publishDate']);
            }

            return [
                'job_title' => trim($jobTitle),
                'job_url' => $jobUrl,
                'company_name' => $companyName ? trim($companyName) : null,
                'location' => $location ? trim($location) : null,
                'job_category' => $category,
                'job_description' => $job['jobContext'] ?? null,
                'requirements' => null, // Will be fetched from details page if needed
                'responsibilities' => null, // Will be fetched from details page if needed
                'salary' => null, // Not in list API
                'employment_type' => $job['jobNature'] ?? null,
                'experience' => $experience,
                'education' => $education,
                'deadline' => $deadline,
                'posted_date' => $postedDate ?? now(),
                'status' => 'active',
            ];

        } catch (\Exception $e) {
            Log::error("Error extracting job data from API: " . $e->getMessage());
            return null;
        }
    }

    protected function extractJobData(Crawler $node, string $category): ?array
    {
        try {
            // Extract job URL - adjust selector based on actual HTML
            $jobUrl = $node->filter('a')->first()->link()->getUri();
            
            // Extract job title
            $jobTitle = $node->filter('.job-title, h3, h4, a')->first()->text();

            // Extract company name
            $companyName = null;
            if ($node->filter('.company-name, .org-name')->count() > 0) {
                $companyName = $node->filter('.company-name, .org-name')->first()->text();
            }

            // Extract location
            $location = null;
            if ($node->filter('.job-location, .location')->count() > 0) {
                $location = $node->filter('.job-location, .location')->first()->text();
            }

            // Fetch detailed job page for more information
            $detailedData = $this->fetchJobDetails($jobUrl);

            return [
                'job_title' => trim($jobTitle),
                'job_url' => $jobUrl,
                'company_name' => $companyName ? trim($companyName) : null,
                'location' => $location ? trim($location) : null,
                'job_category' => $category,
                'job_description' => $detailedData['description'] ?? null,
                'requirements' => $detailedData['requirements'] ?? null,
                'responsibilities' => $detailedData['responsibilities'] ?? null,
                'salary' => $detailedData['salary'] ?? null,
                'employment_type' => $detailedData['employment_type'] ?? null,
                'experience' => $detailedData['experience'] ?? null,
                'education' => $detailedData['education'] ?? null,
                'deadline' => $detailedData['deadline'] ?? null,
                'posted_date' => now(),
                'status' => 'active',
            ];

        } catch (\Exception $e) {
            Log::error("Error extracting job data: " . $e->getMessage());
            return null;
        }
    }

    protected function fetchJobDetails(string $jobUrl): array
    {
        $data = [];

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                ])
                ->get($jobUrl);

            if (!$response->successful()) {
                return $data;
            }

            $crawler = new Crawler($response);

            // Extract job description - adjust selectors based on actual HTML
            if ($crawler->filter('.job-description, .job-details')->count() > 0) {
                $data['description'] = $crawler->filter('.job-description, .job-details')->first()->text();
            }

            // Extract requirements
            if ($crawler->filter('.requirements, .job-requirements')->count() > 0) {
                $data['requirements'] = $crawler->filter('.requirements, .job-requirements')->first()->text();
            }

            // Extract responsibilities
            if ($crawler->filter('.responsibilities, .job-responsibilities')->count() > 0) {
                $data['responsibilities'] = $crawler->filter('.responsibilities, .job-responsibilities')->first()->text();
            }

            // Extract salary
            if ($crawler->filter('.salary, .job-salary')->count() > 0) {
                $data['salary'] = $crawler->filter('.salary, .job-salary')->first()->text();
            }

            // Extract employment type
            if ($crawler->filter('.employment-type, .job-type')->count() > 0) {
                $data['employment_type'] = $crawler->filter('.employment-type, .job-type')->first()->text();
            }

            // Extract experience
            if ($crawler->filter('.experience, .exp-required')->count() > 0) {
                $data['experience'] = $crawler->filter('.experience, .exp-required')->first()->text();
            }

            // Extract education
            if ($crawler->filter('.education, .edu-required')->count() > 0) {
                $data['education'] = $crawler->filter('.education, .edu-required')->first()->text();
            }

            // Extract deadline
            if ($crawler->filter('.deadline, .apply-deadline')->count() > 0) {
                $deadlineText = $crawler->filter('.deadline, .apply-deadline')->first()->text();
                $data['deadline'] = $this->parseDate($deadlineText);
            }

            sleep(1); // Be polite - add delay between requests

        } catch (\Exception $e) {
            Log::error("Error fetching job details from {$jobUrl}: " . $e->getMessage());
        }

        return $data;
    }

    protected function fetchJobDetailsFromApi(string $jobId): ?array
    {
        try {
            Log::info("Fetching details for job ID: {$jobId}");
            
            $response = Http::timeout(30)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'Accept' => 'application/json',
                ])
                ->get($this->jobDetailsApiUrl, [
                    'jobId' => $jobId,
                    'ln' => '1',
                    'IsCorporate' => 'false',
                ]);

            if (!$response->successful()) {
                Log::warning("Failed to fetch details for job ID {$jobId}: HTTP {$response->status()}");
                return null;
            }

            $apiResponse = $response->json();
            
            if (!isset($apiResponse['data'][0])) {
                Log::warning("No detail data found for job ID {$jobId}");
                return null;
            }

            $details = $apiResponse['data'][0];
            
            // Extract and clean HTML content
            $jobDescription = $this->stripHtmlTags($details['JobDescription'] ?? null);
            $requirements = $this->stripHtmlTags($details['EducationRequirements'] ?? null);
            $additionalRequirements = $this->stripHtmlTags($details['AdditionJobRequirements'] ?? null);
            
            // Combine requirements if both exist
            if ($additionalRequirements) {
                $requirements = $requirements 
                    ? $requirements . "\n\n" . $additionalRequirements 
                    : $additionalRequirements;
            }
            
            // Extract experience (already in correct format)
            $experience = $this->stripHtmlTags($details['experience'] ?? null);
            
            // Extract salary
            $salary = $details['JobSalaryRangeText'] ?? $details['JobSalaryRange'] ?? null;
            
            // Extract other benefits/responsibilities
            $responsibilities = $this->stripHtmlTags($details['JobOtherBenifits'] ?? null);

            // Add a small delay to be respectful to the API
            usleep(500000); // 0.5 seconds

            return [
                'job_description' => $jobDescription,
                'requirements' => $requirements,
                'responsibilities' => $responsibilities,
                'salary' => $salary,
                'experience' => $experience ?: ($details['experience'] ?? null),
            ];

        } catch (\Exception $e) {
            Log::error("Error fetching job details from API for job ID {$jobId}: " . $e->getMessage());
            return null;
        }
    }

    protected function stripHtmlTags(?string $html): ?string
    {
        if (!$html) {
            return null;
        }

        // Decode HTML entities
        $text = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Strip tags but keep line breaks
        $text = strip_tags($text);
        
        // Clean up extra whitespace
        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);
        
        return $text ?: null;
    }

    protected function saveJob(array $jobData): bool
    {
        try {
            // Check if job already exists
            $existingJob = JobListing::where('job_url', $jobData['job_url'])->first();

            if ($existingJob) {
                // Update existing job
                $existingJob->update($jobData);
                Log::info("Updated job: {$jobData['job_title']}");
                return false; // Skipped (updated instead)
            }

            // Create new job
            JobListing::create($jobData);
            Log::info("Created job: {$jobData['job_title']}");
            return true;

        } catch (\Exception $e) {
            Log::error("Error saving job: " . $e->getMessage());
            return false;
        }
    }

    protected function parseDate(?string $dateString): ?string
    {
        if (!$dateString) {
            return null;
        }

        try {
            // Try to parse various date formats
            $date = \Carbon\Carbon::parse($dateString);
            return $date->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
