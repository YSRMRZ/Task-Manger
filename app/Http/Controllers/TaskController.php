<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Auth::user()->tasks;
        return response()->json($tasks);
    }

    public function geTasksByPriority($pattern)
    {
        $query = Auth::user()->tasks();

        if ($pattern == 'Asc') {
            $query->orderByRaw(
                'FIELD(priority, "low", "medium", "high")'
            );
        }
        elseif ($pattern == 'Desc') {
            $query->orderByRaw(
                'FIELD(priority, "high", "medium", "low")'
            );
        }
        else {
            return response()->json([
                'message' => 'Invalid priority pattern.'
            ], 400);
        }

        $tasks = $query->get();

        return response()->json($tasks);
    }

    public function show($id)
    {
        try {
            $user_id = Auth::user()->id;
            $task = Task::findorfail($id);
            if($task->user_id != $user_id){
                return response()->json(["message" => "unauthorized"], 403);
            }
            return response()->json($task);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task not found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }
    }
    public function store(StoreTaskRequest $request)
    {
        $user_id = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $user_id;
        $task = Task::create($validatedData);
        return response()->json($task,201);
    }
    public function update(UpdateTaskRequest $request,$id)
    {
        try {
            $user_id = Auth::user()->id;
            $validatedData = $request->validated();
            $validatedData['user_id'] = $user_id;
            $task = Task::findorfail($id);
            if($task->user_id != $user_id){
                return response()->json(['message'=>'unauthorized'], 403);
            }
            $task -> update($validatedData);
            return response()->json($task,200);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task not found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }
    }
    public function destroy($id)
    {
        try{
            $user_id = Auth::user()->id;
            $task=Task::findorfail($id);
            if($task->user_id != $user_id){
                return response()->json(["message"=>"unauthorized"],403);
            }
            $task->delete();
            return response()->json(null, 204);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task Not Found",
                "description"=>$e->getMessage()
            ],500);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }

    }

    public function addCategoriesToTask($taskId, Request $request)
    {
        try {
            $user_id = Auth::user()->id;
            $task = Task::findorfail($taskId);
            if ($task->user_id != $user_id) {
                return response()->json(["message"=>"unauthorized"],403);
            }
            $task->categories()->attach($request->category_id);
            return response()->json("category attached successfully");
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task Not Found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }

    }

    public function getTaskCategories($taskId)
    {
        try {
            $user_id = Auth::user()->id;
            $task = Task::findorfail($taskId);
            $categories = Task::findorfail($taskId)->categories;
            if($task->user_id != $user_id){
                return response()->json(["message"=>"unauthorized"],403);
            }
            return response()->json($categories);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task Not Found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }
    }

    public function getCategoryTasks($categoryId)
    {
        try{
            $user_id = Auth::id();
            $category = Category::findOrFail($categoryId);
            $tasks = $category->tasks;
            if ($tasks->contains(fn($task) => $task->user_id != $user_id)) {
                return response()->json(["message" => "unauthorized"], 403);
            }
            return response()->json($tasks);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Category Not Found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }
    }

    public function addToFavorite($taskId)
    {
        try {
            Task::findorfail($taskId);
            Auth::user()->favoriteTasks()->syncWithoutDetaching([$taskId]);
            return response()->json(['message' => 'Task added to favorite successfully'],201);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task Not Found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }
    }
    public function removeFromFavorite($taskId)
    {
        try {
            $user = Auth::user();
            $task = Task::findorfail($taskId);
            if($task->user_id != $user->id)
            {
                return response()->json(["message"=>"unauthorized"],403);
            }
            $user->favoriteTasks()->detach($taskId);
            return response()->json(['message' => 'Task removed from favorite successfully'],200);
        }
        catch (ModelNotFoundException $e){
            return response()->json([
                "error"=>"Task Not Found",
                "description"=>$e->getMessage()
            ],404);
        }
        catch(Exception $e){
            return response()->json([
                "error"=>"Something went wrong !",
                "description"=>$e->getMessage()
            ],500);
        }
    }
    public function getFavoriteTasks()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }

        return response()->json($user->favoriteTasks()->get());
    }
}
