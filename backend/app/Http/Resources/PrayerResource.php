<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PrayerResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'donor_name' => $this->is_anonymous ? 'Teman Baik' : $this->donor_name,
            'message' => $this->message,
            'is_anonymous' => $this->is_anonymous,
            'created_at' => $this->created_at,
        ];
    }
}

