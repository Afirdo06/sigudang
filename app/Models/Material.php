<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;

    protected $fillable = ['code', 'name', 'unit', 'min_stock'];

    public function transactions()
    {
        return $this->hasMany(StockTransaction::class);
    }

    /** Stok = total masuk - total keluar, hanya yang sudah disetujui. */
    public function stock(string $plant): float
    {
        return round((float) $this->transactions()
            ->where('plant', $plant)
            ->where('status', 'disetujui')
            ->selectRaw("COALESCE(SUM(CASE WHEN type = 'masuk' THEN quantity ELSE -quantity END), 0) AS total")
            ->value('total'), 2);
    }
}
