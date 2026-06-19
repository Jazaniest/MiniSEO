<?php

namespace App\Http\Livewire\Admin;

use App\Models\Athlete;
use App\Models\Event;
use App\Models\Target;
use App\Models\TargetAthlete;
use Livewire\Component;
use Illuminate\Database\Eloquent\Collection;

class TargetManager extends Component
{
    public Collection $events;
    public $selectedEventId = '';
    public $targets;
    public $targetCount = 1;

    public function mount(): void
    {
        $this->events = Event::all();
    }

    public function loadTargets(): void
    {
        if ($this->selectedEventId) {
            $this->targets = Target::with(['athletes', 'athletes.division'])
                ->where('event_id', $this->selectedEventId)
                ->get();
        } else {
            $this->targets = collect();
        }
    }

    public function generateTargets(): void
    {
        $this->validate([
            'selectedEventId' => 'required|exists:events,id',
            'targetCount' => 'required|integer|min:1|max:100',
        ]);

        // Remove existing targets
        Target::where('event_id', $this->selectedEventId)->delete();

        for ($i = 1; $i <= $this->targetCount; $i++) {
            Target::create([
                'event_id' => $this->selectedEventId,
                'target_number' => $i,
            ]);
        }

        $this->autoPlaceAthletes();
        $this->loadTargets();
    }

    private function autoPlaceAthletes(): void
    {
        $athletes = Athlete::where('event_id', $this->selectedEventId)->get();
        $targets = Target::where('event_id', $this->selectedEventId)->orderBy('target_number')->get();

        if ($targets->isEmpty()) return;

        TargetAthlete::whereIn('target_id', $targets->pluck('id'))->delete();

        foreach ($athletes as $index => $athlete) {
            $targetIndex = $index % $targets->count();
            $target = $targets[$targetIndex];

            // Count current athletes on target to determine position
            $position = TargetAthlete::where('target_id', $target->id)->count() + 1;

            if ($position <= 4) {
                TargetAthlete::create([
                    'target_id' => $target->id,
                    'athlete_id' => $athlete->id,
                    'position' => $position,
                ]);
            }
        }
    }

    public function removeAthleteFromTarget($targetId, $athleteId): void
    {
        TargetAthlete::where('target_id', $targetId)
            ->where('athlete_id', $athleteId)
            ->delete();
        $this->loadTargets();
    }

    public function render()
    {
        return view('livewire.admin.target-manager');
    }
}
