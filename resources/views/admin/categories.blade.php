@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<h1 class="page-title mb-4">Complaint categories</h1>

<div class="card cc-card mb-4">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.categories.create') }}" class="row g-2">
      @csrf
      <div class="col-md-4"><input class="form-control" name="name" placeholder="Category name" required></div>
      <div class="col-md-6"><input class="form-control" name="description" placeholder="Description"></div>
      <div class="col-md-2"><button class="btn btn-primary w-100">Add category</button></div>
    </form>
  </div>
</div>

<div class="card cc-card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Category</th>
            <th>Description</th>
            <th>Complaints</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($categories as $c)
            <tr>
              <td class="fw-semibold">{{ $c->name }}</td>
              <td>{{ $c->description ?? '—' }}</td>
              <td>{{ $c->complaints_count }}</td>
              <td>
                @if($c->is_active)
                  <span class="badge bg-success-subtle text-success">Active</span>
                @else
                  <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                @endif
              </td>
              <td class="text-end">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#editCategoryModal{{ $c->id }}"
                >Edit</button>
                <form method="POST" action="{{ route('admin.categories.toggle', $c) }}" class="d-inline">
                  @csrf
                  @method('PATCH')
                  <button class="btn btn-sm {{ $c->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                    {{ $c->is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.categories.delete', $c) }}" class="d-inline" onsubmit="return confirm('Delete this category?');">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger" @disabled($c->complaints_count > 0) title="{{ $c->complaints_count > 0 ? 'Cannot delete category with existing complaints' : 'Delete category' }}">
                    Delete
                  </button>
                </form>
              </td>
            </tr>

            <div class="modal fade" id="editCategoryModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
              <div class="modal-dialog">
                <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="modal-content">
                  @csrf
                  @method('PUT')
                  <div class="modal-header">
                    <h5 class="modal-title">Edit category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <div class="mb-3">
                      <label class="form-label">Category name</label>
                      <input class="form-control" name="name" value="{{ $c->name }}" required>
                    </div>
                    <div class="mb-0">
                      <label class="form-label">Description</label>
                      <input class="form-control" name="description" value="{{ $c->description }}">
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary">Save changes</button>
                  </div>
                </form>
              </div>
            </div>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
