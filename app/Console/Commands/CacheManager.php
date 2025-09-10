<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CacheManager extends Command
{
    protected $signature = 'cache:manage {action : Action to perform (clear, warm, stats)} {--type=all : Cache type to manage}';
    protected $description = 'Manage application cache operations';

    public function handle()
    {
        $action = $this->argument('action');
        $type = $this->option('type');

        switch ($action) {
            case 'clear':
                $this->clearCache($type);
                break;
            case 'warm':
                $this->warmCache($type);
                break;
            case 'stats':
                $this->showStats();
                break;
            default:
                $this->error('Invalid action. Use: clear, warm, or stats');
                return 1;
        }

        return 0;
    }

    private function clearCache($type)
    {
        $this->info('Clearing cache...');

        switch ($type) {
            case 'users':
                Cache::forget('admin_users_*');
                $this->info('✓ User cache cleared');
                break;
            case 'jobs':
                Cache::forget('admin_job_posts_*');
                Cache::forget('public_jobs_*');
                Cache::forget('public_job_*');
                $this->info('✓ Job cache cleared');
                break;
            case 'companies':
                Cache::forget('admin_companies_*');
                Cache::forget('public_companies_*');
                $this->info('✓ Company cache cleared');
                break;
            case 'categories':
                Cache::forget('admin_categories_*');
                Cache::forget('public_categories_*');
                $this->info('✓ Category cache cleared');
                break;
            case 'all':
                Cache::flush();
                $this->info('✓ All cache cleared');
                break;
            default:
                $this->error('Invalid cache type. Use: users, jobs, companies, categories, or all');
                return 1;
        }
    }

    private function warmCache($type)
    {
        $this->info('Warming cache...');

        switch ($type) {
            case 'jobs':
                $this->warmJobCache();
                break;
            case 'categories':
                $this->warmCategoryCache();
                break;
            case 'companies':
                $this->warmCompanyCache();
                break;
            case 'all':
                $this->warmJobCache();
                $this->warmCategoryCache();
                $this->warmCompanyCache();
                break;
            default:
                $this->error('Invalid cache type for warming. Use: jobs, categories, companies, or all');
                return 1;
        }
    }

    private function warmJobCache()
    {
        // Public jobs cache'ni isitish
        $cacheKey = 'public_jobs_20____uz_1';
        Cache::remember($cacheKey, 900, function () {
            return \App\Models\JobPost::where('is_active', true)
                ->with(['company:id,name,logo', 'category:id,name,slug'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        });
        $this->info('✓ Job cache warmed');
    }

    private function warmCategoryCache()
    {
        // Categories cache'ni isitish
        $cacheKey = 'public_categories_uz';
        Cache::remember($cacheKey, 1800, function () {
            return \App\Models\JobCategory::where('is_active', true)
                ->withCount(['jobPosts' => function ($query) {
                    $query->where('is_active', true);
                }])
                ->orderBy('created_at', 'desc')
                ->get();
        });
        $this->info('✓ Category cache warmed');
    }

    private function warmCompanyCache()
    {
        // Companies cache'ni isitish
        $cacheKey = 'public_companies_20__1';
        Cache::remember($cacheKey, 1200, function () {
            return \App\Models\Company::where('is_active', true)
                ->withCount(['jobPosts' => function ($query) {
                    $query->where('is_active', true);
                }])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        });
        $this->info('✓ Company cache warmed');
    }

    private function showStats()
    {
        $this->info('Cache Statistics:');
        $this->line('');

        // Database cache stats
        $cacheCount = DB::table('cache')->count();
        $this->line("Total cached items: {$cacheCount}");

        // Cache by type
        $userCache = DB::table('cache')->where('key', 'like', '%admin_users%')->count();
        $jobCache = DB::table('cache')->where('key', 'like', '%jobs%')->count();
        $categoryCache = DB::table('cache')->where('key', 'like', '%categories%')->count();
        $companyCache = DB::table('cache')->where('key', 'like', '%companies%')->count();

        $this->line("User cache items: {$userCache}");
        $this->line("Job cache items: {$jobCache}");
        $this->line("Category cache items: {$categoryCache}");
        $this->line("Company cache items: {$companyCache}");
    }
} 