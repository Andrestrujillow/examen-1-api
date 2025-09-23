<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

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
        $query = Category::where('id', $id);

        if ($request->filled('include')) {
            $query->with(explode(',', $request->include));
        }

        return response()->json($query->firstOrFail());
    }
}
