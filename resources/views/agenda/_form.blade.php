@php $f = fn($n,$l,$t='text') => print('<div class="mb-3"><label class="form-label">'.$l.'</label><input type="'.$t.'" name="'.$n.'" value="'.e(old($n, isset($agenda) ? ($n=='tanggal_kegiatan' ? $agenda->tanggal_kegiatan->format('Y-m-d') : $agenda->$n) : '')).'" class="form-control '.($errors->has($n)?'is-invalid':'').'">'.($errors->has($n)?'<div class="invalid-feedback">'.e($errors->first($n)).'</div>':'').'</div>'); @endphp
<div class="row"><div class="col-md-6">
  @php $f('nama_kegiatan','Nama Kegiatan'); $f('tanggal_kegiatan','Tanggal Kegiatan','date'); $f('lokasi','Lokasi'); $f('penyelenggara','Penyelenggara'); @endphp
</div><div class="col-md-6">
  <div class="mb-3"><label class="form-label">Gambar {{ isset($agenda) ? '(kosongkan jika tidak diganti)' : '' }}</label>
    <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    @if(isset($agenda) && $agenda->gambar)<img src="{{ asset('storage/'.$agenda->gambar) }}" class="img-thumbnail mt-2" style="height:90px">@endif</div>
  <div class="mb-3"><label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $agenda->deskripsi ?? '') }}</textarea></div>
</div></div>
<button class="btn btn-primary">Simpan</button> <a href="{{ route('agenda.index') }}" class="btn btn-secondary">Batal</a>
