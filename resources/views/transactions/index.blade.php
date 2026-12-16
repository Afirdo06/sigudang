@extends('layout')
@section('title', 'Transaksi & Laporan')
@section('content')
@php
    $typeBadge = ['masuk' => 'bg-primary-subtle text-primary-emphasis', 'keluar' => 'bg-secondary-subtle text-secondary-emphasis'];
    $activeQuery = collect(request()->only(['q', 'status', 'type', 'plant', 'material_id', 'user_id', 'date_from', 'date_to']))
        ->filter(fn ($v) => $v !== null && $v !== '')
        ->all();
    $fmtNum = fn (float $n) => rtrim(rtrim(number_format($n, 2, ',', '.'), '0'), ',') ?: '0';
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="page-title mb-0">Transaksi &amp; Laporan</h1>
        <small class="text-body-secondary">Filter lengkap riwayat bahan masuk/keluar dan unduh laporan sesuai filter aktif.</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('transactions.export', array_merge(['format' => 'pdf'], $activeQuery)) }}" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 18 15 15"/></svg>
            <span>Export PDF</span>
        </a>
        <a href="{{ route('transactions.export', array_merge(['format' => 'excel'], $activeQuery)) }}" class="btn btn-success btn-sm d-inline-flex align-items-center gap-1">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
            <span>Export Excel</span>
        </a>
    </div>
</div>

{{-- Kartu Ringkasan Laporan sesuai Filter --}}
<div class="row g-2 g-md-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="kpi py-2 px-3">
            <div class="kpi-label">Total Transaksi</div>
            <div class="kpi-value fs-3">{{ number_format($summary['total_count'], 0, ',', '.') }}</div>
            <small class="text-body-secondary">{{ $summary['approved_count'] }} disetujui &middot; {{ $summary['rejected_count'] }} ditolak</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi py-2 px-3" style="border-left-color: #198754;">
            <div class="kpi-label">Total Qty Masuk</div>
            <div class="kpi-value fs-3 text-success">{{ $fmtNum($summary['total_in']) }}</div>
            <small class="text-body-secondary">Sesuai filter aktif</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi py-2 px-3" style="border-left-color: #495057;">
            <div class="kpi-label">Total Qty Keluar</div>
            <div class="kpi-value fs-3 text-secondary">{{ $fmtNum($summary['total_out']) }}</div>
            <small class="text-body-secondary">Sesuai filter aktif</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi kpi-warn py-2 px-3">
            <div class="kpi-label">Menunggu Persetujuan</div>
            <div class="kpi-value fs-3">{{ number_format($summary['pending_count'], 0, ',', '.') }}</div>
            <small class="text-body-secondary">Perlu ditinjau manajer</small>
        </div>
    </div>
</div>

