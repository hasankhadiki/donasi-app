<?php

namespace App\Http\Controllers\Api;

use App\Helpers\Midtrans;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicDonationController extends Controller
{
    use ApiResponse;

    public function store(Request $request)
    {
        $rules = [
            'campaign_id' => 'nullable|exists:campaigns,id',
            'amount' => 'required|numeric|min:1000',
            'payment_method' => 'required|string',
            'is_anonymous' => 'boolean',
            'cover_fee' => 'boolean',
            'message' => 'nullable|string',
            'donor_name' => 'required|string',
            'donor_phone' => 'required|string',
        ];
        $validated = $request->validate($rules);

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
                'donor_name' => $validated['donor_name'],
                'donor_phone' => $validated['donor_phone'],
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

                return $this->success([
                    [
                        'donation' => $donation,
                        'snap_token' => $snapToken,
                        'total_amount' => $donation->total_amount
                    ],
                    'Donasi dibuat'
                ]);
            }

            return $this->success(
                [
                    'donation' => $donation,
                    'total_amount' => $donation->total_amount
                ],
                'Donasi dibuat'
            );
        });
    }
}
