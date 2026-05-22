<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse;

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone_number' => 'required|string|unique:users,phone_number',
            'email' => 'nullable|email|unique:users,email',
            'address' => 'nullable|string',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone_number' => normalizeWa($validated['phone_number']),
            'email' => $validated['email'] ?? null,
            'address' => $validated['address'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'donatur',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->success([
            'user' => new UserResource($user),
            'token' => $token
        ], 'Register berhasil');
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone_number' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('phone_number', normalizeWa($request->phone_number))->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'whatsapp' => ['Nomor WA atau password salah'],
            ]);
        }

        // Admin tidak boleh login via API (opsional)
        if ($user->role === 'admin') {
            return $this->error('Admin login melalui dashboard', null, 403);
        }

        // delete old tokens (optional)
        $user->tokens()->delete();

        $accessToken = $user->createToken('access_token', ['access'], now()->addMinutes(30));
        $refreshToken = $user->createToken('refresh_token', ['refresh'], now()->addDays(7));

        return $this->success([
            'user' => new UserResource($user),
            'access_token' => $accessToken->plainTextToken,
            'refresh_token' => $refreshToken->plainTextToken,
            'token_type' => 'Bearer'
        ], 'Login berhasil');
    }

    public function refresh(Request $request)
    {
        $user = $request->user();

        if (!$user->currentAccessToken()?->can('refresh')) {
            return $this->error('Invalid refresh token', null, 403);
        }

        // delete current refresh token
        $user->currentAccessToken()->delete();

        $newAccessToken = $user->createToken('access_token', ['access'], now()->addMinutes(30));
        $newRefreshToken = $user->createToken('refresh_token', ['refresh'], now()->addDays(7));

        return $this->success([
            'access_token' => $newAccessToken->plainTextToken,
            'refresh_token' => $newRefreshToken->plainTextToken,
            'token_type' => 'Bearer'
        ], 'Token berhasil diperbarui');
    }


    public function me(Request $request)
    {
        return $this->success(
            new UserResource($request->user()),
            'Data user'
        );
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return $this->success(null, 'Logout berhasil');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return $this->success(null, 'Link reset password telah dikirim ke email');
        }

        return $this->error('Gagal mengirim link reset password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone_number' => 'required',
            'token' => 'required',
            'password' => 'required|min:6|confirmed'
        ]);

        $status = Password::reset(
            $request->only('phone_number', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {

                $user->forceFill([
                    'password' => Hash::make($request->password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return $this->success(null, 'Password berhasil direset');
        }

        return $this->error('Token tidak valid atau sudah kadaluarsa');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'address' => 'nullable|string',
        ]);

        $user->update($validated);

        return $this->success(
            new UserResource($user),
            'Profile berhasil diperbarui'
        );
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->error('Password lama tidak sesuai', null, 422);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Optional: logout semua device
        $user->tokens()->delete();

        return $this->success(null, 'Password berhasil diperbarui, silakan login kembali');
    }
}
