<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Todo::orderByDesc('id')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'completed' => 'boolean'
        ]);

        return Todo::create($data);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return $todo;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $r->validate([
            'title' => 'sometimes|string|max:100',
            'completed' => 'sometimes|boolean'
        ]);

        $todo->update($data);
        return $todo;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $todo->delete();
        return response()->noContent();
    }
}
