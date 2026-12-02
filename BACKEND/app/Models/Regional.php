<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Regional extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'province',
        'district',
    ];
    public function society(){
        return $this->hasMany(Society::class, 'regional_id');
    }
}
