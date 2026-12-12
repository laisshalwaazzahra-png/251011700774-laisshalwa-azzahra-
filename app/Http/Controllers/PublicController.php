<?php
namespace App\Http\Controllers;
use App\Models\Agenda;
use Illuminate\Http\Request;
class PublicController extends Controller
{
    public function index(Request $r)
    {
        $q = Agenda::query();
        if ($s = $r->q) $q->where(fn($w) => $w->where('nama_kegiatan','like',"%$s%")->orWhere('lokasi','like',"%$s%")->orWhere('penyelenggara','like',"%$s%"));
        return view('home', ['agendas' => $q->orderBy('tanggal_kegiatan')->paginate(9)->withQueryString(), 'total' => Agenda::count()]);
    }
}
