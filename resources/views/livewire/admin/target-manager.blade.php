<div>
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Penempatan Target</h3>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Event</label>
                <select wire:model.change="selectedEventId" wire:change="loadTargets"
                        class="w-full md:w-64 border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">-- Pilih Event --</option>
                    @foreach($events as $event)
                        <option value="{{ $event->id }}">{{ $event->name }}</option>
                    @endforeach
                </select>
            </div>

            @if($selectedEventId)
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <div class="flex items-center space-x-3">
                        <label class="text-sm font-medium text-gray-700">Jumlah Target:</label>
                        <input type="number" wire:model="targetCount" min="1" max="100"
                            class="w-20 border border-gray-300 rounded-lg px-3 py-2">
                        <button wire:click="generateTargets" wire:confirm="Generate ulang semua target? Data penempatan akan direset."
                                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Generate Target
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Atlet akan ditempatkan secara round-robin ke target (maks 4 atlet per target)</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($targets as $target)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h4 class="font-semibold text-blue-600 mb-2">Target #{{ $target->target_number }}</h4>
                            <div class="space-y-1">
                                @forelse($target->athletes as $athlete)
                                    <div class="flex justify-between items-center bg-gray-50 px-3 py-1.5 rounded text-sm">
                                        <span>
                                            <span class="text-gray-400 text-xs">#{{ $athlete->pivot->position }}</span>
                                            {{ $athlete->name }}
                                            <span class="text-gray-400">({{ $athlete->division->name ?? '-' }})</span>
                                        </span>
                                        <button wire:click="removeAthleteFromTarget({{ $target->id }}, {{ $athlete->id }})"
                                                class="text-red-500 hover:text-red-700 ml-2">&times;</button>
                                    </div>
                                @empty
                                    <p class="text-gray-400 text-sm">Kosong</p>
                                @endforelse
                            </div>
                            <a href="{{ route('score.target', $target->target_number) }}" target="_blank"
                               class="text-xs text-blue-500 hover:underline mt-2 inline-block">Buka halaman scoring &rarr;</a>
                        </div>
                    @empty
                        <div class="col-span-full text-center text-gray-400 py-8">
                            Belum ada target. Generate target untuk event ini.
                        </div>
                    @endforelse
                </div>
            @endif
        </div>
    </div>
</div>
