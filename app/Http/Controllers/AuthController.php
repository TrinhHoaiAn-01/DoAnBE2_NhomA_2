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
                ->withErrors(['email' => 'Thong tin dang nhap khong hop le.']);
        }

        $request->session()->regenerate();

        if (Auth::user()?->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors(['email' => 'Tai khoan tam thoi khong duoc phep dang nhap.']);
        }

        ActivityLogger::log($request->user(), 'login', 'user', $request->user()?->id, 'Dang nhap vao he thong');

        return redirect()->intended(route('home'))->with('status', 'Dang nhap thanh cong.');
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

        ActivityLogger::log($user, 'register', 'user', $user->id, 'Tao tai khoan moi');

        return to_route('home')->with('status', 'Dang ky tai khoan thanh cong.');
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLogger::log($request->user(), 'logout', 'user', $request->user()?->id, 'Dang xuat khoi he thong');

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('status', 'Da dang xuat.');
    }
}
