<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Agenda extends Model
{
    protected $table = 'agendas';
    protected $primaryKey = 'id_agenda';
    protected $fillable = ['gambar','nama_kegiatan','tanggal_kegiatan','lokasi','penyelenggara','deskripsi'];
    protected $casts = ['tanggal_kegiatan' => 'date'];
    public function getKodeAttribute() { return 'AGD-'.str_pad($this->id_agenda, 3, '0', STR_PAD_LEFT); }
}
