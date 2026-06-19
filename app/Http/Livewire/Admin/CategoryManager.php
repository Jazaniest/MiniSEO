<?php

namespace App\Http\Livewire\Admin;

use App\Models\Category;
use App\Models\Event;
use Livewire\Component;

class CategoryManager extends Component
{
    public $events;
    public $selectedEventId = '';
    public $categories;
    public $name = '';
    public $editingCategory = null;
    public $showForm = false;

    public function mount(): void
    {
        $this->events = Event::all();
    }

    public function loadCategories(): void
    {
        if ($this->selectedEventId) {
            $this->categories = Category::where('event_id', $this->selectedEventId)->get();
        } else {
            $this->categories = collect();
        }
    }

    public function createCategory(): void
    {
        $this->validate([
            'selectedEventId' => 'required|exists:events,id',
            'name' => 'required|string|max:255',
        ]);

        Category::create([
            'event_id' => $this->selectedEventId,
            'name' => $this->name,
        ]);

        $this->name = '';
        $this->showForm = false;
        $this->loadCategories();
    }

    public function editCategory($id): void
    {
        $this->editingCategory = Category::findOrFail($id);
        $this->name = $this->editingCategory->name;
        $this->showForm = true;
    }

    public function updateCategory(): void
    {
        $this->validate(['name' => 'required|string|max:255']);
        $this->editingCategory->update(['name' => $this->name]);
        $this->reset(['name', 'editingCategory', 'showForm']);
        $this->loadCategories();
    }

    public function deleteCategory($id): void
    {
        Category::findOrFail($id)->delete();
        $this->loadCategories();
    }

    public function cancelEdit(): void
    {
        $this->reset(['name', 'editingCategory', 'showForm']);
    }

    public function render()
    {
        return view('livewire.admin.category-manager');
    }
}
