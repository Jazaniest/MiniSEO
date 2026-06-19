<?php

namespace App\Http\Livewire\Scoring;

use App\Models\Athlete;
use App\Models\End;
use App\Models\Score;
use App\Models\Target;
use Livewire\Component;

class TargetScoring extends Component
{
    public Target $target;
    public $athletes;
    public $ends;
    public $currentEndNumber = 1;
    public $arrowsPerEnd = 6;

    public function mount($targetNumber): void
    {
        $this->target = Target::where('target_number', $targetNumber)
            ->with('athletes')
            ->firstOrFail();

        $this->athletes = $this->target->athletes;

        // Determine current end number
        $lastEnd = End::where('target_id', $this->target->id)->latest('end_number')->first();
        $this->currentEndNumber = $lastEnd ? $lastEnd->end_number + 1 : 1;

        $this->loadEnds();
    }

    public function loadEnds(): void
    {
        $this->ends = End::with(['scores'])
            ->where('target_id', $this->target->id)
            ->orderBy('end_number')
            ->get();
    }

    public function recordScore($athleteId, $score): void
    {
        // Ensure end exists
        $end = End::firstOrCreate([
            'target_id' => $this->target->id,
            'end_number' => $this->currentEndNumber,
        ]);

        // Find the next arrow number for this athlete in this end
        $lastArrow = Score::where('end_id', $end->id)
            ->where('athlete_id', $athleteId)
            ->max('arrow_number');

        $arrowNumber = ($lastArrow ?? 0) + 1;

        if ($arrowNumber > $this->arrowsPerEnd) {
            $this->dispatch('alert', type: 'warning', message: 'End ini sudah penuh (maks ' . $this->arrowsPerEnd . ' panah)');
            return;
        }

        Score::create([
            'end_id' => $end->id,
            'athlete_id' => $athleteId,
            'arrow_number' => $arrowNumber,
            'score' => $score,
        ]);

        $this->loadEnds();
    }

    public function deleteScore($scoreId): void
    {
        Score::findOrFail($scoreId)->delete();
        $this->loadEnds();
    }

    public function nextEnd(): void
    {
        $this->currentEndNumber++;
        $this->loadEnds();
    }

    public function prevEnd(): void
    {
        if ($this->currentEndNumber > 1) {
            $this->currentEndNumber--;
            $this->loadEnds();
        }
    }

    public function render()
    {
        return view('livewire.scoring.target-scoring');
    }
}
