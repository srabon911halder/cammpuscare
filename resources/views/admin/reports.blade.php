@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<h1 class="page-title mb-4">Reports &amp; analytics</h1>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <span>Total complaints</span>
      <strong>{{ $totalComplaints }}</strong>
      <small>All statuses</small>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <span>Resolution rate</span>
      <strong>{{ $resolutionRate }}%</strong>
      <small>Resolved or closed</small>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <span>Avg. resolution time</span>
      <strong>{{ $averageHours !== null ? number_format($averageHours, 1) . 'h' : '—' }}</strong>
      <small>Based on resolved complaints</small>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <span>Avg. student rating</span>
      <strong>{{ $averageRating !== null ? number_format($averageRating, 1) . ' / 5' : '—' }}</strong>
      <small>{{ $feedbackCount }} feedback {{ $feedbackCount === 1 ? 'entry' : 'entries' }}</small>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-4">
    <div class="card cc-card h-100">
      <div class="card-body">
        <h5 class="mb-3">Complaints by status</h5>
        @if($byStatus->isNotEmpty())
          <canvas id="statusChart" height="220"></canvas>
        @else
          <p class="text-muted">No data yet.</p>
        @endif
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card cc-card h-100">
      <div class="card-body">
        <h5 class="mb-3">Complaints by category</h5>
        @if($byCategory->isNotEmpty())
          <canvas id="categoryChart" height="220"></canvas>
        @else
          <p class="text-muted">No data yet.</p>
        @endif
      </div>
    </div>
  </div>
  <div class="col-lg-3">
    <div class="card cc-card h-100">
      <div class="card-body">
        <h5 class="mb-3">By priority</h5>
        @if($byPriority->isNotEmpty())
          <canvas id="priorityChart" height="220"></canvas>
        @else
          <p class="text-muted">No data yet.</p>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-6">
    <div class="card cc-card h-100">
      <div class="card-body">
        <h5>Status breakdown</h5>
        @forelse($byStatus as $status => $count)
          <div class="d-flex justify-content-between border-bottom py-2">
            <span>{{ $status }}</span>
            <strong>{{ $count }}</strong>
          </div>
        @empty
          <p class="text-muted">No data yet.</p>
        @endforelse
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card cc-card h-100">
      <div class="card-body">
        <h5>Category breakdown</h5>
        @foreach($byCategory as $cat)
          <div class="d-flex justify-content-between border-bottom py-2">
            <span>{{ $cat->name }}</span>
            <strong>{{ $cat->complaints_count }}</strong>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>

<div class="card cc-card">
  <div class="card-body">
    <h5 class="mb-3">Maintenance staff workload &amp; performance</h5>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr>
            <th>Staff member</th>
            <th>Status</th>
            <th>Total assigned</th>
            <th>Active</th>
            <th>Resolved / Closed</th>
          </tr>
        </thead>
        <tbody>
          @forelse($staffPerformance as $staff)
            <tr>
              <td class="fw-semibold">{{ $staff->name }}</td>
              <td>
                @if($staff->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-danger-subtle text-danger">Inactive</span>
                @endif
              </td>
              <td>{{ $staff->total_assigned }}</td>
              <td>{{ $staff->active_count }}</td>
              <td>{{ $staff->resolved_count }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted py-3">No staff accounts found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const statusData = @json($byStatus);
  if (document.getElementById('statusChart') && Object.keys(statusData).length) {
    new Chart(document.getElementById('statusChart'), {
      type: 'doughnut',
      data: {
        labels: Object.keys(statusData),
        datasets: [{
          data: Object.values(statusData),
          backgroundColor: ['#f59e0b', '#3b82f6', '#6366f1', '#10b981', '#047857', '#ef4444']
        }]
      },
      options: { plugins: { legend: { position: 'bottom' } } }
    });
  }

  const categoryLabels = @json($byCategory->pluck('name'));
  const categoryCounts = @json($byCategory->pluck('complaints_count'));
  if (document.getElementById('categoryChart') && categoryLabels.length) {
    new Chart(document.getElementById('categoryChart'), {
      type: 'bar',
      data: {
        labels: categoryLabels,
        datasets: [{
          label: 'Complaints',
          data: categoryCounts,
          backgroundColor: '#2563eb',
          borderRadius: 6
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
      }
    });
  }

  const priorityData = @json($byPriority);
  if (document.getElementById('priorityChart') && Object.keys(priorityData).length) {
    new Chart(document.getElementById('priorityChart'), {
      type: 'doughnut',
      data: {
        labels: Object.keys(priorityData),
        datasets: [{
          data: Object.values(priorityData),
          backgroundColor: ['#94a3b8', '#3b82f6', '#f97316', '#dc2626']
        }]
      },
      options: { plugins: { legend: { position: 'bottom' } } }
    });
  }
});
</script>
@endpush
