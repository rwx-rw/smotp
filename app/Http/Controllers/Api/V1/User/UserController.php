<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\User\IndexUserRequest;
use App\Http\Requests\Api\V1\User\User\ShowUserRequest;
use App\Http\Requests\Api\V1\User\User\StoreUserRequest;
use App\Http\Requests\Api\V1\User\User\UpdateUserRolesRequest;
use App\Http\Resources\Api\V1\User\User\UserApiResource;
use App\Http\Resources\Api\V1\User\User\UserApiResourceCollection;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\User\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private UserService $userService;

    public function __construct()
    {
        $this->userService = app(UserService::class);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexUserRequest $request)
    {
        $users = $this->userService->searchInUsers($request->query('query', ''));

        return ApiResponse::withData(new UserApiResourceCollection($users))->withExtra([
            'pagiante' => [
                'total' => $users->total(),
                'per_page' => $users->perPage(),
                'last_page' => $users->lastPage(),
            ],
        ])->send();

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request)
    {
        $user = $this->userService->addUser($request->validated());

        return ApiResponse::withData(['user' => new UserApiResource($user)])->send();
    }

    /**
     * Display the specified resource.
     */
    public function show(ShowUserRequest $request, string $user)
    {
        $user = $this->userService->getUserWithRoles($user);

        return ApiResponse::withData(['user' => new UserApiResource($user)])->send();
    }

    /**
     * Update the specified resource in storage.
     */
    public function updateRoles(UpdateUserRolesRequest $request, string $id)
    {
        $result = $this->userService->updateUserRolesById($request->validated('roles') ?? [], $id);

        $result && $user = $this->userService->getUserWithRoles($id);

        return ApiResponse::withData(['user' => new UserApiResource($user)])->send();
    }
}
