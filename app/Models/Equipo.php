<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Ubicacion;
use App\Models\Mantenimiento;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';
    protected $primaryKey = 'id_equipo';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'tipo_equipo',
        'num_serie',
        'marca',
        'modelo',
        'caracteristicas',
        'estado',
        'ubicacion_id',
    ];

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'ubicacion_id', 'id_ubicacion');
    }

    public function mantenimientos()
    {
        return $this->hasMany(Mantenimiento::class, 'id_equipo', 'id_equipo');
    }
}
