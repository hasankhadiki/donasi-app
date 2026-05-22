<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CampaignDetailResource;
use App\Http\Resources\CampaignListResource;
use App\Http\Resources\DonationResource;
use App\Models\Campaign;
use App\Models\Donation;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        // parameter: search, category, sort (newest, popular, ending), page

        $query = Campaign::where('status', 'published');

        if ($request->search) {
            $query->where('title', 'ilike', "%{$request->search}%");
        }

        if ($request->category) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->sort === 'popular') {
            $query->orderByDesc('collected_amount');
        } elseif ($request->sort === 'ending') {
            $query->orderBy('end_date');
        } else {
            $query->latest();
        }

        if ($request->page) {
            $query->skip($request->page * 12);
        }

        $campaigns = $query->paginate(12);

        return $this->success(
            CampaignListResource::collection($campaigns),
            'Daftar campaign',
            [
                'current_page' => $campaigns->currentPage(),
                'last_page' => $campaigns->lastPage(),
                'total' => $campaigns->total()
            ]
        );
    }

    public function urgent()
    {
        $campaigns = Campaign::where('is_urgent', true)
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        return $this->success(
            CampaignListResource::collection($campaigns),
            'Urgent campaign'
        );
    }

    public function show($slug)
    {
        $campaign = Campaign::where('slug', $slug)
            ->where('status', 'published')
            ->with(['donations' => function ($q) {
                $q->where('status', 'paid')
                    ->where('is_message_visible', true);
            }])
            ->firstOrFail();

        return $this->success(
            new CampaignDetailResource($campaign),
            'Detail campaign'
        );
    }

    public function donations(Request $request, $slug)
    {
        $page = $request->page ?? 1;

        $donations = Donation::whereHas('campaign', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->where('status', 'paid')
            ->latest()
            ->paginate(7, ['*'], 'page', $page);

        return $this->success(
            DonationResource::collection($donations),
            'Daftar donatur',
            [
                'current_page' => $donations->currentPage(),
                'last_page' => $donations->lastPage(),
                'total' => $donations->total()
            ]
        );
    }
}
