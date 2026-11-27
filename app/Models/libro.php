<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class libro extends Model
{
    use HasFactory;

    public function ejemplar(){
        return $this->hasMany('App\Models\ejemplar');
    }

    protected $fillable = [
        'codigo',
        'editorial',
        'autor',
        'titulo',
        'imagen_url',
        'imagen_public_id',
    ];
}