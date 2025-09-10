<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\CurrencyRate;

class JobPostResource extends JsonResource
{
    public function toArray($request): array
    {
        $locale = app()->getLocale();
        $currency = $request->query('currency', $this->salary_currency);

        // Default values
        $converted_from = null;
        $converted_to = null;
        $currency_valid = true;

        try {
            $converted_from = $this->convertSalary($this->salary_from, $this->salary_currency, $currency);
            $converted_to = $this->convertSalary($this->salary_to, $this->salary_currency, $currency);
        } catch (\Exception $e) {
            $currency_valid = false;
            $currency = null; // noto‘g‘ri valyuta yuborilgan bo‘lsa, null qaytadi
        }

        return [
            'id' => $this->id,
            'title' => $this->translate($locale)?->title,
            'description' => $this->translate($locale)?->description,
            'slug' => $this->translate($locale)?->slug,
            'location' => $this->location,
            'job_type' => $this->job_type,

            'salary_from' => $this->salary_from,
            'salary_to' => $this->salary_to,
            'salary_currency' => $this->salary_currency,

            'converted_salary' => [
                'from' => $converted_from,
                'to' => $converted_to,
                'currency' => $currency,
                'valid' => $currency_valid,
            ],

            'is_active' => $this->is_active,
        ];
    }

    protected function convertSalary($amount, $fromCurrency, $toCurrency): float
    {
        if ($fromCurrency === $toCurrency) {
            return (float) $amount;
        }

        $fromRate = CurrencyRate::where('currency', $fromCurrency)
            ->orderByDesc('rate_date')
            ->value('rate');

        $toRate = CurrencyRate::where('currency', $toCurrency)
            ->orderByDesc('rate_date')
            ->value('rate');

        if (!$fromRate || !$toRate) {
            // return 0.0 or throw an exception, but never return null
            return 0.0;
        }

        return round(($amount / $fromRate) * $toRate, 2);
    }
}

