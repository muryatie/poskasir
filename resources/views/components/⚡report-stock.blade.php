<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public $search = '';

    public function with()
    {
        // Get products where stok <= stok_minimal
        $products = Product::whereRaw('stok <= stok_minimal')
            ->where(function($q) {
                $q->where('nama', 'like', '%'.$this->search.'%')
                  ->orWhere('kode_barang', 'like', '%'.$this->search.'%');
            })
            ->orderBy('stok', 'asc')
            ->paginate(15);

        return [
            'products' => $products
        ];
    }
};
?>

<div>
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Laporan Stok Menipis</h2>
            <p class="text-sm text-neutral-500">Daftar produk yang stoknya perlu segera ditambah</p>
        </div>
        <flux:button variant="ghost" icon="printer" wire:click="print">Cetak</flux:button>
    </div>

    <flux:card>
        <div class="mb-4 w-1/3">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari produk..." />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Kode Barang</flux:table.column>
                <flux:table.column>Nama Produk</flux:table.column>
                <flux:table.column>Stok Saat Ini</flux:table.column>
                <flux:table.column>Stok Minimal</flux:table.column>
                <flux:table.column>Status</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($products as $product)
                <flux:table.row :key="$product->id">
                    <flux:table.cell>{{ $product->kode_barang }}</flux:table.cell>
                    <flux:table.cell>{{ $product->nama }}</flux:table.cell>
                    <flux:table.cell>
                        <span class="font-bold text-danger">{{ $product->stok }} {{ $product->satuan }}</span>
                    </flux:table.cell>
                    <flux:table.cell>{{ $product->stok_minimal }} {{ $product->satuan }}</flux:table.cell>
                    <flux:table.cell>
                        @if($product->stok == 0)
                            <flux:badge color="danger">Habis</flux:badge>
                        @else
                            <flux:badge color="warning">Menipis</flux:badge>
                        @endif
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-neutral-500">Semua stok produk dalam kondisi aman</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </flux:card>
</div>
