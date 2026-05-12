<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(100, $perPage));

        $q = Invoice::query()
            ->with(['customer'])
            ->when($request->filled('status'), fn ($qq) => $qq->where('status', $request->string('status')))
            ->when($request->filled('customer_id'), fn ($qq) => $qq->where('customer_id', (int) $request->query('customer_id')))
            ->when($request->filled('from'), fn ($qq) => $qq->whereDate('issued_on', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($qq) => $qq->whereDate('issued_on', '<=', $request->date('to')))
            ->orderByDesc('issued_on')
            ->orderByDesc('id');

        return InvoiceResource::collection($q->paginate($perPage));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'shipment', 'payments']);
        return new InvoiceResource($invoice);
    }
}

