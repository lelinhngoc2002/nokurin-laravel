@extends('layouts.todo')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="mb-4">Chỉnh sửa công việc</h1>
        <form method="POST" action="{{ route('tasks.update', $task) }}" class="card p-4 shadow-sm">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Tên công việc</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $task->name) }}" required placeholder="Tên công việc">
            </div>
            <div class="mb-3">
                <label for="deadline" class="form-label">Hạn chót</label>
                <input type="date" id="deadline" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline) }}">
            </div>
            <div class="mb-3">
                <label for="priority" class="form-label">Mức ưu tiên</label>
                <select id="priority" name="priority" class="form-select">
                    <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Thấp</option>
                    <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Trung bình</option>
                    <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>Cao</option>
                </select>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" id="completed" name="completed" value="1" class="form-check-input" {{ $task->completed ? 'checked' : '' }}>
                <label for="completed" class="form-check-label">Đã hoàn thành</label>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Quay lại danh sách</a>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </form>
    </div>
</div>
@endsection

