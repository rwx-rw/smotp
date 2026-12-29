<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Permission\DeletePermissionRequest;
use App\Http\Requests\Api\V1\User\Permission\IndexPermissionRequest;
use App\Http\Requests\Api\V1\User\Permission\ListPermissionRequest;
use App\Http\Requests\Api\V1\User\Permission\ShowPermissionRequest;
use App\Http\Requests\Api\V1\User\Permission\StorePermissionRequest;
use App\Http\Requests\Api\V1\User\Permission\UpdatePermissionRequest;
use App\Http\Resources\Api\V1\User\Permission\PermissionApiResource;
use App\Http\Resources\Api\V1\User\Permission\PermissionApiResourceCollection;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\User\PermissionService;

class PermissionController extends Controller
{
    private PermissionService $permissionService;

    public function __construct()
    {
        $this->permissionService = app(PermissionService::class);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexPermissionRequest $request)
    {
        $permissions = $this->permissionService->searchInPermissions($request->query('query', ''));

        return ApiResponse::withData(new PermissionApiResourceCollection($permissions))->withExtra([
            'pagiante' => [
                'total' => $permissions->total(),
                'per_page' => $permissions->perPage(),
                'last_page' => $permissions->lastPage(),
            ],
        ])->send();
    }   
    
    /**
     * Display a listing of the resource.
     */
    public function list(ListPermissionRequest $request)
    {
        $permissions = $this->permissionService->getAllPermissions();

        return ApiResponse::withData(new PermissionApiResourceCollection($permissions))->send();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePermissionRequest $request)
    {
        $permission = $this->permissionService->addPermission($request->validated());

        return ApiResponse::withData(['permission' => new PermissionApiResource($permission)])->send();
    }

    /**
     * Display the specified resource.
     */
    public function show(ShowPermissionRequest $request, string $permission)
    {
        $permission = $this->permissionService->getPermission($permission);

        return ApiResponse::withData(['permission' => new PermissionApiResource($permission)])->send();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermissionRequest $request, string $permission)
    {
        $result = $this->permissionService->updatePermissionById($request->validated(), $permission);

        $result && $permission = $this->permissionService->getPermission($permission);

        return ApiResponse::withData(['permission' => new PermissionApiResource($permission)])->send();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeletePermissionRequest $request, string $permission)
    {
        $result = $this->permissionService->deletePermissionById($permission);

        return ApiResponse::withData(['permission' => null])->send();
    }
}
