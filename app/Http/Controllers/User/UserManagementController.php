<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Display the user management console.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', 'all');
        $role = (string) $request->query('role', 'all');

        $users = User::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function (Builder $nested) use ($pattern): void {
                    $nested->where('name', 'like', $pattern)
                        ->orWhere('email', 'like', $pattern);
                });
            })
            ->when($status === 'active', fn (Builder $query): Builder => $query->where('active', 1))
            ->when($status === 'inactive', function (Builder $query): void {
                $query->where(function (Builder $nested): void {
                    $nested->where('active', 0)->orWhereNull('active');
                });
            })
            ->when($role === 'admin', fn (Builder $query): Builder => $query->where('role', User::ADMIN))
            ->when($role === 'user', function (Builder $query): void {
                $query->where(function (Builder $nested): void {
                    $nested->where('role', '!=', User::ADMIN)->orWhereNull('role');
                });
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $summaryRow = User::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN active = 1 THEN 1 ELSE 0 END) as active_count')
            ->selectRaw('SUM(CASE WHEN active = 0 OR active IS NULL THEN 1 ELSE 0 END) as inactive_count')
            ->selectRaw('SUM(CASE WHEN role = ? THEN 1 ELSE 0 END) as admin_count', [User::ADMIN])
            ->first();

        return view('user.manage', [
            'users' => $users,
            'filters' => [
                'search' => $search,
                'status' => in_array($status, ['all', 'active', 'inactive'], true) ? $status : 'all',
                'role' => in_array($role, ['all', 'admin', 'user'], true) ? $role : 'all',
            ],
            'summary' => [
                'total' => (int) ($summaryRow->total ?? 0),
                'active' => (int) ($summaryRow->active_count ?? 0),
                'inactive' => (int) ($summaryRow->inactive_count ?? 0),
                'admins' => (int) ($summaryRow->admin_count ?? 0),
            ],
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'password']));
        $user->role = (int) $request->validated('role');
        $user->active = $request->boolean('active');
        $user->save();

        return redirect()
            ->route('user.manage')
            ->with('status', sprintf('User "%s" created successfully.', $user->name));
    }

    /**
     * Toggle the active status of a user.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot change the active status of your own account.');
        }

        $user->active = ! (bool) $user->active;
        $user->save();

        $message = $user->active
            ? sprintf('User "%s" has been activated.', $user->name)
            : sprintf('User "%s" has been deactivated.', $user->name);

        return back()->with('status', $message);
    }

    /**
     * Toggle the administrator role of a user.
     */
    public function toggleRole(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot change your own role.');
        }

        $user->role = $user->isAdmin() ? 0 : User::ADMIN;
        $user->save();

        $roleLabel = $user->isAdmin() ? 'Administrator' : 'Standard User';

        return back()->with('status', sprintf('User "%s" role updated to %s.', $user->name, $roleLabel));
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', sprintf('User "%s" has been deleted.', $name));
    }
}
