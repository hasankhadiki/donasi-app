<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Campaign;

class Donation extends Model
{
    protected $fillable = [
        'campaign_id',
        'user_id',
        'donor_name',
        'donor_phone',
        'donor_email',
        'amount',
        'fee_amount',
        'total_amount',
        'net_amount',
        'is_anonymous',
        'cover_fee',
        'message',
        'is_message_visible',
        'status',                   // pending, paid, failed
        'bukti_transfer',
        'payment_method',
        'payment_reference',
        'paid_at',
        'unique_code',
        'payment_payload'
    ];


    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
