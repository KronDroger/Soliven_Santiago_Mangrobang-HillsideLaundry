<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index() {
        return Service::active()->get();
    }

    public function archived() {
        return Service::archived()->get();
    }

    public function store(Request $request) {
        $service = Service::create($request->all());
        return response()->json($service, 201);
    }

    public function show(Service $service) {
        return $service;
    }

    public function update(Request $request, Service $service) {
        $service->update($request->all());
        return response()->json($service);
    }

    public function archive(Service $service) {
        $service->archive();
        return response()->json(['message' => 'Service archived successfully']);
    }

    public function restore($id) {
        $service = Service::archived()->findOrFail($id);
        $service->restore();
        return response()->json(['message' => 'Service restored successfully']);
    }

    public function destroy(Service $service) {
        $service->delete();
        return response()->json(null, 204);
    }
}