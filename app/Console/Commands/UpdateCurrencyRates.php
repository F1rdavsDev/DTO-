<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\CurrencyRate;

class UpdateCurrencyRates extends Command
{
    protected $signature = 'currency:update';

    public function handle(): void
    {
        $currenciesToUpdate = CurrencyRate::pluck('currency')->toArray();
    
        $response = Http::get('https://cbu.uz/uz/arkhiv-kursov-valyut/json/');
    
        if ($response->successful()) {
            foreach ($response->json() as $currency) {
                if (in_array($currency['Ccy'], $currenciesToUpdate)) {
                    CurrencyRate::updateOrCreate(
                        ['currency' => $currency['Ccy']],
                        [
                            'rate' => $currency['Rate'],
                            'rate_date' => now()->toDateString(),
                        ]
                    );
                }
            }
            $this->info('Currency rates updated!');
        } else {
            $this->error("Failed to fetch currency rates from API.");
        }
    }
    
}
