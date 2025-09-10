<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Models\CurrencyRate;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\CurrencyRateResource;
use App\Http\Requests\Admin\CurrencyRateStoreRequest;

class CurrencyRateController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $search = $request->query('search');

        $response = Http::get('https://cbu.uz/uz/arkhiv-kursov-valyut/json/');
        $rates = collect($response->json());

        if ($search) {
            $rates = $rates->filter(function ($item) use ($search) {
                return str_contains(strtolower($item['Ccy']), strtolower($search));
            });
        }

        $page = $request->query('page', 1);
        $paginated = $rates->slice(($page - 1) * $perPage, $perPage)->values();
        $total = $rates->count();

        $resourceCollection = CurrencyRateResource::collection($paginated->map(function ($item) {
            return (object) $item;
        }));

        return $this->success(
            $resourceCollection,
            __('messages.success'),
            200,
            [
                'total' => $total,
                'per_page' => $perPage,
                'current_page' => $page,
            ]
        );
    }

    public function show(Request $request, $code)
    {
        $response = Http::get('https://cbu.uz/uz/arkhiv-kursov-valyut/json/');
        $rates = collect($response->json());
        $item = $rates->firstWhere('Ccy', strtoupper($code));

        if (!$item) {
            return $this->error(__('messages.not_found'), 404);
        }

        return $this->success(new CurrencyRateResource((object)$item));
    }

    public function store(CurrencyRateStoreRequest $request)
    {
        $item = CurrencyRate::create($request->validated());
        return $this->success(new CurrencyRateResource($item), __('Currency messages.created'), 201);
    }

    public function update(CurrencyRateStoreRequest $request, CurrencyRate $currencyRate)
    {
        $currencyRate->update($request->validated());
        return $this->success(new CurrencyRateResource($currencyRate), __('Currency messages.updated'));
    }

    public function destroy(CurrencyRate $currencyRate)
    {
        $currencyRate->delete();
        return $this->success([], __('Currency messages.deleted'));
    }
}