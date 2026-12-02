<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applyment extends Model
{
    public $timestamps = false;
    protected $table = 'installment_apply_societies';
    protected $fillable = [
        'notes',
        'available_month_id',
        'date',
        'society_id',
        'installment_id',
    ];

    public function society(){
        return $this->belongsTo(Society::class, 'society_id');
    }
    public function availableMonth(){
        return $this->belongsTo(AvailableMonth::class, 'available_month_id');
    }
    public function instalment(){
        return $this->belongsTo(Instalment::class, 'installment_id');
    }
    public function status(){
        return $this->belongsTo(ApplymentStatus::class, 'installment_apply_societies_id');
    }
}
