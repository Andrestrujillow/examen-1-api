<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::query();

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
        $query = Role::where('id', $id);

        if ($request->filled('include')) {
            $query->with(explode(',', $request->include));
        }

        return response()->json($query->firstOrFail());
    }
}
