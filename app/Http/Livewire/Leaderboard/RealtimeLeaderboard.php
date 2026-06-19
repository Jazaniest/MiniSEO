<?php

namespace App\Http\Livewire\Leaderboard;

use App\Models\Athlete;
use App\Models\Category;
use App\Models\Division;
use App\Models\Event;
use App\Models\Score;
use Livewire\Component;

class RealtimeLeaderboard extends Component
{
    public $events;
    public $selectedEventId = '';
    public $divisions;
    public $categories;
    public $filterDivisionId = '';
    public $filterCategoryId = '';
    public $standings = [];

    public function mount(): void
    {
        $this->events = Event::latest()->get();
        $this->divisions = collect();
        $this->categories = collect();

        if ($this->events->isNotEmpty()) {
            $this->selectedEventId = (string) session('selected_event_id', $this->events->first()->id);
            $this->loadFilters();
            $this->loadStandings();
        }
    }

    public function updatedSelectedEventId(): void
    {
        session(['selected_event_id' => $this->selectedEventId]);
        $this->loadFilters();
        $this->loadStandings();
    }

    public function loadFilters(): void
    {
        if ($this->selectedEventId) {
            $this->divisions = Division::where('event_id', $this->selectedEventId)->get();
            $this->categories = Category::where('event_id', $this->selectedEventId)->get();
        } else {
            $this->divisions = collect();
            $this->categories = collect();
        }
    }

    public function loadStandings(): void
    {
        if (!$this->selectedEventId) {
            $this->standings = [];
            return;
        }

        $query = Athlete::withSum(['scores as total_score' => function ($q) {
            $q->selectRaw('COALESCE(SUM(CASE WHEN score = \'M\' THEN 0 ELSE CAST(score AS INTEGER) END), 0)');
        }], 'score')
            ->withCount('scores')
            ->where('event_id', $this->selectedEventId);

        if ($this->filterDivisionId) {
            $query->where('division_id', $this->filterDivisionId);
        }
        if ($this->filterCategoryId) {
            $query->where('category_id', $this->filterCategoryId);
        }

        // Raw query for total score since SQLite doesn't support aggregate with string cast well
        $athletes = Athlete::with(['division', 'category'])
            ->with(['scores' => function ($q) {
                $q->selectRaw('athlete_id, COALESCE(SUM(CASE WHEN score = \'M\' THEN 0 ELSE CAST(score AS INTEGER) END), 0) as total')
                    ->groupBy('athlete_id');
            }])
            ->where('event_id', $this->selectedEventId);

        if ($this->filterDivisionId) {
            $athletes->where('division_id', $this->filterDivisionId);
        }
        if ($this->filterCategoryId) {
            $athletes->where('category_id', $this->filterCategoryId);
        }

        $allAthletes = $athletes->get();

        $this->standings = $allAthletes->map(function ($athlete) {
            $total = Score::where('athlete_id', $athlete->id)
                ->get()
                ->sum(fn($s) => $s->score === 'M' ? 0 : (int) $s->score);
            $count = Score::where('athlete_id', $athlete->id)->count();

            return (object) [
                'id' => $athlete->id,
                'name' => $athlete->name,
                'club' => $athlete->club,
                'bib_number' => $athlete->bib_number,
                'division' => $athlete->division?->name ?? '-',
                'category' => $athlete->category?->name ?? '-',
                'total_score' => $total,
                'arrow_count' => $count,
                'average' => $count > 0 ? round($total / $count, 1) : 0,
            ];
        })->sortByDesc('total_score')->values()->toArray();
    }

    public function render()
    {
        return view('livewire.leaderboard.realtime-leaderboard')
            ->layout('layouts.app', ['title' => 'Ranking']);
    }
}
