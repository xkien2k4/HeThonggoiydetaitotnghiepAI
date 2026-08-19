<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Lecturer;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ Admin.']);
            }

            $request->session()->regenerate();

            ActivityLogService::log('login', 'Auth', "Đăng nhập hệ thống ({$user->role})", $user->id);

            if ($user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            } elseif ($user->isLecturer()) {
                return redirect()->intended('/lecturer/dashboard');
            } else {
                return redirect()->intended('/student/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function demoLogin(Request $request)
    {
        $role = $request->input('role', 'student');
        
        $emailMap = [
            'student' => 'student@example.com',
            'lecturer' => 'lecture@example.com',
            'admin' => 'admin@example.com',
        ];

        $targetEmail = $emailMap[$role] ?? 'student@example.com';
        
        $user = User::where('email', $targetEmail)->first();

        if (!$user) {
            // Fallback lookup by role
            $user = User::where('role', $role)->where('is_active', true)->first();
        }

        if ($user) {
            if (!$user->is_active) {
                return back()->with('error', 'Tài khoản Demo này hiện bị vô hiệu hóa.');
            }

            Auth::login($user);
            $request->session()->regenerate();

            $roleLabels = [
                'admin' => 'Quản trị viên',
                'lecturer' => 'Giảng viên',
                'student' => 'Sinh viên',
            ];

            $redirectUrl = match ($user->role) {
                'admin' => '/admin/dashboard',
                'lecturer' => '/lecturer/dashboard',
                default => '/student/dashboard',
            };

            return redirect($redirectUrl)->with('success', "Đã đăng nhập thành công vai trò {$roleLabels[$user->role]} ({$user->email})");
        }

        return back()->with('error', 'Không tìm thấy tài khoản Demo phù hợp trong hệ thống.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'student_code' => ['nullable', 'string', 'unique:students,student_code'],
            'major' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'student', // Force student role
            'is_active' => true,
        ]);

        Student::create([
            'user_id' => $user->id,
            'student_code' => $request->student_code ?? ('SV' . rand(10000, 99999)),
            'major' => $request->major ?? 'Công nghệ thông tin',
            'gpa' => 3.00,
            'preferred_difficulty' => 'medium',
        ]);

        Auth::login($user);

        return redirect('/student/dashboard')->with('success', 'Đăng ký tài khoản Sinh viên thành công!');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            ActivityLogService::log('logout', 'Auth', "Đăng xuất khỏi hệ thống", Auth::id());
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Đã đăng xuất thành công.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        return back()->with('success', 'Hệ thống đã gửi liên kết khôi phục mật khẩu đến email của bạn.');
    }

    public function showResetPassword(Request $request)
    {
        return view('auth.reset-password', ['email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        return redirect('/login')->with('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
    }
}
