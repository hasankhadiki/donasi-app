<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DonationReportResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'campaign_id' => $this->campaign_id,
            'campaign_title' => $this->whenLoaded('campaign', function () {
                return $this->campaign->title;
            }),
            'file_url' => $this->file 
                ? asset('storage/' . $this->file)
                : null,
            'note' => $this->note,
            'created_at' => $this->created_at
        ];
    }
}
