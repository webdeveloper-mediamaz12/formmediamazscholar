<?php

namespace App\Http\Controllers;

use App\Models\Session;
use App\Models\ScholarApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isSuperAdmin()) {
            return redirect()->route('super-admin.dashboard');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $applications = $user->scholarApplications()
            ->latest()
            ->get();

        return view('dashboard.customer', compact('user', 'applications'));
    }

    public function admin()
    {
        $applications = ScholarApplication::query()
            ->with('user')
            ->latest()
            ->get();

        $statusOptions = [
            'pending' => 'Pending',
            'contacted' => 'Sudah dihubungi',
            'in_review' => 'Sedang direview',
            'need_follow_up' => 'Butuh follow up',
            'approved' => 'Approved',
        ];

        return view('dashboard.admin', compact('applications', 'statusOptions'));
    }

    public function superAdmin()
    {
        $users = User::query()
            ->latest()
            ->get();

        $applications = ScholarApplication::query()->count();

        $roleCounts = [
            'super_admin' => $users->where('role', 'super_admin')->count(),
            'admin' => $users->where('role', 'admin')->count(),
            'customer' => $users->where('role', 'customer')->count(),
        ];

        return view('dashboard.super-admin', [
            'users' => $users,
            'applicationsCount' => $applications,
            'roleCounts' => $roleCounts,
        ]);
    }

    public function superAdminLogins(Request $request)
    {
        $role = (string) $request->query('role', '');
        $search = trim((string) $request->query('search', ''));

        $sessionQuery = Session::query()
            ->with('user')
            ->whereNotNull('user_id')
            ->whereHas('user', function ($query) use ($role, $search) {
                if ($role !== '') {
                    $query->where('role', $role);
                }

                if ($search !== '') {
                    $query->where(function ($nested) use ($search) {
                        $nested->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
                }
            });

        $sessions = $sessionQuery
            ->orderByDesc('last_activity')
            ->limit(50)
            ->get()
            ->map(function (Session $session) {
                $session->last_seen = Carbon::createFromTimestamp($session->last_activity);

                return $session;
            });

        $lastLogins = $sessionQuery
            ->get()
            ->groupBy('user_id')
            ->map(function ($items) {
                return $items->sortByDesc('last_activity')->first();
            })
            ->sortByDesc('last_activity')
            ->take(12)
            ->map(function (Session $session) {
                $session->last_seen = Carbon::createFromTimestamp($session->last_activity);

                return $session;
            });

        return view('dashboard.super-admin-logins', [
            'sessions' => $sessions,
            'lastLogins' => $lastLogins,
            'roleFilter' => $role,
            'search' => $search,
        ]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();

        $validated = $request->validate([
            'role' => ['required', 'in:customer,admin,super_admin'],
            'is_active' => ['required', 'in:0,1'],
        ]);

        if ($user->id === $actor->id && $validated['is_active'] === '0') {
            return back()->withErrors([
                'role' => 'Super admin tidak bisa menonaktifkan akun sendiri.',
            ]);
        }

        if ($user->id === $actor->id && $validated['role'] !== 'super_admin') {
            return back()->withErrors([
                'role' => 'Super admin tidak bisa menurunkan role akun sendiri.',
            ]);
        }

        $user->update([
            'role' => $validated['role'],
            'is_active' => $validated['is_active'] === '1',
        ]);

        return back()->with('status', "Akun {$user->email} berhasil diupdate.");
    }

    public function updateApplication(Request $request, ScholarApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'max:50'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $application->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        return back()->with('status', "Submission #{$application->id} berhasil diupdate.");
    }
}
