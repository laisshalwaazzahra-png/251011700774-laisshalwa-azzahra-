<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{font-family:sans-serif;font-size:12px}h2,p{text-align:center;margin:2px}
table{width:100%;border-collapse:collapse;margin-top:14px}th,td{border:1px solid #333;padding:6px}th{background:#e5e7eb}
</style></head><body>
<h2>LAPORAN DATA AGENDA KEGIATAN</h2><p>Universitas Pamulang – Sistem Informasi</p><p>Dicetak: {{ now()->format('d-m-Y H:i') }}</p>
<table><thead><tr><th>No</th><th>ID Agenda</th><th>Nama Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Penyelenggara</th></tr></thead><tbody>
@foreach($agendas as $a)<tr><td>{{ $loop->iteration }}</td><td>{{ $a->kode }}</td><td>{{ $a->nama_kegiatan }}</td><td>{{ $a->tanggal_kegiatan->format('d-m-Y') }}</td><td>{{ $a->lokasi }}</td><td>{{ $a->penyelenggara }}</td></tr>@endforeach
</tbody></table></body></html>
