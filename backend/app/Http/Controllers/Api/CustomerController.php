<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerStoreRequest;
use App\Http\Requests\CustomerUpdateRequest;
use App\Http\Resources\CustomerResource;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(100, $perPage));

        $q = Customer::query()
            ->withCount(['shipments', 'invoices'])
            ->when($request->filled('status'), fn ($qq) => $qq->where('status', $request->string('status')))
            ->when($request->filled('search'), function ($qq) use ($request) {
                $search = '%'.trim((string) $request->query('search')).'%';
                $qq->where(function ($w) use ($search) {
                    $w->where('name', 'like', $search)
                        ->orWhere('email', 'like', $search)
                        ->orWhere('city', 'like', $search);
                });
            })
            ->orderBy('name');

        return CustomerResource::collection($q->paginate($perPage));
    }

    public function store(CustomerStoreRequest $request)
    {
        $customer = Customer::create($request->validated());

        return (new CustomerResource($customer))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Customer $customer)
    {
        $customer->loadCount(['shipments', 'invoices']);
        return new CustomerResource($customer);
    }

    public function update(CustomerUpdateRequest $request, Customer $customer)
    {
        $customer->fill($request->validated());
        $customer->save();

        return new CustomerResource($customer);
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->json(['ok' => true]);
    }
}

