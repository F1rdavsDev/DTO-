<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SavedJobResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'job_post' => new JobPostResource($this->whenLoaded('jobPost')),
            'created_at' => $this->created_at,
        ];
    }
}

