<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        return response()->json($tasks);
    }

    public function store(Request $request)
    {
        $validator = validator($request->all(), [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'nullable|string|in:pending,in_progress,completed'
    	]);

        if ($validator->fails()) {
          return response()->json([
            'errors' => $validator->errors()
           ], 422);
         }

        $task = Task::create($validator->validated());
        return response()->json($task, 201);
   }
    public function show($id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function update(Request $request, $id)
    {
        $task = Task::find($id);
        if (!$task) {
        return response()->json(['message' => 'Task not found'], 404);
         }
        $validator = validator($request->all(), [
        'title' => 'sometimes|required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'nullable|string|in:pending,in_progress,completed'
         ]);

         if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors()
        ], 422);
        }
        $task->update($validator->validated());
        return response()->json($task);
    }
    public function destroy($id)
    {
        $task = Task::find($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        $task->delete();
        return response()->json(null, 204);
    }
}
