<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DonationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'campaign_id' => $this->campaign_id,
            'donor_name' => $this->is_anonymous ? 'Teman Baik' : $this->donor_name,
            'donor_phone' => $this->donor_phone,
            'donor_email' => $this->donor_email,
            'amount' => $this->amount,
            'net_amount' => $this->net_amount,
            'total_amount' => $this->total_amount,
            'payment_status' => $this->status,
            'payment_method' => $this->payment_method,
            'is_message_visible' => $this->is_message_visible,
            'message' => $this->message,
            'is_anonymous' => $this->is_anonymous,
            'bukti_transfer' => $this->bukti_transfer ? asset('storage/' . $this->bukti_transfer) : null,
            'created_at' => $this->created_at,
            'campaign' => $this->whenLoaded('campaign', function () {
                return [
                    'id' => $this->campaign->id,
                    'title' => $this->campaign->title,
                    'slug' => $this->campaign->slug,
                ];
            }),
        ];
    }
}

