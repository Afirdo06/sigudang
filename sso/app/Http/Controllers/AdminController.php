<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show the user management page for super admins.
     */
    public function users()
    {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'Unauthorized access.');
        }

        $users = User::with('applications')->where('id', '!=', auth()->id())->get();
        $applications = Application::all();
        
        return view('admin', compact('users', 'applications'));
    }

    /**
     * Add a new application to the registry.
     */
    public function storeApplication(Request $request)
    {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
            'image_icon' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'callback_url' => 'required|url',
            'is_public' => 'nullable|boolean',
        ]);

        $imagePath = null;
        if ($request->hasFile('image_icon')) {
            $imagePath = $request->file('image_icon')->store('app_icons', 'public');
        }

        $application = Application::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon ?: '💻',
            'image_icon' => $imagePath,
            'callback_url' => $request->callback_url,
            'is_public' => $request->boolean('is_public'),
        ]);

        if ($application->is_public) {
            $application->users()->sync(User::pluck('id'));
        }

        return back()->with('success', 'Aplikasi baru berhasil ditambahkan!');
    }

    /**
     * Toggle the access permission for a user.
     */
    public function toggleAccess(Request $request)
    {
        if (!auth()->user()->is_super_admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'application_id' => 'required|exists:applications,id',
            'access' => 'required|boolean'
        ]);

        $user = User::findOrFail($request->user_id);

        if ($request->access) {
            $user->applications()->syncWithoutDetaching([$request->application_id]);
        } else {
            $user->applications()->detach($request->application_id);
        }

        return response()->json([
            'success' => true,
            'message' => 'Access updated successfully.'
        ]);
    }

    /**
     * Update a user's details.
     */
    public function updateUser(Request $request, $id)
    {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'department' => 'nullable|string|max:255',
            'role' => 'required|string|max:50',
            'password' => 'nullable|string|min:8',
            'is_super_admin' => 'nullable|boolean',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->department = $request->department;
        $user->role = $request->role;
        $user->is_super_admin = $request->boolean('is_super_admin');

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Data pengguna ' . $user->name . ' berhasil diperbarui!');
    }

    /**
     * Delete a user.
     */
    public function destroyUser($id)
    {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'Unauthorized access.');
        }

        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('success', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $user->applications()->detach();
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus!');
    }

    /**
     * Update an application.
     */
    public function updateApplication(Request $request, $id)
    {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'Unauthorized access.');
        }

        $application = Application::findOrFail($id);
        $wasPublic = (bool) $application->is_public;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:50',
            'image_icon' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'callback_url' => 'required|url',
            'is_public' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image_icon')) {
            // Delete old image if exists
            if ($application->image_icon && \Illuminate\Support\Facades\Storage::disk('public')->exists($application->image_icon)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($application->image_icon);
            }
            $application->image_icon = $request->file('image_icon')->store('app_icons', 'public');
        }

        $isNowPublic = $request->boolean('is_public');

        $application->name = $request->name;
        $application->description = $request->description;
        $application->icon = $request->icon ?: '💻';
        $application->callback_url = $request->callback_url;
        $application->is_public = $isNowPublic;
        
        $application->save();

        if ($isNowPublic) {
            // Jika dijadikan Public: berikan akses ke seluruh pengguna
            $application->users()->sync(User::pluck('id'));
        } elseif ($wasPublic && !$isNowPublic) {
            // Jika diubah dari Public menjadi Private: cabut akses dari pengguna biasa
            $superAdminIds = User::where('is_super_admin', true)->pluck('id');
            $application->users()->sync($superAdminIds);
        }

        return back()->with('success', 'Aplikasi berhasil diperbarui!');
    }

    /**
     * Delete an application.
     */
    public function destroyApplication($id)
    {
        if (!auth()->user()->is_super_admin) {
            abort(403, 'Unauthorized access.');
        }

        $application = Application::findOrFail($id);

        if ($application->image_icon && \Illuminate\Support\Facades\Storage::disk('public')->exists($application->image_icon)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($application->image_icon);
        }

        $application->delete();

        return back()->with('success', 'Aplikasi berhasil dihapus!');
    }
}
