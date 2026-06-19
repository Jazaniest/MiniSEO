<div>
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Manajemen Atlet</h3>
                <button wire:click="$toggle('showForm')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ $showForm ? 'Tutup' : 'Tambah Atlet' }}
                </button>
            </div>
        </div>

        <div class="p-6">
            {{-- Event Selection --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Event</label>
                <select wire:model.change="selectedEventId"
                        class="w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">-- Pilih Event --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>

            @if($selectedEventId)
                {{-- Form --}}
                @if($showForm)
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <h4 class="text-md font-semibold mb-4">{{ $editingAthlete ? 'Edit Atlet' : 'Tambah Atlet Baru' }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <input type="text" wire:model="name" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Klub</label>
                                <input type="text" wire:model="club" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bib Number</label>
                                <input type="text" wire:model="bib_number" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Divisi</label>
                                <select wire:model="division_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="">-- Pilih Divisi --</option>
                                    @foreach($divisions as $div)
                                        <option value="{{ $div->id }}">{{ $div->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                                <select wire:model="category_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                <select wire:model="gender" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                                    <option value="">-- Pilih --</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                                <input type="date" wire:model="birth_date" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>
                        </div>
                        <div class="flex space-x-3 mt-4">
                            <button wire:click="{{ $editingAthlete ? 'updateAthlete' : 'createAthlete' }}"
                                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                {{ $editingAthlete ? 'Update' : 'Simpan' }}
                            </button>
                            <button wire:click="cancelEdit"
                                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition">Batal</button>
                        </div>
                    </div>
                @endif

                {{-- Filters --}}
                <div class="flex flex-wrap gap-3 mb-4">
                    <select wire:model.change="filterDivisionId" wire:change="loadAthletes"
                            class="border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $div)
                            <option value="{{ $div->id }}">{{ $div->name }}</option>
                        @endforeach
                    </select>
                    <select wire:model.change="filterCategoryId" wire:change="loadAthletes"
                            class="border border-gray-300 rounded-lg px-3 py-2">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                            <tr>
                                <th class="px-4 py-3">Bib</th>
                                <th class="px-4 py-3">Nama</th>
                                <th class="px-4 py-3">Klub</th>
                                <th class="px-4 py-3">Divisi</th>
                                <th class="px-4 py-3">Kategori</th>
                                <th class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($athletes as $athlete)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-4 py-3">{{ $athlete->bib_number }}</td>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $athlete->name }}</td>
                                    <td class="px-4 py-3">{{ $athlete->club }}</td>
                                    <td class="px-4 py-3">{{ $athlete->division->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $athlete->category->name ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <button wire:click="editAthlete({{ $athlete->id }})" class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                                        <button wire:click="deleteAthlete({{ $athlete->id }})" wire:confirm="Hapus atlet ini?" class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-4 py-4 text-center text-gray-400">Belum ada atlet</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
