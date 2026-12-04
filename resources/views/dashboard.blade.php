<x-layout>
    <main class="py-10 min-h-[calc(100vh-160px)] px-4"> <!-- container mx-auto p-10 px-4 -->

        <x-navbar />


        @session('success')
            <div class="bg-green-100 border-2 border-green-500 block max-w-[350px] text-green-800 rounded mb-4 p-4 mt-4 ">
                {{ session('success') }}
            </div>
        @endsession

        <div class="">
            <h2 class="text-lg mt-8 mb-2">
                {{ date('d/m/Y') }}
            </h2>

            <ul class="flex flex-col gap-2">
                @forelse ($habits as $item)

                @php
                    $wasCompleteToday = $item->habitLogs
                    ->where('user_id', auth()->id())
                    ->where('completed_at', \Carbon\Carbon::today()->toDateString())
                    ->isNotEmpty();
                @endphp

                    <li class="habit-shadow-lg p-2 bg-[#ffdaac]">
                        <form method="POST" action="{{ route('habits.toggle', $item->id) }}" class="flex gap-2 items-center" id="form-{{ $item->id }}">
                            @csrf

                            <input type="checkbox" onchange="document.getElementById('form-{{ $item->id }}').submit()" class="w-5 h-5" {{ $wasCompleteToday ? 'checked' : '' }} {{ $item->is_completed ? 'checked' : '' }}>

                            <p class="font-bold text-lg">
                                {{ $item->name }}
                            </p>
                        </form>
                    </li>

                 @empty
                    <p>Você ainda não possui hábitos cadastrados.</p>
                @endforelse
            </ul>
            <br>
            <div>
                <a href="{{ route('habits.create') }}" class="p-2 habit-shadow-lg habit-button bg-habit-orange hover:bg-orange-600 font-bold">
                    Cadastrar Hábito
                </a>
            </div>
        </div>
        


    </main>
</x-layout>