<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request, ?string $portal = null): View
    {
        $activePortal = $portal ?? $request->query('portal', 'customer');
        if (!in_array($activePortal, ['admin', 'operator', 'customer'], true)) {
            $activePortal = 'customer';
        }

        return view('auth.login', compact('activePortal'));
    }

    public function login(Request $request, ?string $portal = null): RedirectResponse
    {
        $activePortal = $portal ?? $request->input('portal');
        $portalKey = in_array($activePortal, ['admin', 'operator', 'customer'], true) ? $activePortal : 'customer';

        if (!$request->filled('email') && $request->filled("email_{$portalKey}")) {
            $request->merge(['email' => $request->input("email_{$portalKey}")]);
        }
        if (!$request->filled('password') && $request->filled("password_{$portalKey}")) {
            $request->merge(['password' => $request->input("password_{$portalKey}")]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            // Validate role matches specific portal access if accessed via dedicated portal
            if ($activePortal && in_array($activePortal, ['admin', 'operator', 'customer'], true)) {
                if ($activePortal === 'admin' && !$user->isAdmin()) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Akses ditolak: Akun ini terdaftar sebagai role ' . ucfirst($user->role) . '. Silakan masuk melalui Portal ' . ucfirst($user->role) . '.',
                    ])->onlyInput('email', "email_{$portalKey}");
                }

                if ($activePortal === 'operator' && !$user->isOperator()) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Akses ditolak: Akun ini terdaftar sebagai role ' . ucfirst($user->role) . '. Silakan masuk melalui Portal ' . ucfirst($user->role) . '.',
                    ])->onlyInput('email', "email_{$portalKey}");
                }

                if ($activePortal === 'customer' && !$user->isCustomer()) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'Akses ditolak: Akun staf (' . ucfirst($user->role) . ') silakan masuk melalui Portal ' . ucfirst($user->role) . '.',
                    ])->onlyInput('email', "email_{$portalKey}");
                }
            }

            $request->session()->regenerate();

            $roleLabel = match ($user->role) {
                'admin' => 'Administrator Sistem',
                'operator' => 'Operator Logistik',
                default => 'Pelanggan',
            };

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang kembali, ' . $user->name . ' (' . $roleLabel . ')!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi yang Anda masukkan tidak sesuai dengan catatan kami.',
        ])->onlyInput('email', "email_{$portalKey}");
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'email' => ['required', 'string', 'email', 'max:191', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'company' => ['nullable', 'string', 'max:191'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'company' => $validated['company'] ?? null,
            'phone' => $validated['phone'] ?? null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Your account has been created successfully!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'You have been logged out.');
    }
}
