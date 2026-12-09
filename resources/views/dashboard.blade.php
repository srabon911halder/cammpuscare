@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
  <div>
    <p class="eyebrow mb-1">CAMPUSCARE OVERVIEW</p>
    <h1 class="page-title">Hello, {{ auth()->user()->name }}</h1>
    <p class="text-muted mb-0">Here is your campus maintenance activity.</p>
  </div>
  @if(auth()->user()->role === 'student')
    <a class="btn btn-primary" href="{{ route('complaints.create') }}">＋ Submit complaint</a>
  @elseif(auth()->user()->role === 'admin')
    <a class="btn btn-primary" href="{{ route('admin.complaints') }}">Manage complaints</a>
  @else
    <a class="btn btn-primary" href="{{ route('staff.tasks') }}">View my tasks</a>
  @endif
</div>

@if(auth()->user()->role === 'admin')
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-2"><div class="stat-card"><span>Total complaints</span><strong>{{ $stats['total'] }}</strong><small>All records</small></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span>Pending</span><strong>{{ $stats['pending'] }}</strong><small>Awaiting review</small></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span>Active</span><strong>{{ $stats['active'] }}</strong><small>Assigned / In progress</small></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span>Resolved</span><strong>{{ $stats['resolved'] }}</strong><small>Resolved / Closed</small></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span>Rejected</span><strong>{{ $stats['rejected'] }}</strong><small>Closed as invalid</small></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span>Active staff</span><strong>{{ $stats['staff'] }}</strong><small>Avg res: {{ $averageHours !== null ? number_format($averageHours, 1) . 'h' : '—' }}</small></div></div>
  </div>

  <div class="row g-4 mb-4">
    <div class="col-lg-6">
      <div class="card cc-card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Complaints by category</h5>
            <a href="{{ route('admin.reports') }}" class="small">Full reports</a>
          </div>
          @forelse($byCategory as $cat)
            <div class="d-flex justify-content-between border-bottom py-2">
              <span>{{ $cat->name }}</span>
              <strong>{{ $cat->complaints_count }}</strong>
            </div>
          @empty
            <p class="text-muted mb-0">No categories yet.</p>
          @endforelse
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card cc-card h-100">
        <div class="card-body">
          <h5 class="mb-3">Monthly complaint statistics (last 6 months)</h5>
          @foreach($monthlyStats as $m)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
              <span>{{ $m['label'] }}</span>
              <span class="badge bg-primary-subtle text-primary fs-6">{{ $m['count'] }}</span>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@elseif(auth()->user()->role === 'staff')
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><span>Assigned tasks</span><strong>{{ $stats['total'] }}</strong><small>Total assigned</small></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><span>Pending work</span><strong>{{ $stats['pending'] }}</strong><small>Newly assigned</small></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><span>In progress</span><strong>{{ $stats['in_progress'] }}</strong><small>Currently active</small></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><span>Completed tasks</span><strong>{{ $stats['resolved'] }}</strong><small>Resolved / Closed</small></div></div>
  </div>
@else
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><span>Total submitted</span><strong>{{ $stats['total'] }}</strong><small>All complaints</small></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><span>Pending</span><strong>{{ $stats['pending'] }}</strong><small>Awaiting review</small></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><span>In progress</span><strong>{{ $stats['in_progress'] }}</strong><small>Assigned / Active</small></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><span>Resolved</span><strong>{{ $stats['resolved'] }}</strong><small>Resolved / Closed</small></div></div>
  </div>
@endif

<div class="card cc-card mb-4" id="notifications">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">
        Unread notifications
        @if($unreadNotifications->isNotEmpty())
          <span class="badge bg-primary rounded-pill ms-1">{{ $unreadNotifications->count() }}</span>
        @endif
      </h5>
      @if($unreadNotifications->isNotEmpty())
        <form method="POST" action="{{ route('notifications.readAll') }}">
          @csrf
          <button class="btn btn-sm btn-outline-secondary">Mark all as read</button>
        </form>
      @endif
    </div>
    @forelse($unreadNotifications as $notification)
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2">
        <div>
          <div class="fw-semibold">{{ $notification->data['message'] ?? 'Complaint status updated.' }}</div>
          @if(!empty($notification->data['remarks']))
            <div class="small text-muted">Remarks: {{ $notification->data['remarks'] }}</div>
          @endif
          <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
        </div>
        <div class="d-flex gap-2">
          @if(!empty($notification->data['url']))
            <a href="{{ $notification->data['url'] }}" class="btn btn-sm btn-light">View</a>
          @endif
          <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
            @csrf
            <button class="btn btn-sm btn-outline-primary">Mark read</button>
          </form>
        </div>
      </div>
    @empty
      <p class="text-muted mb-0">You have no unread notifications.</p>
    @endforelse
  </div>
</div>

@if(isset($recentActivity) && $recentActivity->isNotEmpty())
  <div class="card cc-card mb-4">
    <div class="card-body">
      <h5 class="mb-3">{{ auth()->user()->role === 'staff' ? 'Recent task updates' : 'Recent complaint activity' }}</h5>
      @foreach($recentActivity as $act)
        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom py-2">
          <div>
            <a href="{{ route('complaints.show', $act->complaint) }}" class="fw-semibold text-decoration-none">
              {{ $act->complaint->complaint_code }} · {{ $act->complaint->title }}
            </a>
            <div class="small text-muted">
              Status changed to <strong>{{ $act->new_status }}</strong>
              @if($act->changer) by {{ $act->changer->name }}@endif
              @if($act->remarks) — {{ $act->remarks }}@endif
            </div>
          </div>
          <small class="text-muted">{{ $act->created_at->diffForHumans() }}</small>
        </div>
      @endforeach
    </div>
  </div>
@endif

<div class="card cc-card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="mb-0">{{ auth()->user()->role === 'staff' ? 'Recent assigned tasks' : 'Recent complaints' }}</h5>
      <a href="{{ auth()->user()->role === 'staff' ? route('staff.tasks') : route('complaints.index') }}">View all</a>
    </div>
    @include('partials.complaint-table', ['complaints' => $recent])
  </div>
</div>
@endsection
