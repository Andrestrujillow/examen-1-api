<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Api\Business;

class BusinessController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->query('filter', []);
        $includes = $request->query('include', []);

        $businesses = Business::query()
            ->filter($filters)
            ->include($includes)
            ->paginate(10);

        return response()->json($businesses);
    }

    public function store(Request $request)
    {
        $business = Business::create($request->all());
        return response()->json($business, 201);
    }

    public function show($id, Request $request)
    {
        $includes = $request->query('include', []);
        $business = Business::with($includes)->findOrFail($id);
        return response()->json($business);
    }

    public function update(Request $request, $id)
    {
        $business = Business::findOrFail($id);
        $business->update($request->all());
        return response()->json($business);
    }

    public function destroy($id)
    {
        $business = Business::findOrFail($id);
        $business->delete();
        return response()->json(null, 204);
    }
}
