<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\CurrencyRate;

class UpdateCurrencyRatesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle()
    {
        $response = Http::get('https://cbu.uz/uz/arkhiv-kursov-valyut/json/');

        // Tekshir: API muvaffaqiyatli ishladimi
        if ($response->successful()) {
            $currencies = $response->json();

            // Get all currencies from the database
            $currenciesToUpdate = CurrencyRate::pluck('currency')->toArray();

            foreach ($currencies as $currency) {
                if (in_array($currency['Ccy'], $currenciesToUpdate)) {
                    CurrencyRate::updateOrCreate(
                        ['currency' => $currency['Ccy']],
                        [
                            'rate' => floatval($currency['Rate']), // stringni floatga aylantirish
                            'rate_date' => now()->toDateString(),
                        ]
                    );
                }
            }

            Log::info('Currency rates updated successfully.');
        } else {
            // API xatolik holati logga yoziladi
            Log::error('Currency API request failed', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        }
    }
}