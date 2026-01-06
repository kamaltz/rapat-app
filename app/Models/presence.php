<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presence extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kegiatan',
        'slug',
        'tgl_kegiatan',
        'status',
    ];

    protected $casts = [
        'tgl_kegiatan' => 'datetime',
    ];

    public function documentations()
    {
        return $this->hasMany(Documentation::class);
    }

}
