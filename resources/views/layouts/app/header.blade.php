<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:header container class="border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden mr-2" icon="bars-2" inset="left" />

            <x-app-logo href="{{ route('dashboard') }}" wire:navigate />

                <flux:navbar.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                    {{ __('Dashboard') }}
                </flux:navbar.item>
                <flux:navbar.item icon="calculator" :href="route('pos.index')" :current="request()->routeIs('pos.*')" wire:navigate>
                    {{ __('Kasir / POS') }}
                </flux:navbar.item>
                
                <flux:dropdown class="max-lg:hidden">
                    <flux:navbar.item icon="server" class="cursor-pointer">{{ __('Master Data') }} <flux:icon.chevron-down class="size-4 ml-1"/></flux:navbar.item>
                    <flux:menu>
                        <flux:menu.item icon="archive-box" :href="route('products.index')" wire:navigate>{{ __('Produk') }}</flux:menu.item>
                        <flux:menu.item icon="tag" :href="route('categories.index')" wire:navigate>{{ __('Kategori') }}</flux:menu.item>
                        <flux:menu.item icon="truck" :href="route('suppliers.index')" wire:navigate>{{ __('Supplier') }}</flux:menu.item>
                    </flux:menu>
                </flux:dropdown>

                <flux:dropdown class="max-lg:hidden">
                    <flux:navbar.item icon="chart-pie" class="cursor-pointer">{{ __('Laporan') }} <flux:icon.chevron-down class="size-4 ml-1"/></flux:navbar.item>
                    <flux:menu>
                        <flux:menu.item icon="chart-bar" :href="route('reports.sales')" wire:navigate>{{ __('Penjualan & Laba') }}</flux:menu.item>
                        <flux:menu.item icon="exclamation-triangle" :href="route('reports.stock')" wire:navigate>{{ __('Stok Menipis') }}</flux:menu.item>
                    </flux:menu>
                </flux:dropdown>
            </flux:navbar>

            <flux:spacer />

            <flux:navbar class="me-1.5 space-x-0.5 rtl:space-x-reverse py-0! fixed top-1/2 -translate-y-1/2 right-2">
                <flux:tooltip :content="__('Search')" position="bottom">
                    <flux:navbar.item class="!h-10 [&>div>svg]:size-5" icon="magnifying-glass" href="#" :label="__('Search')" />
                </flux:tooltip>
                <flux:tooltip :content="__('Repository')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="folder-git-2"
                        href="https://github.com/laravel/livewire-starter-kit"
                        target="_blank"
                        :label="__('Repository')"
                    />
                </flux:tooltip>
                <flux:tooltip :content="__('Documentation')" position="bottom">
                    <flux:navbar.item
                        class="h-10 max-lg:hidden [&>div>svg]:size-5"
                        icon="book-open-text"
                        href="https://laravel.com/docs/starter-kits#livewire"
                        target="_blank"
                        :label="__('Documentation')"
                    />
                </flux:tooltip>
            </flux:navbar>

            <x-desktop-user-menu />
        </flux:header>

        <!-- Mobile Menu -->
        <flux:sidebar collapsible="mobile" sticky class="lg:hidden border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

                <flux:sidebar.group :heading="__('Platform')">
                    <flux:sidebar.item icon="layout-grid" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard')  }}
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="calculator" :href="route('pos.index')" :current="request()->routeIs('pos.*')" wire:navigate>
                        {{ __('Kasir / POS') }}
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Master Data')">
                    <flux:sidebar.item icon="archive-box" :href="route('products.index')" wire:navigate>{{ __('Produk') }}</flux:sidebar.item>
                    <flux:sidebar.item icon="tag" :href="route('categories.index')" wire:navigate>{{ __('Kategori') }}</flux:sidebar.item>
                    <flux:sidebar.item icon="truck" :href="route('suppliers.index')" wire:navigate>{{ __('Supplier') }}</flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Laporan')">
                    <flux:sidebar.item icon="chart-bar" :href="route('reports.sales')" wire:navigate>{{ __('Penjualan & Laba') }}</flux:sidebar.item>
                    <flux:sidebar.item icon="exclamation-triangle" :href="route('reports.stock')" wire:navigate>{{ __('Stok Menipis') }}</flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>
                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>
        </flux:sidebar>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
