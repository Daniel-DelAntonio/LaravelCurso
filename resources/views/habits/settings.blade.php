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
                Configurar Hábitos
            </h2>

            <ul class="flex flex-col gap-2">
                @forelse ($habits as $item)
                    <li class="habit-shadow-lg p-2 bg-[#ffdaac]">
                        <div class="flex gap-2 items-center">
                            <p class="font-bold text-lg">
                                {{ $item->name }}
                            </p>
                            <p>
                                [{{ $item->habitLogs->count() }}]
                            </p>

                            <a href="{{ route('habits.edit', $item) }}" class="bg-blue-500 text-white p-1 hover:bg-blue-700 cursor-pointer">
                                <x-icons.edit />
                            </a>

                            <form action="{{ route('habits.destroy', $item) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="bg-red-500 text-white p-1 hover:bg-red-700 cursor-pointer">
                                    <x-icons.trash />
                                </button>
                            </form>
                        </div>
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


