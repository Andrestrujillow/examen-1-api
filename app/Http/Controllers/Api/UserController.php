<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filters
        if ($request->filled('first_name')) {
            $query->where('first_name', 'LIKE', '%' . $request->first_name . '%');
        }

        if ($request->filled('email')) {
            $query->where('email', $request->email);
        }

        // Include relations
        if ($request->filled('include')) {
            $query->with(explode(',', $request->include));
        }

        return response()->json($query->paginate(10));
    }

    public function show($id, Request $request)
    {
        $query = User::where('id', $id);

        if ($request->filled('include')) {
            $query->with(explode(',', $request->include));
        }

        return response()->json($query->firstOrFail());
    }
}
