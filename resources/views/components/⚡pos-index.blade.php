<?php

use Flux\Flux;
use Livewire\Component;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    public $barcode = '';
    public $search = '';
    public $cart = [];
    public $bayar = 0;
    public $metode_pembayaran = 'Tunai';
    public $nama_toko = 'TOKO KASIR PRO';
    public $alamat_toko = 'Jl. Ekonomi No. 88, Kota Maju';

    /** @var array<string, mixed>|null Receipt data for the modal */
    public ?array $receipt = null;
    public bool $showReceipt = false;

    public function mount()
    {
        if (!\Illuminate\Support\Facades\Gate::allows('make-transactions')) {
            abort(403);
        }
    }

    // Total calculation
    public function getTotalProperty()
    {
        return collect($this->cart)->sum('subtotal');
    }

    public function getKembalianProperty()
    {
        return (int)$this->bayar - $this->total;
    }

    public function updatedBarcode($value)
    {
        if (!empty($value)) {
            $product = Product::where('barcode', $value)->orWhere('kode_barang', $value)->first();

            if ($product) {
                $this->addToCart($product);
            } else {
                Flux::toast('Produk tidak ditemukan!', variant: 'danger');
            }

            $this->barcode = '';
            $this->dispatch('focus-barcode');
        }
    }

    public function addToCart(Product $product)
    {
        if ($product->stok <= 0) {
            Flux::toast('Stok produk habis!', variant: 'danger');
            return;
        }

        $index = collect($this->cart)->search(fn($item) => $item['id'] == $product->id);

        if ($index !== false) {
            if ($this->cart[$index]['qty'] >= $product->stok) {
                Flux::toast('Stok tidak mencukupi!', variant: 'warning');
                return;
            }
            $this->cart[$index]['qty']++;
            $this->cart[$index]['subtotal'] = $this->cart[$index]['qty'] * $this->cart[$index]['harga'];
        } else {
            $this->cart[] = [
                'id' => $product->id,
                'nama' => $product->nama,
                'harga_beli' => $product->harga_beli,
                'harga' => $product->harga_jual,
                'qty' => 1,
                'subtotal' => $product->harga_jual,
            ];
        }

        Flux::toast($product->nama . ' ditambahkan.', variant: 'success');
    }

    public function updateQty($index, $qty)
    {
        if ($qty <= 0) {
            $this->removeItem($index);
            return;
        }

        $product = Product::find($this->cart[$index]['id']);
        if ($qty > $product->stok) {
            Flux::toast('Stok tidak mencukupi!', variant: 'warning');
            return;
        }

        $this->cart[$index]['qty'] = $qty;
        $this->cart[$index]['subtotal'] = $qty * $this->cart[$index]['harga'];
    }

    public function removeItem($index)
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart); // re-index
    }

    public function checkout()
    {
        if (empty($this->cart)) {
            Flux::toast('Keranjang kosong!', variant: 'danger');
            return;
        }

        if ($this->bayar < $this->total) {
            Flux::toast('Uang bayar kurang!', variant: 'danger');
            return;
        }

        $receiptItems = $this->cart;
        $receiptTotal = $this->total;
        $receiptBayar = (int) $this->bayar;
        $receiptKembalian = $this->kembalian;

        $transaction = null;

        DB::transaction(function () use (&$transaction) {
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'total' => $this->total,
                'bayar' => $this->bayar,
                'kembalian' => $this->kembalian,
                'metode_pembayaran' => $this->metode_pembayaran,
            ]);

            foreach ($this->cart as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['nama'],
                    'harga_beli' => $item['harga_beli'],
                    'harga' => $item['harga'],
                    'qty' => $item['qty'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Reduce stock
                Product::where('id', $item['id'])->decrement('stok', $item['qty']);
            }
        });

        // Build receipt data
        $this->receipt = [
            'id' => $transaction->id,
            'tanggal' => $transaction->created_at->format('d/m/Y H:i:s'),
            'kasir' => auth()->user()->name,
            'items' => $receiptItems,
            'total' => $receiptTotal,
            'bayar' => $receiptBayar,
            'kembalian' => $receiptKembalian,
            'metode_pembayaran' => $this->metode_pembayaran,
            'nama_toko' => $this->nama_toko,
            'alamat_toko' => $this->alamat_toko,
        ];

        // Reset cart
        $this->cart = [];
        $this->bayar = 0;
        $this->metode_pembayaran = 'Tunai';

        // Show receipt modal
        $this->showReceipt = true;

        Flux::toast('Transaksi berhasil!', variant: 'success');
    }

    public function updatedMetodePembayaran($value)
    {
        if ($value !== 'Tunai') {
            $this->bayar = $this->total;
        } else {
            $this->bayar = 0;
        }
    }

    public function closeReceipt()
    {
        $this->showReceipt = false;
        $this->receipt = null;
        $this->dispatch('focus-barcode');
    }

    public function with()
    {
        return [
            'products' => empty($this->search) ? [] : Product::where('nama', 'like', '%' . $this->search . '%')->take(5)->get()
        ];
    }
}; ?>

