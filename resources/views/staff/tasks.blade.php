@extends('layouts.app')
@section('title', 'My Tasks')
@section('content')
<h1 class="page-title mb-4">My assigned tasks</h1>

<div class="card cc-card">
  <div class="card-body">
    <form method="GET" action="{{ route('staff.tasks') }}" class="row g-2 mb-3">
      <div class="col-md-5">
        <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search complaint ID or title">
      </div>
      <div class="col-md-4">
        <select class="form-select" name="status">
          <option value="">All statuses</option>
          @foreach(['Assigned', 'In Progress', 'Resolved', 'Closed'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary w-100">Filter</button>
        @if(request()->hasAny(['search', 'status']))
          <a href="{{ route('staff.tasks') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>

    @forelse($complaints as $c)
      <div class="task-row">
        <div class="flex-grow-1">
          <div class="fw-bold">{{ $c->title }}</div>
          <div class="small text-muted">{{ $c->complaint_code }} · {{ $c->category->name }} · {{ $c->location }} · Priority: {{ $c->priority }}</div>
          <div class="small mt-1">
            Reported by {{ $c->student->name }} ·
            <span class="status status-{{ \Illuminate\Support\Str::slug($c->status) }}">{{ $c->status }}</span>
          </div>
          <a href="{{ route('complaints.show', $c) }}" class="small">View details</a>
        </div>
        @if(in_array($c->status, ['Assigned', 'In Progress']))
          <form method="POST" action="{{ route('staff.status', $c) }}" enctype="multipart/form-data" class="task-form">
            @csrf
            <select class="form-select form-select-sm mb-2" name="status">
              <option value="In Progress" @selected($c->status === 'In Progress')>In Progress</option>
              <option value="Resolved">Resolved</option>
            </select>
            <input class="form-control form-control-sm mb-2" name="staff_remarks" placeholder="Work remarks">
            <input class="form-control form-control-sm mb-2" name="completion_notes" placeholder="Completion notes (if resolved)">
            <input class="form-control form-control-sm mb-2" type="file" name="completion_photo" accept=".jpg,.jpeg,.png,.webp">
            <button class="btn btn-sm btn-primary w-100">Update task</button>
          </form>
        @endif
      </div>
    @empty
      <p class="text-muted text-center py-4">No tasks assigned to you.</p>
    @endforelse
    {{ $complaints->links() }}
  </div>
</div>
@endsection
