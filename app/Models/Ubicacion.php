<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Equipo;

class Ubicacion extends Model
{
    use HasFactory;

    protected $table = 'ubicaciones';
    protected $primaryKey = 'id_ubicacion';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nombre_area',
        'capacidad',
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'ubicacion_id', 'id_ubicacion');
    }
}
 