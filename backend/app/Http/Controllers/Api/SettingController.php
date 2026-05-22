<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Setting::query();

        if ($request->search) {
            $query->where('key', 'ilike', "%{$request->search}%");
        }

        $settings = $query->pluck('value', 'key');

        // if type image, set value to full path
        foreach ($settings as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if ($setting->type == 'image') {
                $settings[$key] = asset('storage/' . $value);
            }
        }

        return $this->success(
            $settings,
            'Settings'
        );
    }
}
