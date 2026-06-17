<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class ApiCustomerController extends Controller
{
    public function index()
    {
        return Customer::query()
            ->whereNull('deleted_at')
            ->get()
            ->sortBy('first_name')
            ->values();
    }

    public function archived()
    {
        return Customer::onlyTrashed()
            ->get()
            ->sortBy('first_name')
            ->values();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'customer_type' => 'required|in:walkin,regular',
        ]);

        $customer = Customer::create($data);
        return response()->json($customer, 201);
    }

    public function show($id)
    {
        $customer = Customer::withTrashed()->find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }
        return response()->json($customer);
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'contact' => 'nullable|string|max:20',
            'customer_type' => 'required|in:walkin,regular',
        ]);

        $customer->update($data);
        return response()->json(['message' => 'Customer updated successfully']);
    }

    public function destroy($id)
    {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->delete();
        return response()->json(['message' => 'Customer archived successfully']);
    }

    public function restore($id)
    {
        $customer = Customer::onlyTrashed()->find($id);
        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->restore();
        return response()->json(['message' => 'Customer restored successfully']);
    }
}
