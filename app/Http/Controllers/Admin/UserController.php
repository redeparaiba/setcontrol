<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\ChangeUserRoleRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $users = User::with('role')
            ->when($request->search, fn($q, $search) => 
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
            )
            ->when($request->role, fn($q, $role) => $q->byRole($role))
            ->when($request->filled('active'), fn($q) => 
                $request->active ? $q->active() : $q->where('active', false)
            )
            ->orderBy($request->sort ?? 'name', $request->direction ?? 'asc')
            ->paginate($request->per_page ?? 15)
            ->withQueryString();

        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $this->authorize('create', User::class);

        $roles = Role::when(!auth()->user()->isRoot(), fn($q) => 
            $q->where('slug', '!=', 'root')
        )->get();

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $user = $this->userService->create($request->validated());

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Usuário cadastrado com sucesso.');
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);

        $user->load([
            'role',
            'reservations' => fn($q) => $q->with('reservable')->latest()->limit(10),
            'issueReports' => fn($q) => $q->with('reportable')->latest()->limit(10),
        ]);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        $roles = Role::when(!auth()->user()->isRoot(), fn($q) => 
            $q->where('slug', '!=', 'root')
        )->get();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        if (isset($data['role_id']) && !auth()->user()->can('changeRole', $user)) {
            unset($data['role_id']);
        }

        $this->userService->update($user, $data);

        return redirect()
            ->route('admin.users.show', $user)
            ->with('success', 'Usuário atualizado com sucesso.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $this->userService->delete($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuário excluído com sucesso.');
    }

    public function activate(User $user)
    {
        $this->authorize('activate', $user);
        $this->userService->activate($user);

        return back()->with('success', 'Usuário ativado com sucesso.');
    }

    public function deactivate(User $user)
    {
        $this->authorize('deactivate', $user);
        $this->userService->deactivate($user);

        return back()->with('success', 'Usuário desativado com sucesso.');
    }

    public function changeRole(ChangeUserRoleRequest $request, User $user)
    {
        $this->userService->changeRole($user, $request->validated('role_id'));

        return back()->with('success', 'Nível de acesso alterado com sucesso.');
    }

    public function unlock(User $user)
    {
        $this->authorize('update', $user);
        $this->userService->unlock($user);

        return back()->with('success', 'Usuário desbloqueado com sucesso.');
    }
}
