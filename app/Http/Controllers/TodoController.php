<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index()
    {
        return auth()->user()->todos;
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        return auth()->user()->todos()->create($request->all());
    }

    public function show(Todo $todo)
    {
        $this->authorize('view', $todo);
        return $todo;
    }

    public function update(Request $request, Todo $todo)
    {
        $this->authorize('update', $todo);
        
        $request->validate([
            'title' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:pending,completed',
        ]);

        $todo->update($request->all());
        return $todo;
    }

    public function destroy(Todo $todo)
    {
        $this->authorize('delete', $todo);
        $todo->delete();
        return response()->noContent();
    }
}