<div wire:poll.5s="loadStandings" class="min-h-screen">
    {{-- Header --}}
    <div class="text-center mb-8">
        <h1 class="text-5xl font-bold text-white mb-2">🏹 {{ $event->name ?? 'MiniSEO' }}</h1>
        @if($event)
            <p class="text-xl text-blue-300">{{ $event->date }} &mdash; {{ $event->location }}</p>
        @endif
    </div>

    {{-- Controls --}}
    <div class="flex flex-wrap justify-center gap-4 mb-8">
        <select wire:model.change="selectedEventId"
                class="bg-slate-800 text-white border border-slate-600 rounded-lg px-4 py-3 text-lg w-64">
            @foreach($events as $ev)
                <option value="{{ $ev->id }}">{{ $ev->name }}</option>
            @endforeach
        </select>
        <select wire:model.change="activeDivisionId" wire:change="loadStandings"
                class="bg-slate-800 text-white border border-slate-600 rounded-lg px-4 py-3 text-lg">
            <option value="">Semua Divisi</option>
            @foreach($divisions as $div)
                <option value="{{ $div->id }}">{{ $div->name }}</option>
            @endforeach
        </select>
        <select wire:model.change="activeCategoryId" wire:change="loadStandings"
                class="bg-slate-800 text-white border border-slate-600 rounded-lg px-4 py-3 text-lg">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Standings Table --}}
    <div class="bg-slate-800/50 rounded-xl overflow-hidden max-w-6xl mx-auto">
        <table class="w-full text-white">
            <thead>
                <tr class="bg-slate-700 text-blue-300 text-lg">
                    <th class="px-6 py-4 text-left">#</th>
                    <th class="px-6 py-4 text-left">Atlet</th>
                    <th class="px-6 py-4 text-left">Klub</th>
                    <th class="px-6 py-4 text-left">Divisi</th>
                    <th class="px-6 py-4 text-left">Kategori</th>
                    <th class="px-6 py-4 text-right">Total</th>
                    <th class="px-6 py-4 text-right">Rata-rata</th>
                </tr>
            </thead>
            <tbody>
                @forelse($standings as $index => $athlete)
                    <tr class="border-t border-slate-700 text-xl hover:bg-slate-700/50 transition
                        @if($index < 3) bg-slate-700/30 @endif">
                        <td class="px-6 py-5">
                            @if($index === 0) <span class="text-3xl">🥇</span>
                            @elseif($index === 1) <span class="text-3xl">🥈</span>
                            @elseif($index === 2) <span class="text-3xl">🥉</span>
                            @else <span class="text-2xl text-gray-400">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-5 font-bold text-2xl">{{ $athlete['name'] }}</td>
                        <td class="px-6 py-5 text-blue-200">{{ $athlete['club'] }}</td>
                        <td class="px-6 py-5">{{ $athlete['division'] }}</td>
                        <td class="px-6 py-5">{{ $athlete['category'] }}</td>
                        <td class="px-6 py-5 text-right font-bold text-3xl text-yellow-400">{{ $athlete['total_score'] }}</td>
                        <td class="px-6 py-5 text-right text-2xl text-gray-400">{{ number_format($athlete['average'], 1) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-2xl text-gray-500">Belum ada data skor</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
