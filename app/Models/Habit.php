<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
    ];

    // Um hábito pertence a um usuário, então a relação é belongsTo
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Um hábito pode ter muitos registros de hábitos, então a relação é hasMany
    public function habitLogs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    public function wascompletedToday(): bool
    {
        return $this->habitLogs
            ->where('completed_at', Carbon::today()->toDateString())
            ->isNotEmpty();
    }

    /**
     * Generate a year grid for the given year.
     *
     * @param int $year O ano para o qual gerar a matriz de semanas.
     * @return array Uma matriz de semanas, onde cada semana é uma matriz de dias (Carbon instances).
     */
    public static function generateYearGrid(int $year): array
    {

        // Primeiro e último dia do ano
        $startDate = \Carbon\Carbon::create($year, 1, 1); // 01/01/YYYY
        $endDate = \Carbon\Carbon::create($year, 12, 31); // 31/12/YYYY

        $weeks = [];
        $currentWeek = [];

        // Preenche dias vazios no início (se o ano não começar no domingo)
        $firstDayOfWeek = $startDate->dayOfWeek; // 0 = domingo, 1 = segunda, etc
        for ($i = 0; $i < $firstDayOfWeek; $i++) {
            $currentWeek[] = null; // Placeholder vazio
        }

        // Agrupa os dias em semanas (domingo a sábado)
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $currentWeek[] = $date->copy();

            // Fecha a semana no sábado ou no último dia
            if ($date->isSaturday() || $date->eq($endDate)) {
                $weeks[] = $currentWeek;
                $currentWeek = [];
            }
        }

        return $weeks;
    }

    public function wasCompletedOn(Carbon $date): bool
    {
        return $this->habitLogs
            ->where('completed_at', $date->toDateString())
            ->isNotEmpty();
    }
}
