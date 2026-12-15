<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Discharge Register</title>
    <style>
        @page { margin: 12mm 8mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 7.5px; color: #17384f; }
        h1 { font-size: 14px; margin: 0 0 2px; color: #0a6a9f; }
        .sub { font-size: 8px; color: #5b7285; margin-bottom: 7px; }
        .filters { font-size: 7.5px; margin: 0 0 7px; padding: 4px 7px; background: #eef6fc; border: 1px solid #bfddf2; }
        .filters span { margin-right: 11px; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #0e81c1; color: #ffffff; font-size: 7px; text-transform: uppercase; padding: 3px 2px; border: 1px solid #0a6a9f; text-align: left; }
        tbody td { padding: 2px; border: 1px solid #dde8f1; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f7fafc; }
        .nowrap { white-space: nowrap; }
        .taken { color: #4a902d; font-weight: bold; }
        .right { text-align: right; }
        .muted { color: #5b7285; }
        .footer { margin-top: 7px; font-size: 7px; color: #5b7285; }
        .total { margin-top: 5px; font-size: 8px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>East Coast Hospitals — Discharge Register</h1>
    <div class="sub">Generated {{ $generatedAt }}</div>

    <div class="filters">
        <span><strong>Search:</strong> {{ ($filters['search'] ?? '') !== '' ? $filters['search'] : 'All' }}</span>
        <span><strong>Payment:</strong> {{ $filters['payment'] !== '' ? $filters['payment'] : 'All' }}</span>
        <span><strong>Discharged from:</strong> {{ $filters['from'] !== '' ? \Illuminate\Support\Carbon::parse($filters['from'])->format('d/m/Y') : 'Any' }}</span>
        <span><strong>To:</strong> {{ $filters['to'] !== '' ? \Illuminate\Support\Carbon::parse($filters['to'])->format('d/m/Y') : 'Any' }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">#</th>
                <th style="width: 8%;">IP No</th>
                <th style="width: 13%;">Patient</th>
                <th style="width: 5%;">G / A</th>
                <th style="width: 10%;">Consultant</th>
                <th style="width: 5%;">Payment</th>
                <th style="width: 5%;">Bed</th>
                <th style="width: 8%;">Admitted</th>
                <th style="width: 8%;">Intimated</th>
                <th style="width: 8%;">Summary</th>
                <th style="width: 8%;">Accounts</th>
                <th style="width: 8%;">Pharmacy</th>
                <th style="width: 8%;">Discharged</th>
                <th style="width: 6%;">Total time</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td class="right">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ $row['ipNo'] }}</td>
                    <td>{{ $row['name'] }}</td>
                    <td class="nowrap">{{ substr($row['gender'], 0, 1) }} / {{ $row['age'] }}</td>
                    <td>{{ $row['consultant'] ?? '—' }}</td>
                    <td>{{ $row['paymentMode'] ?? '—' }}</td>
                    <td class="nowrap">{{ $row['bed'] ?? '—' }}</td>
                    <td class="nowrap">{{ $row['admittedAt'] }}</td>
                    <td class="nowrap">{{ $row['initiatedAt'] ?? '—' }}</td>
                    <td class="nowrap">
                        {{ $row['summaryAt'] ?? '—' }}
                        @if ($row['summaryTaken'])<div class="taken">{{ $row['summaryTaken'] }}</div>@endif
                    </td>
                    <td class="nowrap">
                        {{ $row['accountsAt'] ?? '—' }}
                        @if ($row['accountsTaken'])<div class="taken">{{ $row['accountsTaken'] }}</div>@endif
                    </td>
                    <td class="nowrap">
                        {{ $row['pharmacyAt'] ?? '—' }}
                        @if ($row['pharmacyTaken'])<div class="taken">{{ $row['pharmacyTaken'] }}</div>@endif
                    </td>
                    <td class="nowrap">{{ $row['dischargedAt'] ?? '—' }}</td>
                    <td class="nowrap">{{ $row['turnaround'] ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="14" class="muted" style="text-align: center; padding: 12px;">No discharged records match these filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total: {{ count($rows) }} discharged record(s)</div>
    <div class="footer">Green figures show the time each clearance took, measured from the discharge intimation.</div>
</body>
</html>