<div class="h-full flex flex-col md:flex-row gap-6">
    <!-- Left Area: Barcode & Product Search -->
    <div class="w-full md:w-2/5 flex flex-col gap-4">
        <flux:card>
            <h3 class="text-lg font-bold mb-4">Input Produk</h3>

            <div class="mb-4">
                <flux:input
                    wire:model.live.debounce.300ms="barcode"
                    icon="qr-code"
                    label="Scan Barcode"
                    placeholder="Scan barcode di sini..."
                    id="pos-barcode"
                    autofocus
                    x-init="$window.addEventListener('focus-barcode', () => { setTimeout(() => $el.focus(), 100) }); setTimeout(() => $el.focus(), 100);" />
            </div>

            <hr class="my-4 border-neutral-200 dark:border-neutral-700">

            <div>
                <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" label="Atau Cari Manual" placeholder="Ketik nama produk..." />

                @if(!empty($search) && count($products) > 0)
                <div class="mt-2 border rounded-lg overflow-hidden border-neutral-200 dark:border-neutral-700 divide-y divide-neutral-200 dark:divide-neutral-700">
                    @foreach($products as $prod)
                    <div class="p-3 hover:bg-neutral-50 dark:hover:bg-neutral-800 cursor-pointer flex justify-between items-center" wire:click="addToCart({{ $prod->id }})">
                        <div>
                            <div class="font-medium">{{ $prod->nama }}</div>
                            <div class="text-xs text-neutral-500">Stok: {{ $prod->stok }}</div>
                        </div>
                        <div class="font-bold text-primary">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </flux:card>
    </div>

    <!-- Right Area: Cart -->
    <div class="w-full md:w-3/5 flex flex-col gap-3">
        <flux:card class="flex-1 flex flex-col">
            <h3 class="text-lg font-bold mb-3">Keranjang</h3>

            <div class="flex-1 overflow-auto bg-neutral-50 dark:bg-neutral-900 rounded-lg p-4 mb-4 min-h-[300px]">
                @if(empty($cart))
                <div class="h-full flex items-center justify-center text-neutral-400">
                    Keranjang masih kosong
                </div>
                @else
                <div class="space-y-3">
                    @foreach($cart as $index => $item)
                    <div class="flex items-center justify-between bg-white dark:bg-neutral-800 p-3 rounded-lg border border-neutral-200 dark:border-neutral-700">
                        <div class="flex-1">
                            <div class="font-bold">{{ $item['nama'] }}</div>
                            <div class="text-sm text-neutral-500">Rp {{ number_format($item['harga'], 0, ',', '.') }}</div>
                        </div>

                        <div class="flex items-center gap-3">
                            <input type="number" wire:model.live="cart.{{ $index }}.qty" wire:change="updateQty({{ $index }}, $event.target.value)" class="w-16 p-1 border rounded text-center dark:bg-neutral-900 dark:border-neutral-700" min="1">

                            <div class="font-bold w-24 text-right">
                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </div>

                            <flux:button size="sm" variant="danger" icon="x-mark" wire:click="removeItem({{ $index }})" />
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="bg-neutral-100 dark:bg-neutral-800 p-4 rounded-lg space-y-3">
                <div class="flex justify-between items-center text-xl font-bold">
                    <span>Total Tagihan</span>
                    <span class="text-2xl text-primary">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
                </div>

                <div class="grid grid-cols-2 gap-4 mt-4 items-end">
                    <div class="space-y-2">
                        <flux:label>Metode Pembayaran</flux:label>
                        <flux:radio.group wire:model.live="metode_pembayaran" variant="segmented" size="sm">
                            <flux:radio value="Tunai" label="Tunai" />
                            <flux:radio value="QRIS" label="QRIS" />
                            <flux:radio value="E-Wallet" label="E-Wallet" />
                        </flux:radio.group>
                    </div>
                    <div class="text-right">
                        <div class="text-sm text-neutral-500 font-medium">Kembalian</div>
                        <div class="text-xl font-bold {{ $this->kembalian < 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($this->kembalian, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <flux:input wire:model.live.debounce.300ms="bayar" type="number" label="Uang Bayar (Rp)" placeholder="Masukkan Jumlah Uang" size="base" class="text-base h-12" />
                </div>

                @if($metode_pembayaran !== 'Tunai')
                <div class="mt-4 p-4 border-2 border-dashed border-primary/30 rounded-xl bg-primary/5 flex flex-col items-center justify-center gap-2">
                    <div class="text-xs font-bold text-primary uppercase tracking-wider">Scan {{ $metode_pembayaran }}</div>
                    <div class="bg-white p-2 rounded-lg shadow-sm border border-neutral-200">
                        {{-- Mock QR Code --}}
                        <svg class="size-32 text-neutral-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 3h4v4H3V3zM17 3h4v4h-4V3zM3 17h4v4H3v-4zM9 3h2v2H9V3zM13 3h2v2h-2V3zM9 7h2v2H9V7zM13 7h2v2h-2V7zM9 11h2v2H9v-2zM13 11h2v2h-2v-2zM17 11h2v2h-2v-2zM21 11h2v2h-2v-2zM9 15h2v2H9v-2zM13 15h2v2h-2v-2zM17 15h2v2h-2v-2zM21 15h2v2h-2v-2zM9 19h2v2H9v-2zM13 19h2v2h-2v-2zM17 19h2v2h-2v-2zM21 19h2v2h-2v-2zM17 7h2v2h-2V7zM21 7h2v2h-2V7zM17 17h2v2h-2v-2zM21 17h2v2h-2v-2z"/></svg>
                    </div>
                    <div class="text-[10px] text-neutral-500 font-medium">Total: Rp {{ number_format($this->total, 0, ',', '.') }}</div>
                </div>
                @endif

                <flux:button wire:click="checkout" variant="primary" size="base" class="w-full mt-4 h-12 text-base" :disabled="empty($cart) || $this->kembalian < 0">
                    Proses Pembayaran
                </flux:button>
            </div>
        </flux:card>
    </div>

    {{-- Receipt Modal --}}
    @if($showReceipt && $receipt)
    @php
        $receiptNo = str_pad($receipt['id'], 6, '0', STR_PAD_LEFT);
        $storeName = $receipt['nama_toko'];
        $storeAddress = $receipt['alamat_toko'];

        // Build items rows for the print HTML
        $itemsHtml = '';
        foreach ($receipt['items'] as $item) {
            $harga = number_format($item['harga'], 0, ',', '.');
            $subtotal = number_format($item['subtotal'], 0, ',', '.');
            $itemsHtml .= '<tr><td colspan="4" style="font-weight:bold;padding-top:6px;">' . e($item['nama']) . '</td></tr>';
            $itemsHtml .= '<tr><td style="padding-left:8px;">' . $item['qty'] . ' x</td><td style="text-align:right;">Rp ' . $harga . '</td><td style="width:10px;"></td><td style="text-align:right;">Rp ' . $subtotal . '</td></tr>';
        }

        $totalFmt = number_format($receipt['total'], 0, ',', '.');
        $bayarFmt = number_format($receipt['bayar'], 0, ',', '.');
        $kembalianFmt = number_format($receipt['kembalian'], 0, ',', '.');
    @endphp
    <div
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
        x-data="{
            isPrinting: false,
            printReceipt() {
                if (this.isPrinting) return;
                this.isPrinting = true;
                const w = window.open('', '_blank', 'width=450,height=700');
                if (!w) {
                    alert('Mohon izinkan popup untuk mencetak struk');
                    this.isPrinting = false;
                    return;
                }
                w.document.write(document.getElementById('receipt-html-source').value);
                w.document.close();
                w.focus();
                setTimeout(() => {
                    w.print();
                    w.close();
                    this.isPrinting = false;
                }, 500);
            }
        }"
        x-init="setTimeout(() => printReceipt(), 500)"
    >
        <div class="bg-white dark:bg-neutral-900 rounded-xl shadow-2xl w-full max-w-sm mx-4 overflow-hidden animate-in fade-in zoom-in-95 duration-200">
            {{-- Modal header --}}
            <div class="flex items-center justify-between px-5 py-3 border-b border-neutral-200 dark:border-neutral-700">
                <h3 class="text-lg font-bold flex items-center gap-2">
                    <svg class="size-5 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    Bukti Pembayaran
                </h3>
                <flux:button size="sm" variant="ghost" icon="x-mark" wire:click="closeReceipt" />
            </div>

            {{-- Receipt preview (on-screen) --}}
            <div class="p-4 max-h-[70vh] overflow-y-auto">
                <div class="bg-white text-black rounded-lg border border-neutral-200 shadow-sm font-mono text-xs leading-relaxed">
                    {{-- Store header --}}
                    <div class="text-center pt-5 pb-3 px-5">
                        <div class="text-sm font-bold tracking-wide uppercase">{{ $storeName }}</div>
                        <div class="text-[9px] text-neutral-500 mt-0.5">{{ $storeAddress }}</div>
                        <div class="text-[10px] text-neutral-600 mt-2 font-bold border-y border-dashed border-neutral-200 py-1">BUKTI PEMBAYARAN</div>
                    </div>

                    <div class="mx-5 border-t border-dashed border-neutral-300"></div>

                    {{-- Transaction info --}}
                    <div class="px-5 py-2.5 space-y-1 text-[11px]">
                        <div class="flex justify-between"><span class="text-neutral-500">No. Transaksi</span><span class="font-bold">#{{ $receiptNo }}</span></div>
                        <div class="flex justify-between"><span class="text-neutral-500">Tanggal</span><span>{{ $receipt['tanggal'] }}</span></div>
                        <div class="flex justify-between"><span class="text-neutral-500">Kasir</span><span>{{ $receipt['kasir'] }}</span></div>
                        <div class="flex justify-between"><span class="text-neutral-500">Metode</span><span class="font-bold uppercase text-[9px]">{{ $receipt['metode_pembayaran'] }}</span></div>
                    </div>

                    <div class="mx-5 border-t border-dashed border-neutral-300"></div>

                    {{-- Items --}}
                    <div class="px-5 py-2.5 space-y-2">
                        @foreach($receipt['items'] as $item)
                        <div>
                            <div class="font-bold text-[11px]">{{ $item['nama'] }}</div>
                            <div class="flex justify-between text-[11px] pl-2">
                                <span class="text-neutral-500">{{ $item['qty'] }} x Rp {{ number_format($item['harga'], 0, ',', '.') }}</span>
                                <span>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mx-5 border-t border-dashed border-neutral-300"></div>

                    {{-- Totals --}}
                    <div class="px-5 py-2.5 space-y-1">
                        <div class="flex justify-between font-bold text-xs">
                            <span>TOTAL</span>
                            <span>Rp {{ number_format($receipt['total'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[11px]">
                            <span class="text-neutral-500">Bayar</span>
                            <span>Rp {{ number_format($receipt['bayar'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[11px] font-bold">
                            <span>Kembalian</span>
                            <span>Rp {{ number_format($receipt['kembalian'], 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mx-5 border-t border-dashed border-neutral-300"></div>

                    {{-- Footer --}}
                    <div class="text-center text-[10px] text-neutral-400 px-5 py-4 space-y-0.5">
                        <p>Terima kasih atas kunjungan Anda!</p>
                        <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-5 py-3 border-t border-neutral-200 dark:border-neutral-700 flex gap-3">
                <flux:button wire:click="closeReceipt" variant="subtle" class="flex-1">
                    Tutup
                </flux:button>
                <flux:button variant="primary" class="flex-1" icon="printer" x-on:click="printReceipt()">
                    Cetak Ulang
                </flux:button>
            </div>
        </div>
    </div>

    {{-- The full printable HTML stored as a hidden textarea value so JS can grab it cleanly --}}
    <textarea id="receipt-html-source" class="hidden"><!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Struk #{{ $receiptNo }}</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Courier New',Courier,monospace;font-size:12px;color:#000;width:280px;margin:0 auto;padding:15px 0}
table{width:100%;border-collapse:collapse}
td{vertical-align:top;padding:1px 0}
.center{text-align:center}
.right{text-align:right}
.bold{font-weight:bold}
.divider td{padding:8px 0}
.divider hr{border:none;border-top:1px dashed #000;margin:0}
.store-name{font-size:16px;font-weight:bold;letter-spacing:1px;text-transform:uppercase}
.store-address{font-size:10px;color:#333;margin-top:2px}
.subtitle{font-size:11px;font-weight:bold;margin-top:8px;border-top:1px dashed #000;border-bottom:1px dashed #000;padding:4px 0}
.info td{font-size:11px;padding:2px 0}
.total-label{font-size:13px;font-weight:bold;padding-top:4px}
.total-value{font-size:13px;font-weight:bold;text-align:right;padding-top:4px}
.footer{font-size:10px;color:#333;text-align:center;padding-top:10px;line-height:1.5}
</style>
</head>
<body>
<table>
<tr><td colspan="4" class="center" style="padding-bottom:10px">
    <div class="store-name">{{ e($storeName) }}</div>
    <div class="store-address">{{ e($storeAddress) }}</div>
    <div class="subtitle">BUKTI PEMBAYARAN</div>
</td></tr>
<tr class="info"><td colspan="2">No. Transaksi</td><td colspan="2" class="right bold">#{{ $receiptNo }}</td></tr>
<tr class="info"><td colspan="2">Tanggal</td><td colspan="2" class="right">{{ $receipt['tanggal'] }}</td></tr>
<tr class="info"><td colspan="2">Kasir</td><td colspan="2" class="right">{{ $receipt['kasir'] }}</td></tr>
<tr class="info"><td colspan="2">Metode</td><td colspan="2" class="right bold">{{ $receipt['metode_pembayaran'] }}</td></tr>
<tr class="divider"><td colspan="4"><hr></td></tr>
{!! $itemsHtml !!}
<tr class="divider"><td colspan="4"><hr></td></tr>
<tr><td colspan="2" class="total-label">TOTAL</td><td colspan="2" class="total-value">Rp {{ $totalFmt }}</td></tr>
<tr class="info"><td colspan="2">Bayar</td><td colspan="2" class="right">Rp {{ $bayarFmt }}</td></tr>
<tr class="info"><td colspan="2" class="bold">Kembalian</td><td colspan="2" class="right bold">Rp {{ $kembalianFmt }}</td></tr>
<tr class="divider"><td colspan="4"><hr></td></tr>
<tr><td colspan="4" class="footer">Terima kasih atas kunjungan Anda!<br>Barang yang sudah dibeli tidak dapat dikembalikan.</td></tr>
</table>
</body>
</html></textarea>
    @endif
</div>