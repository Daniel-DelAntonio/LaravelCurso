<x-layout>
    <main class="max-w-5xl mx-auto py-10 px-4 min-h-[80vh] w-full"> <!-- container mx-auto p-10 px-4 -->

        {{-- NAVBAR --}}
        <x-navbar />

        <div class="flex flex-col gap-4 items-start">

            <x-title>
                {{ \Carbon\Carbon::now()->locale('pt_BR')->translatedFormat('l, d \d\e F') }}
            </x-title>

            <ul class="flex flex-col gap-2 w-full">
                @forelse ($habits as $item)

                    <li class="habit-shadow-lg p-2 bg-[#ffdaac]">
                        <form method="POST" action="{{ route('habits.toggle', $item->id) }}" class="flex gap-2 items-center" id="form-{{ $item->id }}">
                            @csrf

                            <input type="checkbox" onchange="document.getElementById('form-{{ $item->id }}').submit()" class="w-5 h-5" {{ $item->wascompletedToday() ? 'checked' : '' }} {{ $item->is_completed ? 'checked' : '' }}>

                            <p class="font-bold text-lg">
                                {{ $item->name }}
                            </p>
                        </form>
                    </li>

                 @empty
                    <p>Você ainda não possui hábitos cadastrados.</p>
                @endforelse
            </ul>

            <div>
                <a href="{{ route('habits.create') }}" class="p-2 habit-shadow-lg habit-button bg-habit-orange hover:bg-orange-600 font-bold">
                    + Adicionar
                </a>
            </div>
        </div>
        
    </main>
</x-layout>