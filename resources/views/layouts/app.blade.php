<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · CampusCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/campuscare.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark cc-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ auth()->check() ? route('dashboard') : route('login') }}">CampusCare</a>
    @auth
    @php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('complaints.index') }}">Complaints</a></li>
        @if(auth()->user()->role === 'student')
          <li class="nav-item"><a class="nav-link" href="{{ route('complaints.create') }}">Submit Complaint</a></li>
        @endif
        @if(auth()->user()->role === 'admin')
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.complaints') }}">Manage Complaints</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.users') }}">Users</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories') }}">Categories</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.reports') }}">Reports</a></li>
        @endif
        @if(auth()->user()->role === 'staff')
          <li class="nav-item"><a class="nav-link" href="{{ route('staff.tasks') }}">My Tasks</a></li>
        @endif
      </ul>
      <div class="d-flex align-items-center gap-3 text-white">
        <a href="{{ route('dashboard') }}#notifications" class="btn btn-sm btn-outline-light position-relative">
          Notifications
          @if($unreadCount > 0)
            <span class="badge rounded-pill bg-danger ms-1">{{ $unreadCount }}</span>
          @endif
        </a>
        <span class="small">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-light">Logout</button></form>
      </div>
    </div>
    @endauth
  </div>
</nav>
<main class="container py-4">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if($errors->any())
    <div class="alert alert-danger">
      <strong>Please check the form:</strong>
      <ul class="mb-0">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    </div>
  @endif
  @yield('content')
</main>
<footer class="container text-center text-muted small py-4">CampusCare · Smart Campus Complaint &amp; Maintenance Management</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
