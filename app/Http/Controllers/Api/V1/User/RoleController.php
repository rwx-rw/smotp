<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Role\DeleteRoleRequest;
use App\Http\Requests\Api\V1\User\Role\IndexRoleRequest;
use App\Http\Requests\Api\V1\User\Role\ListRoleRequest;
use App\Http\Requests\Api\V1\User\Role\ShowRoleRequest;
use App\Http\Requests\Api\V1\User\Role\StoreRoleRequest;
use App\Http\Requests\Api\V1\User\Role\UpdateRolePermissionsRequest;
use App\Http\Requests\Api\V1\User\Role\UpdateRoleRequest;
use App\Http\Resources\Api\V1\User\Role\RoleApiResource;
use App\Http\Resources\Api\V1\User\Role\RoleApiResourceCollection;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\User\RoleService;

class RoleController extends Controller
{
    private RoleService $roleService;

    public function __construct()
    {
        $this->roleService = app(RoleService::class);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexRoleRequest $request)
    {
        $roles = $this->roleService->searchInRoles($request->query('query', ''));

        return ApiResponse::withData(new RoleApiResourceCollection($roles))->withExtra([
            'pagiante' => [
                'total' => $roles->total(),
                'per_page' => $roles->perPage(),
                'last_page' => $roles->lastPage(),
            ],
        ])->send();
    }

    /**
     * Display a listing of the resource.
     */
    public function list(ListRoleRequest $request)
    {
        $roles = $this->roleService->getAllRoles();

        return ApiResponse::withData(new RoleApiResourceCollection($roles))->send();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRoleRequest $request)
    {
        $role = $this->roleService->addRole($request->validated());

        return ApiResponse::withData(['role' => new RoleApiResource($role)])->send();
    }

    /**
     * Display the specified resource.
     */
    public function show(ShowRoleRequest $request, string $role)
    {
        $role = $this->roleService->getRoleWithPermissions($role);

        return ApiResponse::withData(['role' => new RoleApiResource($role)])->send();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRoleRequest $request, string $role)
    {
        $result = $this->roleService->updateRoleById($request->validated(), $role);

        $result && $role = $this->roleService->getRole($role);

        return ApiResponse::withData(['role' => new RoleApiResource($role)])->send();
    }

    /**
     * Update the specified resource in storage.
     */
    public function updatePermissions(UpdateRolePermissionsRequest $request, string $id)
    {
        $result = $this->roleService->updateRolePermissionsById($request->validated('permissions'), $id);

        $result && $role = $this->roleService->getRoleWithPermissions($id);

        return ApiResponse::withData(['role' => new RoleApiResource($role)])->send();
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteRoleRequest $request,string $role)
    {
        $result = $this->roleService->deleteRoleById($role);

        return ApiResponse::withData(['role' => null])->send();

    }
}
