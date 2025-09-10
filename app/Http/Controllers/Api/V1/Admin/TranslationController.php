<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\Request;
use App\Http\Resources\TranslationResource;
use App\Http\Requests\Admin\TranslationStoreRequest;
use App\Http\Requests\Admin\TranslationUpdateRequest;
use Illuminate\Support\Facades\Cache;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $search = $request->query('search');

        $translations = Cache::remember('translations_all', 3600, function () {
            return Translation::where('is_active', true)->get();
        });

        if ($search) {
            $translations = $translations->filter(function ($item) use ($search) {
                return str_contains(strtolower($item->key), strtolower($search))
                    || str_contains(strtolower($item->value), strtolower($search));
            });
        }

        $page = $request->query('page', 1);
        $paginated = $translations->slice(($page - 1) * $perPage, $perPage)->values();
        $total = $translations->count();

        return $this->responsePagination($paginated, TranslationResource::collection($paginated)->items());
    }

    public function store(TranslationStoreRequest $request)
{
    $translations = $request->input('translations'); 

    foreach ($translations as $locale => $data) {
        Translation::updateOrCreate(
            ['key' => $data['key'], 'locale' => $locale],
            ['value' => $data['value'], 'is_active' => true]
        );
    }

    Cache::forget('translations_all');

    return $this->success([], __('messages.created'), 201);
}


    public function show(Translation $translation)
    {
        return $this->success(new TranslationResource($translation));
    }

    public function update(TranslationUpdateRequest $request, Translation $translation)
{
    $translation->fill($request->validated())->save();
    Cache::forget('translations_all');
    return $this->success(new TranslationResource($translation), __('messages.updated'));
}


    public function destroy(Translation $translation)
    {
        $translation->delete();
        Cache::forget('translations_all');
        return $this->success([], __('messages.deleted'));
    }

    public function all()
    {
        $translations = Cache::remember('translations_all', 3600, function () {
            return Translation::where('is_active', true)->get();
        });
        return response()->json($translations);
    }
}