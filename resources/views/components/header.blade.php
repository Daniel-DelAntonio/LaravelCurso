{{--Cabeçalho--}}
<header class="bg-white border-b-2">
    <div class="max-w-7xl mx-auto flex items-center justify-between p-4">
        
        <div class="flex gap-4 items-center">
            <a href="{{ route('habits.index') }}" class="habit-btn habit-shadow-lg bg-habit-orange px-2 py-1">
                HT
            </a>
            <p>
                Habit Tracker
            </p>
        </div>
        <div class="flex gap-4 items-center">
        
            @auth
                <form class="inline" action="{{ route('auth.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="p-2 bg-habit-orange habit-btn habit-shadow-lg cursor-pointer">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <div class="flex gap-3">
                    <a href="{{ route('site.login') }}" class="p-2 bg-habit-orange habit-btn habit-shadow-lg">
                        Logar
                    </a>
        
                    <a href="{{ route('site.register') }}" class="p-2 habit-btn habit-shadow-lg">
                        Cadastrar
                    </a>
                </div>
            @endguest

            <a class="habit-btn habit-shadow-lg p-2" href="https://github.com/Daniel-DelAntonio/LaravelCurso" target="_blank">
                <x-icons.github />
            </a>
        </div>
        
    </div>
</header>