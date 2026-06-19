<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ranking - {{ $event->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 5px; }
        .event-info { text-align: center; color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background-color: #2563eb; color: white; }
        tr:nth-child(even) { background-color: #f9fafb; }
        .rank { text-align: center; }
        .total { font-weight: bold; text-align: right; }
    </style>
</head>
<body>
    <h1>🏹 Ranking {{ $event->name }}</h1>
    <p class="event-info">{{ $event->date }} &mdash; {{ $event->location }}</p>

    <table>
        <thead>
            <tr>
                <th class="rank">Rank</th>
                <th>Nama</th>
                <th>Klub</th>
                <th>Bib</th>
                <th>Divisi</th>
                <th>Kategori</th>
                <th class="total">Total</th>
                <th class="total">Panah</th>
                <th class="total">Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            @foreach($standings as $index => $athlete)
                <tr>
                    <td class="rank">{{ $index + 1 }}</td>
                    <td>{{ $athlete['name'] }}</td>
                    <td>{{ $athlete['club'] }}</td>
                    <td>{{ $athlete['bib_number'] }}</td>
                    <td>{{ $athlete['division'] }}</td>
                    <td>{{ $athlete['category'] }}</td>
                    <td class="total">{{ $athlete['total_score'] }}</td>
                    <td class="total">{{ $athlete['arrow_count'] }}</td>
                    <td class="total">{{ $athlete['average'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
