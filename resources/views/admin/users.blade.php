@extends('layouts.app')
@section('title', 'Users')
@section('content')
<h1 class="page-title mb-4">User management</h1>

<div class="card cc-card mb-4">
  <div class="card-body p-4">
    <h5>Create maintenance staff account</h5>
    <form method="POST" action="{{ route('admin.users.create') }}" class="row g-2">
      @csrf
      <div class="col-md-3"><input class="form-control" name="name" placeholder="Full name" required></div>
      <div class="col-md-3"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
      <div class="col-md-2"><input class="form-control" name="phone" placeholder="Phone"></div>
      <div class="col-md-2"><input class="form-control" type="password" name="password" placeholder="Password" required></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Create staff</button></div>
    </form>
  </div>
</div>

<div class="card cc-card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Student ID</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td class="fw-semibold">{{ $u->name }}</td>
              <td>{{ $u->email }}</td>
              <td>{{ $u->phone ?? '—' }}</td>
              <td>{{ ucfirst($u->role) }}</td>
              <td>{{ $u->student_id ?? '—' }}</td>
              <td>
                @if($u->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-danger-subtle text-danger">Inactive</span>
                @endif
              </td>
              <td class="text-end">
                @if($u->role === 'staff')
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#editStaffModal{{ $u->id }}"
                  >Edit</button>
                  <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                      {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                  </form>
                @else
                  <span class="text-muted small">—</span>
                @endif
              </td>
            </tr>

            @if($u->role === 'staff')
              <div class="modal fade" id="editStaffModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                  <form method="POST" action="{{ route('admin.users.update', $u) }}" class="modal-content">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                      <h5 class="modal-title">Edit staff account</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input class="form-control" name="name" value="{{ $u->name }}" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="{{ $u->email }}" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input class="form-control" name="phone" value="{{ $u->phone }}">
                      </div>
                      <div class="mb-0">
                        <label class="form-label">New password (optional)</label>
                        <input class="form-control" type="password" name="password" placeholder="Leave blank to keep current password">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                      <button class="btn btn-primary">Save changes</button>
                    </div>
                  </form>
                </div>
              </div>
            @endif
          @endforeach
        </tbody>
      </table>
    </div>
    {{ $users->links() }}
  </div>
</div>
@endsection
