<?php

namespace App\Http\Controllers;

use App\Models\RingaSecurityPetition;
use App\Models\SubCounty;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RingaSecurityPetitionController extends Controller
{
    public function create()
    {
        $subCounties = SubCounty::orderBy('name')->get();

        $stats = [
            'total'         => RingaSecurityPetition::count(),
            'junior_school' => RingaSecurityPetition::where('school_level', 'junior_school')->count(),
            'senior_school' => RingaSecurityPetition::where('school_level', 'senior_school')->count(),
        ];

        $recentSignatories = RingaSecurityPetition::with('subCounty')
            ->latest()
            ->take(12)
            ->get();

        return view('pages.frontend.ringa-security-petition', compact(
            'subCounties',
            'stats',
            'recentSignatories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'     => ['required', 'string', 'max:150'],
            'tsc_number'    => [
                'required',
                'string',
                'regex:/^[0-9]{5,10}$/',
                Rule::unique('ringa_security_petitions', 'tsc_number'),
            ],
            'sub_county_id' => ['required', 'exists:sub_counties,id'],
            'phone_number'  => ['required', 'string', 'regex:/^(?:\+254|254|0)[17][0-9]{8}$/'],
            'school_level'  => ['required', Rule::in(['junior_school', 'senior_school'])],
            'comment'       => ['nullable', 'string', 'max:600'],
            'signature_b64' => ['required', 'string'],
            'consent_given' => ['accepted'],
        ], [
            'tsc_number.unique'      => 'It seems you have already submitted your petition.',
            'tsc_number.regex'       => 'Enter a valid TSC number (5 to 10 digits).',
            'phone_number.regex'     => 'Enter a valid Kenyan mobile number (e.g., 07XXXXXXXX or 01XXXXXXXX).',
            'signature_b64.required' => 'Please draw your signature on the pad before submitting.',
            'consent_given.accepted' => 'You must affirm the declaration to sign.',
        ]);

        $record = DB::transaction(function () use ($validated, $request) {
            $rawBase64 = preg_replace('/^data:image\/png;base64,/', '', $validated['signature_b64']);
            $binary = base64_decode($rawBase64, true);

            if ($binary === false || strlen($binary) < 100) {
                abort(422, 'Invalid signature image data.');
            }

            $fileName = 'signatures/ringa-security/' . Str::uuid() . '.png';
            Storage::disk('local')->put($fileName, $binary);

            $signedAt  = now();
            $fullName  = strtoupper(trim($validated['full_name']));
            $tscNumber = trim($validated['tsc_number']);

            $hashPayload = implode('|', [
                $tscNumber,
                $fullName,
                $validated['sub_county_id'],
                $validated['school_level'],
                $signedAt->toIso8601String(),
            ]);

            return RingaSecurityPetition::create([
                'full_name'      => $fullName,
                'tsc_number'     => $tscNumber,
                'sub_county_id'  => $validated['sub_county_id'],
                'phone_number'   => trim($validated['phone_number']),
                'school_level'   => $validated['school_level'],
                'comment'        => isset($validated['comment']) ? trim($validated['comment']) : null,
                'signature_path' => $fileName,
                'verified_at'    => $signedAt,
                'ip_address'     => $request->ip(),
                'user_agent'     => Str::limit((string) $request->userAgent(), 255),
                'integrity_hash' => hash('sha256', $hashPayload),
                'consent_given'  => true,
            ]);
        });

        return response()->json([
            'success'   => 'Your petition has been formally recorded and appended to the KUPPET Homa Bay petition register.',
            'reference' => strtoupper(substr($record->integrity_hash, 0, 12)),
        ], 201);
    }

    public function index(Request $request)
    {
        $query = RingaSecurityPetition::with('subCounty')->latest();

        if ($request->filled('sub_county_id')) {
            $query->where('sub_county_id', $request->integer('sub_county_id'));
        }

        if ($request->filled('school_level')) {
            $query->where('school_level', $request->string('school_level'));
        }

        if ($request->filled('search')) {
            $term = trim($request->string('search'));
            $query->where(function ($q) use ($term) {
                $q->where('full_name', 'like', "%{$term}%")
                    ->orWhere('tsc_number', 'like', "%{$term}%");
            });
        }

        $signatures = $query->paginate(30)->withQueryString();
        $subCounties = SubCounty::orderBy('name')->get();

        $stats = [
            'total'         => RingaSecurityPetition::count(),
            'junior_school' => RingaSecurityPetition::where('school_level', 'junior_school')->count(),
            'senior_school' => RingaSecurityPetition::where('school_level', 'senior_school')->count(),
        ];

        return view('pages.backend.ringa-security-petition-dashboard', compact(
            'signatures',
            'subCounties',
            'stats'
        ));
    }

    public function exportPdf(Request $request)
    {
        ini_set('memory_limit', '512M');

        $query = RingaSecurityPetition::with('subCounty')
            ->orderBy('school_level')
            ->orderBy('full_name');

        if ($request->filled('sub_county_id')) {
            $query->where('sub_county_id', $request->integer('sub_county_id'));
        }

        if ($request->filled('school_level')) {
            $query->where('school_level', $request->string('school_level'));
        }

        $signatures = $query->get()->map(function ($row) {
            $signatureDataUri = null;
            if ($row->signature_path && Storage::disk('local')->exists($row->signature_path)) {
                $bytes = Storage::disk('local')->get($row->signature_path);
                $signatureDataUri = 'data:image/png;base64,' . base64_encode($bytes);
            }
            $row->signature_data_uri = $signatureDataUri;

            return $row;
        });

        $selectedSubCounty = $request->filled('sub_county_id')
            ? SubCounty::find($request->integer('sub_county_id'))
            : null;

        $filters = [
            'sub_county'   => optional($selectedSubCounty)->name ?? 'All Sub-Counties',
            'school_level' => match ($request->string('school_level')->toString()) {
                'junior_school' => 'Junior School',
                'senior_school' => 'Senior School',
                default         => 'All School Levels',
            },
        ];

        $stats = [
            'total'         => $signatures->count(),
            'junior_school' => $signatures->where('school_level', 'junior_school')->count(),
            'senior_school' => $signatures->where('school_level', 'senior_school')->count(),
            'by_sub_county' => $signatures
                ->groupBy(fn ($row) => optional($row->subCounty)->name ?? 'Unspecified')
                ->map->count()
                ->sortDesc(),
        ];

        $logoPath = public_path('assets/images/kuppet-logo.png');
        $logoDataUri = is_file($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        $pdf = Pdf::loadView(
            'pages.backend.ringa-security-petition-pdf',
            compact('signatures', 'stats', 'filters', 'logoDataUri')
        )
            ->setPaper('a4', 'landscape')
            ->setOptions(['isRemoteEnabled' => false]);

        return $pdf->download('kuppet_homabay_branch_ringa_security_petition_' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportCsv()
    {
        $filename = 'kuppet_homabay_branch_ringa_security_petition_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                '#',
                'Date',
                'Ref',
                'Full Name',
                'TSC Number',
                'Phone Number',
                'Sub-County',
                'School Level',
                'Statement',
                'Integrity Hash',
            ]);

            $index = 1;
            RingaSecurityPetition::with('subCounty')
                ->orderBy('created_at')
                ->chunk(200, function ($rows) use ($handle, &$index) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $index++,
                            optional($row->created_at)->format('m-d.y'),
                            strtoupper(substr($row->integrity_hash, 0, 12)),
                            $row->full_name,
                            $row->tsc_number,
                            $row->phone_number,
                            optional($row->subCounty)->name,
                            $row->school_level_label,
                            $row->comment,
                            $row->integrity_hash,
                        ]);
                    }
                });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy(RingaSecurityPetition $petition)
    {
        DB::transaction(function () use ($petition) {
            if ($petition->signature_path && Storage::disk('local')->exists($petition->signature_path)) {
                Storage::disk('local')->delete($petition->signature_path);
            }

            $petition->delete();
        });

        return back()->with('success', 'Petition record removed.');
    }
}