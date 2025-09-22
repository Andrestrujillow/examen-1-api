<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Api\Customization;

class CustomizationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->query('filter', []);
        $includes = $request->query('include', []);

        $customizations = Customization::query()
            ->filter($filters)
            ->include($includes)
            ->paginate(10);

        return response()->json($customizations);
    }

    public function store(Request $request)
    {
        $customization = Customization::create($request->all());
        return response()->json($customization, 201);
    }

    public function show($id, Request $request)
    {
        $includes = $request->query('include', []);
        $customization = Customization::with($includes)->findOrFail($id);
        return response()->json($customization);
    }

    public function update(Request $request, $id)
    {
        $customization = Customization::findOrFail($id);
        $customization->update($request->all());
        return response()->json($customization);
    }

    public function destroy($id)
    {
        $customization = Customization::findOrFail($id);
        $customization->delete();
        return response()->json(null, 204);
    }
}
