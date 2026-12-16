<x-layout>
    <main class="max-w-5xl mx-auto py-10 px-4 min-h-[80vh] w-full">
        <h1 class="text-2xl font-bold text-center">
            Editar Hábito
        </h1>
        <section class="habit-shadow-lg bg-white max-w-[600px] mx-auto p-10 pb-6 mt-4">
            
            <form action="{{ route('habits.update', $habit) }}" method="post" class="flex flex-col gap-4 mt-4">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-2 mb-4">
                    <label for="name" class="text-xl font-bold">
                        Nome do Hábito:
                    </label>
                    <input type="text" value="{{ $habit->name}}" name="name" id="name" placeholder="Nome do Hábito" class="bg-white p-2 habit-shadow @error('name') border-red-500 @enderror">
                    <p>
                        @error('name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </p>
                </div>

                <button type="submit" class="bg-habit-orange habit-shadow-lg habit-btn p-2 hover:bg-orange-600">
                    Atualizar Hábito
                </button>
            </form>
            
        </section>
    </main>
</x-layout>