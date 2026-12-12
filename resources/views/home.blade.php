<!DOCTYPE html>
<html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Agenda Kegiatan Kampus</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>body{background:#f4f6fb}.hero{background:linear-gradient(135deg,#4f46e5,#7c3aed);color:#fff;padding:80px 0 60px}
.card{border:0;border-radius:14px;box-shadow:0 4px 14px rgba(0,0,0,.08);transition:.2s}.card:hover{transform:translateY(-4px)}
.cover{height:190px;object-fit:cover}.ph{height:190px;background:linear-gradient(135deg,#c7d2fe,#ddd6fe);display:flex;align-items:center;justify-content:center;font-size:48px}</style>
</head><body>
<nav class="navbar navbar-dark position-absolute w-100"><div class="container">
  <span class="navbar-brand fw-bold">📅 Agenda Kegiatan</span>
  @auth <a class="btn btn-light btn-sm" href="{{ route('agenda.index') }}">Dashboard</a>
  @else <a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login Admin</a> @endauth
</div></nav>
<header class="hero text-center"><div class="container">
  <h1 class="fw-bold">Agenda Kegiatan Kampus</h1>
  <p class="lead">Temukan {{ $total }} kegiatan seminar, workshop, dan acara terbaru.</p>
  <form class="row g-2 justify-content-center" method="GET"><div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control form-control-lg" placeholder="Cari kegiatan, lokasi, penyelenggara..."></div>
  <div class="col-auto"><button class="btn btn-warning btn-lg">Cari</button></div></form>
</div></header>
<main class="container my-5"><div class="row g-4">
@forelse($agendas as $a)
  <div class="col-md-6 col-lg-4"><div class="card h-100">
    @if($a->gambar)<img class="card-img-top cover" src="{{ asset('storage/'.$a->gambar) }}" alt="{{ $a->nama_kegiatan }}" style="border-radius:14px 14px 0 0">
    @else<div class="ph" style="border-radius:14px 14px 0 0">🎓</div>@endif
    <div class="card-body">
      <span class="badge bg-primary mb-2">{{ $a->tanggal_kegiatan->translatedFormat('d F Y') }}</span>
      <h5 class="card-title">{{ $a->nama_kegiatan }}</h5>
      <p class="text-muted small mb-1">📍 {{ $a->lokasi }}</p>
      <p class="text-muted small mb-2">🏛️ {{ $a->penyelenggara }}</p>
      <p class="card-text small">{{ \Illuminate\Support\Str::limit($a->deskripsi, 90) }}</p>
    </div></div></div>
@empty
  <div class="col-12 text-center text-muted py-5">Belum ada agenda yang ditemukan.</div>
@endforelse
</div><div class="mt-4 d-flex justify-content-center">{{ $agendas->links('pagination::bootstrap-5') }}</div></main>
<footer class="text-center text-muted small pb-4">© 2026 Laisshalwa Azzahra – 251011700774 | Rekayasa Web SI UNPAM</footer>
</body></html>
