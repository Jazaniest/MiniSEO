<?php

namespace App\Http\Livewire\Viewer;

use App\Models\Athlete;
use App\Models\Category;
use App\Models\Division;
use App\Models\Event;
use App\Models\Score;
use Livewire\Component;

class LiveDisplay extends Component
{
    public $events;
    public $selectedEventId = '';
    public $event;
    public $divisions;
    public $categories;
    public $activeDivisionId = '';
    public $activeCategoryId = '';
    public $standings = [];

    public function mount(): void
    {
        $this->events = Event::latest()->get();
        if ($this->events->isNotEmpty()) {
            $this->selectedEventId = (string) $this->events->first()->id;
            $this->loadEventData();
        }
    }

    public function updatedSelectedEventId(): void
    {
        $this->loadEventData();
    }

    public function loadEventData(): void
    {
        $this->event = Event::find($this->selectedEventId);
        if ($this->event) {
            $this->divisions = $this->event->divisions;
            $this->categories = $this->event->categories;
            $this->loadStandings();
        }
    }

    public function loadStandings(): void
    {
        if (!$this->selectedEventId) {
            $this->standings = [];
            return;
        }

        $athletes = Athlete::with(['division', 'category'])
            ->where('event_id', $this->selectedEventId);

        if ($this->activeDivisionId) {
            $athletes->where('division_id', $this->activeDivisionId);
        }
        if ($this->activeCategoryId) {
            $athletes->where('category_id', $this->activeCategoryId);
        }

        $allAthletes = $athletes->get();

        $this->standings = $allAthletes->map(function ($athlete) {
            $allScores = Score::where('athlete_id', $athlete->id)->get();
            $total = $allScores->sum(fn($s) => $s->score === 'M' ? 0 : (int) $s->score);
            $count = $allScores->count();

            return (object) [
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
        return view('livewire.viewer.live-display')
            ->layout('layouts.viewer');
    }
}
