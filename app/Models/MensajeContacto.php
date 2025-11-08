<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // ✅ Importación correcta
use Illuminate\Database\Eloquent\Model;

class MensajeContacto extends Model
{
    use HasFactory; // ✅ Usa el trait ya importado

    // Campos que se pueden guardar masivamente
    protected $fillable = ['nombre', 'correo', 'mensaje'];
}
