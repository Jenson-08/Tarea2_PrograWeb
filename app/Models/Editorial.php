<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Editorial extends Model
{
    protected $table = 'editoriales'; // 👈 IMPORTANTE

    protected $fillable = ['nombre'];

    public function libros()
    {
        return $this->hasMany(Libro::class);
    }
}