<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Carbon\Carbon;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public $date_start;
    public $date_end;
    
    public function mount()
    {
        $this->date_start = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->date_end = Carbon::now()->format('Y-m-d');
    }

    public function with()
    {
        $start = Carbon::parse($this->date_start)->startOfDay();
        $end = Carbon::parse($this->date_end)->endOfDay();

        $transactions = Transaction::whereBetween('created_at', [$start, $end])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        // Calculate totals for summary
        $summary = TransactionDetail::whereHas('transaction', function($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end]);
            })
            ->selectRaw('SUM(subtotal) as total_penjualan, SUM((harga - harga_beli) * qty) as total_laba, SUM(qty) as item_terjual')
            ->first();

        return [
            'transactions' => $transactions,
            'summary' => $summary,
        ];
    }
};
?>

<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Laporan Penjualan & Laba</h2>
            <p class="text-sm text-neutral-500">Rekapitulasi penjualan dan laba kotor</p>
        </div>
        <flux:button variant="ghost" icon="printer" wire:click="print">Cetak</flux:button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <flux:card>
            <div class="text-sm text-neutral-500">Total Penjualan</div>
            <div class="text-2xl font-bold text-primary mt-1">Rp {{ number_format($summary->total_penjualan ?? 0, 0, ',', '.') }}</div>
        </flux:card>
        <flux:card>
            <div class="text-sm text-neutral-500">Total Laba Kotor</div>
            <div class="text-2xl font-bold text-success mt-1">Rp {{ number_format($summary->total_laba ?? 0, 0, ',', '.') }}</div>
        </flux:card>
        <flux:card>
            <div class="text-sm text-neutral-500">Item Terjual</div>
            <div class="text-2xl font-bold mt-1">{{ number_format($summary->item_terjual ?? 0, 0, ',', '.') }} pcs</div>
        </flux:card>
    </div>

    <flux:card>
        <div class="flex gap-4 mb-6 items-end w-full md:w-1/2">
            <flux:input wire:model.live="date_start" type="date" label="Dari Tanggal" />
            <flux:input wire:model.live="date_end" type="date" label="Sampai Tanggal" />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Tanggal</flux:table.column>
                <flux:table.column>No. Transaksi</flux:table.column>
                <flux:table.column>Kasir</flux:table.column>
                <flux:table.column>Total</flux:table.column>
                <flux:table.column>Laba</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($transactions as $trx)
                <flux:table.row :key="$trx->id">
                    <flux:table.cell>{{ $trx->created_at->format('d/m/Y H:i') }}</flux:table.cell>
                    <flux:table.cell>TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</flux:table.cell>
                    <flux:table.cell>{{ $trx->user?->name ?? 'Unknown' }}</flux:table.cell>
                    <flux:table.cell>Rp {{ number_format($trx->total, 0, ',', '.') }}</flux:table.cell>
                    <flux:table.cell>
                        @php
                            $laba = $trx->details->sum(function($detail) {
                                return ($detail->harga - $detail->harga_beli) * $detail->qty;
                            });
                        @endphp
                        Rp {{ number_format($laba, 0, ',', '.') }}
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-neutral-500">Tidak ada transaksi pada periode ini</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>
    </flux:card>
</div>
