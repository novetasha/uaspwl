<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pekerjaan extends Model {
    protected $table = 'pekerjaan';
    protected $fillable = ['proyek_id', 'nama_pekerjaan', 'is_selesai'];

    public function proyek() {
        return $this->belongsTo(Proyek::class);
    }
}