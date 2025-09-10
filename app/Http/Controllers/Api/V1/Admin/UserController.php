<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\UserResource;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->query('per_page', 20);
    $search = $request->query('search');
    $role = $request->query('role');

    $query = User::select('id', 'name', 'email', 'role', 'created_at')
        ->orderBy('created_at', 'desc');

    if ($search) {
        $searchTerm = '%' . $search . '%';
        $query->where(function ($q) use ($searchTerm) {
            $q->where('name', 'like', $searchTerm)
              ->orWhere('email', 'like', $searchTerm);
        });
    }

    if ($role) {
        $query->where('role', $role);
    }

    if ($request->query('no_count') === 'true') {
        $items = $query->simplePaginate($perPage);
    } else {
        $items = $query->paginate($perPage);
    }

    return $this->responsePagination($items, UserResource::collection($items)->items());
}

    

    public function store(UserStoreRequest $request)
    {
        $item = User::create($request->validated());
        
        Cache::forget('admin_users_*');
        
        return $this->success(new UserResource($item), __('messages.user_created'), 201);
    }

    public function show(User $user)
    {
        return $this->success(new UserResource($user));
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $user->fill($request->validated())->save();
        
        Cache::forget('admin_users_*');
        
        return $this->success(new UserResource($user), __('messages.profile_updated'));
    }

    public function destroy(User $user)
    {
        $user->delete();
        
        Cache::forget('admin_users_*');
        
        return $this->success([], __('messages.deleted'));
    }
}

