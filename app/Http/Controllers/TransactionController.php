<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Material;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $transactions = StockTransaction::with(['material', 'user', 'approver'])
            ->when($user->role === 'staf', fn ($q) => $q->where('user_id', $user->id))
            ->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    public function create(string $type)
    {
        $materials = Material::orderBy('name')->get();

        return view('transactions.create', compact('type', 'materials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['masuk', 'keluar'])],
            'material_id' => ['required', 'exists:materials,id'],
            'plant' => ['required', Rule::in(config('gudang.plants'))],
            'quantity' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:999999999'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'party' => ['required', 'string', 'max:255'],
            'batch_no' => ['nullable', 'string', 'max:50'],
            'expiry_date' => ['nullable', 'date'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $material = Material::findOrFail($data['material_id']);

        if ($data['type'] === 'keluar') {
            $this->ensureEnoughStock($material, $data['plant'], (float) $data['quantity']);
        }

        StockTransaction::create($data + ['user_id' => $request->user()->id]);
        ActivityLog::record('input', "Input bahan {$data['type']}: {$material->name} {$data['quantity']} {$material->unit} ({$data['plant']})");

        return redirect()->route('transactions.index')->with('status', 'Tersimpan, menunggu persetujuan manajer.');
    }

    public function approve(Request $request, StockTransaction $transaction)
    {
        DB::transaction(function () use ($request, $transaction) {
            // Kunci baris bahan supaya dua persetujuan tidak membuat stok minus
            $material = Material::lockForUpdate()->findOrFail($transaction->material_id);
            $current = $this->pending($transaction);

            if ($current->type === 'keluar') {
                $this->ensureEnoughStock($material, $current->plant, $current->quantity);
            }

            $current->forceFill([
                'status' => 'disetujui',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ])->save();

            ActivityLog::record('setujui', "Menyetujui transaksi #{$current->id} ({$current->type} {$material->name})");
        });

        return back()->with('status', 'Transaksi disetujui.');
    }

    public function reject(Request $request, StockTransaction $transaction)
    {
        $data = $request->validate(['reject_reason' => ['required', 'string', 'max:255']]);

        DB::transaction(function () use ($request, $transaction, $data) {
            $current = $this->pending($transaction);
            $current->forceFill($data + [
                'status' => 'ditolak',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ])->save();

            ActivityLog::record('tolak', "Menolak transaksi #{$current->id}: {$data['reject_reason']}");
        });

        return back()->with('status', 'Transaksi ditolak.');
    }

    private function pending(StockTransaction $transaction): StockTransaction
    {
        $current = StockTransaction::lockForUpdate()->findOrFail($transaction->id);

        if ($current->status !== 'menunggu') {
            throw ValidationException::withMessages(['status' => 'Transaksi ini sudah diproses.']);
        }

        return $current;
    }

    private function ensureEnoughStock(Material $material, string $plant, float $quantity): void
    {
        $stock = $material->stock($plant);

        if (round($quantity, 2) > $stock) {
            throw ValidationException::withMessages([
                'quantity' => "Stok {$material->name} di {$plant} tidak cukup. Tersedia {$stock} {$material->unit}.",
            ]);
        }
    }
}
