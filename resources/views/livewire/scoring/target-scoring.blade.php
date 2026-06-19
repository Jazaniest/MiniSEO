<div>
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Target #{{ $target->target_number }}</h3>
                <span class="text-sm text-gray-500">End ke-{{ $currentEndNumber }}</span>
            </div>
        </div>

        <div class="p-4">
            {{-- End Navigation --}}
            <div class="flex justify-between items-center mb-4">
                <button wire:click="prevEnd" class="bg-gray-200 px-3 py-1 rounded hover:bg-gray-300 text-sm">
                    &larr; End {{ $currentEndNumber - 1 }}
                </button>
                <button wire:click="nextEnd" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                    End {{ $currentEndNumber + 1 }} &rarr;
                </button>
            </div>

            {{-- Athlete Scoring --}}
            @foreach($athletes as $athlete)
                <div class="mb-6 border border-gray-200 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-800 mb-1">{{ $athlete->name }}
                        <span class="text-gray-400 text-sm">({{ $athlete->club }})</span>
                    </h4>

                    {{-- Score Buttons --}}
                    <div class="flex flex-wrap gap-1.5 mb-3">
                        @foreach(['10','9','8','7','6','5','4','3','2','1','M'] as $scoreVal)
                            <button wire:click="recordScore({{ $athlete->id }}, '{{ $scoreVal }}')"
                                    class="w-9 h-9 flex items-center justify-center rounded-lg text-sm font-medium
                                    @if($scoreVal === 'M') bg-red-500 text-white
                                    @elseif($scoreVal >= 8) bg-yellow-400 text-gray-900
                                    @else bg-gray-200 text-gray-700
                                    @endif
                                    hover:opacity-80 active:scale-95 transition">
                                {{ $scoreVal === 'M' ? 'M' : $scoreVal }}
                            </button>
                        @endforeach
                    </div>

                    {{-- Current End Scores --}}
                    @php
                        $currentEnd = $ends->firstWhere('end_number', $currentEndNumber);
                        $currentScores = $currentEnd ? $currentEnd->scores->where('athlete_id', $athlete->id) : collect();
                    @endphp

                    @if($currentScores->isNotEmpty())
                        <div class="flex flex-wrap gap-1 mb-2">
                            @foreach($currentScores as $score)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-sm font-medium
                                    @if($score->score === 'M') bg-red-100 text-red-700
                                    @elseif((int)$score->score >= 8) bg-yellow-100 text-yellow-800
                                    @else bg-gray-100
                                    @endif">
                                    {{ $score->score === 'M' ? 'M' : $score->score }}
                                    <button wire:click="deleteScore({{ $score->id }})" class="ml-1 text-gray-400 hover:text-red-500">&times;</button>
                                </span>
                            @endforeach
                        </div>
                    @endif

                    {{-- All Ends History --}}
                    @php
                        $allAthleteScores = $ends->flatMap->scores->where('athlete_id', $athlete->id);
                        $total = 0; $count = 0;
                        foreach($allAthleteScores as $s) {
                            $total += $s->score === 'M' ? 0 : (int)$s->score;
                            $count++;
                        }
                    @endphp
                    <div class="text-xs text-gray-500">
                        Total: <strong>{{ $total }}</strong> ({{ $count }} panah)
                        @if($count > 0)
                            | Rata-rata: <strong>{{ number_format($total / $count, 1) }}</strong>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- History Table --}}
            @if($ends->isNotEmpty())
                <div class="mt-6">
                    <h4 class="font-semibold text-gray-700 mb-3">Riwayat Semua End</h4>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2">End</th>
                                    @foreach($athletes as $athlete)
                                        <th class="px-3 py-2">{{ $athlete->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ends->sortBy('end_number') as $end)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-3 py-2 font-medium">#{{ $end->end_number }}</td>
                                        @foreach($athletes as $athlete)
                                            @php
                                                $eScores = $end->scores->where('athlete_id', $athlete->id);
                                                $eTotal = $eScores->sum(fn($s) => $s->score === 'M' ? 0 : (int)$s->score);
                                            @endphp
                                            <td class="px-3 py-2">
                                                <div class="flex gap-1">
                                                    @foreach($eScores as $s)
                                                        <span class="text-xs @if($s->score === 'M') text-red-500 @else text-gray-700 @endif">
                                                            {{ $s->score === 'M' ? 'M' : $s->score }}
                                                        </span>
                                                    @endforeach
                                                    <span class="text-xs text-blue-600 font-medium ml-1">({{ $eTotal }})</span>
                                                </div>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
