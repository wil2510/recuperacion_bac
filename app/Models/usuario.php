<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class usuario extends Model
{
    use HasFactory;

    protected $appends = ['nombre'];

    public function ejemplarUsuarios()
    {
        return $this->hasMany(ejemplar_usuario::class);
    }

    public function getNombreAttribute(): ?string
    {
        return $this->attributes['name'] ?? null;
    }

    protected $fillable = [
        'name',
        'cedula',
        'correo',
        'celular',
    ];
}
