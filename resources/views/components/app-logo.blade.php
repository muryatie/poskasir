@props([
    'sidebar' => false,
])

@if($sidebar)

    <a href="{{ route('dashboard') }}" class="flex align-center gap-x-2">
            <img src="{{ asset('kasier1.png') }}" alt="POS Kasir" {{ $attributes->merge(['class' => 'h-10  w-10']) }} />
        <div class="ml-1 grid  flex-1 text-left items-center gap-x-1.5">
            <span class="text-lg  font-bold  text-gray-800 grid-row-1">POS<span class="text-orange-600">Kasir</span></span>
        </div>
    </a>
    
    
@else
    <img src="{{ asset('kasier1.png') }}" alt="Kasir POS Logo" {{ $attributes->merge(['class' => 'h-10 w-10 mx-auto']) }} />
    Kasir<span class="text-md font-bold flex align-center">POS</span>
    
@endif