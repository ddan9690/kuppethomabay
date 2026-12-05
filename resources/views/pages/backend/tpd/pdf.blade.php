<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>TPD Feedback Reports</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 15px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header img {
            width: 80px;
            height: auto;
            margin-bottom: 5px;
        }

        h2 {
            font-size: 16px;
            margin: 0;
            color: #008C45;
            text-transform: uppercase;
        }

        .subtitle {
            font-size: 11px;
            margin-top: 4px;
            color: #333;
            text-transform: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        th {
            background-color: #008C45;
            color: white;
            text-transform: uppercase;
            font-size: 10px;
        }

        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .footer {
            margin-top: 15px;
            font-size: 10px;
            text-align: center;
            color: #555;
        }

        /* =========================
            COLUMN WIDTH CONTROL
        ========================== */
        .col-date { width: 12%; white-space: nowrap; }
        .col-name { width: 18%; white-space: normal; }
        .col-subcounty { width: 15%; white-space: nowrap; }
        .col-feedback { width: 55%; white-space: normal; }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <div class="header">
        <img src="{{ public_path('assets/images/kuppet-logo.png') }}" alt="KUPPET Logo">
        <h2>TPD Feedback Reports</h2>
        <div class="subtitle">
            Feedback from teachers of Homa Bay County regarding Teacher Professional Development (TPD).
        </div>
    </div>

    {{-- TABLE --}}
    <table>
        <thead>
            <tr>
                <th class="col-date">Date</th>
                <th class="col-name">Name</th>
                <th class="col-subcounty">Sub-County</th>
                <th class="col-feedback">Feedback</th>
            </tr>
        </thead>

        <tbody>
            @forelse($feedbacks as $item)
                <tr>
                    <td class="col-date">{{ $item->created_at->setTimezone('Africa/Nairobi')->format('d-m-y') }}</td>
                    <td class="col-name">{{ $item->name }}</td>
                    <td class="col-subcounty">{{ $item->subCounty->name ?? '-' }}</td>
                    <td class="col-feedback">{{ $item->feedback }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding: 10px;">
                        No feedback received
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- FOOTER --}}
    <div class="footer">
        Downloaded on {{ now()->setTimezone('Africa/Nairobi')->format('d M Y, h:i a') }}
    </div>

</body>
</html>