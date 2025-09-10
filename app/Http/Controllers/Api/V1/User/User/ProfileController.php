<?php

namespace App\Http\Controllers\Api\V1\User\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Requests\User\UserProfileUpdateRequest;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return $this->success(
            new UserResource($request->user())
        );
    }

    public function update(UserProfileUpdateRequest $request)
    {
        $user = $request->user();
        $data = $request->validated();
        $user->update($data);
        return $this->success(
            new UserResource($user),
            __('messages.updated')
        );
    }
}
