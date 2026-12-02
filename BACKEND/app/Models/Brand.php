<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'brand';
    protected $fillable = [
        'brand'
    ];
    public function instalment(){
        return $this->hasMany(Brand::class, 'brand_id');
    }
}
