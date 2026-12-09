@extends('layouts.app')
@section('title', 'Complaint Details')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
  <div>
    <p class="eyebrow mb-1">{{ $complaint->complaint_code }}</p>
    <h1 class="page-title">{{ $complaint->title }}</h1>
  </div>
  <span class="status status-{{ \Illuminate\Support\Str::slug($complaint->status) }}">{{ $complaint->status }}</span>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card cc-card mb-4">
      <div class="card-body p-4">
        <div class="row g-3">
          <div class="col-md-6">
            <small class="text-muted">Category</small>
            <div class="fw-semibold">{{ $complaint->category->name }}</div>
          </div>
          <div class="col-md-6">
            <small class="text-muted">Location</small>
            <div class="fw-semibold">{{ $complaint->location }}</div>
          </div>
          <div class="col-md-6">
            <small class="text-muted">Submitted by</small>
            <div class="fw-semibold">{{ $complaint->student->name }}</div>
          </div>
          <div class="col-md-6">
            <small class="text-muted">Assigned staff</small>
            <div class="fw-semibold">{{ $complaint->staff?->name ?? 'Not assigned yet' }}</div>
          </div>
          <div class="col-md-6">
            <small class="text-muted">Priority</small>
            <div class="fw-semibold">{{ $complaint->priority }}</div>
          </div>
          <div class="col-12">
            <small class="text-muted">Description</small>
            <p class="mb-0">{{ $complaint->description }}</p>
          </div>
        </div>

        @if($complaint->photo_path)
          <hr>
          <h6>Complaint Photo</h6>
          <img class="img-fluid rounded complaint-photo" src="{{ route('complaints.photo', [$complaint, 'complaint']) }}" alt="Complaint photo">
        @endif

        @if($complaint->completion_photo_path)
          <hr>
          <h6>Completion Photo</h6>
          <img class="img-fluid rounded complaint-photo" src="{{ route('complaints.photo', [$complaint, 'completion']) }}" alt="Completion photo">
        @endif

        @if($complaint->staff_remarks)
          <hr>
          <small class="text-muted">Staff remarks</small>
          <p class="mb-0">{{ $complaint->staff_remarks }}</p>
        @endif

        @if($complaint->completion_notes)
          <hr>
          <small class="text-muted">Completion notes</small>
          <p class="mb-0">{{ $complaint->completion_notes }}</p>
        @endif
      </div>
    </div>

    @if(auth()->user()->role === 'admin')
      <div class="card cc-card mb-4">
        <div class="card-body p-4">
          <h5>Admin actions</h5>
          @if(in_array($complaint->status, [\App\Models\Complaint::STATUS_PENDING, \App\Models\Complaint::STATUS_ASSIGNED]))
            <form method="POST" action="{{ route('admin.assign', $complaint) }}" class="row g-2 mb-3">
              @csrf
              <div class="col-md-6">
                <select class="form-select" name="assigned_to" required>
                  <option value="">Select active staff</option>
                  @foreach($staffUsers as $s)
                    <option value="{{ $s->id }}" @selected($complaint->assigned_to == $s->id)>{{ $s->name }} ({{ $s->email }})</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-3">
                <select class="form-select" name="priority">
                  <option @selected($complaint->priority === 'Low')>Low</option>
                  <option @selected($complaint->priority === 'Normal')>Normal</option>
                  <option @selected($complaint->priority === 'High')>High</option>
                  <option @selected($complaint->priority === 'Urgent')>Urgent</option>
                </select>
              </div>
              <div class="col-md-3">
                <button class="btn btn-primary w-100">{{ $complaint->assigned_to ? 'Reassign' : 'Assign' }}</button>
              </div>
            </form>
          @endif

          @if(in_array($complaint->status, [\App\Models\Complaint::STATUS_PENDING, \App\Models\Complaint::STATUS_ASSIGNED, \App\Models\Complaint::STATUS_IN_PROGRESS]))
            <form method="POST" action="{{ route('admin.reject', $complaint) }}" class="d-flex gap-2 mb-3">
              @csrf
              <input class="form-control" name="reason" placeholder="Reason for rejection" required>
              <button class="btn btn-outline-danger">Reject</button>
            </form>
          @endif

          @if($complaint->status === \App\Models\Complaint::STATUS_RESOLVED)
            <form method="POST" action="{{ route('admin.close', $complaint) }}">
              @csrf
              <button class="btn btn-success">Mark as Closed</button>
            </form>
          @endif

          @if(in_array($complaint->status, [\App\Models\Complaint::STATUS_CLOSED, \App\Models\Complaint::STATUS_REJECTED]))
            <p class="text-muted mb-0">This complaint is {{ strtolower($complaint->status) }} and no further status changes are allowed.</p>
          @endif
        </div>
      </div>
    @endif

    @if(auth()->user()->role === 'student' && $complaint->status === \App\Models\Complaint::STATUS_RESOLVED)
      <div class="card cc-card">
        <div class="card-body p-4">
          <h5>Rate the resolution</h5>
          <form method="POST" action="{{ route('feedback.store', $complaint) }}">
            @csrf
            <label class="form-label">Rating (1–5)</label>
            <select class="form-select mb-3" name="rating" required>
              <option value="">Select rating</option>
              @for($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" @selected($complaint->feedback?->rating == $i)>{{ $i }} / 5</option>
              @endfor
            </select>
            <label class="form-label">Feedback (optional)</label>
            <textarea class="form-control mb-3" name="comment" rows="3">{{ $complaint->feedback?->comment }}</textarea>
            <button class="btn btn-primary">Submit feedback</button>
          </form>
        </div>
      </div>
    @endif
  </div>

  <div class="col-lg-4">
    <div class="card cc-card">
      <div class="card-body">
        <h5 class="mb-3">Tracking timeline</h5>
        @if($complaint->statusHistories->isNotEmpty())
          @foreach($complaint->statusHistories as $history)
            <div class="timeline-item">
              <span class="timeline-dot done"></span>
              <div class="pb-2">
                <strong>{{ $history->new_status }}</strong>
                @if($history->old_status)
                  <span class="small text-muted">from {{ $history->old_status }}</span>
                @endif
                <div class="small text-muted">
                  {{ $history->created_at->format('d M Y, h:i A') }}
                  @if($history->changer)
                    · by {{ $history->changer->name }}
                  @endif
                </div>
                @if($history->remarks)
                  <div class="small mt-1">{{ $history->remarks }}</div>
                @endif
              </div>
            </div>
          @endforeach
        @else
          @foreach(['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed'] as $step)
            <div class="timeline-item">
              <span class="timeline-dot {{ array_search($complaint->status, ['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed']) >= array_search($step, ['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed']) ? 'done' : '' }}"></span>
              <div>
                <strong>{{ $step }}</strong>
                <div class="small text-muted">
                  @if($complaint->status === $step)Current status
                  @elseif(array_search($complaint->status, ['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed']) > array_search($step, ['Pending', 'Assigned', 'In Progress', 'Resolved', 'Closed']))Completed
                  @else Waiting
                  @endif
                </div>
              </div>
            </div>
          @endforeach
        @endif
        <div class="small text-muted mt-3">Created {{ $complaint->created_at->format('d M Y, h:i A') }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
