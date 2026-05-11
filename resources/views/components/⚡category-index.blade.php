<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryId = null;
    public $name = '';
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
        ];
    }

    public function create()
    {
        $this->reset('name', 'categoryId', 'isEdit');
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'category-modal');
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->categoryId = $id;
        $category = Category::findOrFail($id);
        $this->name = $category->name;
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'category-modal');
    }

    public function save()
    {
        $this->validate();

        Category::updateOrCreate(
            ['id' => $this->categoryId],
            [
                'name' => $this->name,
            ]
        );

        $this->dispatch('modal-close', name: 'category-modal');
        $this->reset('name', 'categoryId', 'isEdit');
        
        \Flux::toast('Kategori berhasil disimpan.');
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        \Flux::toast('Kategori berhasil dihapus.');
    }

    public function with()
    {
        return [
            'categories' => Category::where('name', 'like', '%'.$this->search.'%')
                ->orderBy('id', 'desc')
                ->paginate(10)
        ];
    }
};
?>

<div x-on:modal-open.window="$flux.modal($event.detail.name).show()" x-on:modal-close.window="$flux.modal($event.detail.name).hide()">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Kategori</h2>
            <p class="text-sm text-neutral-500">Kelola master data kategori produk</p>
        </div>
        <flux:button wire:click="create" variant="primary" icon="plus">Tambah Kategori</flux:button>
    </div>

    <flux:card>
        <div class="mb-4 w-1/3">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari kategori..." />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>ID</flux:table.column>
                <flux:table.column>Nama Kategori</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($categories as $category)
                <flux:table.row :key="$category->id">
                    <flux:table.cell>{{ $category->id }}</flux:table.cell>
                    <flux:table.cell>{{ $category->name }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square" wire:click="edit({{ $category->id }})" />
                            @if(auth()->user()->isSuperAdmin())
                            <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $category->id }})" wire:confirm="Hapus kategori ini?" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="3" class="text-center text-neutral-500">Tidak ada data</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    </flux:card>

    <flux:modal name="category-modal" class="md:w-96">
        <form wire:submit="save">
            <div class="mb-4">
                <h3 class="text-lg font-bold">{{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
            </div>
            
            <div class="space-y-4">
                <flux:input wire:model="name" label="Nama Kategori" placeholder="Masukkan nama kategori" required />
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