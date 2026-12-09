@extends('layouts.app')
@section('title', 'Complaints')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <p class="eyebrow mb-1">RECORDS</p>
    <h1 class="page-title">Complaints</h1>
  </div>
  @if(auth()->user()->role === 'student')
    <a href="{{ route('complaints.create') }}" class="btn btn-primary">＋ New complaint</a>
  @endif
</div>

<div class="card cc-card">
  <div class="card-body">
    <form method="GET" action="{{ route('complaints.index') }}" class="row g-2 mb-3">
      <div class="col-md-4">
        <input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search ID or title">
      </div>
      <div class="col-md-3">
        <select class="form-select" name="status">
          <option value="">All statuses</option>
          @foreach(['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed', 'Rejected'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <select class="form-select" name="category_id">
          <option value="">All categories</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 d-flex gap-2">
        <button class="btn btn-primary w-100">Filter</button>
        @if(request()->hasAny(['search', 'status', 'category_id']))
          <a href="{{ route('complaints.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
      </div>
    </form>

    @include('partials.complaint-table', ['complaints' => $complaints])
    {{ $complaints->links() }}
  </div>
</div>
@endsection
