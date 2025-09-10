<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\JobPost;
use App\Models\CurrencyRate;
use Illuminate\Foundation\Testing\RefreshDatabase;

class JobPostApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_job_posts_with_converted_salaries()
    {
        // 🔧 Create fake currency rates
        CurrencyRate::create([
            'currency' => 'UZS',
            'rate' => 12500,
            'rate_date' => now(),
        ]);

        CurrencyRate::create([
            'currency' => 'USD',
            'rate' => 1,
            'rate_date' => now(),
        ]);

        // 💼 Create fake job post
        $job = JobPost::factory()->create([
            'salary_from' => 12500000, // 1 million so‘m
            'salary_to' => 15000000,
            'salary_currency' => 'UZS',
        ]);

        // 🔍 Make API request with currency conversion
        $response = $this->getJson('/api/v1/job-posts?currency=USD');

        // ✅ Assert structure and converted values
        $response->assertStatus(200)
            ->assertJsonFragment([
                'salary_from' => 12500000,
                'salary_to' => 15000000,
                'converted_salary' => [
                    'from' => 1000.0,
                    'to' => 1200.0,
                    'currency' => 'USD',
                    'valid' => true,
                ]
            ]);
    }
}
