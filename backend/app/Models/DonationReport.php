<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Campaign;

class DonationReport extends Model
{
    protected $table = 'donation_reports';

    protected $fillable = [
        'file',
        'note',
        'campaign_id',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}
