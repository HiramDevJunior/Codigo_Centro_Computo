<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Equipo;

class Mantenimiento extends Model
{
    use HasFactory;

    protected $table = 'mantenimientos';
    protected $primaryKey = 'id_mantenimiento';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_equipo',
        'tipo_mantenimiento',
        'descripcion_falla',
        'acciones_realizadas',
        'fecha_mantenimiento',
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'id_equipo', 'id_equipo');
    }
}
