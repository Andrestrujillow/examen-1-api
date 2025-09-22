<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Api\Plan;

class PlanController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->query('filter', []);
        $includes = $request->query('include', []);

        $plans = Plan::query()
            ->filter($filters)
            ->include($includes)
            ->paginate(10);

        return response()->json($plans);
    }

    public function store(Request $request)
    {
        $plan = Plan::create($request->all());
        return response()->json($plan, 201);
    }

    public function show($id, Request $request)
    {
        $includes = $request->query('include', []);
        $plan = Plan::with($includes)->findOrFail($id);
        return response()->json($plan);
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);
        $plan->update($request->all());
        return response()->json($plan);
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        $plan->delete();
        return response()->json(null, 204);
    }
}
