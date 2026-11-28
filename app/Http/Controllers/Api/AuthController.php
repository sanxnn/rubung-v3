<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'birth_date' => ['required', 'date', 'before:today'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'gender' => $validated['gender'],
            'birth_date' => $validated['birth_date'],
            // FIX: Pastikan password di-hash saat registrasi
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'email_verified_at' => null,
        ]);

        // FIX: Blok pengecekan exists() yang buggy telah dihapus.
        // Validasi 'unique:users,email' di atas sudah menangani duplikasi.

        $otp = $this->createOtp($user, 'email_verification');
        $this->sendOtpEmail($user->email, $user->name, $otp, 'email_verification');

        $token = $user->createToken('customer-token')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil. Silakan verifikasi email menggunakan OTP yang dikirim ke email Anda.',
            'data' => [
                'user' => $user,
                'token' => $token,
                'email_verified' => false,
            ],
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        if (!$user->isCustomer()) {
            return response()->json(['message' => 'Akun bukan akun customer.'], 403);
        }

        if (!$user->email_verified_at) {
            return response()->json([
                'message' => 'Email belum diverifikasi.',
                'data' => [
                    'email' => $user->email,
                    'email_verified' => false,
                ],
            ], 403);
        }

        $token = $user->createToken('customer-token')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'user' => $user,
                'token' => $token,
                'email_verified' => true,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Me
    |--------------------------------------------------------------------------
    */
    public function me(Request $request)
    {
        return response()->json([
            'message' => 'Data customer berhasil diambil.',
            'data' => $request->user(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,' . $user->id],
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'birth_date' => ['required', 'date', 'before:today'],
        ]);

        $emailChanged = strcasecmp($user->email, $validated['email']) !== 0;
        $pendingEmail = $emailChanged ? strtolower($validated['email']) : null;
        if ($pendingEmail !== null && User::where('pending_email', $pendingEmail)->whereKeyNot($user->id)->exists()) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'email' => 'Alamat email sedang menunggu verifikasi.',
            ]);
        }

        $otp = DB::transaction(function () use ($user, $validated, $pendingEmail) {
            $user = User::query()->lockForUpdate()->findOrFail($user->id);
            $user->name = $validated['name'];
            $user->phone = $validated['phone'] ?? null;
            $user->gender = $validated['gender'];
            $user->birth_date = $validated['birth_date'];
            $previousPending = $user->pending_email;
            $user->pending_email = $pendingEmail;
            $user->save();

            if ($pendingEmail !== null || $previousPending !== null) {
                EmailOtp::where('user_id', $user->id)
                    ->where('purpose', 'email_verification')
                    ->delete();
            }

            return $pendingEmail === null ? null : $this->createOtp($user, 'email_verification', $pendingEmail);
        });

        if ($otp !== null) {
            try {
                $this->sendOtpEmail($pendingEmail, $user->name, $otp, 'email_verification');
            } catch (\Throwable $error) {
                report($error);
                $otp = null;
            }
        }

        $user->refresh();

        return response()->json([
            'message' => $emailChanged
                ? ($otp === null ? 'Profil diperbarui. Silakan kirim ulang OTP.' : 'Profil diperbarui. OTP dikirim ke email baru.')
                : 'Profile berhasil diperbarui.',
            'data' => [
                'user' => $user,
                'email_verified' => $user->email_verified_at !== null,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Verify Email
    |--------------------------------------------------------------------------
    */
    public function verifyEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);

        $email = strtolower($validated['email']);
        $user = User::whereIn('email', [$validated['email'], $email])->first()
            ?? User::where('pending_email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'Email tidak ditemukan.'], 404);
        }

        $changingEmail = $user->pending_email === $email;
        if ($user->email_verified_at && ! $changingEmail) {
            return response()->json([
                'message' => 'Email sudah diverifikasi.',
                'data' => ['email_verified' => true],
            ]);
        }

        $otpRecord = EmailOtp::where('user_id', $user->id)
            ->where('purpose', 'email_verification')
            ->where('email', $changingEmail ? $email : $user->email)
            ->whereNull('used_at')
            ->latest()
            ->first();

        if (!$otpRecord) {
            return response()->json(['message' => 'OTP tidak ditemukan. Silakan minta OTP baru.'], 422);
        }

        if ($otpRecord->isExpired()) {
            return response()->json(['message' => 'OTP sudah kedaluwarsa. Silakan minta OTP baru.'], 422);
        }

        if ($otpRecord->attempts >= 5) {
            return response()->json(['message' => 'Percobaan OTP telah melebihi batas. Silakan minta OTP baru.'], 429);
        }

        if (!Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');
            return response()->json(['message' => 'OTP tidak valid.'], 422);
        }

        DB::transaction(function () use ($user, $otpRecord, $changingEmail, $email) {
            $locked = User::query()->lockForUpdate()->findOrFail($user->id);
            $otp = EmailOtp::query()->lockForUpdate()->find($otpRecord->id);
            if (! $otp || $otp->used_at || ($changingEmail && $locked->pending_email !== $email)) {
                abort(422, 'OTP tidak lagi berlaku.');
            }
            if ($changingEmail) {
                if (User::where('email', $email)->whereKeyNot($locked->id)->exists()) {
                    abort(422, 'Alamat email sudah terdaftar.');
                }
                $locked->email = $email;
                $locked->pending_email = null;
            }
            $locked->email_verified_at = now();
            $locked->save();

            $otp->used_at = now();
            $otp->save();
        });

        return response()->json([
            'message' => 'Email berhasil diverifikasi.',
            'data' => [
                'email_verified' => true,
                'user' => $user->fresh(),
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Resend Verification OTP
    |--------------------------------------------------------------------------
    */
    public function resendVerificationOtp(Request $request)
    {
        $validated = $request->validate(['email' => ['required', 'email']]);

        $email = strtolower($validated['email']);
        $user = User::whereIn('email', [$validated['email'], $email])->first()
            ?? User::where('pending_email', $email)->first();

        if (!$user) {
            return response()->json(['message' => 'Email tidak ditemukan.'], 404);
        }

        $changingEmail = $user->pending_email === $email;
        if ($user->email_verified_at && ! $changingEmail) {
            return response()->json(['message' => 'Email sudah diverifikasi.']);
        }

        EmailOtp::where('user_id', $user->id)
            ->where('purpose', 'email_verification')
            ->delete();

        $destination = $changingEmail ? $email : $user->email;
        $otp = $this->createOtp($user, 'email_verification', $destination);
        $this->sendOtpEmail($destination, $user->name, $otp, 'email_verification');

        return response()->json(['message' => 'OTP verifikasi baru telah dikirim ke email Anda.']);
    }

    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */
    public function forgotPassword(Request $request)
    {
        $validated = $request->validate(['email' => ['required', 'email']]);

        $user = User::where('email', $validated['email'])
            ->where('role', 'customer')
            ->first();

        // Pesan generik untuk keamanan (mencegah enumerasi email)
        $message = 'Jika email terdaftar, OTP reset password akan dikirim ke email tersebut.';

        if ($user) {
            EmailOtp::where('user_id', $user->id)
                ->where('purpose', 'password_reset')
                ->delete();

            $otp = $this->createOtp($user, 'password_reset');
            $this->sendOtpEmail($user->email, $user->name, $otp, 'password_reset');
        }

        return response()->json(['message' => $message]);
    }

    /*
    |--------------------------------------------------------------------------
    | Verify Password Reset OTP - Step 2
    |--------------------------------------------------------------------------
    */
    public function verifyPasswordResetOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:100'],
            'otp' => ['required', 'digits:6'],
        ]);

        $user = User::where('email', $validated['email'])
            ->where('role', 'customer')
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'OTP tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        $otpRecord = EmailOtp::where('user_id', $user->id)
            ->where('purpose', 'password_reset')
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'message' => 'OTP tidak ditemukan. Silakan minta OTP baru.',
            ], 422);
        }

        if ($otpRecord->isExpired()) {
            return response()->json([
                'message' => 'OTP sudah kedaluwarsa. Silakan minta OTP baru.',
            ], 422);
        }

        if ($otpRecord->attempts >= 5) {
            return response()->json([
                'message' => 'Percobaan OTP telah melebihi batas. Silakan minta OTP baru.',
            ], 429);
        }

        if (!Hash::check($validated['otp'], $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');

            return response()->json([
                'message' => 'OTP tidak valid.',
            ], 422);
        }

        // Buat token sementara setelah OTP dinyatakan valid.
        $resetToken = Str::random(64);

        $otpRecord->verified_at = now();
        $otpRecord->reset_token_hash = Hash::make($resetToken);
        $otpRecord->reset_token_expires_at = now()->addMinutes(10);
        $otpRecord->save();

        return response()->json([
            'message' => 'OTP berhasil diverifikasi. Silakan buat password baru.',
            'data' => [
                'email' => $user->email,
                'reset_token' => $resetToken,
                'expires_in' => 600,
            ],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:100'],
            'reset_token' => ['required', 'string', 'size:64'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $validated['email'])
            ->where('role', 'customer')
            ->first();

        if (!$user) {
            return response()->json([
                'message' => 'Data reset password tidak valid atau sudah kedaluwarsa.',
            ], 422);
        }

        $otpRecord = EmailOtp::where('user_id', $user->id)
            ->where('purpose', 'password_reset')
            ->whereNull('used_at')
            ->whereNotNull('verified_at')
            ->whereNotNull('reset_token_hash')
            ->latest('id')
            ->first();

        if (
            !$otpRecord ||
            !$otpRecord->reset_token_expires_at ||
            $otpRecord->reset_token_expires_at->isPast() ||
            !Hash::check($validated['reset_token'], $otpRecord->reset_token_hash)
        ) {
            return response()->json([
                'message' => 'Token reset password tidak valid atau sudah kedaluwarsa. Silakan ulangi proses lupa password.',
            ], 422);
        }

        DB::transaction(function () use ($user, $otpRecord, $validated) {
            $user->password = Hash::make($validated['password']);
            $user->save();

            // Token hanya boleh digunakan sekali.
            $otpRecord->used_at = now();
            $otpRecord->reset_token_hash = null;
            $otpRecord->reset_token_expires_at = null;
            $otpRecord->save();

            // Cabut token login lama agar semua sesi harus login kembali.
            $user->tokens()->delete();
        });

        return response()->json([
            'message' => 'Password berhasil diubah. Silakan login kembali.',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout berhasil.']);
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */
    private function createOtp(User $user, string $purpose, ?string $email = null): string
    {
        $otp = (string) random_int(100000, 999999);

        EmailOtp::create([
            'user_id' => $user->id,
            'email' => $email ?? $user->email,
            'otp_hash' => Hash::make($otp),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        return $otp;
    }

    private function sendOtpEmail(string $email, string $name, string $otp, string $purpose): void
    {
        $isVerification = $purpose === 'email_verification';

        $subject = $isVerification
            ? 'Verifikasi Email - Batik Rubung Kuning'
            : 'Reset Password - Batik Rubung Kuning';

        $title = $isVerification ? 'Verifikasi Email Anda' : 'Reset Password';
        $description = $isVerification
            ? 'Gunakan kode OTP berikut untuk memverifikasi alamat email Anda.'
            : 'Gunakan kode OTP berikut untuk mengatur ulang password akun Anda.';

        Mail::html(
            view('emails.otp', [
                'name' => $name,
                'otp' => $otp,
                'title' => $title,
                'description' => $description,
            ])->render(),
            function ($message) use ($email, $subject) {
                $message->to($email)->subject($subject);
            }
        );
    }
}
