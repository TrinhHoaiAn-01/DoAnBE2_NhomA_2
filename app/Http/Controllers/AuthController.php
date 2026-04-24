<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->except('password'))
                ->withErrors(['email' => 'Thông tin đăng nhập không hợp lệ.']);
        }

        $request->session()->regenerate();

        if (Auth::user()?->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Tài khoản tạm thời không được phép đăng nhập.']);
        }

        ActivityLogger::log($request->user(), 'login', 'user', $request->user()?->id, 'Đăng nhập vào hệ thống');

        $destination = $request->user()?->hasRole('admin')
            ? route('admin.orders.index')
            : route('home');

        return redirect()->intended($destination)->with('status', 'Đăng nhập thành công.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        $user = User::query()->create([
            'name' => $data['name'],
            'role_id' => Role::query()->where('code', 'customer')->value('id'),
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'status' => 'active',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLogger::log($user, 'register', 'user', $user->id, 'Tạo tài khoản mới');

        return to_route('home')->with('status', 'Đăng ký tài khoản thành công.');
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLogger::log($request->user(), 'logout', 'user', $request->user()?->id, 'Đăng xuất khỏi hệ thống');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('status', 'Đã đăng xuất.');
    }
}
