<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('operator.dashboard');
        }

        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password'],
            'is_active' => true,
        ], $remember)) {
            $this->log($request, null, 'auth.login_failed', [
                'username' => $credentials['username'],
            ]);

            return back()
                ->withErrors([
                    'username' => 'Username atau password salah, atau akun tidak aktif.',
                ])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        $this->log($request, $request->user()->id, 'auth.login');

        return redirect()
            ->route('operator.dashboard');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $userId = $request->user()?->id;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->log($request, $userId, 'auth.logout');

        return redirect()
            ->route('login')
            ->with('status', 'Anda berhasil keluar dari aplikasi.');
    }

    /** Kegagalan mencatat log tidak boleh menghalangi login/logout. */
    private function log(Request $request, ?int $userId, string $action, array $details = []): void
    {
        rescue(fn () => ActivityLog::create([
            'user_id' => $userId,
            'action' => $action,
            'subject_type' => $userId ? User::class : null,
            'subject_id' => $userId,
            'details' => $details ?: null,
            'ip_address' => $request->ip(),
        ]));
    }
}
