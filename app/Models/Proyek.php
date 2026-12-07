<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Proyek extends Model {
    protected $table = 'proyek';
    protected $fillable = [
        'nama_proyek', 'lokasi', 'nilai_kontrak', 'tanggal_mulai', 
        'tanggal_estimasi_selesai', 'status', 'progress', 'pic_id'
    ];

    public function pekerjaan() {
        return $this->hasMany(Pekerjaan::class);
    }
    public function pic() {
        return $this->belongsTo(User::class, 'pic_id');
    }
}