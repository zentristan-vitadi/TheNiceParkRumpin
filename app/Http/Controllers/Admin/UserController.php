<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::whereIn('role', [UserRole::Admin, UserRole::Staff])
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $user = new User([
            'is_active' => true,
            'role' => UserRole::Staff,
        ]);

        return view('admin.users.create', compact('user'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $data['role'] = UserRole::Staff; // Admin cannot create admin via UI

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun staf baru berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();

        // Security rule: Admin cannot deactivate their own account
        if ($user->id === auth()->id() && ! ($data['is_active'] ?? true)) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data akun staf berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        // Security rule: Cannot delete yourself
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Security rule: Cannot delete the last admin
        if ($user->isAdmin() && User::where('role', UserRole::Admin)->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus admin terakhir pada sistem.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
