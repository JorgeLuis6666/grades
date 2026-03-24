<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name'];

    // Relación: Una materia tiene muchas actividades
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
}
