<?php

namespace App\Http\Livewire\Admin;

use App\Models\Event;
use Livewire\Component;
use Illuminate\Database\Eloquent\Collection;

class EventManager extends Component
{
    public Collection $events;
    public string $name = '';
    public string $date = '';
    public string $location = '';
    public ?string $description = null;
    public ?Event $editingEvent = null;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->loadEvents();
    }

    public function loadEvents(): void
    {
        $this->events = Event::latest()->get();
    }

    public function createEvent(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Event::create([
            'name' => $this->name,
            'date' => $this->date,
            'location' => $this->location,
            'description' => $this->description,
        ]);

        $this->reset(['name', 'date', 'location', 'description', 'showForm']);
        $this->loadEvents();
    }

    public function editEvent($eventId): void
    {
        $this->editingEvent = Event::findOrFail($eventId);
        $this->name = $this->editingEvent->name;
        $this->date = $this->editingEvent->date;
        $this->location = $this->editingEvent->location;
        $this->description = $this->editingEvent->description;
        $this->showForm = true;
    }

    public function updateEvent(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->editingEvent->update([
            'name' => $this->name,
            'date' => $this->date,
            'location' => $this->location,
            'description' => $this->description,
        ]);

        $this->reset(['name', 'date', 'location', 'description', 'editingEvent', 'showForm']);
        $this->loadEvents();
    }

    public function deleteEvent($eventId): void
    {
        $event = Event::findOrFail($eventId);
        $event->delete();
        $this->loadEvents();
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'date', 'location', 'description', 'editingEvent', 'showForm']);
    }

    public function render()
    {
        return view('livewire.admin.event-manager');
    }
}
