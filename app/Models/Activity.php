<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    // Esto permite que Laravel guarde datos masivamente (en el método store)
    protected $fillable = ['subject_id', 'type', 'grade', 'date', 'note'];

    // Relación: Una actividad pertenece a una materia
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
