<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCmsUserRequest;
use App\Http\Requests\Admin\UpdateRolePermissionsRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Http\Resources\AdminUserResource;
use App\Models\Permission;
use App\Models\RbacAuditLog;
use App\Models\Role;
use App\Models\User;
use App\Services\AccessControlService;
use App\Support\ApiResponse;
use DomainException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AccessController extends Controller
{
    public function __construct(
        private readonly AccessControlService $accessControlService,
    ) {}

    /**
     * Return all CMS accounts with their RBAC roles and permission codes.
     */
    public function users(): JsonResponse
    {
        $overview = $this->accessControlService->getOverview();

        return ApiResponse::success(
            AdminUserResource::collection($overview['users'])->resolve(),
            'Truy xuất danh sách tài khoản CMS thành công.',
        );
    }

    /**
     * Create a new CMS account with assigned RBAC role.
     */
    public function storeUser(StoreCmsUserRequest $request): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        $user = $this->accessControlService->createUser(
            $actor,
            $request->validated(),
            $request->ip(),
        );

        return ApiResponse::success(
            (new AdminUserResource($user))->resolve(),
            'Đã tạo tài khoản CMS mới thành công.',
            Response::HTTP_CREATED,
        );
    }

    /**
     * Update a CMS user's assigned RBAC role.
     */
    public function updateUserRole(UpdateUserRoleRequest $request, User $targetUser): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $newRole = UserRole::from((string) $request->validated('role'));

        try {
            $updated = $this->accessControlService->updateUserRole($actor, $targetUser, $newRole, $request->ip());
        } catch (DomainException $exception) {
            return ApiResponse::error(
                $exception->getMessage(),
                Response::HTTP_UNPROCESSABLE_ENTITY,
            );
        }

        return ApiResponse::success(
            (new AdminUserResource($updated))->resolve(),
            'Cập nhật vai trò người dùng thành công.',
        );
    }

    /**
     * Return all RBAC roles alongside granted permissions and the full permission catalog.
     */
    public function roles(): JsonResponse
    {
        $overview = $this->accessControlService->getOverview();

        return ApiResponse::success([
            'roles' => $overview['roles']->map(fn (Role $role): array => [
                'id' => $role->id,
                'name' => $role->name,
                'label' => $role->label,
                'description' => $role->description,
                'users_count' => $role->users_count,
                'permissions' => $role->permissions->pluck('code')->values()->all(),
            ])->values()->all(),
            'available_permissions' => $overview['permissions']->map(fn (Permission $perm): array => [
                'id' => $perm->id,
                'code' => $perm->code,
                'name' => $perm->name,
                'description' => $perm->description,
            ])->values()->all(),
        ], 'Truy xuất cấu hình vai trò RBAC thành công.');
    }

    /**
     * Update permissions granted to a specific role.
     */
    public function updateRolePermissions(UpdateRolePermissionsRequest $request, Role $role): JsonResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        /** @var array<int, string> $permissions */
        $permissions = $request->validated('permissions') ?? [];

        $updated = $this->accessControlService->updateRolePermissions($actor, $role, $permissions, $request->ip());

        return ApiResponse::success([
            'id' => $updated->id,
            'name' => $updated->name,
            'label' => $updated->label,
            'permissions' => $updated->permissions->pluck('code')->values()->all(),
        ], 'Cập nhật quyền vai trò thành công.');
    }

    /**
     * Return recent RBAC audit logs.
     */
    public function auditLogs(): JsonResponse
    {
        $overview = $this->accessControlService->getOverview();

        return ApiResponse::success(
            $overview['auditLogs']->map(fn (RbacAuditLog $log): array => [
                'id' => $log->id,
                'action' => $log->action,
                'action_label' => $log->actionLabel(),
                'actor' => $log->actor ? ['id' => $log->actor->id, 'email' => $log->actor->email] : null,
                'target_user' => $log->targetUser ? ['id' => $log->targetUser->id, 'email' => $log->targetUser->email] : null,
                'role' => $log->role ? ['id' => $log->role->id, 'name' => $log->role->name, 'label' => $log->role->label] : null,
                'details' => $log->details,
                'ip_address' => $log->ip_address,
                'created_at' => $log->created_at?->toIso8601String(),
            ])->values()->all(),
            'Truy xuất nhật ký thay đổi phân quyền thành công.',
        );
    }
}
