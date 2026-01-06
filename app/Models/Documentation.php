<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Documentation extends Model
{
    use HasFactory;

    protected $fillable = ['presence_id', 'title', 'description', 'file'];

    public function presence()
    {
        return $this->belongsTo(Presence::class);
    }
}
