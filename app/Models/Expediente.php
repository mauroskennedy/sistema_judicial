<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expediente extends Model
{
    use HasFactory;
     protected $fillable = [
        'numero_libro',
        'user_id',
        'tipo_id',
        'estado_id',
        'despacho_id',
        'fecha',
    ];

    // Relaciones
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }

    public function despacho()
    {
        return $this->belongsTo(Despacho::class);
    }


    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }
}
