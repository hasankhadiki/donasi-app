<?php

namespace App\Observers;

use App\Models\Donation;
use Illuminate\Support\Facades\DB;

class DonationObserver
{
    /**
     * Handle the Donation "updated" event.
     */
    public function updated(Donation $donation): void
    {
        // Cek apakah status berubah
        if ($donation->isDirty('status')) {

            $oldStatus = $donation->getOriginal('status');
            $newStatus = $donation->status;

            DB::transaction(function () use ($donation, $oldStatus, $newStatus) {

                $campaign = $donation->campaign;

                // Jika berubah menjadi PAID
                if ($oldStatus !== 'paid' && $newStatus === 'paid') {
                    $campaign->increment('collected_amount', $donation->net_amount);
                }

                // Jika berubah dari PAID menjadi selain PAID (misal refund)
                if ($oldStatus === 'paid' && $newStatus !== 'paid') {
                    $campaign->decrement('collected_amount', $donation->net_amount);
                }
            });
        }
    }
}
