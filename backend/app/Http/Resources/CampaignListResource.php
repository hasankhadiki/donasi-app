<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignListResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'target_amount' => $this->target_amount,
            'collected_amount' => $this->collected_amount,
            'progress_percentage' => 
                round(($this->collected_amount / $this->target_amount) * 100),
            'end_date' => $this->end_date,
            'thumbnail' =>  $this->thumbnail ? asset('storage/' . $this->thumbnail): null,
        ];
    }
}


