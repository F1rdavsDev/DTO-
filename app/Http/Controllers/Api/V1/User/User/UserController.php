<?php

namespace App\Http\Controllers\Api\V1\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Requests\User\UserStoreRequest;
use App\Http\Requests\User\UserUpdateRequest;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    public function store(UserStoreRequest $request)
    {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);
        return $this->success(
            new UserResource($user)
        );
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $this->authorize('update', $user);
        $user->fill($request->validated())->save();
        return $this->success(
            new UserResource($user),
            __('messages.updated')
        );
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);
        $user->delete();
        return $this->success([], __('messages.deleted'));
    }
}

