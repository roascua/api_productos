<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
    ];
// relacion de uno a mucho con productos
   public function productos() {
    return $this->hasMany(Producto::class);
}

}