{{-- Form Filter Lengkap --}}
<form class="card filter-card mb-3 shadow-sm" method="get" action="{{ route('transactions.index') }}">
    <div class="card-body">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4 col-lg-3">
                <label for="q" class="form-label">Cari Kata Kunci</label>
                <input id="q" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="ID, bahan, supplier/tujuan, batch...">
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <label for="date_from" class="form-label">Dari Tanggal</label>
                <input id="date_from" type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <label for="date_to" class="form-label">Sampai Tanggal</label>
                <input id="date_to" type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="type" class="form-label">Jenis</label>
                <select id="type" name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="masuk" @selected(request('type') === 'masuk')>Bahan Masuk</option>
                    <option value="keluar" @selected(request('type') === 'keluar')>Bahan Keluar</option>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-3">
                <label for="plant" class="form-label">Plant</label>
                <select id="plant" name="plant" class="form-select form-select-sm">
                    <option value="">Semua Plant</option>
                    @foreach (config('gudang.plants') as $plant)
                        <option value="{{ $plant }}" @selected(request('plant') === $plant)>{{ $plant }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-4">
                <label for="material_id" class="form-label">Bahan Baku</label>
                <select id="material_id" name="material_id" class="form-select form-select-sm">
                    <option value="">Semua Bahan</option>
                    @foreach ($materials as $m)
                        <option value="{{ $m->id }}" @selected((string) request('material_id') === (string) $m->id)>
                            {{ $m->code }} - {{ $m->name }} ({{ $m->unit }}){{ $m->trashed() ? ' [Terhapus]' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                    <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                </select>
            </div>
            @if ($users->isNotEmpty())
                <div class="col-6 col-md-5 col-lg-3">
                    <label for="user_id" class="form-label">Diinput Oleh</label>
                    <select id="user_id" name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Pengguna</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected((string) request('user_id') === (string) $u->id)>{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-12 col-md-auto ms-md-auto d-flex gap-2 mt-2 mt-lg-0">
                <button class="btn btn-primary btn-sm px-3">Terapkan Filter</button>
                @if (! empty($activeQuery))
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('transactions.index') }}">Reset</a>
                @endif
            </div>
        </div>
    </div>
</form>

{{-- Tab Cepat Status (tetap mempertahankan filter lain) --}}
<ul class="nav nav-pills mb-3 flex-wrap gap-1">
    @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'] as $value => $label)
        @php
            $tabParams = $activeQuery;
            if ($value === '') {
                unset($tabParams['status']);
            } else {
                $tabParams['status'] = $value;
            }
        @endphp
        <li class="nav-item">
            <a href="{{ route('transactions.index', $tabParams) }}" @class(['nav-link', 'py-1', 'active' => request('status', '') === $value])>{{ $label }}</a>
        </li>
    @endforeach
</ul>

{{-- Tabel untuk layar lebar (xl ke atas); kolomnya banyak sehingga tablet memakai kartu --}}
<div class="table-card d-none d-xl-block">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th>#</th><th>Tanggal</th><th>Jenis</th><th>Bahan</th><th class="num">Jumlah</th><th>Plant</th><th>Supplier / Tujuan</th><th>Oleh</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
                    <tr>
                        <td class="text-body-secondary">{{ $t->id }}</td>
                        <td class="text-nowrap">{{ $t->date->format('d/m/Y') }}</td>
                        <td><span class="badge {{ $typeBadge[$t->type] ?? 'text-bg-secondary' }}">{{ ucfirst($t->type) }}</span></td>
                        <td>
                            <strong>{{ $t->material->name }}</strong> <small class="text-body-secondary">({{ $t->material->code }})</small>
                            @if ($t->batch_no)<br><small class="text-body-secondary">Batch {{ $t->batch_no }}</small>@endif
                            @if ($t->expiry_date)<br><small class="text-body-secondary">Exp {{ $t->expiry_date->format('d/m/Y') }}</small>@endif
                            @if ($t->note)<br><small class="text-body-secondary">{{ $t->note }}</small>@endif
                        </td>
                        <td class="num">{{ $t->quantity }} {{ $t->material->unit }}</td>
                        <td>{{ $t->plant }}</td>
                        <td>{{ $t->party }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>@include('transactions._status', ['t' => $t])</td>
                    </tr>
                @empty
                    <tr><td class="text-center text-body-secondary py-4" colspan="9">Tidak ada data transaksi yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Kartu untuk HP dan tablet: satu kolom di HP, dua kolom di tablet --}}
<div class="d-xl-none row g-2">
    @forelse ($transactions as $t)
        <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <span class="badge {{ $typeBadge[$t->type] ?? 'text-bg-secondary' }}">{{ ucfirst($t->type) }}</span>
                        <strong class="ms-1">{{ $t->material->name }}</strong>
                    </div>
                    <small class="text-body-secondary text-nowrap">#{{ $t->id }}</small>
                </div>
                <div class="fs-5 fw-semibold mt-1">{{ $t->quantity }} {{ $t->material->unit }}</div>
                <dl class="row small mb-2 mt-1 g-0">
                    <dt class="col-5 fw-normal text-body-secondary">Tanggal</dt><dd class="col-7 mb-0">{{ $t->date->format('d/m/Y') }}</dd>
                    <dt class="col-5 fw-normal text-body-secondary">Plant</dt><dd class="col-7 mb-0">{{ $t->plant }}</dd>
                    <dt class="col-5 fw-normal text-body-secondary">{{ $t->type === 'masuk' ? 'Supplier' : 'Tujuan' }}</dt><dd class="col-7 mb-0">{{ $t->party }}</dd>
                    <dt class="col-5 fw-normal text-body-secondary">Oleh</dt><dd class="col-7 mb-0">{{ $t->user->name }}</dd>
                    @if ($t->batch_no)<dt class="col-5 fw-normal text-body-secondary">Batch</dt><dd class="col-7 mb-0">{{ $t->batch_no }}</dd>@endif
                    @if ($t->expiry_date)<dt class="col-5 fw-normal text-body-secondary">Kedaluwarsa</dt><dd class="col-7 mb-0">{{ $t->expiry_date->format('d/m/Y') }}</dd>@endif
                    @if ($t->note)<dt class="col-5 fw-normal text-body-secondary">Keterangan</dt><dd class="col-7 mb-0">{{ $t->note }}</dd>@endif
                </dl>
                @include('transactions._status', ['t' => $t])
            </div>
        </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body text-center text-body-secondary">Tidak ada data transaksi yang cocok dengan filter.</div></div></div>
    @endforelse
</div>

@include('pager', ['items' => $transactions])
@endsection
