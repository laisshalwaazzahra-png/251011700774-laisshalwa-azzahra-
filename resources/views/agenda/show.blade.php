@extends('layouts.app')
@section('title','Detail Agenda')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body"><div class="row">
  <div class="col-md-4">@if($agenda->gambar)<img src="{{ asset('storage/'.$agenda->gambar) }}" class="img-fluid rounded">@else<div class="text-muted">Tidak ada gambar</div>@endif</div>
  <div class="col-md-8"><h4>{{ $agenda->nama_kegiatan }}</h4>
    <table class="table table-sm"><tr><th width="160">ID Agenda</th><td>{{ $agenda->kode }}</td></tr>
    <tr><th>Tanggal</th><td>{{ $agenda->tanggal_kegiatan->translatedFormat('l, d F Y') }}</td></tr>
    <tr><th>Lokasi</th><td>{{ $agenda->lokasi }}</td></tr><tr><th>Penyelenggara</th><td>{{ $agenda->penyelenggara }}</td></tr>
    <tr><th>Deskripsi</th><td>{{ $agenda->deskripsi ?: '-' }}</td></tr></table>
    <a href="{{ route('agenda.index') }}" class="btn btn-secondary">Kembali</a></div>
</div></div></div>
@endsection
