<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $plants = config('gudang.plants');
        $totals = StockTransaction::where('status', 'disetujui')
            ->selectRaw("material_id, plant, SUM(CASE WHEN type = 'masuk' THEN quantity ELSE -quantity END) AS total")
            ->groupBy('material_id', 'plant')
            ->get()
            ->groupBy('material_id');

        $stocks = Material::orderBy('name')->get()->map(function ($material) use ($totals, $plants) {
            $byPlant = ($totals[$material->id] ?? collect())->pluck('total', 'plant');
            $perPlant = collect($plants)->mapWithKeys(fn ($p) => [$p => (float) ($byPlant[$p] ?? 0)]);

            return ['material' => $material, 'plants' => $perPlant, 'total' => $perPlant->sum()];
        });

        $pending = StockTransaction::where('status', 'menunggu')
            ->when($request->user()->role === 'staf', fn ($q) => $q->where('user_id', $request->user()->id))
            ->count();

        return view('dashboard', compact('plants', 'stocks', 'pending'));
    }
}
