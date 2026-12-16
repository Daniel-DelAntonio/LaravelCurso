<x-layout>
    <main class="max-w-5xl mx-auto py-10 px-4 min-h-[80vh] w-full"> <!-- container mx-auto p-10 px-4 -->

        {{-- NAVBAR --}}
        <x-navbar />

        <div class="flex flex-col gap-4 items-start">

            {{-- TITLE --}}
            <x-title>
                Configurar Hábitos
            </x-title>

            {{-- LISTAGEM --}}
            <ul class="flex flex-col gap-2 w-full mt-2">
                @forelse ($habits as $item)

                    {{-- HÁBITOS --}}
                    <li class="flex gap-2 items-center justify-between w-full mt-1">

                        <div class="habit-shadow-lg p-2 bg-[#ffdaac] w-full">

                            <p class="font-bold text-lg">
                                {{ $item->name }}
                            </p>
                        </div>

                        {{-- EDIT --}}
                        <a href="{{ route('habits.edit', $item) }}" class="habit-shadow-lg bg-white text-black p-2 hover:bg-blue-700 cursor-pointer">
                            <x-icons.edit />
                        </a>

                        {{-- DELETE --}}
                        <form action="{{ route('habits.destroy', $item) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="habit-shadow-lg bg-red-500 text-white p-2 hover:bg-red-700 cursor-pointer">
                                <x-icons.trash />
                            </button>
                        </form>
                    </li>

                 @empty
                    <p>Você ainda não possui hábitos cadastrados.</p>
                @endforelse
            </ul>

            {{-- ADICIONAR --}}
            <div>
                <a href="{{ route('habits.create') }}" class="p-2 habit-shadow-lg habit-button bg-habit-orange hover:bg-orange-600 font-bold">
                    + Adicionar
                </a>
            </div>
        </div>
        
    </main>
</x-layout>


