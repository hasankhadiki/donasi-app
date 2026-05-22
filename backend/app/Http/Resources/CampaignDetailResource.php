<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CampaignDetailResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'target_amount' => $this->target_amount,
            'collected_amount' => $this->collected_amount,
            'thumbnail' =>  $this->thumbnail ? asset('storage/' . $this->thumbnail): null,
            'video_url' => $this->video_url,
            'kategori' => $this->categories->pluck('name')->implode(', '),
            'unique_code' => $this->unique_code,
            'progress_percentage' => 
                round(($this->collected_amount / $this->target_amount) * 100),
            'end_date' => $this->end_date,
            'days_left' => now()->diffInDays($this->end_date, false),
            'is_urgent' => $this->is_urgent,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'donor_count' => $this->donations()->where('status', 'paid')->count(),
        ];
    }
}

