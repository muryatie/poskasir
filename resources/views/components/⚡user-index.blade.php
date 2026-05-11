<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public $search = '';
    public $userId = null;
    
    // User fields
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    public $role = 'user';

    public $isEdit = false;

    public function mount()
    {
        if (!Gate::allows('manage-users')) {
            abort(403);
        }
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->userId,
            'password' => $this->isEdit ? 'nullable|min:8|confirmed' : 'required|min:8|confirmed',
            'role' => 'required|in:super_admin,admin,user',
        ];
    }

    public function create()
    {
        $this->reset('userId', 'name', 'email', 'password', 'password_confirmation', 'role', 'isEdit');
        $this->role = 'user';
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'user-modal');
    }

    public function edit($id)
    {
        $this->isEdit = true;
        $this->userId = $id;
        $user = User::findOrFail($id);
        
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->password = '';
        $this->password_confirmation = '';
        
        $this->resetValidation();
        $this->dispatch('modal-open', name: 'user-modal');
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        if (!empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(
            ['id' => $this->userId],
            $data
        );

        $this->dispatch('modal-close', name: 'user-modal');
        \Flux::toast('User berhasil disimpan.');
    }

    public function delete($id)
    {
        if (auth()->id() == $id) {
            \Flux::toast('Anda tidak bisa menghapus diri sendiri.', variant: 'danger');
            return;
        }

        User::findOrFail($id)->delete();
        \Flux::toast('User berhasil dihapus.');
    }

    public function with()
    {
        return [
            'users' => User::where(function($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                })
                ->orderBy('id', 'desc')
                ->paginate(10),
        ];
    }
};
?>

<div x-on:modal-open.window="$flux.modal($event.detail.name).show()" x-on:modal-close.window="$flux.modal($event.detail.name).hide()">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-xl font-bold">Manajemen User</h2>
            <p class="text-sm text-neutral-500">Kelola user dan role akses sistem</p>
        </div>
        <flux:button wire:click="create" variant="primary" icon="plus">Tambah User</flux:button>
    </div>

    <flux:card>
        <div class="mb-4 w-1/3">
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Cari nama atau email..." />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Nama</flux:table.column>
                <flux:table.column>Email</flux:table.column>
                <flux:table.column>Role</flux:table.column>
                <flux:table.column>Terdaftar</flux:table.column>
                <flux:table.column>Aksi</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($users as $user)
                <flux:table.row :key="$user->id">
                    <flux:table.cell>
                        <div class="flex items-center gap-2">
                            <flux:avatar :name="$user->name" :initials="$user->initials()" size="sm" />
                            <span class="font-medium">{{ $user->name }}</span>
                        </div>
                    </flux:table.cell>
                    <flux:table.cell>{{ $user->email }}</flux:table.cell>
                    <flux:table.cell>
                        @if($user->role === 'super_admin')
                            <flux:badge color="purple" inset="top bottom">Super Admin</flux:badge>
                        @elseif($user->role === 'admin')
                            <flux:badge color="blue" inset="top bottom">Admin</flux:badge>
                        @else
                            <flux:badge color="zinc" inset="top bottom">User / Kasir</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>{{ $user->created_at->format('d/m/Y') }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex gap-2">
                            <flux:button size="sm" variant="subtle" icon="pencil-square" wire:click="edit({{ $user->id }})" />
                            @if(auth()->id() !== $user->id)
                                <flux:button size="sm" variant="danger" icon="trash" wire:click="delete({{ $user->id }})" wire:confirm="Hapus user ini?" />
                            @endif
                        </div>
                    </flux:table.cell>
                </flux:table.row>
                @empty
                <flux:table.row>
                    <flux:table.cell colspan="5" class="text-center text-neutral-500">Tidak ada data user</flux:table.cell>
                </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </flux:card>

    <flux:modal name="user-modal" class="md:w-[500px]">
        <form wire:submit="save">
            <div class="mb-4">
                <h3 class="text-lg font-bold">{{ $isEdit ? 'Edit User' : 'Tambah User' }}</h3>
            </div>
            
            <div class="space-y-4">
                <flux:input wire:model="name" label="Nama Lengkap" placeholder="Masukkan nama lengkap" required />
                <flux:input wire:model="email" label="Email" type="email" placeholder="email@example.com" required />
                
                <flux:select wire:model="role" label="Role">
                    <option value="user">User / Kasir (Transaksi Saja)</option>
                    <option value="admin">Admin (Input Produk & Master Data)</option>
                    <option value="super_admin">Super Admin (Kendali Mutlak)</option>
                </flux:select>
                
                <div class="grid grid-cols-2 gap-4">
                    <flux:input wire:model="password" label="Password" type="password" placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}" />
                    <flux:input wire:model="password_confirmation" label="Konfirmasi Password" type="password" />
                </div>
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
