<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{min-height:100vh;background:linear-gradient(135deg,#4f46e5,#7c3aed);display:flex;align-items:center}</style></head>
<body><div class="container"><div class="row justify-content-center"><div class="col-md-5 col-lg-4">
<div class="card shadow border-0"><div class="card-body p-4">
  <h4 class="text-center mb-1">Login</h4><p class="text-center text-muted small">Rekayasa Web | SI UNPAM</p>
  <form method="POST" action="{{ route('login.post') }}">@csrf
    <div class="mb-3"><label class="form-label">Username</label>
      <input name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
      @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label">Password</label>
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
      @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="form-check mb-3"><input type="checkbox" name="remember" class="form-check-input" id="r"><label for="r" class="form-check-label">Ingat saya</label></div>
    <button class="btn btn-primary w-100">Login</button>
  </form>
  <a href="{{ route('home') }}" class="d-block text-center mt-3 small">← Kembali ke beranda</a>
</div></div></div></div></div></body></html>
