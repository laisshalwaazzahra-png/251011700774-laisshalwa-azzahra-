@extends('layouts.app')
@section('title','Data Agenda Kegiatan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h4 class="mb-0">Data Agenda Kegiatan</h4>
    <div><a href="{{ route('agenda.create') }}" class="btn btn-primary">+ Tambah Data</a>
    <a href="{{ route('agenda.pdf') }}" target="_blank" class="btn btn-danger">Export PDF</a></div>
  </div>
  <div class="table-responsive"><table id="tbl" class="table table-striped table-hover align-middle w-100">
    <thead><tr><th>No</th><th>ID Agenda</th><th>Gambar</th><th>Nama Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Penyelenggara</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach($agendas as $a)
      <tr><td>{{ $loop->iteration }}</td><td>{{ $a->kode }}</td>
        <td>@if($a->gambar)<img class="thumb" src="{{ asset('storage/'.$a->gambar) }}">@else<span class="text-muted small">-</span>@endif</td>
        <td>{{ $a->nama_kegiatan }}</td><td data-order="{{ $a->tanggal_kegiatan->format('Y-m-d') }}">{{ $a->tanggal_kegiatan->format('d-m-Y') }}</td>
        <td>{{ $a->lokasi }}</td><td>{{ $a->penyelenggara }}</td>
        <td class="text-nowrap">
          <a href="{{ route('agenda.show',$a) }}" class="btn btn-sm btn-info text-white">Detail</a>
          <a href="{{ route('agenda.edit',$a) }}" class="btn btn-sm btn-success">Edit</a>
          <form action="{{ route('agenda.destroy',$a) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form>
        </td></tr>
    @endforeach
    </tbody></table></div>
</div></div>
@endsection
@push('scripts')<script>$('#tbl').DataTable({language:{url:'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'}});</script>@endpush
