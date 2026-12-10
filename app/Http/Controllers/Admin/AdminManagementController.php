<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAdminRequest;
use App\Http\Requests\UpdateAdminRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    /**
     * Display a listing of operational admin accounts (Owner-only).
     */
    public function index(Request $request): View
    {
        $totalAdmins = User::where('role', 'admin')->count();
        $activeAdmins = User::where('role', 'admin')->where('status', 'active')->count();
        $inactiveAdmins = User::where('role', 'admin')->where('status', '!=', 'active')->count();

        $query = User::query()->where('role', 'admin');

        if ($request->filled('search')) {
            $search = mb_strtolower(trim($request->string('search')->toString()));
            $query->where(function ($q) use ($search): void {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->filled('status') && in_array($request->string('status')->toString(), ['active', 'inactive'], true)) {
            $query->where('status', $request->string('status')->toString());
        }

        $admins = $query->latest()->paginate(10)->withQueryString();

        return view('admin.admin-management.index', compact(
            'admins',
            'totalAdmins',
            'activeAdmins',
            'inactiveAdmins',
        ));
    }

    /**
     * Store a newly created admin account.
     */
    public function store(StoreAdminRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $admin = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $admin->forceFill(['email_verified_at' => now()])->save();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    /**
     * Update the specified admin account.
     */
    public function update(UpdateAdminRequest $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        $validated = $request->validated();

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $admin->update($payload);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'Data akun admin berhasil diperbarui.');
    }

    /**
     * Toggle active/inactive status of an admin account.
     */
    public function toggleStatus(User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        $newStatus = $admin->status === 'active' ? 'inactive' : 'active';
        $admin->update(['status' => $newStatus]);

        $label = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.admins.index')
            ->with('success', "Akun admin {$admin->name} berhasil {$label}.");
    }

    /**
     * Remove the specified admin account.
     */
    public function destroy(Request $request, User $admin): RedirectResponse
    {
        if (! $admin->isAdmin()) {
            abort(404);
        }

        if ($request->user()?->id === $admin->id) {
            return redirect()
                ->route('admin.admins.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $adminName = $admin->name;
        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', "Akun admin {$adminName} berhasil dihapus.");
    }
}
