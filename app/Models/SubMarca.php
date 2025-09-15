<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubMarca extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status', 'marca_id'];


    public function marca(){
        return $this->belongsTo(Marca::class);
    }

}
