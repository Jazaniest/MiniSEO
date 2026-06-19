<?php

namespace App\Http\Livewire\Admin;

use App\Models\Division;
use App\Models\Event;
use Livewire\Component;

class DivisionManager extends Component
{
    public $events;
    public $selectedEventId = '';
    public $divisions;
    public $name = '';
    public $editingDivision = null;
    public $showForm = false;

    public function mount(): void
    {
        $this->events = Event::all();
    }

    public function loadDivisions(): void
    {
        if ($this->selectedEventId) {
            $this->divisions = Division::where('event_id', $this->selectedEventId)->get();
        } else {
            $this->divisions = collect();
        }
    }

    public function createDivision(): void
    {
        $this->validate([
            'selectedEventId' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
        ]);

        Division::create([
            'event_id' => $this->selectedEventId,
            'name' => $this->name,
        ]);

        $this->name = '';
        $this->showForm = false;
        $this->loadDivisions();
    }

    public function editDivision($id): void
    {
        $this->editingDivision = Division::findOrFail($id);
        $this->name = $this->editingDivision->name;
        $this->showForm = true;
    }

    public function updateDivision(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        $this->editingDivision->update(['name' => $this->name]);
        $this->reset(['name', 'editingDivision', 'showForm']);
        $this->loadDivisions();
    }

    public function deleteDivision($id): void
    {
        Division::findOrFail($id)->delete();
        $this->loadDivisions();
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'editingDivision', 'showForm']);
    }

    public function render()
    {
        return view('livewire.admin.division-manager');
    }
}
