<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use App\Models\Event;
use App\Models\Score;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class ExportController extends Controller
{
    public function exportPdf(Event $event): Response
    {
        $standings = $this->getStandings($event);
        $pdf = Pdf::loadView('exports.ranking-pdf', [
            'event' => $event,
            'standings' => $standings,
        ]);
        return $pdf->download('ranking-' . $event->name . '.pdf');
    }

    public function exportExcel(Event $event): Response
    {
        $standings = $this->getStandings($event);

        $csv = "Rank,Nama,Klub,Bib Number,Divisi,Kategori,Total Skor,Panah,Rata-rata\n";
        foreach ($standings as $index => $athlete) {
            $line = [
                $index + 1,
                $athlete['name'],
                $athlete['club'],
                $athlete['bib_number'],
                $athlete['division'],
                $athlete['category'],
                $athlete['total_score'],
                $athlete['arrow_count'],
                $athlete['average'],
            ];
            $csv .= implode(',', array_map(fn($v) => '"' . str_replace('"', '""', $v) . '"', $line)) . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="ranking-' . str_replace(' ', '-', $event->name) . '.csv"',
        ]);
    }

    private function getStandings(Event $event): array
    {
        $athletes = Athlete::with(['division', 'category'])
            ->where('event_id', $event->id)
            ->get();

        $standings = $athletes->map(function ($athlete) {
            $allScores = Score::where('athlete_id', $athlete->id)->get();
            $total = $allScores->sum(fn($s) => $s->score === 'M' ? 0 : (int)$s->score);
            $count = $allScores->count();

            return [
                'name' => $athlete->name,
                'club' => $athlete->club,
                'bib_number' => $athlete->bib_number,
                'division' => $athlete->division?->name ?? '-',
                'category' => $athlete->category?->name ?? '-',
                'total_score' => $total,
                'arrow_count' => $count,
                'average' => $count > 0 ? round($total / $count, 1) : 0,
            ];
        })->sortByDesc('total_score')->values()->toArray();

        return $standings;
    }
}
