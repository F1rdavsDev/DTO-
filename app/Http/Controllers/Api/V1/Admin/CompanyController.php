<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Resources\CompanyResource;
use App\Http\Requests\Admin\CompanyStoreRequest;
use App\Http\Requests\Admin\CompanyUpdateRequest;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 20);
        $query = Company::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        $items = $query->latest()->paginate($perPage);
        return $this->responsePagination($items, CompanyResource::collection($items)->items());
    }

    public function store(CompanyStoreRequest $request)
    {
        $item = Company::create($request->validated());
        return $this->success(new CompanyResource($item), __('Company messages.created'), 201);
    }

    public function show(Company $company)
    {
        return $this->success(new CompanyResource($company));
    }

    public function update(CompanyUpdateRequest $request, Company $company)
    {
        $company->fill($request->validated())->save();
        return $this->success(new CompanyResource($company), __('Company messages.updated'));
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return $this->success([], __('Company messages.deleted'));
    }
}

