<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobListing;
use App\Services\BDJobsCrawlerService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JobListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = JobListing::query();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('job_title', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('job_category', $request->category);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $jobs = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = JobListing::select('job_category')
            ->distinct()
            ->pluck('job_category');

        return Inertia::render('Admin/Jobs/Index', [
            'jobs' => $jobs,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status']),
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(JobListing $job)
    {
        return Inertia::render('Admin/Jobs/Show', [
            'job' => $job,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JobListing $job)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive,expired',
        ]);

        $job->update($validated);

        return redirect()->back()->with('success', 'Job status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobListing $job)
    {
        $job->delete();

        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully.');
    }

    /**
     * Trigger the crawler
     */
    public function crawl(Request $request, BDJobsCrawlerService $crawler)
    {
        $category = $request->input('category');
        
        if ($category) {
            $results = $crawler->crawlCategory($category);
        } else {
            $results = $crawler->crawlAllCategories();
        }

        return redirect()->back()->with('success', "Crawling completed! Success: {$results['success']}, Skipped: {$results['skipped']}, Failed: {$results['failed']}");
    }
}
