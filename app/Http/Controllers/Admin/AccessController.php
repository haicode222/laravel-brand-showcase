<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCmsUserRequest;
use App\Http\Requests\Admin\UpdateRolePermissionsRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AccessControlService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccessController extends Controller
{
    public function __construct(
        private readonly AccessControlService $accessControlService,
    ) {}

    /**
     * Display CMS users, role-permission matrix, and RBAC audit logs.
     */
    public function index(): View
    {
        return view('admin.access.index', $this->accessControlService->getOverview());
    }

    /**
     * Create a new CMS user account with an assigned RBAC role.
     */
    public function storeUser(StoreCmsUserRequest $request): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        $this->accessControlService->createUser(
            $actor,
            $request->validated(),
            $request->ip(),
        );

        return redirect()
            ->route('admin.access.index')
            ->with('success', 'Đã tạo tài khoản CMS mới và phân quyền thành công.');
    }

    /**
     * Update an existing CMS user's role.
     */
    public function updateUserRole(UpdateUserRoleRequest $request, User $targetUser): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $newRole = UserRole::from((string) $request->validated('role'));

        try {
            $this->accessControlService->updateUserRole($actor, $targetUser, $newRole, $request->ip());
        } catch (DomainException $exception) {
            return redirect()
                ->route('admin.access.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('admin.access.index')
            ->with('success', "Đã cập nhật vai trò của {$targetUser->email} thành {$newRole->label()}.");
    }

    /**
     * Update permission assignments for an RBAC role dynamically.
     */
    public function updateRolePermissions(UpdateRolePermissionsRequest $request, Role $role): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        /** @var array<int, string> $permissions */
        $permissions = $request->validated('permissions') ?? [];

        $this->accessControlService->updateRolePermissions($actor, $role, $permissions, $request->ip());

        return redirect()
            ->route('admin.access.index')
            ->with('success', "Đã cập nhật danh sách quyền cho vai trò {$role->label}.");
    }
}
