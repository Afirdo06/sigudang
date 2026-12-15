@php
    $badge = ['menunggu' => 'text-bg-warning', 'disetujui' => 'text-bg-success', 'ditolak' => 'text-bg-danger'][$t->status] ?? 'text-bg-secondary';
@endphp
<span class="badge {{ $badge }}">{{ ucfirst($t->status) }}</span>
@if ($t->approver)<div><small class="text-body-secondary">oleh {{ $t->approver->name }}</small></div>@endif
@if ($t->reject_reason)<div><small class="text-body-secondary">Alasan: {{ $t->reject_reason }}</small></div>@endif
@if ($t->status === 'menunggu' && auth()->user()->role === 'manajer')
    <div class="d-grid gap-2 mt-2" style="min-width: 190px;">
        <form method="post" action="{{ route('transactions.approve', $t) }}">
            @csrf
            <button class="btn btn-success btn-sm w-100">Setujui</button>
        </form>
        <form method="post" action="{{ route('transactions.reject', $t) }}">
            @csrf
            <div class="input-group input-group-sm">
                <input class="form-control" name="reject_reason" placeholder="Alasan tolak" aria-label="Alasan tolak" required>
                <button class="btn btn-outline-danger">Tolak</button>
            </div>
        </form>
    </div>
@endif
