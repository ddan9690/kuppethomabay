<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Petition on Rising Insecurity in Kabondo Kasipul | KUPPET Homa Bay Branch</title>
    <style>
        @page { margin: 18px 22px 36px 22px; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 8.6px;
            color: #111827;
            line-height: 1.38;
        }
        .letterhead {
            width: 100%;
            border-bottom: 2px solid #111827;
            padding-bottom: 8px;
            margin-bottom: 8px;
        }
        .lh-left, .lh-right {
            width: 31%;
            vertical-align: top;
            font-size: 7.8px;
            color: #111827;
        }
        .lh-right {
            text-align: right;
        }
        .lh-center {
            width: 38%;
            text-align: center;
            vertical-align: top;
        }
        .org-name {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin: 0;
        }
        .branch-name {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0 5px;
        }
        .logo {
            height: 52px;
            width: auto;
        }
        .accent-bar {
            height: 3px;
            background: #15803d;
            border-top: 1px solid #b45309;
            margin-bottom: 8px;
        }
        .doc-heading {
            text-align: center;
            margin: 6px 0 10px;
        }
        .doc-title {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 0;
            color: #111827;
        }
        .re-block {
            background: #f9fafb;
            border-left: 3px solid #15803d;
            padding: 7px 10px;
            margin-bottom: 11px;
            font-size: 8.5px;
        }
        .register-table {
            width: 100%;
            border-collapse: collapse;
        }
        .register-table th {
            background: #e5e7eb;
            color: #111827;
            font-weight: bold;
            font-size: 7.5px;
            text-transform: uppercase;
            padding: 5.5px 4.5px;
            text-align: left;
            border: 1px solid #9ca3af;
        }
        .register-table td {
            border: 1px solid #d1d5db;
            padding: 4.5px;
            vertical-align: middle;
            font-size: 7.8px;
        }
        .sig-img {
            height: 24px;
            width: 66px;
            object-fit: contain;
        }
        .signoff-section {
            margin-top: 18px;
            page-break-inside: avoid;
        }
        .signoff-line {
            width: 260px;
            border-bottom: 1px solid #111827;
            height: 36px;
            margin: 6px 0 5px;
        }
        .signoff-name {
            font-size: 9.5px;
            font-weight: bold;
            margin: 0;
        }
        .signoff-role {
            font-size: 8.5px;
            font-weight: bold;
            text-decoration: underline;
            margin: 1px 0 0;
        }
        .officials-footer {
            margin-top: 16px;
            border-top: 2px solid #111827;
            padding-top: 7px;
            page-break-inside: avoid;
        }
        .officials-table {
            width: 100%;
            font-size: 7px;
            line-height: 1.32;
            color: #111827;
        }
        .officials-table td {
            width: 33.33%;
            vertical-align: top;
            padding-right: 8px;
        }
        .page-footer {
            position: fixed;
            bottom: -24px;
            left: 0;
            right: 0;
            font-size: 7.5px;
            color: #4b5563;
            text-align: right;
        }
        .page-number:after {
            content: "Page " counter(page);
        }
    </style>
