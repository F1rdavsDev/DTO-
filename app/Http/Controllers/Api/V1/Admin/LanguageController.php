<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;
use App\Http\Resources\LanguageResource;
use App\Http\Requests\Admin\LanguageStoreRequest;
use App\Http\Requests\Admin\LanguageUpdateRequest;
use Illuminate\Support\Facades\Cache;

class LanguageController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $search = $request->query('search');

        $languages = Cache::remember('languages_all', 3600, function () {
            return Language::where('is_active', true)->get();
        });

        if ($search) {
            $languages = $languages->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->name), strtolower($search))
                    || str_contains(strtolower($item->prefix), strtolower($search));
            });
        }

        $page = $request->query('page', 1);
        $paginated = $languages->slice(($page - 1) * $perPage, $perPage)->values();
        $total = $languages->count();

        return $this->responsePagination($paginated, LanguageResource::collection($paginated)->items());
    }
    public function store(LanguageStoreRequest $request)
    {
        $item = Language::create($request->validated());
        Cache::forget('languages_all');
        return $this->success(new LanguageResource($item), __('Language messages.created'), 201);
    }
    public function show(Language $language)
    {
        return $this->success(new LanguageResource($language));
    }

    public function update(LanguageUpdateRequest $request, Language $language)
    {
        $language->fill($request->validated())->save();
        Cache::forget('languages_all');
        return $this->success(new LanguageResource($language), __('Language messages.updated'));
    }

    public function destroy(Language $language)
    {
        $language->delete();
        Cache::forget('languages_all');
        return $this->success([], __('Language messages.deleted'));
    }
}

