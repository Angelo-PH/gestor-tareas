<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $fillable = ['titulo','descripcion','estado','user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