</head>
<body>
    @php
        $maskTsc = function ($value) {
            $str = preg_replace('/\s+/', '', (string) $value);
            $len = strlen($str);
            if ($len === 0) {
                return '—';
            }
            if ($len <= 3) {
                return substr($str, 0, 1) . str_repeat('*', $len - 1);
            }
            $keepStart = min(2, $len - 2);
            $keepEnd = 2;
            $stars = max(1, $len - $keepStart - $keepEnd);
            return substr($str, 0, $keepStart) . str_repeat('*', $stars) . substr($str, -$keepEnd);
        };

        $maskPhone = function ($value) {
            $str = preg_replace('/\s+/', '', (string) $value);
            $len = strlen($str);
            if ($len === 0) {
                return '—';
            }
            if ($len <= 4) {
                return str_repeat('*', $len);
            }
            $keepStart = min(4, $len - 2);
            $keepEnd = 2;
            $stars = max(1, $len - $keepStart - $keepEnd);
            return substr($str, 0, $keepStart) . str_repeat('*', $stars) . substr($str, -$keepEnd);
        };
    @endphp

    {{-- Official Letterhead --}}
    <table class="letterhead">
        <tr>
            <td class="lh-left">
                <div><strong>Branch Office</strong></div>
                <div>Rang'wena Bridge,</div>
                <div>Office Phone No: +254710709061</div>
            </td>
            <td class="lh-center">
                <p class="org-name">Kenya Union of Post Primary Teachers</p>
                <p class="branch-name">Homa Bay Branch</p>
                @if (!empty($logoDataUri))
                    <img src="{{ $logoDataUri }}" alt="KUPPET Logo" class="logo">
                @endif
            </td>
            <td class="lh-right">
                <div><strong>Email Address:</strong></div>
                <div>kuppethomabay2011@gmail.com</div>
                <div>P.O Box 378-40300,</div>
                <div>Homa Bay</div>
            </td>
        </tr>
    </table>
    <div class="accent-bar"></div>

    {{-- Document Title --}}
    <div class="doc-heading">
        <h1 class="doc-title">Petitions on the Rising Insecurity in Kabondo Kasipul</h1>
    </div>

    <div class="re-block">
        <strong>RE:</strong> Petitions on the Ringa insecurity in Kabondo Kasipul targeting teachers and their families, addressed to the Deputy County Commissioner (Kabondo Kasipul), Sub-County Police Commander, and Directorate of Criminal Investigations (DCI)
    </div>

    <table class="register-table">
        <thead>
            <tr>
                <th style="width: 3%;">#</th>
                <th style="width: 11%;">Ref</th>
                <th style="width: 17%;">Petitioner</th>
                <th style="width: 9%;">TSC No.</th>
                <th style="width: 10%;">Sub-County</th>
                <th style="width: 9%;">Level</th>
                <th style="width: 10%;">Phone</th>
                <th style="width: 21%;">Statement</th>
                <th style="width: 10%;">Signature</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($signatures as $i => $row)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ strtoupper(substr($row->integrity_hash, 0, 12)) }}</td>
                    <td>{{ $row->full_name }}</td>
                    <td>{{ $maskTsc($row->tsc_number) }}</td>
                    <td>{{ optional($row->subCounty)->name ?? 'N/A' }}</td>
                    <td>{{ $row->school_level_label }}</td>
                    <td>{{ $maskPhone($row->phone_number) }}</td>
                    <td>{{ $row->comment ?: '—' }}</td>
                    <td>
                        @if (!empty($row->signature_data_uri))
                            <img src="{{ $row->signature_data_uri }}" alt="Signature" class="sig-img">
                        @else
                            —
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 14px;">No petition records found for the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Sign-out by Executive Secretary --}}
    <div class="signoff-section">
        <div>Yours in solidarity,</div>
        <div class="signoff-line"></div>
        <p class="signoff-name">Thomas Odhiambo Okoth.</p>
        <p class="signoff-role">Executive Secretary (KUPPET Homa Bay).</p>
    </div>

    {{-- Branch Office Bearers Footer --}}
    <div class="officials-footer">
        <table class="officials-table">
            <tr>
                <td>
                    <div><strong>Chairperson</strong> &ndash; Peter Otieno</div>
                    <div><strong>Vice Chairperson</strong> &ndash; Richard Otieno</div>
                    <div><strong>Ass. Exec. Sec.</strong> &ndash; Kennedy Atang'a</div>
                    <div><strong>Sec. Junior School</strong> &ndash; Phillip Adede</div>
                </td>
                <td>
                    <div><strong>Treasurer</strong> &ndash; Tembo Mwadime</div>
                    <div><strong>Ass. Treasurer</strong> &ndash; Felix Oduor</div>
                    <div><strong>Sec. Secondary</strong> &ndash; Kennedy</div>
                    <div><strong>Sec. Tertiary</strong> &ndash; Lucas Okinda</div>
                    <div><strong>Organizing Sec.</strong> &ndash; Churchill Aroko</div>
                </td>
                <td>
                    <div><strong>Gender Secretary</strong> &ndash; Rose Okeyo</div>
                    <div><strong>1<sup>st</sup> Ass. Gender</strong> &ndash; Quinter Nyakiye</div>
                    <div><strong>2<sup>nd</sup> Ass. Gender</strong> &ndash; Dancun Alaka</div>
                    <div><strong>3<sup>rd</sup> Ass. Gender</strong> &ndash; Anne Blessings</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="page-footer">
        <span class="page-number"></span>
    </div>
</body>
</html>