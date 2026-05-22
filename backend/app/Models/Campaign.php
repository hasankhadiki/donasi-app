<?php

namespace App\Models;

use App\Models\Donation;
use App\Models\DonationReport;
use App\Models\Category;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'target_amount',
        'collected_amount',
        'start_date',
        'end_date',
        'status',           // draft, published, archived
        'thumbnail',
        'video_url',
        'kategori',
        'is_urgent',
        'unique_code',
    ];


    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    // report
    public function reports()
    {
        return $this->hasMany(DonationReport::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
