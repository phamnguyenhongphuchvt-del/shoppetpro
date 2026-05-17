<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Mail\ResetCodeMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không đúng.'
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Log::info('AuthController@logout called', ['user_id' => Auth::id(), 'ip' => $request->ip()]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        return redirect('/');
    }

    public function showAccountAddress()
    {
        return view('account.address');
    }

    public function updateAccountAddress(Request $request)
    {
        $request->validate([
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:30',
        ]);

        $user = Auth::user();
        $user->update($request->only('phone', 'address', 'city', 'postal_code'));

        return back()->with('status', 'Thông tin địa chỉ đã được cập nhật.');
    }

    public function showChangePasswordForm()
    {
        return view('account.change-password');
    }

    public function updateLoggedInPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('status', 'Mật khẩu đã được cập nhật thành công.');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email này không tồn tại trong hệ thống.']);
        }

        // Delete old codes for this email
        DB::table('password_reset_codes')->where('email', $email)->delete();

        // Generate 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = Carbon::now()->addMinutes(5);

        // Save code to database
        DB::table('password_reset_codes')->insert([
            'email' => $email,
            'code' => $code,
            'attempts' => 0,
            'created_at' => Carbon::now(),
            'expires_at' => $expiresAt,
        ]);

        // Send email
        try {
            Mail::send(new ResetCodeMail($email, $code));
        } catch (\Exception $e) {
            Log::error('Failed to send reset code email', ['email' => $email, 'error' => $e->getMessage()]);
            return back()->withErrors(['email' => 'Gửi email thất bại. Vui lòng thử lại.']);
        }

        return back()->with([
            'status' => 'Mã xác thực đã được gửi tới email của bạn. Mã sẽ hết hạn trong 5 phút.',
            'email' => $email,
            'code_sent' => true,
        ]);
    }

    public function verifyAndResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $email = $request->email;
        $code = $request->code;

        // Find reset code record
        $resetCode = DB::table('password_reset_codes')
            ->where('email', $email)
            ->where('code', $code)
            ->first();

        if (!$resetCode) {
            // Check if code exists to increment attempts
            $existingCode = DB::table('password_reset_codes')
                ->where('email', $email)
                ->first();

            if ($existingCode) {
                $attempts = $existingCode->attempts + 1;
                
                if ($attempts >= 3) {
                    DB::table('password_reset_codes')->where('email', $email)->delete();
                    return back()->withErrors(['code' => 'Bạn đã nhập sai mã 3 lần. Vui lòng yêu cầu mã mới.']);
                }

                DB::table('password_reset_codes')
                    ->where('email', $email)
                    ->update(['attempts' => $attempts]);

                return back()->withErrors([
                    'code' => "Mã xác thực không đúng. Bạn còn " . (3 - $attempts) . " lần thử."
                ])->withInput($request->except('code', 'password', 'password_confirmation'));
            }

            return back()->withErrors(['code' => 'Mã xác thực không tồn tại. Vui lòng yêu cầu mã mới.'])->withInput($request->except('code', 'password', 'password_confirmation'));
        }

        // Check if code expired
        if (Carbon::parse($resetCode->expires_at)->isPast()) {
            DB::table('password_reset_codes')->where('email', $email)->delete();
            return back()->withErrors(['code' => 'Mã xác thực đã hết hạn. Vui lòng yêu cầu mã mới.'])->withInput($request->except('code', 'password', 'password_confirmation'));
        }

        // Update user password
        $user = User::where('email', $email)->first();
        if ($user) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);

            // Delete used code
            DB::table('password_reset_codes')->where('email', $email)->delete();

            return redirect()->route('login')->with('status', 'Mật khẩu đã được đặt lại thành công. Vui lòng đăng nhập.');
        }

        return back()->withErrors(['email' => 'Tài khoản không tồn tại.']);
    }

    // Legacy methods for backward compatibility (optional)
    public function showResetPasswordForm(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}

