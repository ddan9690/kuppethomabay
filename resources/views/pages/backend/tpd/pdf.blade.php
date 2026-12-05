<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KUPPET Homa Bay - TPD Feedback Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222; }
        h2 { margin-bottom: 4px; }
        p.meta { margin-top: 0; margin-bottom: 16px; color: #555; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f3f4f6; font-weight: bold; }
    </style>
</head>
<body>
    <h2>KUPPET Homa Bay Branch — TPD Feedback Report</h2>
    <p class="meta">Generated on {{ now()->format('d M Y, H:i') }} | Total Records: {{ $feedbacks->count() }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 20%;">Name</th>
                <th style="width: 20%;">Sub County</th>
                <th style="width: 40%;">Feedback</th>
                <th style="width: 15%;">Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($feedbacks as $item)
                <tr>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->subCounty->name ?? 'N/A' }}</td>
                    <td>{{ $item->feedback }}</td>
                    <td>{{ $item->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center;">No TPD feedback records available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>