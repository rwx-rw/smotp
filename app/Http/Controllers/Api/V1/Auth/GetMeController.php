<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Auth\UserApiResource;
use App\Modules\ApiResponse\Facades\ApiResponse;
use Illuminate\Http\Request;

class GetMeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $user->load('roles:name,display_name');

        return ApiResponse::withData(['user' => new UserApiResource($user)])->send();
    }
}
