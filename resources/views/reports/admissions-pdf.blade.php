<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admission Register</title>
    <style>
        @page { margin: 14mm 10mm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.5px; color: #17384f; }
        h1 { font-size: 15px; margin: 0 0 2px; color: #0a6a9f; }
        .sub { font-size: 9px; color: #5b7285; margin-bottom: 8px; }
        .filters { font-size: 8.5px; margin: 0 0 8px; padding: 5px 8px; background: #eef6fc; border: 1px solid #bfddf2; }
        .filters span { margin-right: 14px; }
        table { width: 100%; border-collapse: collapse; }
        thead th { background: #0e81c1; color: #ffffff; font-size: 8px; text-transform: uppercase; letter-spacing: .02em; padding: 4px 3px; border: 1px solid #0a6a9f; text-align: left; }
        tbody td { padding: 3px; border: 1px solid #dde8f1; vertical-align: top; }
        tbody tr:nth-child(even) td { background: #f7fafc; }
        .nowrap { white-space: nowrap; }
        .right { text-align: right; }
        .muted { color: #5b7285; }
        .footer { margin-top: 8px; font-size: 8px; color: #5b7285; }
        .total { margin-top: 6px; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>East Coast Hospitals — Admission Register</h1>
    <div class="sub">Generated {{ $generatedAt }}</div>

    <div class="filters">
        <span><strong>Search:</strong> {{ ($filters['search'] ?? '') !== '' ? $filters['search'] : 'All' }}</span>
        <span><strong>Admitted from:</strong> {{ $filters['from'] !== '' ? \Illuminate\Support\Carbon::parse($filters['from'])->format('d/m/Y') : 'Any' }}</span>
        <span><strong>To:</strong> {{ $filters['to'] !== '' ? \Illuminate\Support\Carbon::parse($filters['to'])->format('d/m/Y') : 'Any' }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 3%;">#</th>
                <th style="width: 9%;">IP No</th>
                <th style="width: 14%;">Patient</th>
                <th style="width: 4%;">G / A</th>
                <th style="width: 8%;">Mobile</th>
                <th style="width: 12%;">Consultant</th>
                <th style="width: 6%;">Bed</th>
                <th style="width: 9%;">Admitted</th>
                <th style="width: 5%;">Payment</th>
                <th style="width: 6%;">Status</th>
                <th>Diagnosis</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $index => $row)
                <tr>
                    <td class="right">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ $row['ipNo'] }}</td>
                    <td>{{ $row['salutation'] ? $row['salutation'].' ' : '' }}{{ $row['name'] }}</td>
                    <td class="nowrap">{{ substr($row['gender'], 0, 1) }} / {{ $row['age'] }}</td>
                    <td class="nowrap">{{ $row['mobile'] ?? '—' }}</td>
                    <td>{{ $row['consultant'] ?? '—' }}</td>
                    <td class="nowrap">{{ $row['bed'] ?? '—' }}</td>
                    <td class="nowrap">{{ $row['admittedAt'] }}</td>
                    <td>{{ $row['paymentMode'] ?? '—' }}</td>
                    <td>{{ $row['status'] }}</td>
                    <td>{{ $row['diagnosis'] ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="muted" style="text-align: center; padding: 12px;">No admissions match these filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">Total: {{ count($rows) }} admission(s)</div>
    <div class="footer">East Coast Hospitals · IP census and discharge board</div>
</body>
</html>
