<div wire:poll.5s="loadStandings" class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">🏆 Ranking</h3>
            <span class="text-xs text-gray-400">Update otomatis tiap 5 detik</span>
        </div>
    </div>

    <div class="p-6">
        {{-- Filters --}}
        <div class="flex flex-wrap gap-3 mb-6">
            <select wire:model.change="selectedEventId"
                    class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Pilih Event</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}">{{ $event->name }}</option>
                @endforeach
            </select>
            <select wire:model.change="filterDivisionId" wire:change="loadStandings"
                    class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $div)
                    <option value="{{ $div->id }}">{{ $div->name }}</option>
                @endforeach
            </select>
            <select wire:model.change="filterCategoryId" wire:change="loadStandings"
                    class="border border-gray-300 rounded-lg px-3 py-2">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Standings --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 w-10">#</th>
                        <th class="px-4 py-3">Atlet</th>
                        <th class="px-4 py-3">Klub</th>
                        <th class="px-4 py-3">Divisi</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Panah</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($standings as $index => $athlete)
                        <tr class="border-b hover:bg-gray-50 {{ $index < 3 ? 'bg-yellow-50' : '' }}">
                            <td class="px-4 py-3">
                                @if($index === 0) 🥇
                                @elseif($index === 1) 🥈
                                @elseif($index === 2) 🥉
                                @else {{ $index + 1 }}
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $athlete['name'] }}</td>
                            <td class="px-4 py-3">{{ $athlete['club'] }}</td>
                            <td class="px-4 py-3">{{ $athlete['division'] }}</td>
                            <td class="px-4 py-3">{{ $athlete['category'] }}</td>
                            <td class="px-4 py-3">{{ $athlete['arrow_count'] }}</td>
                            <td class="px-4 py-3 font-bold text-blue-600">{{ $athlete['total_score'] }}</td>
                            <td class="px-4 py-3">{{ number_format($athlete['average'], 1) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-8 text-center text-gray-400">Belum ada data ranking</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
