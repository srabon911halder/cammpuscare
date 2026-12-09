@extends('layouts.app')
@section('title','Submit Complaint')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8"><div class="mb-4"><p class="eyebrow mb-1">STUDENT SERVICES</p><h1 class="page-title">Submit a complaint</h1><p class="text-muted">Describe the issue clearly so the maintenance team can resolve it.</p></div>
<div class="card cc-card"><div class="card-body p-4"><form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">@csrf
<div class="mb-3"><label class="form-label">Issue title *</label><input class="form-control" name="title" maxlength="150" value="{{ old('title') }}" placeholder="e.g. Broken classroom chair" required></div>
<div class="mb-3"><label class="form-label">Category *</label><select class="form-select" name="category_id" required><option value="">Select category</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" @selected(old('category_id')==$cat->id)>{{ $cat->name }}</option>@endforeach</select></div>
<div class="mb-3"><label class="form-label">Campus location *</label><input class="form-control" name="location" value="{{ old('location') }}" placeholder="Building, floor, room number" required></div>
<div class="mb-3"><label class="form-label">Description *</label><textarea class="form-control" name="description" rows="5" minlength="10" maxlength="3000" required>{{ old('description') }}</textarea></div>
<div class="mb-4"><label class="form-label">Photo (optional, max 5 MB)</label><input class="form-control" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp"><div class="form-text">JPG, PNG or WEBP.</div></div>
<button class="btn btn-primary px-4">Submit complaint</button> <a href="{{ route('dashboard') }}" class="btn btn-light">Cancel</a>
</form></div></div></div></div>
@endsection
