<?php

namespace App\Http\Controllers;

use App\Models\ScholarApplication;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister(Request $request)
    {
        return view('auth.register', [
            'prefillName' => (string) $request->query('name', ''),
            'prefillEmail' => (string) $request->query('email', ''),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password belum cocok.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();

        if (! $user->isActive()) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Akun ini sedang dinonaktifkan. Hubungi super admin.'])
                ->onlyInput('email');
        }

        ScholarApplication::claimForUser($user);

        return $this->redirectAfterAuth($user);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        ScholarApplication::claimForUser($user);

        return redirect()->route('dashboard');
    }

    public function redirectToGoogle(): RedirectResponse
    {
        return $this->googleDriver()->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = $this->googleDriver()->user();
        } catch (\Throwable $exception) {
            Log::error('Google login callback failed.', [
                'message' => $exception->getMessage(),
                'exception' => get_class($exception),
                'code' => $exception->getCode(),
            ]);

            return redirect()
                ->route('login')
                ->withErrors(['email' => app()->isLocal()
                    ? 'Login Google gagal diproses: '.$exception->getMessage()
                    : 'Login Google gagal diproses. Coba ulang lagi.']);
        }

        if (! filled($googleUser->getEmail())) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akun Google kamu belum punya email yang valid.']);
        }

        $user = User::query()
            ->where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            $user->fill([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: $user->name,
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);

            if (! $user->email_verified_at) {
                $user->email_verified_at = now();
            }

            $user->save();
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'Google User',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
                'password' => str()->random(40),
                'role' => 'customer',
                'is_active' => true,
            ]);
        }

        if (! $user->isActive()) {
            return redirect()
                ->route('login')
                ->withErrors(['email' => 'Akun ini sedang dinonaktifkan. Hubungi super admin.']);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        ScholarApplication::claimForUser($user);

        return $this->redirectAfterAuth($user);
    }

    private function googleDriver()
    {
        $driver = Socialite::driver('google')->stateless();
        $caBundlePath = '/etc/ssl/cert.pem';

        if (is_file($caBundlePath) && method_exists($driver, 'setHttpClient')) {
            $driver->setHttpClient(new Client([
                'verify' => $caBundlePath,
            ]));
        }

        return $driver;
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectAfterAuth(User $user): RedirectResponse
    {
        if ($user->isSuperAdmin()) {
            return redirect()->intended(route('super-admin.dashboard'));
        }

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('dashboard'));
    }
}
