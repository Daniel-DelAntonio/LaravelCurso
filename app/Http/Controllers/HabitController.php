<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Models\Habit;
use App\Models\HabitLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HabitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $habits = Auth::user()->habits;

        return view('dashboard', compact('habits'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('habits.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(HabitRequest $request)
    {
        $validated = $request->validated();

        Auth::user()->habits()->create($validated);

        return redirect()->route('habits.index')->with('success', 'Hábito criado com sucesso!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Habit $habit)
    {
        return view('habits.edit', compact('habit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Habit $habit)
    {
        if ($habit->user_id !== Auth::user()->id) {
            abort(403, 'Ação não autorizada.');
        }

        $habit->update($request->all());

        return redirect()->route('habits.index')->with('success', 'Hábito atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Habit $habit)
    {
        if ($habit->user_id !== Auth::user()->id) {
            abort(403, 'Ação não autorizada.');
        }

        $habit->delete();

        return redirect()->route('habits.index')->with('success', 'Hábito removido com sucesso!');
    }

    public function settings()
    {
        $habits = Auth::user()->habits;

        return view('habits.settings', compact('habits'));
    }

    public function toggle(Habit $habit)
    {
        if ($habit->user_id !== Auth::user()->id) {
            abort(403, 'Ação não autorizada.');
        }
        // Pega a data atual
        $today = Carbon::today()->toDateString();

        // Pega o log
        $log = HabitLog::query()
            ->where('habit_id', $habit->id)
            ->where('completed_at', $today)
            ->first();

        if ($log) {
            // Se o registro já existe, remove o registro do hábito para o dia atual
            $log->delete();
            $message = 'Hábito desmarcado';
        } else {
            // Se o registro não existe, cria um novo registro do hábito para o dia atual
            HabitLog::create([
                'user_id' => Auth::user()->id,
                'habit_id' => $habit->id,
                'completed_at' => $today,
            ]);
            $message = 'Hábito concluído';
        }

        // Redireciona de volta para a página de hábitos com uma mensagem de sucesso
        return redirect()->route('habits.index')->with('success', $message);
    }
}
