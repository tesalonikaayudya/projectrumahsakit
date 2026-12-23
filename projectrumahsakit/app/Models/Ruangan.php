<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ruangan extends Model
{
    use HasFactory;
    protected $table = 'ruangans';
    protected $primarykey = 'id';
    protected $fillable = ['kodeRuangan', 'namaRuangan', 'dayaTampung', 'lokasi'];



}
