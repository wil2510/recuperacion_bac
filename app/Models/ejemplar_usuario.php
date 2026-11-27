<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ejemplar_usuario extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'ejemplar_id',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'date:Y-m-d',
    ];

    public function usuario()
    {
        return $this->belongsTo(usuario::class);
    }

    public function ejemplar()
    {
        return $this->belongsTo(ejemplar::class);
    }
}
