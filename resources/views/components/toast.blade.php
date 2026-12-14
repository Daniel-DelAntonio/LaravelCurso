@php
    $type = session()->has('success') ? 'success' : (session()->has('error') ? 'error' : 'warning');

    $message = session($type);

    $styles = [
        'success' => 'bg-green-100 border-green-500 text-green-800',
        'error' => 'bg-red-100 border-red-500 text-red-800',
        'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-800',
    ];
@endphp

@if(session()->has('success') || session()->has('error') || session()->has('warning'))

    <div id="toast" class="absolute top-22 right-20 mb-4 border-2 p-3 mt-4 flex gap-2 items-center {{ $styles[$type] }}">

        {{-- CLOSE BUTTON --}}
    
        {{-- ICON --}}
        <x-dynamic-component :component="'icons.' . $type" class="mt-4"/>

        {{-- MENSSAGE --}}
        <p class="">
            {{ $message }}
        </p>
    </div>
@endif
