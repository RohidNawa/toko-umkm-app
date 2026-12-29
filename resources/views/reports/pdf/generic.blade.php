<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }
        .header { border-bottom: 2px solid #0f172a; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { margin: 0; font-size: 16px; color: #0f172a; }
        .header p { margin: 2px 0 0; font-size: 10px; color: #475569; }
        .meta { margin-bottom: 10px; font-size: 9px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; color: #0f172a; }
        tr.total-row td { background-color: #f8fafc; font-weight: bold; }
        .footer { margin-top: 14px; font-size: 8px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>TokoKita — {{ $title }}</h1>
        <p>{{ $subtitle }}</p>
    </div>

    <div class="meta">
        <strong>Waktu Cetak:</strong> {{ $printedAt }}
        @if (! empty($filters['start_date']) || ! empty($filters['end_date']))
            &nbsp;|&nbsp; <strong>Periode:</strong> {{ $filters['start_date'] ?? 'Awal' }} s.d. {{ $filters['end_date'] ?? 'Sekarang' }}
        @endif
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($headings as $heading)
                    <th>{{ $heading }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                @php
                    $isTotal = isset($row[0]) && str_starts_with(strtoupper((string) $row[0]), 'TOTAL');
                @endphp
                <tr class="{{ $isTotal ? 'total-row' : '' }}">
                    @foreach ($row as $cell)
                        <td>{{ is_float($cell) ? number_format($cell, 2, ',', '.') : $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" style="text-align: center; color: #64748b;">Tidak ada data untuk filter yang dipilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen dihasilkan otomatis oleh sistem TokoKita.
    </div>
</body>
</html>
