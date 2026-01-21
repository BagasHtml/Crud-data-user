<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    protected $table = "table_data";
    public $timestamps = false;
    protected $fillable = [
        "nama",
        "umur",
        "alamat",
        "no_telp"
    ];
}
