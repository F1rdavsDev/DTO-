<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CurrencyRateResource extends JsonResource
{
    public function toArray($request)
    {
        $locale = app()->getLocale();
        $name = null;
        if ($locale === 'uz') {
            $name = $this->CcyNm_UZ ?? null;
        } elseif ($locale === 'ru') {
            $name = $this->CcyNm_RU ?? null;
        } elseif ($locale === 'en') {
            $name = $this->CcyNm_EN ?? null;
        } else {
            $name = $this->CcyNm_EN ?? null;
        }
        return [
            'code' => $this->Ccy ?? null,
            'name' => $name,
            'rate' => $this->Rate ?? null,
            'date' => $this->Date ?? null,
        ];
    }
}

