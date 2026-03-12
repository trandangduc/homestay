<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Tìm user theo email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withInput($request->only('email'))
                        ->withErrors(['email' => 'Không tìm thấy tài khoản với email này.']);
        }

        // Tạo token reset password
        $token = Str::random(64);
        
        // Lưu token vào database (bảng password_reset_tokens)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // Tạo URL reset password
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ], false));

        // Gửi email trực tiếp
        try {
            $user->notify(new \App\Notifications\ResetPasswordNotification($resetUrl));
            
            Log::info('Password reset email sent successfully', [
                'email' => $user->email,
                'reset_url' => $resetUrl,
                'mail_driver' => config('mail.default')
            ]);

            // Kiểm tra xem mail driver có phải 'log' không
            if (config('mail.default') === 'log') {
                return back()->with('status', 'Link đặt lại mật khẩu đã được tạo. Vui lòng kiểm tra file log tại storage/logs/laravel.log để lấy link (hoặc cấu hình SMTP trong .env để gửi email thật).');
            }

            return back()->with('status', 'Chúng tôi đã gửi link đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư đến (và cả thư mục spam).');
        } catch (\Exception $e) {
            Log::error('Failed to send password reset email', [
                'email' => $user->email,
                'error' => $e->getMessage(),
                'mail_driver' => config('mail.default'),
                'mail_host' => config('mail.mailers.smtp.host'),
                'mail_port' => config('mail.mailers.smtp.port'),
            ]);

            // Nếu lỗi do SMTP không kết nối được, hướng dẫn cấu hình
            if (str_contains($e->getMessage(), 'Connection could not be established')) {
                return back()->withInput($request->only('email'))
                            ->withErrors(['email' => 'Không thể kết nối đến SMTP server. Vui lòng kiểm tra cấu hình mail trong file .env. Xem hướng dẫn tại: CAU_HINH_MAIL_GUI_THAT.md']);
            }

            return back()->withInput($request->only('email'))
                        ->withErrors(['email' => 'Không thể gửi email. Vui lòng thử lại sau hoặc liên hệ quản trị viên.']);
        }
    }
}
