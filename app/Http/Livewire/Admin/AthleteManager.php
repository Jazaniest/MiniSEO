<?php

namespace App\Http\Livewire\Admin;

use App\Models\Athlete;
use App\Models\Category;
use App\Models\Division;
use App\Models\Event;
use Livewire\Component;
use Illuminate\Database\Eloquent\Collection;

class AthleteManager extends Component
{
    public Collection $events;
    public $selectedEventId = '';
    public $athletes;
    public Collection $divisions;
    public Collection $categories;

    public $name = '';
    public $club = '';
    public $bib_number = '';
    public $division_id = '';
    public $category_id = '';
    public $gender = '';
    public $birth_date = '';

    public ?Athlete $editingAthlete = null;
    public bool $showForm = false;

    // Filters
    public $filterDivisionId = '';
    public $filterCategoryId = '';

    public function mount(): void
    {
        $this->events = Event::all();
        $this->divisions = collect();
        $this->categories = collect();
    }

    public function updatedSelectedEventId(): void
    {
        $this->divisions = Division::where('event_id', $this->selectedEventId)->get();
        $this->categories = Category::where('event_id', $this->selectedEventId)->get();
        $this->loadAthletes();
    }

    public function loadAthletes(): void
    {
        if (!$this->selectedEventId) {
            $this->athletes = collect();
            return;
        }

        $query = Athlete::with(['division', 'category'])->where('event_id', $this->selectedEventId);

        if ($this->filterDivisionId) {
            $query->where('division_id', $this->filterDivisionId);
        }
        if ($this->filterCategoryId) {
            $query->where('category_id', $this->filterCategoryId);
        }

        $this->athletes = $query->get();
    }

    public function createAthlete(): void
    {
        $this->validate([
            'selectedEventId' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
            'club' => 'required|string|max:255',
            'bib_number' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'category_id' => 'required|exists:categories,id',
            'gender' => 'nullable|in:L,P',
            'birth_date' => 'nullable|date',
        ]);

        Athlete::create([
            'event_id' => $this->selectedEventId,
            'name' => $this->name,
            'club' => $this->club,
            'bib_number' => $this->bib_number,
            'division_id' => $this->division_id,
            'category_id' => $this->category_id,
            'gender' => $this->gender ?: null,
            'birth_date' => $this->birth_date ?: null,
        ]);

        $this->reset(['name', 'club', 'bib_number', 'division_id', 'category_id', 'gender', 'birth_date', 'showForm', 'editingAthlete']);
        $this->loadAthletes();
    }

    public function editAthlete($id): void
    {
        $this->editingAthlete = Athlete::findOrFail($id);
        $this->name = $this->editingAthlete->name;
        $this->club = $this->editingAthlete->club;
        $this->bib_number = $this->editingAthlete->bib_number;
        $this->division_id = (string) $this->editingAthlete->division_id;
        $this->category_id = (string) $this->editingAthlete->category_id;
        $this->gender = $this->editingAthlete->gender ?? '';
        $this->birth_date = $this->editingAthlete->birth_date?->format('Y-m-d') ?? '';
        $this->showForm = true;
    }

    public function updateAthlete(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'club' => 'required|string|max:255',
            'bib_number' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'category_id' => 'required|exists:categories,id',
            'gender' => 'nullable|in:L,P',
            'birth_date' => 'nullable|date',
        ]);

        $this->editingAthlete->update([
            'name' => $this->name,
            'club' => $this->club,
            'bib_number' => $this->bib_number,
            'division_id' => $this->division_id,
            'category_id' => $this->category_id,
            'gender' => $this->gender ?: null,
            'birth_date' => $this->birth_date ?: null,
        ]);

        $this->reset(['name', 'club', 'bib_number', 'division_id', 'category_id', 'gender', 'birth_date', 'showForm', 'editingAthlete']);
        $this->loadAthletes();
    }

    public function deleteAthlete($id): void
    {
        Athlete::findOrFail($id)->delete();
        $this->loadAthletes();
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'club', 'bib_number', 'division_id', 'category_id', 'gender', 'birth_date', 'showForm', 'editingAthlete']);
    }

    public function render()
    {
        return view('livewire.admin.athlete-manager');
    }
}
