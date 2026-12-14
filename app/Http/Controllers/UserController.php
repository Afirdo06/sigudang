<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(array_keys(config('gudang.roles')))],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $users = User::query()
            ->when($request->input('q'), function ($query, $term) {
                $query->where(fn ($q) => $q
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%"));
            })
            ->when($request->input('role'), fn ($q, $role) => $q->where('role', $role))
            ->when($request->input('status'), fn ($q, $status) => $q->where('is_active', $status === 'aktif'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('users.index', [
            'users' => $users,
            'trashedCount' => User::onlyTrashed()->count(),
        ]);
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(config('gudang.roles')))],
            'department' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        if ($user->is($request->user()) && $data['role'] !== $user->role) {
            throw ValidationException::withMessages(['role' => 'Anda tidak bisa mengubah role akun sendiri.']);
        }

        $user->update($data);
        ActivityLog::record('ubah-pengguna', "Mengubah data pengguna {$user->email}");

        return redirect()->route('users.index')->with('status', 'Data pengguna diperbarui.');
    }

    public function toggle(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages(['user' => 'Anda tidak bisa menonaktifkan akun sendiri.']);
        }

        $user->update(['is_active' => ! $user->is_active]);
        $action = $user->is_active ? 'Mengaktifkan' : 'Menonaktifkan';
        ActivityLog::record('status-pengguna', "{$action} akun {$user->email}");

        return back()->with('status', 'Status akun berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update(['password' => $data['password']]);
        ActivityLog::record('reset-password', "Mereset password pengguna {$user->email}");

        return back()->with('status', 'Password pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->is($request->user())) {
            throw ValidationException::withMessages(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        $user->delete();
        ActivityLog::record('hapus-pengguna', "Menghapus pengguna {$user->email}");

        return redirect()->route('users.index')->with('status', 'Pengguna dipindahkan ke daftar terhapus.');
    }

    public function trashed()
    {
        $users = User::onlyTrashed()->orderByDesc('deleted_at')->paginate(20);

        return view('users.trashed', compact('users'));
    }

    public function restore(int $id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        ActivityLog::record('pulihkan-pengguna', "Memulihkan pengguna {$user->email}");

        return back()->with('status', 'Pengguna berhasil dipulihkan.');
    }
}
