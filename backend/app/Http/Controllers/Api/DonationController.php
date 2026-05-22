<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Midtrans;
use App\Http\Controllers\Controller;
use App\Http\Resources\DonationResource;
use App\Http\Resources\PrayerResource;
use App\Models\Campaign;
use App\Models\Donation;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => 'nullable|exists:campaigns,id',
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|string',
            'is_anonymous' => 'boolean',
            'cover_fee' => 'boolean',
            'message' => 'nullable|string',
            'donor_name' => 'nullable|string',
            'donor_phone' => 'nullable|numeric',
            'message' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {

            $amount = (int) $validated['amount'];
            $coverFee = $validated['cover_fee'] ?? false;

            /*
            |--------------------------------------------------------------------------
            | 1️⃣ Ambil Fee Setting
            |--------------------------------------------------------------------------
            */
            $feeType = setting('donation_fee_type', 'percent'); // percent / flat
            $feeValue = (int) setting('donation_fee', 0);

            if ($feeType === 'percent') {
                $feeAmount = (int) round(($amount * $feeValue) / 100);
            } else {
                $feeAmount = $feeValue;
            }

            /*
            |--------------------------------------------------------------------------
            | 2️⃣ Hitung Nominal
            |--------------------------------------------------------------------------
            */
            if ($coverFee) {
                $totalAmount = $amount + $feeAmount;
                $netAmount   = $amount;
            } else {
                $totalAmount = $amount;
                $netAmount   = max($amount - $feeAmount, 0);
            }

            /*
            |--------------------------------------------------------------------------
            | 3️⃣ Unique Code Campaign (Transfer Manual)
            |--------------------------------------------------------------------------
            */
            $uniqueCode = null;

            if (!empty($validated['campaign_id'])) {
                $campaign = Campaign::find($validated['campaign_id']);
                $uniqueCode = $campaign?->unique_code;

                if ($uniqueCode) {
                    $totalAmount += $uniqueCode;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 4️⃣ Buat Donasi
            |--------------------------------------------------------------------------
            */
            $donation = Donation::create([
                'campaign_id' => $validated['campaign_id'] ?? null,
                'user_id' => auth()->id() ?? null,
                'donor_name' => $validated['donor_name'] ?? auth()->user()->name,
                'donor_phone' => $validated['donor_phone'] ?? auth()->user()->phone_number,
                'donor_email' => auth()->user()->email ?? null,
                'amount' => $amount,
                'fee_amount' => $feeAmount,
                'total_amount' => $totalAmount,
                'net_amount' => $netAmount,
                'unique_code' => $uniqueCode,
                'payment_method' => $validated['payment_method'],
                'is_anonymous' => $validated['is_anonymous'] ?? false,
                'cover_fee' => $coverFee,
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);

            // Jika midtrans → generate snap
            if ($validated['payment_method'] === 'midtrans' && setting('midtrans_is_enabled', false)) {

                $orderId = 'DON-' . $donation->id . '-' . time();
                $params = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $donation->total_amount,
                    ],
                    'customer_details' => [
                        'first_name' => $donation->donor_name,
                        'email' => $donation->donor_email,
                        'phone' => $donation->donor_phone,
                    ],
                ];

                $snapToken = Midtrans::getSnapToken($params);

                $donation->update([
                    'payment_reference' => $orderId,
                ]);

                return $this->success(
                    [
                        'donation_id' => $donation->id,
                        'snap_token' => $snapToken,
                        'total_amount' => $donation->total_amount
                    ],
                    'Donasi dibuat'
                );
            }

            return $this->success(
                [
                    'donation_id' => $donation->id,
                    'total_amount' => $donation->total_amount
                ],
                'Donasi dibuat'
            );
        });
    }

    public function myDonations(Request $request)
    {
        $page = $request->page ?? 1;

        $donations = Donation::with('campaign')->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10, ['*'], 'page', $page);

        return $this->success(
            DonationResource::collection($donations),
            'Daftar donasi',
            [
                'current_page' => $donations->currentPage(),
                'last_page' => $donations->lastPage(),
                'total' => $donations->total()
            ]
        );
    }

    public function show($id)
    {
        $donation = Donation::with('campaign')->find($id);

        if (!$donation) {
            return $this->error('Donasi tidak ditemukan', null, 404);
        }

        return $this->success(
            new DonationResource($donation),
            'Detail donasi'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPLOAD BUKTI TRANSFER
    |--------------------------------------------------------------------------
    */
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'bukti_transfer' => 'required|image|max:2048'
        ]);

        $donation = Donation::with('campaign')->findOrFail($id);

        $path = $request->file('bukti_transfer')
            ->store('bukti-transfer', 'public');

        $donation->update([
            'bukti_transfer' => $path,
            'status' => 'pending'
        ]);

        return $this->success([
            new DonationResource($donation),
            'Bukti transfer berhasil diupload',
        ]);
    }

    public function midtransWebhook(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        $hashed = hash(
            "sha512",
            $request->order_id .
                $request->status_code .
                $request->gross_amount .
                $serverKey
        );

        if ($hashed !== $request->signature_key) {
            return $this->error('Invalid signature', null, 403);
        }

        $donation = Donation::where('payment_reference', $request->order_id)->where('status', 'pending')->first();

        if (!$donation) {
            return $this->error('Not found', null, 404);
        }

        if ($request->transaction_status === 'settlement') {
            $donation->update([
                'status' => 'paid',
                'payment_payload' => $request->all(),
                'paid_at' => now()
            ]);
        }

        if (in_array($request->transaction_status, ['expire', 'cancel', 'deny'])) {
            $donation->update([
                'status' => 'failed'
            ]);
        }

        return $this->success(
            null,
            'OK'
        );
    }

    // list doa doa
    public function prayers(Request $request)
    {
        $per_page = $request->per_page ?? 10;

        $prayers = Donation::latest()
            ->whereNotNull('message')
            ->paginate($per_page, ['*'], 'page', $request->page ?? 1);

        return $this->success(
            PrayerResource::collection($prayers),
            'Daftar doa doa',
            [
                'current_page' => $prayers->currentPage(),
                'last_page' => $prayers->lastPage(),
                'total' => $prayers->total()
            ]
        );
    }
}
