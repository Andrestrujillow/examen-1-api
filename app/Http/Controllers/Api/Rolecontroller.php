<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Api\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->query('filter', []);
        $includes = $request->query('include', []);

        $roles = Role::query()
            ->filter($filters)
            ->include($includes)
            ->paginate(10);

        return response()->json($roles);
    }

    public function store(Request $request)
    {
        $role = Role::create($request->all());
        return response()->json($role, 201);
    }

    public function show($id, Request $request)
    {
        $includes = $request->query('include', []);
        $role = Role::with($includes)->findOrFail($id);
        return response()->json($role);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->update($request->all());
        return response()->json($role);
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
        return response()->json(null, 204);
    }
}
