<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Transaksi Gudang - PT Dunia Kimia Jaya</title>
    <style>
        @page { margin: 22px 26px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #1c1e3a; margin: 0; }
        .header-table { width: 100%; border-bottom: 2px solid #23265f; padding-bottom: 8px; margin-bottom: 10px; }
        .company-name { font-size: 14px; font-weight: bold; color: #23265f; margin: 0; }
        .report-title { font-size: 11.5px; font-weight: bold; color: #34378b; margin: 2px 0 0; }
        .meta { font-size: 8.5px; color: #555; text-align: right; line-height: 1.4; }
        .filter-box { background: #f3f4f8; border: 1px solid #dfe1ec; border-radius: 4px; padding: 6px 10px; margin-bottom: 10px; font-size: 8.5px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .summary-table td { border: 1px solid #dfe1ec; padding: 5px 8px; background: #fafaff; width: 25%; }
        .summary-label { font-size: 8px; color: #666; display: block; }
        .summary-val { font-size: 11px; font-weight: bold; color: #23265f; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #34378b; color: #ffffff; font-weight: bold; padding: 5px 6px; border: 1px solid #292c70; text-align: left; font-size: 8.5px; }
        table.data td { padding: 4.5px 6px; border: 1px solid #d5d8e6; vertical-align: top; font-size: 8.5px; }
        table.data tr:nth-child(even) td { background: #f8f9fc; }
        .num { text-align: right; white-space: nowrap; }
        .badge { display: inline-block; padding: 1px 5px; border-radius: 3px; font-weight: bold; font-size: 8px; }
        .b-masuk { background: #e0e7ff; color: #1e3a8a; }
        .b-keluar { background: #e2e8f0; color: #334155; }
        .s-disetujui { background: #dcfce7; color: #166534; }
        .s-menunggu { background: #fef9c3; color: #854d0e; }
        .s-ditolak { background: #fee2e2; color: #991b1b; }
        .muted { color: #64748b; font-size: 8px; }
    </style>
</head>
<body>
@php
    $totalIn = (float) $transactions->where('type', 'masuk')->sum('quantity');
    $totalOut = (float) $transactions->where('type', 'keluar')->sum('quantity');
    $approvedCount = $transactions->where('status', 'disetujui')->count();
    $pendingCount = $transactions->where('status', 'menunggu')->count();
    $rejectedCount = $transactions->where('status', 'ditolak')->count();
    $fmtNum = fn (float $n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',') ?: '0';
    $logoPath = public_path('logo-dkj.jpg');
    $logoBase64 = file_exists($logoPath) ? 'data:image/jpeg;base64,'.base64_encode(file_get_contents($logoPath)) : null;
@endphp

<table class="header-table">
    <tr>
        <td style="width: 55px; vertical-align: middle;">
            @if ($logoBase64)
                <img src="{{ $logoBase64 }}" alt="DKJ" style="height: 38px; width: auto;">
            @endif
        </td>
        <td style="vertical-align: middle;">
            <p class="company-name">PT DUNIA KIMIA JAYA</p>
            <p class="report-title">LAPORAN TRANSAKSI BAHAN BAKU GUDANG (SIGUDANG)</p>
        </td>
        <td class="meta" style="vertical-align: middle;">
            Dicetak tanggal: <strong>{{ $printedAt->format('d/m/Y H:i') }}</strong><br>
            Dicetak oleh: <strong>{{ $printedBy->name }}</strong> ({{ config('gudang.roles')[$printedBy->role] ?? $printedBy->role }})
        </td>
    </tr>
</table>

<div class="filter-box">
    <strong>Filter Aktif:</strong>
    @if (empty($filterLabels))
        Semua Transaksi
    @else
        @foreach ($filterLabels as $k => $v)
            <span>{{ $k }}: <strong>{{ $v }}</strong></span>@if (! $loop->last) &nbsp;|&nbsp; @endif
        @endforeach
    @endif
</div>

<table class="summary-table">
    <tr>
        <td>
            <span class="summary-label">Total Transaksi</span>
            <span class="summary-val">{{ $transactions->count() }} Data</span>
        </td>
        <td>
            <span class="summary-label">Total Qty Masuk</span>
            <span class="summary-val">{{ $fmtNum($totalIn) }}</span>
        </td>
        <td>
            <span class="summary-label">Total Qty Keluar</span>
            <span class="summary-val">{{ $fmtNum($totalOut) }}</span>
        </td>
        <td>
            <span class="summary-label">Rincian Status</span>
            <span class="summary-val" style="font-size: 9.5px;">{{ $approvedCount }} Disetujui &middot; {{ $pendingCount }} Menunggu &middot; {{ $rejectedCount }} Ditolak</span>
        </td>
    </tr>
</table>

<table class="data">
    <thead>
        <tr>
            <th style="width: 28px;">#ID</th>
            <th style="width: 54px;">Tanggal</th>
            <th style="width: 44px;">Jenis</th>
            <th>Kode &amp; Nama Bahan</th>
            <th class="num" style="width: 68px;">Jumlah</th>
            <th style="width: 56px;">Plant</th>
            <th>Supplier / Tujuan</th>
            <th style="width: 82px;">Batch / Exp</th>
            <th style="width: 82px;">Diinput Oleh</th>
            <th style="width: 115px;">Status &amp; Persetujuan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transactions as $t)
            <tr>
                <td>{{ $t->id }}</td>
                <td>{{ $t->date->format('d/m/Y') }}</td>
                <td><span class="badge b-{{ $t->type }}">{{ ucfirst($t->type) }}</span></td>
                <td>
                    <strong>{{ $t->material->name ?? '-' }}</strong>
                    <div class="muted">{{ $t->material->code ?? '-' }}</div>
                    @if ($t->note)<div class="muted">Ket: {{ $t->note }}</div>@endif
                </td>
                <td class="num"><strong>{{ $fmtNum((float) $t->quantity) }}</strong> {{ $t->material->unit ?? '' }}</td>
                <td>{{ $t->plant }}</td>
                <td>{{ $t->party }}</td>
                <td>
                    {{ $t->batch_no ?: '-' }}
                    @if ($t->expiry_date)<div class="muted">Exp: {{ $t->expiry_date->format('d/m/Y') }}</div>@endif
                </td>
                <td>{{ $t->user->name ?? '-' }}</td>
                <td>
                    <span class="badge s-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                    @if ($t->approver)
                        <div class="muted">Oleh: {{ $t->approver->name }}</div>
                    @endif
                    @if ($t->reject_reason)
                        <div class="muted">Alasan: {{ $t->reject_reason }}</div>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" style="text-align: center; padding: 14px; color: #64748b;">Tidak ada data transaksi pada filter ini.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</body>
</html>
