<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('profile')
            ->when($request->string('search')->toString(), function ($query, $search) {
                $query->where(function ($builder) use ($search) {
                    $builder->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'in:admin,user'],
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return redirect()->route('admin.users.index')
                ->withErrors(['role' => 'Anda tidak dapat menurunkan hak akses akun administrator yang sedang aktif digunakan.']);
        }

        $user->forceFill([
            'role' => $validated['role'],
            'user_type' => 'alumni',
        ])->save();

        return redirect()->route('admin.users.index')->with('status', 'Hak akses pengguna berhasil diperbarui.');
    }
}
