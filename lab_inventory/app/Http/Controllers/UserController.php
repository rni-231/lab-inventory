<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::role(['mahasiswa', 'dosen'])
            ->with('roles')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $role = $data['role'];
        unset($data['role']);

        $user = User::create($data);
        $user->assignRole($role);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil dibuat.');
    }

    public function show(User $user): View
    {
        $this->ensureManagedUser($user);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user): View
    {
        $this->ensureManagedUser($user);

        return view('admin.users.edit', compact('user'));
    }

    public function update(
        UpdateUserRequest $request,
        User $user
    ): RedirectResponse {
        $this->ensureManagedUser($user);

        $data = $request->validated();

        $role = $data['role'];
        unset($data['role']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        $user->syncRoles([$role]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensureManagedUser($user);

        if ($user->id === auth()->id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menghapus akun sendiri.'
            );
        }

        $hasLoanRecords = Loan::where('user_id', $user->id)
            ->orWhere('approver_id', $user->id)
            ->exists();

        if ($hasLoanRecords) {
            return back()->with(
                'error',
                'Akun tidak dapat dihapus karena memiliki riwayat peminjaman.'
            );
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }

    private function ensureManagedUser(User $user): void
    {
        abort_unless(
            $user->hasAnyRole(['mahasiswa', 'dosen']),
            404
        );
    }
}
