<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    use HasFactory;

    protected $table = 'dokters';
    protected $primarykey = 'id';

    protected $fillable =[
        'idDokter','namaDokter','tanggalLahir','spesialisasi','lokasiPraktik','jamPraktik'
    ];
}
