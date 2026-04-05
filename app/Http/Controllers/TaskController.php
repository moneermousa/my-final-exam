<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Auth::user()->task()->with('category')->paginate(10);
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable',
        ]);

        $validated['user_id'] = Auth::id(); 
        Task::create($validated);

        return redirect()->route('tasks.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,completed'
        ]);

        $task->update($validated);
        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $task->delete();
        return redirect()->route('tasks.index');
    }

    
    

    public function trash()
    {
        $trashedTasks = Task::onlyTrashed()->where('user_id', auth()->id())->get();
        return view('tasks.trash', compact('trashedTasks'));
    }


    public function restore($id)
    {
        $task = Task::withTrashed()->findOrFail($id);
        
        if ($task->user_id === auth()->id()) {
            $task->restore();
        }

        return redirect()->back()->with('success', 'تمت استعادة المهمة بنجاح');
    }


    public function forceDelete($id)
    {
        $task = Task::withTrashed()->findOrFail($id);

        if ($task->user_id === auth()->id()) {
            $task->forceDelete();
        }

        return redirect()->back()->with('success', 'تم حذف المهمة نهائياً');
    }


}
