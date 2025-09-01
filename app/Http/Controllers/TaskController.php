<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::query();

        if ($request->status === 'completed') {
            $query->where('completed', true);
        } elseif ($request->status === 'pending') {
            $query->where('completed', false);
        }

        if ($request->has('search') ) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->paginate(6); // mỗi trang 6 ghi chú

        return view('tasks.index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:low,medium,high',
        ]);

        Task::create([
            'name' => $request->name,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'completed' => false,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Thêm công việc thành công!');
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->all();
        $data['completed'] = $request->has('completed');
        $task->update($data);
        return redirect()->route('tasks.index')->with('success', 'Cập nhật công việc thành công!');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Xóa công việc thành công!');
    }

    public function toggle(Task $task)
    {
        $task->completed = !$task->completed;
        $task->save();
        return redirect()->route('tasks.index');
    }

    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function boot()
    {
        Paginator::useBootstrap();
    }
}
