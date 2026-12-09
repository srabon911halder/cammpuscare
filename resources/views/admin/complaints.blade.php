@extends('layouts.app')
@section('title', 'Manage Complaints')
@section('content')
<h1 class="page-title mb-4">Manage complaints</h1>
<div class="card cc-card">
  <div class="card-body">
    <form method="GET" action="{{ route('admin.complaints') }}" class="row g-2 mb-4">
      <div class="col-md-3">
        <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search ID or title">
      </div>
      <div class="col-md-2">
        <select class="form-select" name="status">
          <option value="">All statuses</option>
          @foreach(['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed', 'Rejected'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select class="form-select" name="category_id">
          <option value="">All categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <select class="form-select" name="priority">
          <option value="">All priorities</option>
          @foreach(['Low', 'Normal', 'High', 'Urgent'] as $p)
            <option value="{{ $p }}" @selected(request('priority') === $p)>{{ $p }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <select class="form-select" name="assigned_to">
          <option value="">All staff</option>
          <option value="unassigned" @selected(request('assigned_to') === 'unassigned')>Unassigned</option>
          @foreach($staffUsers as $staff)
            <option value="{{ $staff->id }}" @selected((string) request('assigned_to') === (string) $staff->id)>
              {{ $staff->name }}{{ $staff->is_active ? '' : ' (Inactive)' }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label small text-muted mb-1">Submitted from</label>
        <input class="form-control" type="date" name="date_from" value="{{ request('date_from') }}">
      </div>
      <div class="col-md-3">
        <label class="form-label small text-muted mb-1">Submitted to</label>
        <input class="form-control" type="date" name="date_to" value="{{ request('date_to') }}">
      </div>
      <div class="col-md-6 d-flex align-items-end gap-2">
        <button class="btn btn-primary">Apply filters</button>
        @if(request()->hasAny(['search', 'status', 'category_id', 'priority', 'assigned_to', 'date_from', 'date_to']))
          <a href="{{ route('admin.complaints') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>

    @include('partials.complaint-table', ['complaints' => $complaints])
    {{ $complaints->links() }}
  </div>
</div>
@endsection
