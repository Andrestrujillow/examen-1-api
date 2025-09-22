<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Api\Status;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->query('filter', []);
        $includes = $request->query('include', []);

        $statuses = Status::query()
            ->filter($filters)
            ->include($includes)
            ->paginate(10);

        return response()->json($statuses);
    }

    public function store(Request $request)
    {
        $status = Status::create($request->all());
        return response()->json($status, 201);
    }

    public function show($id, Request $request)
    {
        $includes = $request->query('include', []);
        $status = Status::with($includes)->findOrFail($id);
        return response()->json($status);
    }

    public function update(Request $request, $id)
    {
        $status = Status::findOrFail($id);
        $status->update($request->all());
        return response()->json($status);
    }

    public function destroy($id)
    {
        $status = Status::findOrFail($id);
        $status->delete();
        return response()->json(null, 204);
    }
}
