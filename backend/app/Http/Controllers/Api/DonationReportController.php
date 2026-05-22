<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DonationReport;
use App\Traits\ApiResponse;
use App\Http\Resources\DonationReportResource;
use Illuminate\Http\Request;

class DonationReportController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $page = $request->page ?? 1;
        $search = $request->search;

        $reports = DonationReport::with('campaign')
            ->when($search, function ($query, $search) {
                $query->whereHas('campaign', function ($q) use ($search) {
                    $q->where('title', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10, ['*'], 'page', $page);

        return $this->success(
            DonationReportResource::collection($reports),
            'Daftar laporan campaign',
            [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'total' => $reports->total()
            ]
        );
    }

    public function list($slug)
    {
        $reports = DonationReport::whereHas('campaign', function ($query) use ($slug) {
                $query->where('slug', $slug);
            })
            ->with('campaign')
            ->latest()
            ->paginate(10);

        return $this->success(
            DonationReportResource::collection($reports),
            'Daftar laporan campaign',
            [
                'current_page' => $reports->currentPage(),
                'last_page' => $reports->lastPage(),
                'total' => $reports->total()
            ]
        );
    }

    public function show($id)
    {
        $report = DonationReport::with('campaign')
            ->findOrFail($id);

        return $this->success(
            new DonationReportResource($report),
            'Detail laporan campaign'
        );
    }
}
