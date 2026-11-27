<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ejemplar extends Model
{
    use HasFactory;

    public function ejemplarUsuarios()
    {
        return $this->hasMany(ejemplar_usuario::class);
    }

    public function libro()
    {
        return $this->belongsTo(libro::class);
    }

    protected $fillable = [
        'codigo',
        'localizacion',
        'libro_id',
    ];
}
