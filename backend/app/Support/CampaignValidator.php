<?php 

namespace App\Support;

use App\Models\Campaign;
use Illuminate\Validation\ValidationException;

class CampaignValidator
{
    public static function ensureCanDonate(Campaign $campaign): void
    {
        if ($campaign->status !== 'published') {
            throw ValidationException::withMessages([
                'campaign' => 'Campaign tidak tersedia untuk donasi',
            ]);
        }

        if ($campaign->end_date && now()->gt($campaign->end_date)) {
            throw ValidationException::withMessages([
                'campaign' => 'Campaign telah berakhir',
            ]);
        }
    }
}