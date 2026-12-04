<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HasSearch;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use HasSearch;

    public function __construct()
    {
        $this->middleware('permission:users.view')->only(['index', 'show']);
        $this->middleware('permission:users.create')->only(['create', 'store']);
        $this->middleware('permission:users.edit')->only(['edit', 'update']);
        $this->middleware('permission:users.delete')->only(['destroy']);
    }

    public function index()
    {
        $query = User::with('roles');
        $this->applySearch($query, ['name', 'email']);

        $users = $query->latest()->paginate(10)->withQueryString();
        $roles = Role::orderBy('name')->get(['id', 'name']);

        return view('pages.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = Role::orderBy('name')->get(['id', 'name']);

        return view('pages.users.create', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        $data = $request->validated();
        $roles = $data['roles'];
        unset($data['roles']);

        $user = User::create($data);
        $user->syncRoles($roles);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function show(User $user)
    {
        $user->load(['roles', 'permissions']);

        return view('pages.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get(['id', 'name']);
        $selectedRoles = $user->roles->pluck('name')->all();

        return view('pages.users.edit', compact('user', 'roles', 'selectedRoles'));
    }

    public function update(UserRequest $request, User $user)
    {
        $data = $request->validated();
        $roles = $data['roles'];
        unset($data['roles']);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        $user->syncRoles($roles);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->is(auth()->user())) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $superAdmin = Role::findByName('Super Admin', 'web');

        if ($user->hasRole('Super Admin') && $superAdmin && $superAdmin->users()->count() <= 1) {
            return redirect()->route('users.index')
                ->with('error', 'Super Admin terakhir tidak dapat dihapus.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
