<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AvailableMonth extends Model
{
    protected $table = 'available_month';

    public $timestamps = false;

    protected $fillable = [
        'installment_id',
        'month',
        'description',
        'nominal'
    ];
    public function instalment(){
        return $this->belongsTo(Instalment::class, 'installment_id');
    }
    public function applyment(){
        return $this->hasMany(Applyment::class, 'available_month_id');
    }
}
