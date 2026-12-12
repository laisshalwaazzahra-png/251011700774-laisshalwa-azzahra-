<!DOCTYPE html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Agenda Kegiatan')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>body{background:#f4f6fb}.navbar{background:linear-gradient(90deg,#4f46e5,#7c3aed)}.thumb{width:64px;height:48px;object-fit:cover;border-radius:6px}</style>
</head><body>
<nav class="navbar navbar-expand-md navbar-dark mb-4"><div class="container">
  <a class="navbar-brand fw-bold" href="{{ route('home') }}">📅 Agenda Kegiatan</a>
  <div class="ms-auto d-flex align-items-center gap-2 text-white">
    <a class="btn btn-sm btn-outline-light" href="{{ route('home') }}">Beranda</a>
    <span class="d-none d-md-inline small">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-light">Logout</button></form>
  </div></div></nav>
<div class="container pb-5">
  @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
  @yield('content')
</div>
<footer class="text-center text-muted small pb-4">© 2026 Laisshalwa Azzahra – 251011700774 | Rekayasa Web SI UNPAM</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
@stack('scripts')
</body></html>
