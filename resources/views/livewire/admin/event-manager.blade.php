<div>
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Manajemen Event</h3>
                <button wire:click="$toggle('showForm')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ $showForm ? 'Tutup Form' : 'Tambah Event' }}
                </button>
            </div>
        </div>

        <div class="p-6">
            @if($showForm)
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h4 class="text-md font-semibold mb-4">{{ $editingEvent ? 'Edit Event' : 'Tambah Event Baru' }}</h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Event</label>
                            <input type="text" wire:model="name"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                            <input type="date" wire:model="date"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                            <input type="text" wire:model="location"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea wire:model="description" rows="3"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
                        </div>
                    </div>

                    <div class="flex space-x-3 mt-4">
                        <button wire:click="{{ $editingEvent ? 'updateEvent' : 'createEvent' }}"
                                class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                            {{ $editingEvent ? 'Update' : 'Simpan' }}
                        </button>
                        <button wire:click="cancelEdit"
                                class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">
                            Batal
                        </button>
                    </div>
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">Nama Event</th>
                            <th class="px-6 py-3">Tanggal</th>
                            <th class="px-6 py-3">Lokasi</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                            <tr class="bg-white border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">{{ $event->name }}</td>
                                <td class="px-6 py-4">{{ $event->date }}</td>
                                <td class="px-6 py-4">{{ $event->location }}</td>
                                <td class="px-6 py-4">
                                    <button wire:click="editEvent({{ $event->id }})"
                                            class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                                    <button wire:click="deleteEvent({{ $event->id }})" wire:confirm="Hapus event ini?"
                                            class="text-red-600 hover:text-red-900">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
