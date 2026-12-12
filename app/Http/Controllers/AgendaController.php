<?php
namespace App\Http\Controllers;
use App\Models\Agenda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class AgendaController extends Controller
{
    private function rules(bool $create): array
    {
        return [
            'gambar' => [$create ? 'required' : 'nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'nama_kegiatan' => 'required|string|max:150',
            'tanggal_kegiatan' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ];
    }
    private array $msg = [
        'required'=>':attribute wajib diisi.','image'=>':attribute harus berupa gambar.','mimes'=>':attribute harus berformat jpg, jpeg, png, atau webp.',
        'max'=>':attribute melebihi batas maksimal.','date'=>':attribute harus berupa tanggal yang valid.',
    ];
    public function index() { return view('agenda.index', ['agendas'=>Agenda::orderByDesc('id_agenda')->get()]); }
    public function create() { return view('agenda.create'); }
    public function store(Request $r)
    {
        $d = $r->validate($this->rules(true), $this->msg);
        $d['gambar'] = $r->file('gambar')->store('agenda','public');
        Agenda::create($d);
        return redirect()->route('agenda.index')->with('success','Data agenda berhasil ditambahkan.');
    }
    public function show(Agenda $agenda) { return view('agenda.show', compact('agenda')); }
    public function edit(Agenda $agenda) { return view('agenda.edit', compact('agenda')); }
    public function update(Request $r, Agenda $agenda)
    {
        $d = $r->validate($this->rules(false), $this->msg);
        if ($r->hasFile('gambar')) {
            if ($agenda->gambar) Storage::disk('public')->delete($agenda->gambar);
            $d['gambar'] = $r->file('gambar')->store('agenda','public');
        } else unset($d['gambar']);
        $agenda->update($d);
        return redirect()->route('agenda.index')->with('success','Data agenda berhasil diperbarui.');
    }
    public function destroy(Agenda $agenda)
    {
        if ($agenda->gambar) Storage::disk('public')->delete($agenda->gambar);
        $agenda->delete();
        return redirect()->route('agenda.index')->with('success','Data agenda berhasil dihapus.');
    }
    public function pdf()
    {
        $agendas = Agenda::orderBy('tanggal_kegiatan')->get();
        return Pdf::loadView('agenda.pdf', compact('agendas'))->setPaper('a4','landscape')->stream('laporan-agenda-kegiatan.pdf');
    }
}
