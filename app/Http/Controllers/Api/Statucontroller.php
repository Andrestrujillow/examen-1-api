<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $query = Status::query();

        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->filled('include')) {
            $query->with(explode(',', $request->include));
        }

        return response()->json($query->paginate(10));
    }

    public function show($id, Request $request)
    {
        $query = Status::where('id', $id);

        if ($request->filled('include')) {
            $query->with(explode(',', $request->include));
        }

        return response()->json($query->firstOrFail());
    }
}
