<?php

namespace App\Http\Controllers\Api\V1\User\User;

use App\Http\Controllers\Controller;
use App\Models\SavedJob;
use Illuminate\Http\Request;
use App\Http\Resources\SavedJobResource;
use App\Http\Requests\User\SavedJobStoreRequest;
use App\Http\Requests\User\SavedJobUpdateRequest;

class SavedJobController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', SavedJob::class);
        $perPage = $request->query('per_page', 20);
        $items = $request->user()->savedJobs()->latest()->paginate($perPage);
        return $this->responsePagination(
            $items,
            SavedJobResource::collection($items)->items()
        );
    }

    public function store(SavedJobStoreRequest $request)
    {
        $this->authorize('create', SavedJob::class);
        $item = $request->user()->savedJobs()->create($request->validated());
        return $this->success(
            new SavedJobResource($item),
            __('messages.created'),
            201
        );
    }

    public function show(SavedJob $savedjob)
    {
        $this->authorize('view', $savedjob);
        return $this->success(
            new SavedJobResource($savedjob)
        );
    }

    public function update(SavedJobUpdateRequest $request, SavedJob $savedjob)
    {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    public function destroy(SavedJob $savedjob)
    {
        $this->authorize('delete', $savedjob);
        $savedjob->delete();
        return $this->success([], __('messages.deleted'));
    }
}

