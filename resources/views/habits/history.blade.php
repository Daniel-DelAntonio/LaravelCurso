<x-layout>
    <main class="max-w-5xl mx-auto py-10 px-4 min-h-[80vh] w-full"> <!-- container mx-auto p-10 px-4 -->

        {{-- NAVBAR--}}
        <x-navbar />
        
        <x-title>
            Histórico
        </x-title>
        
        {{-- YEAR SELECTION --}}
        <div class='my-4'>
            @foreach($avaliableYears as $year)
                <a href="{{ route('habits.history', ['year' => $year]) }}" class="p-2 habit-btn habit-shadow-lg inline-block {{ $year == $selectedYear ? 'bg-habit-orange ' : 'bg-white' }}">
                    {{ $year }}
                </a>
            @endforeach
        </div>

        {{-- HISTORICO --}}
        <div>
            @forelse($habits as $habit)
                <x-contribution :$habit :year="$selectedYear" />
            @empty

                <div>
                    <p class="text-black">
                        Nenhum hábito para exibir histórico.
                    </p>

                    <a href="{{ route('habits.create') }}" class="underline">
                        Crie um novo hábito
                    </a>
                </div>
            @endforelse
        </div>
    </main>
</x-layout>