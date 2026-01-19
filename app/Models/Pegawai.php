<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pegawai extends Model
{
    //supaya nama tabel tidak pakai s diakhir
    //protected $table = 'pegawai';

    //kolom id tidak bisa diisi manual
    use HasFactory;
    protected $guarded = ['id'];
}
