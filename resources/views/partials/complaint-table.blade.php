<div class="table-responsive">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>Complaint ID</th>
        <th>Issue</th>
        <th>Category</th>
        <th>Priority</th>
        <th>Assigned Staff</th>
        <th>Status</th>
        <th>Submitted</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      @forelse($complaints as $c)
        <tr>
          <td class="fw-semibold">{{ $c->complaint_code }}</td>
          <td>{{ $c->title }}</td>
          <td>{{ $c->category?->name }}</td>
          <td>{{ $c->priority }}</td>
          <td>{{ $c->staff?->name ?? 'Unassigned' }}</td>
          <td><span class="status status-{{ \Illuminate\Support\Str::slug($c->status) }}">{{ $c->status }}</span></td>
          <td>{{ $c->created_at->format('d M Y') }}</td>
          <td><a class="btn btn-sm btn-light" href="{{ route('complaints.show', $c) }}">Details</a></td>
        </tr>
      @empty
        <tr><td colspan="8" class="text-center text-muted py-4">No complaints found yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
