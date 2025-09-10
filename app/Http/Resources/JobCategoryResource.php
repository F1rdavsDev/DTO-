<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class JobCategoryResource extends JsonResource
{
    public function toArray($request)
    {
        $locale = app()->getLocale();
        return [
            'id' => $this->id,
            'name' => $this->translate($locale)?->name,
            'slug' => $this->translate($locale)?->slug,
            'is_active' => $this->is_active,
        ];
    }
}
