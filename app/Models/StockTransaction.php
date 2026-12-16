<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockTransaction extends Model
{
    // status, approved_by, dan approved_at sengaja tidak fillable
    protected $fillable = [
        'material_id', 'user_id', 'type', 'plant', 'quantity', 'date',
        'party', 'batch_no', 'expiry_date', 'note',
    ];

    protected $casts = [
        'date' => 'date',
        'expiry_date' => 'date',
        'approved_at' => 'datetime',
        'quantity' => 'float',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class)->withTrashed();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
