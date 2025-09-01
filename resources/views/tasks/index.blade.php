@extends('layouts.todo')

@section('content')
<!--tasks http://noku-laravel.local:8000/tasks-->
<h1 class="mb-4">Danh sách công việc</h1>
<div class="mb-4">
    <form class="row g-2" method="GET" action="{{ route('tasks.index') }}">
        <div class="col-md-4">
            <input type="text" class="form-control" name="search" placeholder="Tìm kiếm..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="status">
                <option value="">Tất cả</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Đã xong</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chưa làm</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Lọc</button>
        </div>
    </form>
</div>

<div class="mb-4">
    <form class="row g-2 align-items-end" method="POST" action="{{ route('tasks.store') }}">
        @csrf
        <div class="col-md-4">
            <input type="text" class="form-control" name="name" placeholder="Tên công việc" required>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" name="deadline">
        </div>
        <div class="col-md-2">
            <select class="form-select" name="priority">
                <option value="low">Thấp</option>
                <option value="medium" selected>Trung bình</option>
                <option value="high">Cao</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success">Thêm</button>
        </div>
    </form>
</div>

<table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
        <tr>
            <th class="text-center">Trạng thái</th>
            <th>Tên công việc</th>
            <th>Ưu tiên</th>
            <th>Hạn chót</th>
            <th class="text-center">Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
            <tr>
                <td class="text-center">
                    <form method="POST" action="{{ route('tasks.toggle', $task) }}" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $task->completed ? 'btn-success' : 'btn-outline-secondary' }}" title="Đánh dấu hoàn thành">
                            {{ $task->completed ? '✔️' : '⬜' }}
                        </button>
                    </form>
                </td>
                <td>
                    <span class="fw-bold {{ $task->completed ? 'text-decoration-line-through text-secondary' : '' }}">{{ $task->name }}</span>
                </td>
                <td>
                    <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning text-dark' : 'secondary') }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </td>
                <td>{{ $task->deadline }}</td>
                <td class="text-center">
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-info">Chỉnh sửa</a>
                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">🗑️</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center mt-4">
    {{ $tasks->links() }}
</div>
@endsection
