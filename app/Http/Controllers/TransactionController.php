<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Material;
use App\Models\StockTransaction;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $baseQuery = $this->filteredQuery($request, $filters);

        $summaryRow = (clone $baseQuery)
            ->reorder()
            ->selectRaw("
                COUNT(*) AS total_count,
                COALESCE(SUM(CASE WHEN type = 'masuk' THEN quantity ELSE 0 END), 0) AS total_in,
                COALESCE(SUM(CASE WHEN type = 'keluar' THEN quantity ELSE 0 END), 0) AS total_out,
                SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) AS pending_count,
                SUM(CASE WHEN status = 'disetujui' THEN 1 ELSE 0 END) AS approved_count,
                SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) AS rejected_count
            ")
            ->first();

        $summary = [
            'total_count' => (int) ($summaryRow->total_count ?? 0),
            'total_in' => (float) ($summaryRow->total_in ?? 0),
            'total_out' => (float) ($summaryRow->total_out ?? 0),
            'pending_count' => (int) ($summaryRow->pending_count ?? 0),
            'approved_count' => (int) ($summaryRow->approved_count ?? 0),
            'rejected_count' => (int) ($summaryRow->rejected_count ?? 0),
        ];

        $transactions = $baseQuery
            ->with(['material', 'user', 'approver'])
            ->latest('date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $materials = Material::withTrashed()->orderBy('name')->get();
        $users = $request->user()->role === 'staf'
            ? collect()
            : User::withTrashed()->orderBy('name')->get(['id', 'name', 'role']);

        return view('transactions.index', compact('transactions', 'materials', 'users', 'filters', 'summary'));
    }

    public function export(Request $request, string $format)
    {
        $filters = $this->validatedFilters($request);
        $items = $this->filteredQuery($request, $filters)
            ->with(['material', 'user', 'approver'])
            ->latest('date')
            ->latest('id')
            ->get();

        $filterLabels = $this->describeFilters($filters);
        $timestamp = now()->format('Ymd_His');

        ActivityLog::record(
            'ekspor-laporan',
            'Mengekspor laporan transaksi ke '.strtoupper($format)." ({$items->count()} data)"
        );

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('transactions.report-pdf', [
                'transactions' => $items,
                'filterLabels' => $filterLabels,
                'printedBy' => $request->user(),
                'printedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download("Laporan_Transaksi_SiGudang_{$timestamp}.pdf");
        }

        return $this->downloadExcel($items, $filterLabels, $request->user(), "Laporan_Transaksi_SiGudang_{$timestamp}.xlsx");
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

    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['menunggu', 'disetujui', 'ditolak'])],
            'type' => ['nullable', Rule::in(['masuk', 'keluar'])],
            'plant' => ['nullable', Rule::in(config('gudang.plants'))],
            'material_id' => ['nullable', 'integer', 'exists:materials,id'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }

    private function filteredQuery(Request $request, array $filters): Builder
    {
        $user = $request->user();

        return StockTransaction::query()
            ->when($user->role === 'staf', fn (Builder $q) => $q->where('user_id', $user->id))
            ->when($user->role !== 'staf' && ! empty($filters['user_id']), fn (Builder $q) => $q->where('user_id', $filters['user_id']))
            ->when(! empty($filters['status']), fn (Builder $q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['type']), fn (Builder $q) => $q->where('type', $filters['type']))
            ->when(! empty($filters['plant']), fn (Builder $q) => $q->where('plant', $filters['plant']))
            ->when(! empty($filters['material_id']), fn (Builder $q) => $q->where('material_id', $filters['material_id']))
            ->when(! empty($filters['date_from']), fn (Builder $q) => $q->whereDate('date', '>=', $filters['date_from']))
            ->when(! empty($filters['date_to']), fn (Builder $q) => $q->whereDate('date', '<=', $filters['date_to']))
            ->when(! empty($filters['q']), function (Builder $q) use ($filters) {
                $term = trim($filters['q']);
                $like = "%{$term}%";

                $q->where(function (Builder $sub) use ($term, $like) {
                    if (ctype_digit(ltrim($term, '#'))) {
                        $sub->orWhere('id', (int) ltrim($term, '#'));
                    }

                    $sub->orWhere('party', 'like', $like)
                        ->orWhere('batch_no', 'like', $like)
                        ->orWhere('note', 'like', $like)
                        ->orWhereHas('material', fn (Builder $m) => $m->withTrashed()->where('name', 'like', $like)->orWhere('code', 'like', $like))
                        ->orWhereHas('user', fn (Builder $u) => $u->withTrashed()->where('name', 'like', $like));
                });
            });
    }

    private function describeFilters(array $filters): array
    {
        $labels = [];

        if (! empty($filters['date_from']) || ! empty($filters['date_to'])) {
            $from = ! empty($filters['date_from']) ? date('d/m/Y', strtotime($filters['date_from'])) : 'Awal';
            $to = ! empty($filters['date_to']) ? date('d/m/Y', strtotime($filters['date_to'])) : 'Sekarang';
            $labels['Periode Tanggal'] = "{$from} s/d {$to}";
        }
        if (! empty($filters['type'])) {
            $labels['Jenis'] = 'Bahan '.ucfirst($filters['type']);
        }
        if (! empty($filters['status'])) {
            $labels['Status'] = ucfirst($filters['status']);
        }
        if (! empty($filters['plant'])) {
            $labels['Plant'] = $filters['plant'];
        }
        if (! empty($filters['material_id']) && ($mat = Material::withTrashed()->find($filters['material_id']))) {
            $labels['Bahan'] = "{$mat->code} - {$mat->name}";
        }
        if (! empty($filters['user_id']) && ($usr = User::withTrashed()->find($filters['user_id']))) {
            $labels['Diinput Oleh'] = $usr->name;
        }
        if (! empty($filters['q'])) {
            $labels['Pencarian'] = $filters['q'];
        }

        return $labels;
    }

    private function downloadExcel($transactions, array $filterLabels, User $printedBy, string $filename)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Transaksi');

        $sheet->setCellValue('A1', 'LAPORAN TRANSAKSI GUDANG - PT DUNIA KIMIA JAYA');
        $sheet->mergeCells('A1:O1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setARGB('FF23265F');

        $filterSummary = empty($filterLabels)
            ? 'Semua Transaksi'
            : collect($filterLabels)->map(fn ($v, $k) => "{$k}: {$v}")->implode(' | ');

        $sheet->setCellValue('A2', "Dicetak oleh: {$printedBy->name} (".(config('gudang.roles')[$printedBy->role] ?? $printedBy->role).') pada '.now()->format('d/m/Y H:i'));
        $sheet->mergeCells('A2:O2');
        $sheet->setCellValue('A3', "Filter: {$filterSummary}");
        $sheet->mergeCells('A3:O3');
        $sheet->getStyle('A2:A3')->getFont()->setSize(9)->getColor()->setARGB('FF555555');

        $headers = [
            'A5' => 'ID',
            'B5' => 'Tanggal',
            'C5' => 'Jenis',
            'D5' => 'Kode Bahan',
            'E5' => 'Nama Bahan',
            'F5' => 'Jumlah',
            'G5' => 'Satuan',
            'H5' => 'Plant',
            'I5' => 'Supplier / Tujuan',
            'J5' => 'No. Batch',
            'K5' => 'Kedaluwarsa',
            'L5' => 'Keterangan',
            'M5' => 'Diinput Oleh',
            'N5' => 'Status',
            'O5' => 'Diproses Oleh / Catatan',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getStyle('A5:O5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF34378B']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $row = 6;
        foreach ($transactions as $t) {
            $approvalNote = $t->approver ? $t->approver->name : '-';
            if ($t->approved_at) {
                $approvalNote .= ' ('.$t->approved_at->format('d/m/Y H:i').')';
            }
            if ($t->reject_reason) {
                $approvalNote .= " - Alasan: {$t->reject_reason}";
            }

            $sheet->setCellValue("A{$row}", $t->id);
            $sheet->setCellValue("B{$row}", $t->date->format('d/m/Y'));
            $sheet->setCellValue("C{$row}", ucfirst($t->type));
            $sheet->setCellValue("D{$row}", $t->material->code ?? '-');
            $sheet->setCellValue("E{$row}", $t->material->name ?? '-');
            $sheet->setCellValue("F{$row}", (float) $t->quantity);
            $sheet->setCellValue("G{$row}", $t->material->unit ?? '-');
            $sheet->setCellValue("H{$row}", $t->plant);
            $sheet->setCellValue("I{$row}", $t->party);
            $sheet->setCellValue("J{$row}", $t->batch_no ?: '-');
            $sheet->setCellValue("K{$row}", $t->expiry_date ? $t->expiry_date->format('d/m/Y') : '-');
            $sheet->setCellValue("L{$row}", $t->note ?: '-');
            $sheet->setCellValue("M{$row}", $t->user->name ?? '-');
            $sheet->setCellValue("N{$row}", ucfirst($t->status));
            $sheet->setCellValue("O{$row}", $approvalNote);
            $row++;
        }

        $lastDataRow = max(5, $row - 1);
        $sheet->getStyle("A5:O{$lastDataRow}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFD0D4E4']],
            ],
        ]);
        if ($row > 6) {
            $sheet->getStyle("F6:F{$lastDataRow}")->getNumberFormat()->setFormatCode('#,##0.##');
        }

        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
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
