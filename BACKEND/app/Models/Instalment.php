<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instalment extends Model
{
    public $timestamps = false;
    protected $table = 'installment';

    protected $fillable = [
        'brand_id',
        'cars',
        'description',
        'price',
    ];
    public function brand(){
        return $this->belongsTo(Brand::class, 'brand_id');
    }
    public function available_month(){
        return $this->hasMany(AvailableMonth::class, 'installment_id');
    }
    public function applyment(){
        return $this->hasMany(Applyment::class, 'installment_id');
    }
}
