<div>
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Manajemen Kategori</h3>
                <button wire:click="$toggle('showForm')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ $showForm ? 'Tutup' : 'Tambah Kategori' }}
                </button>
            </div>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Event</label>
                <select wire:model.change="selectedEventId" wire:change="loadCategories"
                        class="w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">-- Pilih Event --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>

            @if($showForm && $selectedEventId)
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h4 class="text-md font-semibold mb-4">{{ $editingCategory ? 'Edit Kategori' : 'Tambah Kategori Baru' }}</h4>
                    <div class="flex space-x-3">
                        <input type="text" wire:model="name" placeholder="Nama Kategori"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2">
                        <button wire:click="{{ $editingCategory ? 'updateCategory' : 'createCategory' }}"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            {{ $editingCategory ? 'Update' : 'Simpan' }}
                        </button>
                        <button wire:click="cancelEdit"
                                class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</button>
                    </div>
                </div>
            @endif

            @if($selectedEventId)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-6 py-3">Nama Kategori</th>
                                <th class="px-6 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $category->name }}</td>
                                    <td class="px-6 py-4">
                                        <button wire:click="editCategory({{ $category->id }})"
                                                class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                                        <button wire:click="deleteCategory({{ $category->id }})" wire:confirm="Hapus kategori ini?"
                                                class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="px-6 py-4 text-center text-gray-400">Belum ada kategori</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
