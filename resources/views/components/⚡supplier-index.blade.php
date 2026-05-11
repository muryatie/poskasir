<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Supplier;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $supplierId = null;
    public $name = '';
    public $phone = '';
    public $address = '';
    public $isEdit = false;

    public function mount()
    {
        if (!\Illuminate\Support\Facades\Gate::allows('manage-master-data')) {
            abort(403);
        }
    }

    public function rules()
    {
        return [
            'name' => 'required|min:3|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ];
    }

    public function create()
    {
        $this->reset('name', 'phone', 'address', 'supplierId', 'isEdit');
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'supplier-modal');
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->supplierId = $id;
        $supplier = Supplier::findOrFail($id);
        $this->name = $supplier->name;
        $this->phone = $supplier->phone;
        $this->address = $supplier->address;
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'supplier-modal');
    }

    public function save()
    {
        $this->validate();

        Supplier::updateOrCreate(
            ['id' => $this->supplierId],
            [
                'name' => $this->name,
                'phone' => $this->phone,
                'address' => $this->address,
            ]
        );

        $this->dispatch('modal-close', name: 'supplier-modal');
        $this->reset('name', 'phone', 'address', 'supplierId', 'isEdit');
        
        \Flux::toast('Supplier berhasil disimpan.');
    }

    public function delete($id)
    {
        Supplier::findOrFail($id)->delete();
        \Flux::toast('Supplier berhasil dihapus.');
    }

    public function with()
    {
        return [
            'suppliers' => Supplier::where('name', 'like', '%'.$this->search.'%')
                ->orderBy('id', 'desc')
                ->paginate(10)
        ];
    }
};
?>

<div x-on:modal-open.window="$flux.modal($event.detail.name).show()" x-on:modal-close.window="$flux.modal($event.detail.name).hide()">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Supplier</h2>
            <p class="text-sm text-neutral-500">Kelola master data supplier</p>
        </div>
        <flux:button wire:click="create" variant="primary" icon="plus">Tambah Supplier</flux:button>
    </div>

    <flux:card>
        <div class="mb-4 w-1/3">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari supplier..." />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>ID</flux:table.column>
                <flux:table.column>Nama Supplier</flux:table.column>
                <flux:table.column>Telepon</flux:table.column>
                <flux:table.column>Alamat</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($suppliers as $supplier)
                <flux:table.row :key="$supplier->id">
                    <flux:table.cell>{{ $supplier->id }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->name }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->phone ?? '-' }}</flux:table.cell>
                    <flux:table.cell>{{ $supplier->address ?? '-' }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square" wire:click="edit({{ $supplier->id }})" />
                            @if(auth()->user()->isSuperAdmin())
                            <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $supplier->id }})" wire:confirm="Hapus supplier ini?" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-neutral-500">Tidak ada data</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $suppliers->links() }}
        </div>
    </flux:card>

    <flux:modal name="supplier-modal" class="md:w-96">
        <form wire:submit="save">
            <div class="mb-4">
                <h3 class="text-lg font-bold">{{ $isEdit ? 'Edit Supplier' : 'Tambah Supplier' }}</h3>
            </div>
            
            <div class="space-y-4">
                <flux:input wire:model="name" label="Nama Supplier" placeholder="Masukkan nama" required />
                <flux:input wire:model="phone" label="Telepon" placeholder="Masukkan nomor telepon" />
                <flux:textarea wire:model="address" label="Alamat" placeholder="Masukkan alamat" />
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
