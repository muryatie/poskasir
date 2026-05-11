<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $productId = null;
    
    // Product fields
    public $kode_barang = '';
    public $nama = '';
    public $barcode = '';
    public $category_id = '';
    public $supplier_id = '';
    public $satuan = '';
    public $harga_beli = 0;
    public $harga_jual = 0;
    public $stok = 0;
    public $stok_minimal = 0;

    public $isEdit = false;

    public function rules()
    {
        return [
            'kode_barang' => 'required|string|unique:products,kode_barang,' . $this->productId,
            'nama' => 'required|string|max:255',
            'barcode' => 'nullable|string|unique:products,barcode,' . $this->productId,
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'satuan' => 'required|string|max:50',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
        ];
    }

    public function updatedBarcode($value)
    {
        // Jika barcode discan dan produk ada
        if (!empty($value) && !$this->isEdit) {
            $existing = Product::where('barcode', $value)->first();
            if ($existing) {
                $this->edit($existing->id);
                \Flux::toast('Produk sudah ada, dialihkan ke mode edit.', variant: 'warning');
            }
        }
    }

    public function create()
    {
        $this->reset('productId', 'kode_barang', 'nama', 'barcode', 'category_id', 'supplier_id', 'satuan', 'harga_beli', 'harga_jual', 'stok', 'stok_minimal', 'isEdit');
        
        // Generate random kode barang
        $this->kode_barang = 'BRG-' . time();
        
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'product-modal');
        $this->dispatch('focus-barcode');
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->productId = $id;
        $product = Product::findOrFail($id);
        
        $this->kode_barang = $product->kode_barang;
        $this->nama = $product->nama;
        $this->barcode = $product->barcode;
        $this->category_id = $product->category_id;
        $this->supplier_id = $product->supplier_id;
        $this->satuan = $product->satuan;
        $this->harga_beli = $product->harga_beli;
        $this->harga_jual = $product->harga_jual;
        $this->stok = $product->stok;
        $this->stok_minimal = $product->stok_minimal;
        
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'product-modal');
    }

    public function save()
    {
        $this->validate();

        Product::updateOrCreate(
            ['id' => $this->productId],
            [
                'kode_barang' => $this->kode_barang,
                'nama' => $this->nama,
                'barcode' => empty($this->barcode) ? null : $this->barcode,
                'category_id' => empty($this->category_id) ? null : $this->category_id,
                'supplier_id' => empty($this->supplier_id) ? null : $this->supplier_id,
                'satuan' => $this->satuan,
                'harga_beli' => $this->harga_beli,
                'harga_jual' => $this->harga_jual,
                'stok' => $this->stok,
                'stok_minimal' => $this->stok_minimal,
            ]
        );

        $this->dispatch('modal-close', name: 'product-modal');
        \Flux::toast('Produk berhasil disimpan.');
    }

    public function delete($id)
    {
        if (!auth()->user()->isSuperAdmin()) {
            \Flux::toast('Hanya SuperAdmin yang dapat menghapus data.', variant: 'danger');
            return;
        }

        Product::findOrFail($id)->delete();
        \Flux::toast('Produk berhasil dihapus.');
    }

    public function with()
    {
        return [
            'products' => Product::with(['category', 'supplier'])
                ->where(function($query) {
                    $query->where('nama', 'like', '%'.$this->search.'%')
                        ->orWhere('kode_barang', 'like', '%'.$this->search.'%')
                        ->orWhere('barcode', 'like', '%'.$this->search.'%');
                })
                ->orderBy('id', 'desc')
                ->paginate(10),
            'categories' => Category::all(),
            'suppliers' => Supplier::all(),
        ];
    }
};
?>

<div x-on:modal-open.window="$flux.modal($event.detail.name).show()" x-on:modal-close.window="$flux.modal($event.detail.name).hide()">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Data Produk</h2>
            <p class="text-sm text-neutral-500">Kelola master data produk</p>
        </div>
        <flux:button wire:click="create" variant="primary" icon="plus">Tambah Produk</flux:button>
    </div>

    <flux:card>
        <div class="mb-4 w-1/3">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari nama, kode, atau barcode..." />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Kode / Barcode</flux:table.column>
                <flux:table.column>Nama Produk</flux:table.column>
                <flux:table.column>Kategori</flux:table.column>
                <flux:table.column>Harga Beli</flux:table.column>
                <flux:table.column>Harga Jual</flux:table.column>
                <flux:table.column>Stok</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($products as $product)
                <flux:table.row :key="$product->id">
                    <flux:table.cell>
                        <div class="font-medium">{{ $product->kode_barang }}</div>
                        <div class="text-xs text-neutral-500">{{ $product->barcode ?? '-' }}</div>
                    </flux:table.cell>
                    <flux:table.cell>{{ $product->nama }}</flux:table.cell>
                    <flux:table.cell>{{ $product->category?->name ?? '-' }}</flux:table.cell>
                    <flux:table.cell>Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</flux:table.cell>
                    <flux:table.cell>Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge color="{{ $product->stok <= $product->stok_minimal ? 'danger' : 'success' }}">
                            {{ $product->stok }} {{ $product->satuan }}
                        </flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square" wire:click="edit({{ $product->id }})" />
                            @if(auth()->user()->isSuperAdmin())
                            <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $product->id }})" wire:confirm="Hapus produk ini?" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="7" class="text-center text-neutral-500">Tidak ada data produk</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </flux:card>

    <flux:modal name="product-modal" class="md:w-[600px]">
        <form wire:submit="save">
            <div class="mb-4">
                <h3 class="text-lg font-bold">{{ $isEdit ? 'Edit Produk' : 'Tambah Produk' }}</h3>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <flux:input 
                        wire:model.live.debounce.500ms="barcode" 
                        label="Barcode (Scan Here)" 
                        placeholder="Scan atau ketik barcode" 
                        id="barcode-input"
                        x-init="$window.addEventListener('focus-barcode', () => { setTimeout(() => $el.querySelector('input').focus(), 150) })"
                    />
                </div>
                
                <flux:input wire:model="kode_barang" label="Kode Barang" readonly />
                <flux:input wire:model="nama" label="Nama Produk" placeholder="Masukkan nama produk" required />
                
                <flux:select wire:model="category_id" label="Kategori" placeholder="Pilih Kategori">
                    <option value="">- Tanpa Kategori -</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </flux:select>
                
                <flux:select wire:model="supplier_id" label="Supplier" placeholder="Pilih Supplier">
                    <option value="">- Tanpa Supplier -</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                    @endforeach
                </flux:select>
                
                <flux:input wire:model="satuan" label="Satuan" placeholder="Pcs, Kg, Box" required />
                <flux:input wire:model.number="stok" label="Stok Awal" type="number" required />
                <flux:input wire:model.number="harga_beli" label="Harga Beli" type="number" required />
                <flux:input wire:model.number="harga_jual" label="Harga Jual" type="number" required />
                <flux:input wire:model.number="stok_minimal" label="Stok Minimal" type="number" required />
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Batal</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Simpan</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
