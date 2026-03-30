<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Autor extends Model
{
    protected $table = 'autores'; // 👈 IMPORTANTE

    protected $fillable = ['nombre'];

    public function libros()
    {
        return $this->hasMany(Libro::class);
    }
}